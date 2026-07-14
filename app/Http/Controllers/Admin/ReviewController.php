<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\Review;
use App\Repositories\ReviewRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\Request;
class ReviewController extends Controller
{
    protected $repository;

    public function __construct(ReviewRepository $repository)
    {
        $this->repository = $repository;
        $this->middleware(['auth:admin', 'can:read-review'])->only('index');
        $this->middleware(['auth:admin', 'can:create-review'])->only(['create', 'store']);
        $this->middleware(['auth:admin', 'can:update-review'])->only(['edit', 'update', 'reviewStatus', 'updateOrderLevel', 'updateReviewType']);
        $this->middleware(['auth:admin', 'can:delete-review'])->only('destroy');
    }

    public function index(): View
    {
        return view('admin.review.index', ['review' => $this->repository->all()]);
    }

    public function create(): View
    {
        return view('admin.review.form');
    }

    public function store(ReviewRequest $request): JsonResponse
    {
        try {
            $review = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Data created successfully'),
                'data' => $review,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create data', ['error' => $e->getMessage()]);
            return response()->json(['status' => 500, 'message' => __('Failed to create data')], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            return view('admin.review.form', ['review' => $this->repository->find($id)]);
        } catch (\Exception $e) {
            return redirect()->route('admin.review.index')->with('error', __('Data not found'));
        }
    }

    public function update(ReviewRequest $request, int $id): JsonResponse
    {
        try {
            $review = $this->repository->update($this->repository->find($id), $request);
            return response()->json([
                'status' => 200,
                'message' => __('Data updated successfully'),
                'data' => $review,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data', ['error' => $e->getMessage(), 'review_id' => $id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update data')], 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->repository->delete($this->repository->find($id));
            return redirect()->back()->with('success', __('Data deleted successfully'));
        } catch (\Exception $e) {
            Log::error('Failed to delete data', ['error' => $e->getMessage(), 'review_id' => $id]);
            return redirect()->back()->with('error', __('Failed to delete data'));
        }
    }

    public function reviewStatus(Request $request): JsonResponse
    {
        try {
            $review = $this->repository->find($request->validate(['status_id' => 'required|integer|exists:reviews,id'])['status_id']);
            $newStatus = $review->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Data status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data status', ['error' => $e->getMessage(), 'review_id' => $request->status_id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update data status')], 500);
        }
    }

    public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|integer|exists:reviews,id', 'order_level' => 'nullable|integer|min:0']);
            $review = $this->repository->find($validated['id']);
            $review->order_level = $validated['order_level'] ?? $review->order_level;
            $review->save();
            return response()->json([
                'status' => 200,
                'message' => __('Data order level updated successfully'),
                'order_level' => $review->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data order level', ['error' => $e->getMessage(), 'review_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update data order level')], 500);
        }
    }

    public function updateReviewType(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|integer|exists:reviews,id', 'display_on' => 'nullable']);
            $review = $this->repository->find($validated['id']);
            $review->display_on = $validated['display_on'] ?? $review->display_on;
            $review->save();
            return response()->json(['success' => true, 'message' => __('Display updated successfully')]);
        } catch (\Exception $e) {
            Log::error('Failed to update data display', ['error' => $e->getMessage(), 'review_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update data display')], 500);
        }
    }
}