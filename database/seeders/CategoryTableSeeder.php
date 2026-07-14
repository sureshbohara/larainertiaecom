<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoryTableSeeder extends Seeder
{
    public function run()
    {
        /*
        |--------------------------------------------------------------------------
        | 1. PERFUMES & FRAGRANCES (Main)
        |--------------------------------------------------------------------------
        */
        $perfumes = Category::create([
            'name' => 'Perfumes & Fragrances',
            'excerpt' => 'Discover a wide range of designer and niche fragrances.',
            'order_level' => 1,
            'font_icon' => 'bi bi-spray-can',
            'display_on' => 'homepage',
            'meta_keywords' => 'perfumes, fragrances, cologne, eau de parfum, eau de toilette',
            'meta_description' => 'Shop the best perfumes and fragrances at Caroline’s House of Fragrances.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Unisex Perfumes', 'parent_id' => $perfumes->id, 'excerpt' => 'Fragrances suitable for both men and women.', 'order_level' => 1, 'font_icon' => 'bi bi-people', 'display_on' => 'sidebar', 'meta_keywords' => 'unisex perfume', 'meta_description' => 'Shop unisex perfumes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Arabic Perfumes', 'parent_id' => $perfumes->id, 'excerpt' => 'Rich, luxurious Middle Eastern scents.', 'order_level' => 2, 'font_icon' => 'bi bi-moon-stars', 'display_on' => 'sidebar', 'meta_keywords' => 'arabic perfume', 'meta_description' => 'Shop Arabic perfumes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Oud & Bakhoor', 'parent_id' => $perfumes->id, 'excerpt' => 'Authentic oud wood and traditional bakhoor.', 'order_level' => 3, 'font_icon' => 'bi bi-fire', 'display_on' => 'sidebar', 'meta_keywords' => 'oud, bakhoor', 'meta_description' => 'Shop oud and bakhoor.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Perfume Oils (Attar)', 'parent_id' => $perfumes->id, 'excerpt' => 'Concentrated and long-lasting perfume oils.', 'order_level' => 4, 'font_icon' => 'bi bi-droplet-fill', 'display_on' => 'sidebar', 'meta_keywords' => 'perfume oil, attar', 'meta_description' => 'Shop perfume oils.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Body & Hair Mists', 'parent_id' => $perfumes->id, 'excerpt' => 'Light and refreshing mists for body and hair.', 'order_level' => 5, 'font_icon' => 'bi bi-cloud-drizzle', 'display_on' => 'sidebar', 'meta_keywords' => 'body mist, hair mist', 'meta_description' => 'Shop body and hair mists.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 2. FOR MEN (Main)
        |--------------------------------------------------------------------------
        */
        $forMen = Category::create([
            'name' => 'For Men',
            'excerpt' => 'Premium colognes and fragrances tailored for men.',
            'order_level' => 2,
            'font_icon' => 'bi bi-person-badge',
            'display_on' => 'homepage',
            'meta_keywords' => 'men cologne, men fragrance',
            'meta_description' => 'Shop colognes for men.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Fresh & Aquatic', 'parent_id' => $forMen->id, 'excerpt' => 'Light, oceanic, and citrusy scents.', 'order_level' => 1, 'font_icon' => 'bi bi-water', 'display_on' => 'sidebar', 'meta_keywords' => 'aquatic cologne', 'meta_description' => 'Shop fresh colognes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Woody & Earthy', 'parent_id' => $forMen->id, 'excerpt' => 'Deep, warm, and masculine woody fragrances.', 'order_level' => 2, 'font_icon' => 'bi bi-tree', 'display_on' => 'sidebar', 'meta_keywords' => 'woody cologne', 'meta_description' => 'Shop woody colognes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Spicy & Oriental', 'parent_id' => $forMen->id, 'excerpt' => 'Bold, warm, and spicy evening fragrances.', 'order_level' => 3, 'font_icon' => 'bi bi-fire', 'display_on' => 'sidebar', 'meta_keywords' => 'spicy cologne', 'meta_description' => 'Shop spicy colognes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Gift Sets for Him', 'parent_id' => $forMen->id, 'excerpt' => 'Curated fragrance gift boxes for men.', 'order_level' => 4, 'font_icon' => 'bi bi-gift', 'display_on' => 'sidebar', 'meta_keywords' => 'gift sets for him', 'meta_description' => 'Shop gift sets for him.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 3. FOR WOMEN (Main)
        |--------------------------------------------------------------------------
        */
        $forWomen = Category::create([
            'name' => 'For Women',
            'excerpt' => 'Elegant perfumes and beauty fragrances for women.',
            'order_level' => 3,
            'font_icon' => 'bi bi-person-hearts',
            'display_on' => 'homepage',
            'meta_keywords' => 'women perfume, floral fragrance',
            'meta_description' => 'Shop perfumes for women.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Floral & Romantic', 'parent_id' => $forWomen->id, 'excerpt' => 'Classic and elegant floral bouquets.', 'order_level' => 1, 'font_icon' => 'bi bi-flower1', 'display_on' => 'sidebar', 'meta_keywords' => 'floral perfume', 'meta_description' => 'Shop floral perfumes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Fruity & Sweet', 'parent_id' => $forWomen->id, 'excerpt' => 'Playful, vibrant, and sweet fruity scents.', 'order_level' => 2, 'font_icon' => 'bi bi-basket', 'display_on' => 'sidebar', 'meta_keywords' => 'fruity perfume', 'meta_description' => 'Shop fruity perfumes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Gourmand & Vanilla', 'parent_id' => $forWomen->id, 'excerpt' => 'Warm, edible notes like vanilla and caramel.', 'order_level' => 3, 'font_icon' => 'bi bi-cup-hot', 'display_on' => 'sidebar', 'meta_keywords' => 'gourmand perfume', 'meta_description' => 'Shop gourmand perfumes.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Gift Sets for Her', 'parent_id' => $forWomen->id, 'excerpt' => 'Beautifully packaged fragrance gift boxes.', 'order_level' => 4, 'font_icon' => 'bi bi-gift-fill', 'display_on' => 'sidebar', 'meta_keywords' => 'gift sets for her', 'meta_description' => 'Shop gift sets for her.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 4. HOME FRAGRANCE (Replaces generic Spa/Wellness)
        |--------------------------------------------------------------------------
        */
        $homeFragrance = Category::create([
            'name' => 'Home Fragrance',
            'excerpt' => 'Fill your home with luxurious and captivating scents.',
            'order_level' => 4,
            'font_icon' => 'bi bi-house-heart',
            'display_on' => 'homepage',
            'meta_keywords' => 'home fragrance, scented candles, diffusers',
            'meta_description' => 'Shop home fragrances, candles, and diffusers.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Scented Candles', 'parent_id' => $homeFragrance->id, 'excerpt' => 'Luxury candles to set the mood.', 'order_level' => 1, 'font_icon' => 'bi bi-fire', 'display_on' => 'sidebar', 'meta_keywords' => 'scented candles', 'meta_description' => 'Shop scented candles.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Reed Diffusers', 'parent_id' => $homeFragrance->id, 'excerpt' => 'Continuous fragrance for any room.', 'order_level' => 2, 'font_icon' => 'bi bi-flower2', 'display_on' => 'sidebar', 'meta_keywords' => 'reed diffusers', 'meta_description' => 'Shop reed diffusers.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Room & Linen Sprays', 'parent_id' => $homeFragrance->id, 'excerpt' => 'Instant room fresheners and linen sprays.', 'order_level' => 3, 'font_icon' => 'bi bi-spray-can', 'display_on' => 'sidebar', 'meta_keywords' => 'room sprays, linen spray', 'meta_description' => 'Shop room sprays.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 5. SCENTED BODY CARE (Replaces generic Skincare/Bath & Body)
        |--------------------------------------------------------------------------
        */
        $scentedBody = Category::create([
            'name' => 'Scented Body Care',
            'excerpt' => 'Fragranced lotions and washes to layer your signature scent.',
            'order_level' => 5,
            'font_icon' => 'bi bi-droplet-half',
            'display_on' => 'homepage',
            'meta_keywords' => 'scented body lotion, fragranced body wash',
            'meta_description' => 'Shop scented body care to layer your perfume.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Fragranced Body Lotions', 'parent_id' => $scentedBody->id, 'excerpt' => 'Moisturizers infused with your favorite scents.', 'order_level' => 1, 'font_icon' => 'bi bi-droplet', 'display_on' => 'sidebar', 'meta_keywords' => 'scented lotion', 'meta_description' => 'Shop fragranced body lotions.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Shower Gels & Wash', 'parent_id' => $scentedBody->id, 'excerpt' => 'Scented cleansers for a fragrant shower.', 'order_level' => 2, 'font_icon' => 'bi bi-water', 'display_on' => 'sidebar', 'meta_keywords' => 'scented shower gel', 'meta_description' => 'Shop shower gels.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 6. FRAGRANCE ACCESSORIES (Replaces generic Beauty Tools)
        |--------------------------------------------------------------------------
        */
        $accessories = Category::create([
            'name' => 'Fragrance Accessories',
            'excerpt' => 'Essential tools for storing and applying your perfumes.',
            'order_level' => 6,
            'font_icon' => 'bi bi-bag',
            'display_on' => 'homepage',
            'meta_keywords' => 'perfume atomizer, decants, fragrance accessories',
            'meta_description' => 'Shop perfume atomizers and accessories.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Travel Atomizers', 'parent_id' => $accessories->id, 'excerpt' => 'Portable refillable perfume sprayers.', 'order_level' => 1, 'font_icon' => 'bi bi-airplane', 'display_on' => 'sidebar', 'meta_keywords' => 'travel atomizer', 'meta_description' => 'Shop travel atomizers.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Empty Decant Bottles', 'parent_id' => $accessories->id, 'excerpt' => 'Glass bottles for decanting your favorite scents.', 'order_level' => 2, 'font_icon' => 'bi bi-flask', 'display_on' => 'sidebar', 'meta_keywords' => 'decant bottles', 'meta_description' => 'Shop decant bottles.', 'status' => true, 'category_type' => 'product']);

        /*
        |--------------------------------------------------------------------------
        | 7. GIFT SETS & DISCOVERY
        |--------------------------------------------------------------------------
        */
        $giftSets = Category::create([
            'name' => 'Gift Sets & Discovery',
            'excerpt' => 'Perfectly curated fragrance sets for gifting or exploring.',
            'order_level' => 7,
            'font_icon' => 'bi bi-gift',
            'display_on' => 'homepage',
            'meta_keywords' => 'perfume gift sets, discovery sets',
            'meta_description' => 'Shop fragrance gift and discovery sets.',
            'status' => true,
            'category_type' => 'product',
        ]);

        Category::create(['name' => 'Discovery Sets', 'parent_id' => $giftSets->id, 'excerpt' => 'Sample kits to find your new signature scent.', 'order_level' => 1, 'font_icon' => 'bi bi-box-seam', 'display_on' => 'sidebar', 'meta_keywords' => 'discovery set, perfume samples', 'meta_description' => 'Shop discovery sets.', 'status' => true, 'category_type' => 'product']);
        Category::create(['name' => 'Luxury Gift Boxes', 'parent_id' => $giftSets->id, 'excerpt' => 'Premium fragrance sets in elegant packaging.', 'order_level' => 2, 'font_icon' => 'bi bi-gift-fill', 'display_on' => 'sidebar', 'meta_keywords' => 'luxury gift box', 'meta_description' => 'Shop luxury gift boxes.', 'status' => true, 'category_type' => 'product']);
    }
}