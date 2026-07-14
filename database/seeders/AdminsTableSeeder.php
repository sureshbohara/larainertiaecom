<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;

class AdminsTableSeeder extends Seeder
{
    public function run(){
        $adminRole = Role::where('name', 'Admin')->firstOrFail();
        $editorRole = Role::where('name', 'Editor')->firstOrFail();
        $userRole = Role::where('name', 'User')->firstOrFail();
        $admins = [
            [
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'address' => '350 Community Drive, Plainview, NY 11803',
                'mobile' => '+1-800-372-4726',
                'details' => 'Founder and System Administrator',
                'image' => null,
                'gender' => 'male',
                'status' => true,
                'order_level' => 1,
                'last_login_at' => now(),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Editor User',
                'email' => 'editor@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role_id' => $editorRole->id,
                'address' => '350 Community Drive, Plainview, NY 11803',
                'mobile' => '+1-555-019-2837',
                'details' => 'Lead Content Editor & Fragrance Specialist',
                'image' => null,
                'gender' => 'female',
                'status' => true,
                'order_level' => 2,
                'last_login_at' => now(),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Regular User',
                'email' => 'user@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'role_id' => $userRole->id,
                'address' => '123 Customer Lane, New York, NY 10001',
                'mobile' => '+1-516-365-3000',
                'details' => 'Loyal Customer',
                'image' => null,
                'gender' => 'male',
                'status' => true,
                'order_level' => 3,
                'last_login_at' => now(),
                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        DB::table('admins')->insert($admins);
    }
    
}