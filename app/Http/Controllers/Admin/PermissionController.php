<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\Permission;
use App\Repositories\PermissionRepository;
use Illuminate\Http\Request;
use App\Models\Role;
class PermissionController extends Controller
{
    protected $repository;

     public function __construct(PermissionRepository $repository){
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-permission')->only('index');
        $this->middleware('can:create-permission')->only(['create', 'store']);
        $this->middleware('can:update-permission')->only(['edit', 'update']);
        $this->middleware('can:delete-permission')->only('destroy');
    }

    public function index(){
        return view('admin.permissions.index', [
            'datas' => $this->repository->all()
        ]);
    }

    public function create(){
        return view('admin.permissions.create', [
            'roles' => \App\Models\Role::all()
        ]);
    }

    public function store(PermissionRequest $request){
        return $this->respondWith(
            $this->repository->store($request),
            'Permission created successfully',
            'Failed to create permission',
            201,
            $request
        );
    }



   public function edit($id){
        try {
            $permission = $this->repository->find($id);
            return view('admin.permissions.create', [
                'permission' => $permission,
                'roles' => \App\Models\Role::all()
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.permission.index')
                ->with('error', 'Permission not found.');
        }
    }


     public function update(PermissionRequest $request, Permission $permission){
        return $this->respondWith(
            $this->repository->update($permission, $request),
            'Permission updated successfully',
            'Failed to update permission',
            200,
            $request
        );
    }


     public function destroy(Permission $permission, Request $request){
        return $this->respondWith(
            $this->repository->delete($permission),
            'Permission deleted successfully',
            'Failed to delete permission',
            200,
            $request
        );
    }

     protected function respondWith($data, string $successMessage, string $errorMessage, int $successStatus, Request $request){
        try {
            if ($request->expectsJson()) {
                return response()->json([
                    'data' => $data,
                    'message' => $successMessage
                ], $successStatus);
            }

            return redirect()->route('permission.index')->with('success', $successMessage);
        } catch (\Exception $e) {
            \Log::error("{$errorMessage}: {$e->getMessage()}");

            if ($request->expectsJson()) {
                return response()->json(['message' => $errorMessage], 500);
            }

            return redirect()->back()->with('error', $errorMessage)->withInput();
        }
    }

}