<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Permission;

class PermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; 
    }

    public function rules(): array
    {
        // Get the permission ID from the route (for updates)
        $permissionId = $this->route('permission') ? $this->route('permission')->id : null;

        return [
            'permission' => 'required|array',
            'role_id' => [
                'required',
                'exists:roles,id',
                function ($attribute, $value, $fail) use ($permissionId) {
                    $query = Permission::where('role_id', $value);
                    
                    // Exclude the current permission record during updates
                    if ($permissionId) {
                        $query->where('id', '!=', $permissionId);
                    }

                    if ($query->exists()) {
                        $fail('A permission record already exists for the selected role.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'permission.required' => 'The permission field is required.',
            'role_id.required' => 'The role field is required.',
            'role_id.exists' => 'The selected role is invalid.',
        ];
    }
}