<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use App\Repositories\GalleryRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\Request;
class GalleryController extends Controller
{
    protected $repository;

    public function __construct(GalleryRepository $repository)
    {
        $this->repository = $repository;
        $this->middleware(['auth:admin', 'can:read-gallery'])->only('index');
        $this->middleware(['auth:admin', 'can:create-gallery'])->only(['create', 'store']);
        $this->middleware(['auth:admin', 'can:update-gallery'])->only(['edit', 'update', 'galleryStatus', 'updateOrderLevel', 'updateGalleryType']);
        $this->middleware(['auth:admin', 'can:delete-gallery'])->only('destroy');
    }

    public function index(): View
    {
        return view('admin.gallery.index', ['gallery' => $this->repository->all()]);
    }

    public function create(): View
    {
        return view('admin.gallery.form');
    }

    public function store(GalleryRequest $request): JsonResponse
    {
        try {
            $gallery = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Data created successfully'),
                'data' => $gallery,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create gallery', ['error' => $e->getMessage()]);
            return response()->json(['status' => 500, 'message' => __('Failed to create gallery')], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            return view('admin.gallery.form', ['gallery' => $this->repository->find($id)]);
        } catch (\Exception $e) {
            return redirect()->route('admin.gallery.index')->with('error', __('Data not found'));
        }
    }

    public function update(GalleryRequest $request, int $id): JsonResponse
    {
        try {
            $gallery = $this->repository->update($this->repository->find($id), $request);
            return response()->json([
                'status' => 200,
                'message' => __('Data updated successfully'),
                'data' => $gallery,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update gallery', ['error' => $e->getMessage(), 'gallery_id' => $id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update gallery')], 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->repository->delete($this->repository->find($id));
            return redirect()->back()->with('success', __('Data deleted successfully'));
        } catch (\Exception $e) {
            Log::error('Failed to delete gallery', ['error' => $e->getMessage(), 'gallery_id' => $id]);
            return redirect()->back()->with('error', __('Failed to delete gallery'));
        }
    }

    public function galleryStatus(Request $request): JsonResponse
    {
        try {
            $gallery = $this->repository->find($request->validate(['status_id' => 'required|integer|exists:galleries,id'])['status_id']);
            $newStatus = $gallery->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Data status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update gallery status', ['error' => $e->getMessage(), 'gallery_id' => $request->status_id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update gallery status')], 500);
        }
    }

    public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|integer|exists:galleries,id', 'order_level' => 'nullable|integer|min:0']);
            $gallery = $this->repository->find($validated['id']);
            $gallery->order_level = $validated['order_level'] ?? $gallery->order_level;
            $gallery->save();
            return response()->json([
                'status' => 200,
                'message' => __('Data order level updated successfully'),
                'order_level' => $gallery->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update gallery order level', ['error' => $e->getMessage(), 'gallery_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update gallery order level')], 500);
        }
    }

    public function updateGalleryType(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|integer|exists:galleries,id', 'display_on' => 'nullable']);
            $gallery = $this->repository->find($validated['id']);
            $gallery->display_on = $validated['display_on'] ?? $gallery->display_on;
            $gallery->save();
            return response()->json(['success' => true, 'message' => __('Display updated successfully')]);
        } catch (\Exception $e) {
            Log::error('Failed to update gallery display', ['error' => $e->getMessage(), 'gallery_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update gallery display')], 500);
        }
    }
}