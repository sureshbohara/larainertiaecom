<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Brand;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function searchProduct(Request $request, $slug = null){
        $currentCategory = null;
        if ($slug) {
            if (is_numeric($slug)) {
                $request->merge(['brand' => $slug]);
            } else {
                $category = Category::where('slug', $slug)->first();
                if ($category) {
                    $request->merge(['category' => $slug]);
                    $currentCategory = $category;
                } else {
                    $brand = Brand::where('slug', $slug)->first();
                    if (!$brand) {
                        $brand = Brand::whereRaw('LOWER(name) = ?', [strtolower(str_replace('-', ' ', $slug))])->first();
                    }
                    if ($brand) {
                        $request->merge(['brand' => $brand->id]); 
                    }
                }
            }
        }

        $search = $request->input('search');
        $categorySlug = $request->input('category');
        $brandId = $request->input('brand');
        $gender = $request->input('gender');
        $type = $request->input('type');
        $priceRange = $request->input('price');
        $sort = $request->input('sort', '0');

        // ==========================================
        // Check if search term matches a Category
        // ==========================================
        $searchCategoryIds = [];
        if ($search) {
            $matchedCategory = Category::where('name', 'like', "%{$search}%")
                                       ->orWhere('slug', 'like', "%{$search}%")
                                       ->first();
            
            if ($matchedCategory) {
                $searchCategoryIds = array_merge([$matchedCategory->id], $matchedCategory->getAllDescendantIds());
            }
        }

        $buildBaseQuery = function($excludeFilter = null) use ($search, $searchCategoryIds, $categorySlug, $brandId, $gender, $type, $priceRange) {
            $query = Product::with(['brand', 'category'])->active();
            if ($search) {
                $query->where(function($q) use ($search, $searchCategoryIds) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                    if (!empty($searchCategoryIds)) {
                        $q->orWhereIn('category_id', $searchCategoryIds);
                    }
                });
            }

            if ($categorySlug && $excludeFilter !== 'category') {
                $cat = Category::where('slug', $categorySlug)->first();
                if ($cat) {
                    $ids = array_merge([$cat->id], $cat->getAllDescendantIds());
                    $query->whereIn('category_id', $ids);
                }
            }

            if ($excludeFilter !== 'brand' && $brandId) {
                $query->where('brand_id', $brandId);
            }

            if ($excludeFilter !== 'gender' && $gender) {
                $query->where('gender', $gender);
            }

            if ($excludeFilter !== 'type' && $type) {
                $query->where('type', $type);
            }
            
            if ($excludeFilter !== 'price' && $priceRange) {
                $query->where(function($q) use ($priceRange) {
                    switch ($priceRange) {
                        case '0-10': $q->where('sales_price', '<=', 10); break;
                        case '10-25': $q->where('sales_price', '>', 10)->where('sales_price', '<=', 25); break;
                        case '25-50': $q->where('sales_price', '>', 25)->where('sales_price', '<=', 50); break;
                        case '50+': $q->where('sales_price', '>', 50); break;
                    }
                });
            }

            return $query;
        };
        
        $brandQuery = $buildBaseQuery('brand');
        $productIdsForBrands = $brandQuery->pluck('id')->toArray();
        
        $availableBrands = Brand::select(
                'brands.id', 
                'brands.name', 
                'brands.slug', 
                'brands.image', 
                DB::raw('COUNT(products.id) as products_count')
            )
            ->join('products', 'brands.id', '=', 'products.brand_id')
            ->where('products.status', true)
            ->whereIn('products.id', $productIdsForBrands)
            ->groupBy('brands.id', 'brands.name', 'brands.slug', 'brands.image')
            ->orderBy('brands.name')
            ->get();

        $genderQuery = $buildBaseQuery('gender');
        $availableGenders = $genderQuery->select('gender', DB::raw('COUNT(*) as count'))
            ->whereNotNull('gender')
            ->where('gender', '!=', '')
            ->groupBy('gender')
            ->pluck('count', 'gender')
            ->toArray();

        $typeQuery = $buildBaseQuery('type');
        $availableTypes = $typeQuery->select('type', DB::raw('COUNT(*) as count'))
            ->whereNotNull('type')
            ->where('type', '!=', '')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        $priceQuery = $buildBaseQuery('price'); 
        $priceStats = $priceQuery->select(
            DB::raw('MIN(sales_price) as min_price'),
            DB::raw('MAX(sales_price) as max_price')
        )->first();

        $finalQuery = $buildBaseQuery(null); 

        switch ($sort) {
            case '0': $finalQuery->orderBy('view_count', 'desc'); break; 
            case '1': $finalQuery->orderBy('id', 'desc'); break; 
            case '2': $finalQuery->orderBy('name', 'asc'); break; 
            case '3': $finalQuery->orderBy('view_count', 'desc'); break;
            case '4': $finalQuery->withCount('reviews')->orderBy('reviews_count', 'desc'); break;
            case '5': $finalQuery->orderBy('sales_price', 'asc'); break;
            case '6': $finalQuery->orderBy('sales_price', 'desc'); break;
            default: $finalQuery->orderBy('id', 'desc'); break;
        }

        $products = $finalQuery->paginate(16)->withQueryString();

        $pageTitle = 'All Products';
        if ($search) {
            $pageTitle = 'Search: ' . $search;
        } else {
            $filters = [];
            if ($categorySlug) {
                $c = Category::where('slug', $categorySlug)->first();
                if ($c) $filters[] = $c->name;
            }
            if ($brandId) {
                $b = Brand::find($brandId);
                if ($b) $filters[] = $b->name;
            }
            if ($gender) $filters[] = $gender;
            if ($type) $filters[] = $type;
            
            if (!empty($filters)) {
                $pageTitle = implode(' - ', $filters);
            }
        }

        $menuCategories = Category::whereNull('parent_id')
            ->active()
            ->ordered()
            ->get()
            ->map(function($cat) use ($buildBaseQuery) {
                $query = $buildBaseQuery('category');
                $ids = array_merge([$cat->id], $cat->getAllDescendantIds());
                $cat->products_count_with_children = $query->whereIn('category_id', $ids)->count();
                return $cat;
            })
            ->filter(fn($cat) => $cat->products_count_with_children > 0)
            ->values();

        return Inertia::render('Category', [
            'products' => $products,
            'availableBrands' => $availableBrands,
            'availableGenders' => $availableGenders,
            'availableTypes' => $availableTypes,
            'priceStats' => $priceStats,
            'menuCategories' => $menuCategories,
            'pageTitle' => $pageTitle,
            'currentCategory' => $currentCategory,
            'filters' => [
                'search' => $request->input('search'),
                'category' => $request->input('category'),
                'brand' => $request->input('brand'),
                'gender' => $request->input('gender'),
                'type' => $request->input('type'),
                'price' => $request->input('price'),
                'sort' => $request->input('sort', '0'),
            ]
        ]);
    }
}