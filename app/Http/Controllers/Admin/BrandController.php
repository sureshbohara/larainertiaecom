<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Models\Brand;
use App\Repositories\BrandRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BrandController extends Controller
{
    protected $repository;

    public function __construct(BrandRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-brand')->only('index');
        $this->middleware('can:create-brand')->only(['create', 'store']);
        $this->middleware('can:update-brand')->only(['edit', 'update', 'brandStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-brand')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['brand'] = $this->repository->all();
        return view('admin.brand.index', $data);
    }

    public function create(): View
    {
        return view('admin.brand.form');
    }

    public function store(BrandRequest $request): JsonResponse
    {
        try {
            $brand = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Data created successfully'),
                'data' => $brand,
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
            $brand = $this->repository->find($id);
            return view('admin.brand.form', compact('brand'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('brand.index')->with('error', __('data not found'));
        }
    }

    public function update(BrandRequest $request, Brand $brand): JsonResponse
    {
        try {
            $brand = $this->repository->update($brand, $request);
            return response()->json([
                'status' => 200,
                'message' => __('data updated successfully'),
                'data' => $brand,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data', ['error' => $e->getMessage(), 'brand_id' => $brand->id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data'),
            ], 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $brand = $this->repository->find($id);
            $this->repository->delete($brand);
            return redirect()->back()->with('success', 'data deleted successfully.');
        } catch (\Exception $e) {
             Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }

    public function brandStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:brands,id',
            ]);
            $brand = $this->repository->find($validated['status_id']);
            $newStatus = $brand->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Data status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data status', ['error' => $e->getMessage(), 'brand_id' => $request->status_id]);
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
                'id' => 'required|integer|exists:brands,id',
                'order_level' => 'nullable|integer|min:0',
            ]);
            $brand = $this->repository->find($validated['id']);
            $brand->order_level = $validated['order_level'] ?? $brand->order_level;
            $brand->save();
            return response()->json([
                'status' => 200,
                'message' => __('data order level updated successfully'),
                'order_level' => $brand->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data order level', [
                'error' => $e->getMessage(),
                'brand_id' => $request->id
            ]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data order level'),
            ], 500);
        }
    }


}