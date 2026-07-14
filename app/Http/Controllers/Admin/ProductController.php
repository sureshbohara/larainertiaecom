<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Tax;
use App\Models\Admin;
use App\Repositories\ProductRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use App\Models\PromotionRule;
use App\Models\ProductReview;
use Illuminate\Support\Facades\DB;
class ProductController extends Controller
{
    protected ProductRepository $repository;

    public function __construct(ProductRepository $repository)
    {
        $this->repository = $repository;
        $this->middleware('can:read-category')->only('index');
        $this->middleware('can:create-category')->only(['create', 'store']);
        $this->middleware('can:update-category')->only(['edit', 'update', 'productsStatus', 'stockOut','addProductAttributesVariants','deleteGalleryImage','updateSectionType']);
        $this->middleware('can:delete-category')->only('destroy');
    }

    public function index(Request $request): View
    {
        return view('admin.products.index', [
            'products' => $this->repository->all(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::getCategories(),
            'brands' => Brand::where('status', true)->orderBy('name')->get(),
            'taxes' => Tax::where('status', true)->orderBy('name')->get(),
            'vendors' => Admin::where('role_id', 4)->where('status', true)->orderBy('name')->get(),
            'autoGenerateSku' => 'EZ-0' . str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(ProductRequest $request): JsonResponse
    {
        try {
            $product = $this->repository->store($request);
            return response()->json(['message' => __('Product created successfully'), 'data' => $product], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create product', ['error' => $e->getMessage()]);
            return response()->json(['message' => __('Failed to create product'), 'error' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    public function edit(int $id): View
    {
        $product = $this->repository->find($id);
        return view('admin.products.create', [
            'product' => $product,
            'categories' => Category::getCategories(),
            'brands' => Brand::where('status', true)->orderBy('name')->get(),
            'taxes' => Tax::where('status', true)->orderBy('name')->get(),
            'vendors' => Admin::where('role_id', 4)->where('status', true)->orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, int $id): JsonResponse
    {
        try {
            $product = $this->repository->update($this->repository->find($id), $request);
            return response()->json(['message' => __('Product updated successfully'), 'data' => $product]);
        } catch (\Exception $e) {
            Log::error('Failed to update product', ['error' => $e->getMessage()]);
            return response()->json(['message' => __('Failed to update product'), 'error' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $product = $this->repository->find($id);
            $this->repository->delete($product);
            return redirect()->back()->with('message', 'Product deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete product', ['error' => $e->getMessage()]);
            return response()->json(['message' => __('Failed to delete product'), 'error' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    public function productsStatus(Request $request): JsonResponse
    {
        try {
            $product = $this->repository->find($request->status_id);
            $newStatus = $product->toggleStatus();
            return response()->json(['message' => __('Product status updated successfully'), 'new_status' => $newStatus]);
        } catch (\Exception $e) {
            Log::error('Failed to update product status', ['error' => $e->getMessage()]);
            return response()->json(['message' => __('Failed to update product status'), 'error' => $e->getMessage()], $e->getCode() ?: 500);
        }
    }

    public function deleteGalleryImage(Request $request, int $productId): JsonResponse
    {
        try {
            $this->repository->deleteGallery($request, $productId);
            return response()->json([
                'status' => 200,
                'message' => __('Image deleted successfully'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete gallery image', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to delete image'),
                'error' => $e->getMessage(),
            ]);
        }
    }


    public function addProductAttributesVariants(Product $product){
        $variants = $product->variants()->get();
        return view('admin.products.product_variants', compact('product', 'variants'));
    }

    public function storeProductVariants(Request $request, Product $product){
        $request->validate([
            'variants.*.sku' => 'required',
            'variants.*.price' => 'required|numeric',
            'variants.*.stock' => 'required|integer',
        ]);
        DB::transaction(function () use ($product, $request) {
            $product->variants()->delete();
            foreach ($request->variants as $variantData) {
                $product->variants()->create([
                    'sku' => $variantData['sku'],
                    'price' => $variantData['price'],
                    'stock' => $variantData['stock'],
                    'is_default' => $variantData['is_default'] ?? false,
                ]);
            }
        });
        return response()->json(['message' => __('Product variants saved successfully'), 'data' => $product], 201);
    }


    public function stockOut(){
      $data['stockOutProducts'] = Product::stockOut()->paginate(15);
      return view('admin.products.stock_out', $data);
  }

  public function updateStock(Request $request){
    $request->validate([
        'id' => 'required|integer|exists:products,id',
        'stock' => 'required|integer|min:0',
    ]);
    $product = Product::findOrFail($request->id);
    $product->stock = $request->stock;
    $product->save();
    return response()->json(['success' => true]);
}



public function freeInPromotions(Request $request){
    if ($request->isMethod('post')) {
        $data = $request->validate([
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'exists:products,id',
            'free_product_id' => 'required|array|min:1',
            'free_product_id.*' => 'exists:products,id',
            'buy_qty' => 'required|integer|min:1',
            'free_qty' => 'required|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Prevent any free product being one of the buy products
        if (array_intersect($data['free_product_id'], $data['product_id'])) {
            return response()->json([
                'message' => 'Free products cannot be any of the buy products.'
            ], 422);
        }

        $buyProducts = $data['product_id'];
        $freeProducts = $data['free_product_id'];
        $buyQty = $data['buy_qty'];
        $freeQty = $data['free_qty'];
        $startDate = $data['start_date'] ?? null;
        $endDate = $data['end_date'] ?? null;

        $createdRules = [];

        foreach ($buyProducts as $buyProductId) {
            foreach ($freeProducts as $freeProductId) {
                // Check if the same promotion rule exists already
                $exists = PromotionRule::where('product_id', $buyProductId)
                ->where('buy_qty', $buyQty)
                ->where('free_product_id', $freeProductId)
                ->exists();

                if ($exists) {
                    continue; // Skip duplicates
                }

                $createdRules[] = PromotionRule::create([
                    'product_id' => $buyProductId,
                    'buy_qty' => $buyQty,
                    'free_product_id' => $freeProductId,
                    'free_qty' => $freeQty,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]);
            }
        }

        if (count($createdRules) > 0) {
            return response()->json(['message' => 'Free promotion(s) added successfully'], 201);
        }

        return response()->json(['message' => 'No new promotions were added (duplicates found)'], 409);
    }

    $promotionRules = PromotionRule::with(['product', 'freeProduct'])->get();
    return view('admin.products.free_promotions', compact('promotionRules'));
}


public function freeInPromotionsDelete($id){
    $promotion = PromotionRule::findOrFail($id);
    $promotion->delete();
    return redirect()->back()->with('message', 'Free promotion deleted successfully.');
}



public function freeQtyUpdate(Request $request){
    $request->validate([
        'id' => 'required|integer|exists:promotion_rules,id',
        'buy_qty' => 'required|integer|min:0',
        'free_qty' => 'required|integer|min:0',
    ]);
    $rule = PromotionRule::findOrFail($request->id);
    $rule->buy_qty = $request->buy_qty;
    $rule->free_qty = $request->free_qty;
    $rule->save();
    return response()->json(['success' => true]);
}




public function updateSectionType(Request $request){
    $validated = $request->validate([
        'id' => 'required|integer',
        'is_section' => 'nullable',
    ]);
    try {
        $pro = Product::findOrFail($validated['id']);
        $oldDisplayOn = $pro->is_section;
        $pro->is_section = $validated['is_section'] ?? $pro->is_section;
        $pro->save();
        return response()->json(['success' => true]);
    } catch (Exception $e) {
        Log::error("Failed to update Section type: " . $e->getMessage());
        return response()->json(['status' => 500, 'error' => 'Failed to update Section type: ' . $e->getMessage()]);
    }
}



public function productReview(Request $request){
    $query = ProductReview::with('product', 'user')->latest();
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('reviewer_name', 'like', '%' . $request->search . '%')
            ->orWhere('review_text', 'like', '%' . $request->search . '%');
        });
    }
    $reviews = $query->paginate(15)->appends($request->query());
    return view('admin.products.product_review', compact('reviews'));
}

public function updateReviewStatus(Request $request, $id){
    $request->validate([
        'status' => 'required|boolean',
    ]);
    $review = ProductReview::findOrFail($id);
    $review->status = $request->status;
    $review->save();
    return redirect()->back()->with('success', 'Review status updated successfully!');
}

public function destroyReview($id){
    $review = ProductReview::findOrFail($id);
    $review->delete();
    return redirect()->back()->with('success', 'Review deleted successfully!');
}


}
