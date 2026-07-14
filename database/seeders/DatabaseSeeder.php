<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            RolesTableSeeder::class,
            AdminsTableSeeder::class,
            PermissionTableSeeder::class,
            SettingTableSeeder::class,
            CategoryTableSeeder::class,
            BrandTableSeeder::class,
            ProductTableSeeder::class,
            CouponTableSeeder::class,
            ShippingTableSeeder::class,
            TaxTableSeeder::class,
            FaqsSeeder::class,
            PageSeeder::class,
            ReviewSeeder::class,
        ]);
    }
}