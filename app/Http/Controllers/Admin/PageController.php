<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Repositories\PageRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PageController extends Controller
{
    protected $repository;

    public function __construct(PageRepository $repository){
        $this->repository = $repository;
        $this->middleware(['auth:admin', 'can:read-page'])->only('index');
        $this->middleware(['auth:admin', 'can:create-page'])->only(['create', 'store']);
        $this->middleware(['auth:admin', 'can:update-page'])->only(['edit', 'update', 'pageStatus', 'updateOrderLevel', 'updatePageType','updateSlugs']);
        $this->middleware(['auth:admin', 'can:delete-page'])->only('destroy');
    }

    public function index(): View
    {
        return view('admin.page.index', ['page' => $this->repository->all()]);
    }

    public function create(): View
    {
        return view('admin.page.form');
    }

    public function store(PageRequest $request): JsonResponse
    {
        try {
            $page = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Page created successfully'),
                'data' => $page,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create page', ['error' => $e->getMessage()]);
            return response()->json(['status' => 500, 'message' => __('Failed to create page')], 500);
        }
    }

    public function edit($id){
        $page = Page::findOrFail($id);

        if (is_string($page->feature_list)) {
            $page->feature_list = json_decode($page->feature_list, true) ?? [];
        }
        if (is_string($page->faqs)) {
            $page->faqs = json_decode($page->faqs, true) ?? [];
        }
        return view('admin.page.form', compact('page'));
    }


    public function update(PageRequest $request, int $id): JsonResponse
    {
        try {
            $page = $this->repository->update($this->repository->find($id), $request);
            return response()->json([
                'status' => 200,
                'message' => __('Page updated successfully'),
                'data' => $page,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update page', ['error' => $e->getMessage(), 'page_id' => $id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update page')], 500);
        }
    }
    

    public function destroy(int $id)
    {
        try {
            $this->repository->delete($this->repository->find($id));
            return redirect()->back()->with('success', 'Page deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete page', ['error' => $e->getMessage(), 'page_id' => $id]);
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }

    public function pageStatus(Request $request): JsonResponse
    {
        try {
            $page = $this->repository->find($request->validate(['status_id' => 'required|integer|exists:pages,id'])['status_id']);
            $newStatus = $page->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Page status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update page status', ['error' => $e->getMessage(), 'page_id' => $request->status_id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update page status')], 500);
        }
    }

    public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|integer|exists:pages,id', 'order_level' => 'nullable|integer|min:0']);
            $page = $this->repository->find($validated['id']);
            $page->order_level = $validated['order_level'] ?? $page->order_level;
            $page->save();
            return response()->json([
                'status' => 200,
                'message' => __('Page order level updated successfully'),
                'order_level' => $page->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update page order level', ['error' => $e->getMessage(), 'page_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update page order level')], 500);
        }
    }




 public function updateSlugs(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate(['id' => 'required|exists:pages,id', 'slug' => 'nullable']);
            $page = $this->repository->find($validated['id']);
            $page->slug = $validated['slug'] ?? $page->slug;
            $page->save();
            return response()->json([
                'status' => 200,
                'message' => __('Page slug updated successfully'),
                'slug' => $page->slug,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update page slug level', ['error' => $e->getMessage(), 'page_id' => $request->id]);
            return response()->json(['status' => 500, 'message' => __('Failed to update page slug level')], 500);
        }
    }









    public function updatePageType(Request $request){
        $validated = $request->validate([
            'id' => 'required|integer',
            'display_on' => 'nullable',
        ]);
        try {
            $page = Page::findOrFail($validated['id']);
            $oldDisplayOn = $page->display_on;
            $page->display_on = $validated['display_on'] ?? $page->display_on;
            $page->save();
            return response()->json([
                'status' => 200,
                'message' => __('Display On updated successfully'),
            ]);
        } catch (Exception $e) {
            Log::error("Failed to update FAQ type: " . $e->getMessage());
            return response()->json(['status' => 500, 'error' => 'Failed to update FAQ type: ' . $e->getMessage()]);
        }
    }



}