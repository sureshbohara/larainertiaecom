<?php

namespace Database\Seeders;

use App\Models\Tax;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxTableSeeder extends Seeder
{
    public function run()
    {
        $taxes = [
            [
                'name' => 'Standard State Sales Tax',
                'description' => 'Standard sales tax applied to orders shipped to states where we have a legal tax nexus.',
                'rate' => 8.00,
                'region' => 'Select US States',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'New York State & Local Sales Tax',
                'description' => 'Combined state and local sales tax for orders shipped to addresses within New York (Fragrancex headquarters).',
                'rate' => 8.875,
                'region' => 'New York',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tax-Free State Shipping',
                'description' => 'No sales tax applied for orders shipped to states with no sales tax (e.g., Oregon, Delaware, Montana, New Hampshire, and Alaska).',
                'rate' => 0.00,
                'region' => 'Tax-Free US States',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Wholesale Tax Exempt',
                'description' => 'Zero tax rate for verified wholesale and B2B customers with a valid resale certificate on file.',
                'rate' => 0.00,
                'region' => 'Nationwide (B2B)',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'International Customs & Duties',
                'description' => 'International orders may be subject to customs duties, import taxes, and fees upon arrival. These are not collected at checkout and are the sole responsibility of the recipient.',
                'rate' => 0.00,
                'region' => 'International',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('taxes')->insert($taxes);
    }
}