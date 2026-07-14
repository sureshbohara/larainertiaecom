<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\Admin;
use App\Repositories\AdminRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AdminController extends Controller
{
    protected $repository;

     public function __construct(AdminRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-user')->only('index');
        $this->middleware('can:create-user')->only(['create', 'store']);
        $this->middleware('can:update-user')->only(['edit', 'update', 'adminStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-user')->only('destroy');
    }



    public function index(Request $request): View
    {
        $data['datas'] = $this->repository->all();
        return view('admin.users.index', $data);
    }

    public function create(): View
    {
        return view('admin.users.form');
    }

    public function store(AdminRequest $request){
        try {
            $admin = $this->repository->store($request);
            return response()->json(['message' => __('Admin created successfully'), 'data' => $admin], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create admin', ['error' => $e->getMessage()]);
            return response()->json(['message' => __('Failed to create admin')], 500);
        }
    }

    public function edit($id): View
    {
        try {
            $admin = $this->repository->find($id);
            return view('admin.users.form', compact('admin'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.users.index')->with('error', 'User not found.');
        }
    }

    public function update(AdminRequest $request, Admin $admin){
        try {
            $admin = $this->repository->update($admin, $request);
            return response()->json([
                'status' => 200,
                'message' => __('Admin updated successfully'),
                'data' => $admin,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update admin', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update admin'),
            ], 500);
        }
    }



     public function destroy(Request $request, $id){
        try {
            $admin = $this->repository->find($id);
            $this->repository->delete($admin);
            return redirect()->back()->with('success', 'User deleted successfully.');
        } catch (Exception $e) {
            Log::error("Failed to delete daat: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }


  


     public function adminStatus(Request $request){
        try {
            $user = $this->repository->find($request->status_id);
            $newStatus = $user->toggleStatus();
            return response()->json(['status' => 200, 'message' => 'Status updated successfully.']);
        } catch (Exception $e) {
            Log::error("Failed to update user status: " . $e->getMessage());
            return response()->json(['status' => 500, 'error' => 'Failed to update status.'], 500);
        }
    }

    public function updateOrderLevel(Request $request){
        $validated = $request->validate([
            'id' => 'required|integer|exists:admins,id',
            'order_level' => 'nullable|integer|min:0',
        ]);

        try {
            $admin = $this->repository->find($validated['id']);
            $admin->order_level = $validated['order_level'] ?? $admin->order_level;
            $admin->save();
            return response()->json([
                'status' => 200,
                'message' => __('Order level updated successfully'),
                'order_level' => $admin->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update order level', ['error' => $e->getMessage(), 'admin_id' => $validated['id']]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update order level'),
            ], 500);
        }
    }
}