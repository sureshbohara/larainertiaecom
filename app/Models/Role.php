<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'status'];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function admins()
    {
        return $this->hasMany(Admin::class);
    }

    public function permission(): HasOne
    {
        return $this->hasOne(Permission::class);
    }

    /**
     * Check if the role has a specific permission.
     *
     * @param string $permission
     * @return bool
     */
    public function hasPermission(string $permission): bool
    {
        $permissionRecord = $this->permission;
        if (!$permissionRecord || !$permissionRecord->permission) {
            return false;
        }
        [$category, $action] = explode('.', $permission);
        return isset($permissionRecord->permission[$category][$action]) &&
               $permissionRecord->permission[$category][$action] == 1;
    }
    
}