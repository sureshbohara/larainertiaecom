<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductDetailsResource;
class HomeCategoryController extends Controller
{


    public function categoryProducts(Request $request, string $slug){
        $category = Category::where('slug', $slug)->firstOrFail();
        $categoryIds = array_merge([$category->id], $category->getAllDescendantIds());
        $perPage = min($request->get('per_page', 50), 100);
        $products = Product::whereIn('category_id', $categoryIds)
        ->active()
        ->paginate($perPage);
        return response()->json([
            'category' => [
                'id'   => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'total_products' => $products->total(),
            'current_page'   => $products->currentPage(),
            'last_page'      => $products->lastPage(),
            'products'       => ProductResource::collection($products),
        ]);
    }


   public function searchProducts(Request $request){
    $query = $request->get('q', '');
    $perPage = min($request->get('per_page', 20), 100);
    $productsQuery = Product::query()->active();
    if ($query) {
        $category = Category::whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])->first();
        if ($category) {
            $categoryIds = array_merge([$category->id], $category->getAllDescendantIds());
            $productsQuery->whereIn('category_id', $categoryIds);
        } else {
            $productsQuery->where(function($q) use ($query) {
                $q->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
                  ->orWhereRaw('LOWER(description) LIKE ?', ['%' . strtolower($query) . '%']);
            });
        }
    }
    $products = $productsQuery->paginate($perPage);
    return response()->json([
        'total' => $products->total(),
        'current_page' => $products->currentPage(),
        'last_page' => $products->lastPage(),
        'products' => ProductResource::collection($products),
    ]);
}


    // prodcut details
    public function detailsProducts(Request $request, $slug){
        $product = Product::where('slug', $slug)
        ->with([
            'brand:id,name,slug',
            'category:id,name,slug,parent_id',
            'variants.options.attribute',
            'flashSale'
        ])
        ->active()
        ->firstOrFail();

    // Increment view count
        $product->increment('view_count');

        return response()->json([
            'status' => 200,
            'message' => 'Product retrieved successfully',
            'data' => new ProductDetailsResource($product),
        ]);
    }










}
