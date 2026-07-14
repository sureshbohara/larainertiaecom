<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'Admin', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Editor', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'User', 'status' => true, 'created_at' => now(), 'updated_at' => now()],
        ];

        DB::table('roles')->insert($roles);
    }
}