<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class CategoryController extends Controller
{
    protected $repository;

    public function __construct(CategoryRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-category')->only('index');
        $this->middleware('can:create-category')->only(['create', 'store']);
        $this->middleware('can:update-category')->only(['edit', 'update', 'categoryStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-category')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['category'] = $this->repository->all();
        return view('admin.category.index', $data);
    }

    public function create(): View
    {
        $data['getCategories'] = Category::getCategories();
        return view('admin.category.form',$data);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        try {
            $category = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Data created successfully'),
                'data' => $category,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create data', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to create data'),
            ], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            $category = $this->repository->find($id);
            $getCategories = Category::getCategories();
            return view('admin.category.form', compact('category','getCategories'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('category.index')->with('error', __('data not found'));
        }
    }

    public function update(CategoryRequest $request, Category $category): JsonResponse
    {
        try {
            $category = $this->repository->update($category, $request);
            return response()->json([
                'status' => 200,
                'message' => __('data updated successfully'),
                'data' => $category,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data', ['error' => $e->getMessage(), 'category_id' => $category->id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data'),
            ], 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $Category = $this->repository->find($id);
            $this->repository->delete($Category);
            return redirect()->back()->with('success', 'data deleted successfully.');
        } catch (\Exception $e) {
             Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }

    public function categoryStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:categories,id',
            ]);
            $banner = $this->repository->find($validated['status_id']);
            $newStatus = $banner->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Data status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data status', ['error' => $e->getMessage(), 'category_id' => $request->status_id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data status'),
            ], 500);
        }
    }

   public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|exists:categories,id',
                'order_level' => 'nullable|integer|min:0',
            ]);
            $category = $this->repository->find($validated['id']);
            $category->order_level = $validated['order_level'] ?? $category->order_level;
            $category->save();
            return response()->json([
                'status' => 200,
                'message' => __('data order level updated successfully'),
                'order_level' => $category->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data order level', [
                'error' => $e->getMessage(),
                'category_id' => $request->id
            ]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data order level'),
            ], 500);
        }
    }


}