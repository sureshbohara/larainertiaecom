<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FaqsRequest;
use App\Models\Faqs;
use App\Repositories\FaqsRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FaqsController extends Controller
{
    protected $repository;

    public function __construct(FaqsRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-faqs')->only('index');
        $this->middleware('can:create-faqs')->only(['create', 'store']);
        $this->middleware('can:update-faqs')->only(['edit', 'update', 'faqsStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-faqs')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['faqs'] = $this->repository->all();
        return view('admin.faqs.index', $data);
    }

    public function create(): View
    {
        return view('admin.faqs.form');
    }

    public function store(FaqsRequest $request): JsonResponse
    {
        try {
            $faqs = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('FAQs created successfully'),
                'data' => $faqs,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create faqs', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to create faqs'),
            ], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            $faqs = $this->repository->find($id);
            return view('admin.faqs.form', compact('faqs'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.faqs.index')->with('error', __('FAQs not found'));
        }
    }




     public function update(FaqsRequest $request, $id): JsonResponse
     {
        try {
            $faqs = $this->repository->find($id);
            $faqs = $this->repository->update($faqs, $request);
            return response()->json([
                'status' => 201,
                'message' => __('FAQs updated successfully'),
                'data' => $faqs,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update faqs', ['error' => $e->getMessage(), 'faqs_id' => $faqs->id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update faqs'),
            ], 500);
        }
    }

    


    public function destroy(int $id){
        try {
            $faqs = $this->repository->find($id);
            $this->repository->delete($faqs);
            return redirect()->back()->with('success', 'Banner deleted successfully.');
        } catch (\Exception $e) {
             Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }


    public function faqsStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:faqs,id',
            ]);
            $faqs = $this->repository->find($validated['status_id']);
            $newStatus = $faqs->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('FAQs status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update faqs status', ['error' => $e->getMessage(), 'faqs_id' => $request->status_id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update faqs status'),
            ], 500);
        }
    }

    public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|exists:faqs,id',
                'order_level' => 'nullable|integer|min:0',
            ]);
            $faqs = $this->repository->find($validated['id']);
            $faqs->order_level = $validated['order_level'] ?? $faqs->order_level;
            $faqs->save();
            return response()->json([
                'status' => 200,
                'message' => __('FAQs order level updated successfully'),
                'order_level' => $faqs->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update faqs order level', [
                'error' => $e->getMessage(),
                'faqs_id' => $request->id
            ]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update faqs order level'),
            ], 500);
        }
    }


    public function updateFaqsType(Request $request){
        $validated = $request->validate([
            'id' => 'required|integer',
            'display_on' => 'nullable',
        ]);
        try {
            $faq = Faqs::findOrFail($validated['id']);
            $oldDisplayOn = $faq->display_on;
            $faq->display_on = $validated['display_on'] ?? $faq->display_on;
            $faq->save();
            return response()->json(['success' => true]);
        } catch (Exception $e) {
            Log::error("Failed to update FAQ type: " . $e->getMessage());
            return response()->json(['status' => 500, 'error' => 'Failed to update FAQ type: ' . $e->getMessage()]);
        }
    }

    
}