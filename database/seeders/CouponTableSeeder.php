<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CouponTableSeeder extends Seeder
{
    public function run()
    {
        $coupons = [
            [
                'name' => 'New Scent Welcome',
                'coupon_code' => 'SCENTWELCOME',
                'usage_limit' => 500,
                'max_uses_per_user' => 1,
                'discount_type' => 'percentage',
                'discount_price' => 10.00,
                'min_order_amount' => 1000.00,
                'start_date' => '2026-01-01',
                'exp_date' => '2026-12-31',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Designer Brands Sale',
                'coupon_code' => 'DESIGNER20',
                'usage_limit' => 200,
                'max_uses_per_user' => 2,
                'discount_type' => 'percentage',
                'discount_price' => 20.00,
                'min_order_amount' => 5000.00,
                'start_date' => '2026-06-01',
                'exp_date' => '2026-08-31',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Summer Fragrance Fest',
                'coupon_code' => 'SUMMERSCENT',
                'usage_limit' => 300,
                'max_uses_per_user' => 1,
                'discount_type' => 'percentage',
                'discount_price' => 15.00,
                'min_order_amount' => 3000.00,
                'start_date' => '2026-06-15',
                'exp_date' => '2026-07-15',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Flat 500 Off',
                'coupon_code' => 'FLAT500',
                'usage_limit' => 1000,
                'max_uses_per_user' => 3,
                'discount_type' => 'fixed',
                'discount_price' => 500.00,
                'min_order_amount' => 2500.00,
                'start_date' => '2026-01-01',
                'exp_date' => '2026-12-31',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Holiday Gift Sets Special',
                'coupon_code' => 'GIFTSET25',
                'usage_limit' => 150,
                'max_uses_per_user' => 2,
                'discount_type' => 'percentage',
                'discount_price' => 25.00,
                'min_order_amount' => 4000.00,
                'start_date' => '2026-11-15',
                'exp_date' => '2026-12-31',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Fragrance Lover Reward',
                'coupon_code' => 'SCENTLOVER',
                'usage_limit' => 500,
                'max_uses_per_user' => 5,
                'discount_type' => 'fixed',
                'discount_price' => 300.00,
                'min_order_amount' => 1500.00,
                'start_date' => '2026-01-01',
                'exp_date' => '2026-12-31',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Weekend Flash Sale',
                'coupon_code' => 'FLASH30',
                'usage_limit' => 100,
                'max_uses_per_user' => 1,
                'discount_type' => 'percentage',
                'discount_price' => 30.00,
                'min_order_amount' => 2000.00,
                'start_date' => '2026-06-20',
                'exp_date' => '2026-06-22',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('coupons')->insert($coupons);
    }
}