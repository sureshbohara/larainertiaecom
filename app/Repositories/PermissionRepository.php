<?php
namespace App\Repositories;

use App\Http\Requests\PermissionRequest;
use App\Models\Permission;

class PermissionRepository
{
    public function all(){
        return Permission::with('role')->get();
    }

    public function store(PermissionRequest $request){
        $permissionData = $request->validated();
        return Permission::create($permissionData);
    }

    public function update(Permission $permission, PermissionRequest $request){
    $permissionData = $request->validated();
    $permission->update($permissionData);
    return $permission;
}

    public function delete(Permission $permission){
        return $permission->delete();
    }

    public function find(int $id){
        return Permission::findOrFail($id);
    }

}
