<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faqs;

class FaqsSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'How do I create an account on your store?',
                'answer' => 'Creating an account is easy. Click the "Register" or "Sign In" button at the top-right corner, fill in your details, and submit the form. Having an account allows you to save your favorite fragrances to your wishlist, track orders, and checkout faster.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 1,
            ],
            [
                'question' => 'How do I place an order for a perfume?',
                'answer' => 'Browse our extensive collection of fragrances, select the perfume you want, choose your preferred size (e.g., 50ml, 100ml), and click "Add to Cart". Once you are ready, proceed to checkout, enter your shipping details, and complete the payment.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 2,
            ],
            [
                'question' => 'What are perfume testers, and are they authentic?',
                'answer' => 'Testers are 100% authentic, original fragrances manufactured by the brand. They are exactly the same as the retail boxed versions in terms of scent and quality, but they usually come in plain white or brown boxes and may not have a cap. They are a great way to get genuine perfumes at a lower price.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 3,
            ],
            [
                'question' => 'Can I purchase perfume samples or discovery sets?',
                'answer' => 'Yes! We offer sample sizes and discovery sets for many of our popular fragrances. This allows you to test a scent on your skin before committing to a full-sized bottle. You can find these in the "Samples & Decants" category.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 4,
            ],
            [
                'question' => 'What is your return policy for fragrances?',
                'answer' => 'Due to health and hygiene regulations, we cannot accept returns on perfumes that have been opened or used. However, if you receive a damaged or incorrect item, or if the product is completely unopened and in its original shrink-wrapped packaging, you can request a return or exchange within 7 days of delivery.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 5,
            ],
            [
                'question' => 'How do I track my fragrance order?',
                'answer' => 'Once your order is shipped, you will receive an email with a tracking number and a link to the courier’s website. You can also track your order by logging into your account and visiting the "My Orders" section.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 6,
            ],
            [
                'question' => 'Do you ship perfumes internationally?',
                'answer' => 'Yes, we ship worldwide to most countries! Please note that international shipping times may vary, and customers are responsible for any customs duties or import taxes that may apply in their destination country. Please check our Shipping Policy for a full list of supported countries.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 7,
            ],
            [
                'question' => 'How can I contact customer support?',
                'answer' => 'Our dedicated customer support team is here to help! You can reach us via email at support@fragrancestore.com or use the live chat feature on our website. Our operating hours are Monday to Friday, 9:00 AM to 6:00 PM.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 8,
            ],
            [
                'question' => 'Can I change my delivery address after placing an order?',
                'answer' => 'You can update your delivery address as long as the order has not yet been dispatched. Please contact our customer support team immediately with your order number, and we will do our best to update the address before it ships.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 9,
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept a wide variety of secure payment methods, including major credit and debit cards (Visa, MasterCard, American Express), PayPal, Apple Pay, and select local payment gateways. All transactions are encrypted for your security.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 10,
            ],
            [
                'question' => 'Are all your perfumes 100% authentic?',
                'answer' => 'Absolutely. We source our products directly from authorized distributors and brands. We guarantee that every perfume, cologne, and tester sold on our website is 100% genuine and original. We never sell knock-offs or imitations.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 11,
            ],
            [
                'question' => 'Do you have a physical store where I can test the scents?',
                'answer' => 'Yes, we have a physical boutique where you can come and test our fragrances before purchasing. Please check our "Contact Us" page for our store address, opening hours, and location details.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 12,
            ],
            [
                'question' => 'How should I store my perfumes to make them last longer?',
                'answer' => 'To maintain the quality and longevity of your fragrances, store them in a cool, dark place away from direct sunlight and heat. Avoid keeping them in the bathroom, as the fluctuating humidity and temperature can degrade the scent over time.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 13,
            ],
            [
                'question' => 'Do you offer gift wrapping and personalized messages?',
                'answer' => 'Yes, we offer premium gift wrapping services for a small additional fee. During checkout, you can select the "Add Gift Wrapping" option and include a personalized message to be printed on a card and placed inside the package.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 14,
            ],
            [
                'question' => 'What is the difference between EDP, EDT, and Cologne?',
                'answer' => 'The difference lies in the concentration of perfume oils. Eau de Parfum (EDP) has the highest concentration (15-20%) and lasts the longest. Eau de Toilette (EDT) has a lighter concentration (5-15%), making it perfect for daily wear. Eau de Cologne (EDC) has the lowest concentration (2-4%) and provides a light, refreshing scent that fades quickly.',
                'status' => true,
                'display_on' => 'Faqs',
                'order_level' => 15,
            ],
        ];

        foreach ($faqs as $faq) {
            Faqs::create($faq);
        }
    }
}