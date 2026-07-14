<?php

namespace Database\Seeders;

use App\Models\Shipping;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShippingTableSeeder extends Seeder
{
    public function run()
    {
        $shippings = [
            [
                'name' => 'US Standard Ground Shipping',
                'description' => 'Standard ground delivery within the contiguous United States. Please note: Due to safety regulations, perfume and cologne orders containing alcohol must be shipped via ground transportation. Delivery takes 5-7 business days.',
                'price' => 5.95,
                'region' => 'United States (Contiguous)',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'US Expedited Shipping',
                'description' => 'Faster delivery option for US customers. Orders are processed and shipped quickly via priority courier. Delivery takes 2-3 business days.',
                'price' => 14.95,
                'region' => 'United States',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'International Standard Shipping',
                'description' => 'Reliable international delivery to most countries worldwide. Delivery times vary by destination (typically 10-21 business days). Customers are responsible for any customs duties or import taxes.',
                'price' => 19.95,
                'region' => 'International',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'International Express Shipping',
                'description' => 'Priority international shipping via DHL or FedEx. Fastest delivery option for global customers (typically 3-7 business days). Customs duties and taxes may apply.',
                'price' => 39.95,
                'region' => 'International',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Free Standard Shipping',
                'description' => 'Complimentary standard ground shipping for all US orders over $50. Delivered within 5-7 business days.',
                'price' => 0.00,
                'region' => 'United States (Orders > $50)',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('shippings')->insert($shippings);
    }
}