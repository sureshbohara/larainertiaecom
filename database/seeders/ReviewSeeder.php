<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReviewSeeder extends Seeder
{
  
    public function run(): void
    {
        $reviews = [
            [
                'name'       => 'Eleanor V.',
                'address'    => 'New York, NY',
                'rating'     => 5,
                'review'     => "I purchased the 'Midnight Rose' eau de parfum from Caroline’s House of Fragrances, and I am blown away. The longevity is incredible—it lasts all day without being overpowering. Caroline herself helped me pick the perfect scent for my skin chemistry. Will definitely be back!",
                'content'    => "Absolutely divine scents and amazing customer service.",
                'display_on' => 'home',
                'status'     => 1, // 1 = Active
                'created_at' => Carbon::now()->subDays(12),
                'updated_at' => Carbon::now()->subDays(12),
            ],
            [
                'name'       => 'Marcus T.',
                'address'    => 'Austin, TX',
                'rating'     => 5,
                'review'     => "I bought a bottle of their signature Oud & Vanilla blend as a gift for my wife. The packaging was luxurious, and the scent is absolutely captivating. It smells like a $300 designer niche perfume but at a fraction of the cost. Highly recommend Caroline's!",
                'content'    => "Best niche fragrances in town. Luxurious packaging.",
                'display_on' => 'home',
                'status'     => 1,
                'created_at' => Carbon::now()->subDays(25),
                'updated_at' => Carbon::now()->subDays(25),
            ],
            [
                'name'       => 'Sophia L.',
                'address'    => 'Miami, FL',
                'rating'     => 5,
                'review'     => "Caroline’s House of Fragrances has completely changed my perfume collection. The 'Citrus & Sea Salt' fragrance is perfect for the summer. Fresh, clean, and gets me so many compliments. Shipping was also super fast and arrived beautifully wrapped.",
                'content'    => "My new go-to for perfumes. Fresh and clean scents!",
                'display_on' => 'home',
                'status'     => 1,
                'created_at' => Carbon::now()->subDays(40),
                'updated_at' => Carbon::now()->subDays(40),
            ],
            [
                'name'       => 'James H.',
                'address'    => 'Chicago, IL',
                'rating'     => 4,
                'review'     => "Really impressed with the quality of the fragrances. The 'Sandalwood & Leather' is very masculine and sophisticated. Took off one star only because I wish they offered sample sizes before buying a full bottle, but the full bottle is definitely worth the investment.",
                'content'    => "Great quality, unique and sophisticated scents.",
                'display_on' => 'home',
                'status'     => 1,
                'created_at' => Carbon::now()->subDays(55),
                'updated_at' => Carbon::now()->subDays(55),
            ],
            [
                'name'       => 'Olivia M.',
                'address'    => 'Seattle, WA',
                'rating'     => 5,
                'review'     => "The name says it all! The variety of scents available at Caroline’s is astounding. I found a custom floral blend that no one else has. The customer service is top-notch, and the scents are beautifully crafted. A true hidden gem in the fragrance world!",
                'content'    => "A true 'House of Fragrances'! Beautifully crafted scents.",
                'display_on' => 'home',
                'status'     => 1,
                'created_at' => Carbon::now()->subDays(70),
                'updated_at' => Carbon::now()->subDays(70),
            ],
        ];

        // Insert the reviews into the database
        DB::table('reviews')->insert($reviews);
    }
}