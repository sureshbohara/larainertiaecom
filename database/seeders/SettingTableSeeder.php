<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

      $processItems = [
        [
            'icon' => 'bi bi-lock-fill',
            'title' => '1 Year Warranty',
            'content' => 'Brand Warranty'
        ],
        [
            'icon' => 'bi bi-patch-check-fill',
            'title' => '30 Day Return',
            'content' => 'Easy Returns'
        ],
        [
            'icon' => 'bi bi-truck',
            'title' => 'Cash on Delivery',
            'content' => 'Pay when you receive'
        ],
        [
            'icon' => 'bi bi-book',
            'title' => 'Free Shipping',
            'content' => 'On orders over $50'
        ],
    ];

    DB::table('settings')->insert([
        'system_name' => 'Caroline’s House of Fragrances',
        'email' => 'customerservice@carolineshouseoffragrances.com',
        'extra_email' => 'wholesale@carolineshouseoffragrances.com',
        'phone' => '+1-800-372-4726',
        'extra_phone' => '+1-516-365-3000',
        'address' => '350 Community Drive, Plainview, NY 11803, USA',
        'opening_hr' => 'Mon-Fri 9:00 AM - 5:00 PM EST',
        'work_hours' => '8 hours/day',
        'footer_copyright' => '© 2026 Caroline’s House of Fragrances. All rights reserved.',

        
        'facebook' => 'https://facebook.com/carolineshouseoffragrances',
        'twitter' => 'https://twitter.com/carolinesfragrance',
        'linkedin' => 'https://linkedin.com/company/carolineshouseoffragrances',
        'instagram' => 'https://instagram.com/carolineshouseoffragrances',
        'youtube' => 'https://youtube.com/carolineshouseoffragrances',
        'tiktok' => 'https://tiktok.com/@carolineshouseoffragrances',
        'yelp' => 'https://yelp.com/biz/carolines-house-of-fragrances',

        'favicon' => '',
        'logo' => '',
        'loader' => '',
        'footer_gateway_img' => '',
        'bg_image' => '',
        'breadcrumb' => '',
        'image1' => '',
        'image2' => '',
        'image3' => '',

            // Updated SEO Meta Tags
        'meta_author' => 'Caroline’s House of Fragrances Team',
        'meta_title' => 'Caroline’s House of Fragrances - Discount Perfumes, Cologne, and Fragrances',
        'meta_keywords' => 'discount perfume, designer fragrance, cologne, cheap perfume, authentic fragrance, Caroline’s House of Fragrances, niche perfumery, eau de parfum',
        'meta_description' => 'Shop thousands of authentic designer perfumes, colognes, and fragrances at discount prices at Caroline’s House of Fragrances. 100% genuine, fast shipping, and 30-day returns.',

         'info1' => '<p>Caroline\'s House of Fragrances is a modern artisanal perfumery that remains committed to producing high-quality products using ethically sourced, all-natural ingredients and sustainable packaging.</p>',
        'info2' => '<h1 class="title" id="about-heading">Where Elegance Meets Essence</h1>
                <p>At Caroline’s House of Fragrances, we believe that the right scent can transform your day and elevate your confidence. We specialize in offering a vast selection of authentic designer perfumes, colognes, eau de parfums, and body mists at unbeatable prices. From timeless classic fragrances to the latest niche releases, our curated collection brings the luxury of fine perfumery to everyone.
                </p>
                <p>Whether you are looking for your everyday signature scent, searching for the perfect aromatic gift, or exploring the world of exclusive designer fragrances, we provide a seamless and secure shopping experience. With a passion for fine scents and an unwavering commitment to authenticity, Caroline’s House of Fragrances is your trusted destination for all your perfume and cologne needs.</p>',
                
        'info3' => 'Get 100% authentic tester fragrances in plain boxes at a fraction of the retail cost.',
        'info4' => 'Find the perfect gift for any occasion with our curated fragrance and beauty sets.',

        'title1' => 'Announcement Bar',
        'title2' => 'Banner Section',
        'title3' => 'Meet Caroline’s House of Fragrances',
        'title4' => 'Best Selling Beauty Products',
        'title5' => 'Top Fragrance Brands',
        'title6' => 'Adv Section',
        'title7' => 'New Arrivals Products',
        'title8' => 'How To Work',

        'sub_title1' => 'Enjoy up to 80% off on all designer perfumes! Free shipping on US orders over $50.',
        'sub_title2' => 'Discover exclusive deals on authentic designer fragrances, skincare, and cosmetics.',
        'sub_title3' => 'Each of Caroline’s signature scents starts with a color and a feeling.',
        'sub_title4' => 'Top rated fragrances and beauty essentials loved by thousands of customers.',
        'sub_title5' => 'Shop from our curated collection of premium designer and niche fragrance houses.',
        'sub_title6' => 'Don\'t miss out on our seasonal sales, clearance events, and exclusive coupon codes.',
        'sub_title7' => 'Be the first to experience the latest designer releases and seasonal scent collections.',
        'sub_title8' => 'Browse our vast catalog, add to cart, and enjoy fast, secure delivery to your doorstep.',

        'is_section1' => 1,
        'is_section2' => 1,
        'is_section3' => 1,
        'is_section4' => 1,
        'is_section5' => 1,
        'is_section6' => 1,
        'is_section7' => 1,
        'is_section8' => 1,


        'mail_transport' => 'smtp',
        'mail_host' => 'smtp.gmail.com',
        'mail_port' => '587',
        'mail_username' => 'ezbooking42@gmail.com',
        'mail_password' => 'uqxr fnvu uznf zisi',
        'mail_encryption' => 'tls',
        'mail_from' => 'info@whitetransportllc.com',
        'mail_from_name' => 'Caroline’s House of Fragrances',
        'smtp_check' => true,

        'recaptcha_site_key' => 'your-recaptcha-site-key',
        'recaptcha_secret_key' => 'your-recaptcha-secret-key',
        'is_recaptcha' => 1,
        'google_analytic_id' => 'G-XXXXXXX',
        'facebook_analytic_id' => 'FB-XXXXX-Y',

        'facebook_client_id' => 'facebook-client-id',
        'facebook_client_secret' => 'facebook-client-secret',
        'facebook_redirect' => 'https://carolineshouseoffragrances.com/auth/facebook/callback',
        'is_facebook' => 1,

        'google_client_id' => 'google-client-id',
        'google_client_secret' => 'google-client-secret',
        'google_redirect' => 'https://carolineshouseoffragrances.com/auth/google/callback',
        'is_google' => 1,

        'custom_css' => 'body { background-color: #ffffff; } .btn-primary { background-color: #d32f2f; border-color: #d32f2f; }',
        'custom_js_header' => '',
        'custom_js_body' => '',
        'custom_js_footer' => '',
        'custom_html_header' => '',
        'custom_html_body' => '',
        'custom_html_footer' => '',

        'process_title' => 'Why Shop With Us',
        'process_sub_title' => 'The Caroline’s House of Fragrances Guarantee',
        'process_item' => json_encode($processItems),

        'created_at' => now(),
        'updated_at' => now(),
    ]);
}
}