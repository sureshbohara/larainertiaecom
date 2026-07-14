<?php
namespace App\Policies;
use App\Models\Admin;
class PermissionPolicy
{
    public function view(Admin $admin)
    {
        $entities = ['user', 'role', 'permission', 'setting', 'banner','faqs','gallery','review','page','category','brand','product','customer','coupon','shipping','tax'];
        foreach ($entities as $entity) {
            if ($this->canViewEntity($admin, $entity)) {
                return true;
            }
        }
        return false;
    }

    private function canViewEntity(Admin $admin, $entity)
    {
        return $admin->can("read-{$entity}");
    }
}