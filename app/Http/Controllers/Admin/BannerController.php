<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Repositories\BannerRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class BannerController extends Controller
{
    protected $repository;

    public function __construct(BannerRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-banner')->only('index');
        $this->middleware('can:create-banner')->only(['create', 'store']);
        $this->middleware('can:update-banner')->only(['edit', 'update', 'bannerStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-banner')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['banners'] = $this->repository->all();
        return view('admin.banner.index', $data);
    }

    public function create(): View
    {
        return view('admin.banner.form');
    }

    public function store(BannerRequest $request): JsonResponse
    {
        try {
            $banner = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Banner created successfully'),
                'data' => $banner,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create banner', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to create banner'),
            ], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            $banner = $this->repository->find($id);
            return view('admin.banner.form', compact('banner'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('banner.index')->with('error', __('Banner not found'));
        }
    }

    public function update(BannerRequest $request, Banner $banner): JsonResponse
    {
        try {
            $banner = $this->repository->update($banner, $request);
            return response()->json([
                'status' => 200,
                'message' => __('Banner updated successfully'),
                'data' => $banner,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update banner', ['error' => $e->getMessage(), 'banner_id' => $banner->id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update banner'),
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $banner = $this->repository->find($id);
            $this->repository->delete($banner);
            return redirect()->back()->with('success', 'Banner deleted successfully.');
        } catch (\Exception $e) {
             Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }

    public function bannerStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:banners,id',
            ]);
            $banner = $this->repository->find($validated['status_id']);
            $newStatus = $banner->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Banner status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update banner status', ['error' => $e->getMessage(), 'banner_id' => $request->status_id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update banner status'),
            ], 500);
        }
    }

   public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|exists:banners,id',
                'order_level' => 'nullable|integer|min:0',
            ]);
            $banner = $this->repository->find($validated['id']);
            $banner->order_level = $validated['order_level'] ?? $banner->order_level;
            $banner->save();
            return response()->json([
                'status' => 200,
                'message' => __('Banner order level updated successfully'),
                'order_level' => $banner->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update banner order level', [
                'error' => $e->getMessage(),
                'banner_id' => $request->id
            ]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update banner order level'),
            ], 500);
        }
    }


}