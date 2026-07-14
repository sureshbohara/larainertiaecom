<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use Carbon\Carbon;

class PermissionTableSeeder extends Seeder
{
    public function run()
    {
        $adminRole = Role::where('name', 'Admin')->firstOrFail();

        $permissions = [
            'user' => ['read' => '1', 'create' => '1', 'update' => '1', 'delete' => '1'],
            'role' => ['read' => '1', 'create' => '1', 'update' => '1', 'delete' => '1'],
            'permission' => ['read' => '1', 'create' => '1', 'update' => '1', 'delete' => '1'],
            'setting' => ['read' => '1', 'create' => '1', 'update' => '1', 'delete' => '1'],
        ];
        DB::table('permissions')->insert([
            'role_id' => $adminRole->id,
            'permission' => json_encode($permissions),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}