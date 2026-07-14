<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run()
    {
        $pages = [
            [
                'name' => 'Help & Support',
                'slug' => 'help-support',
                'display_on' => 'footer',
                'excerpt' => 'Get help with your orders, account, and shopping experience at Caroline’s House of Fragrances.',
                'description' => '
                    <h2>We Are Here to Help!</h2>
                    <p>At Caroline’s House of Fragrances, our dedicated support team is committed to ensuring you have the best shopping experience. Whether you need assistance tracking an order, have questions about a specific fragrance, or need help with your account, we are just a message away.</p>
                    <h3>Contact Our Support Team</h3>
                    <ul>
                        <li><strong>Email:</strong> customerservice@carolineshouseoffragrances.com</li>
                        <li><strong>Phone:</strong> +1-800-372-4726 (Mon-Fri, 9:00 AM - 5:00 PM EST)</li>
                    </ul>
                    <p>We strive to respond to all inquiries within 24 hours during business days.</p>
                ',
                'order_level' => 1,
                'template' => 'default',
                'feature_list' => [
                    '24/7 Email Support',
                    'Dedicated Phone Support',
                    'Order Tracking Assistance',
                    'Expert Product Recommendations'
                ],
                'faqs' => [
                    ['label' => 'How can I track my order?', 'detail' => 'You can track your order by logging into your account and visiting the "My Orders" section. You will also receive a tracking number via email once your order ships.'],
                    ['label' => 'What are your customer service hours?', 'detail' => 'Our phone support is available Monday through Friday, 9:00 AM to 5:00 PM EST. Email support is monitored 24/7.'],
                    ['label' => 'I forgot my password. How do I reset it?', 'detail' => 'Click on the "Login" button in the top right corner, then select "Forgot Password". Enter your registered email address, and we will send you a link to reset your password.']
                ],
                'meta_keywords' => 'help, support, customer service, contact, fragrance help',
                'meta_description' => 'Contact Caroline’s House of Fragrances support for help with orders, account issues, and product questions.',
                'status' => true
            ],
            [
                'name' => 'Return Policy',
                'slug' => 'return-policy',
                'display_on' => 'footer',
                'excerpt' => 'Our hassle-free 30-day return and refund policy for unopened items.',
                'description' => '
                    <h2>30-Day Return Policy</h2>
                    <p>Your satisfaction is our top priority. If you are not completely happy with your purchase, Caroline’s House of Fragrances accepts returns of <strong>unopened and unused</strong> items within 30 days of receipt for a full refund of the purchase price.</p>
                    <h3>Important Return Conditions</h3>
                    <p>Due to health and safety regulations regarding perfumes and cosmetics, we <strong>cannot</strong> accept returns on items that have been opened, tested, or used. Items must be returned in their original packaging with all seals intact.</p>
                    <h3>How to Initiate a Return</h3>
                    <ul>
                        <li>Contact our customer service team to obtain a Return Merchandise Authorization (RMA) number.</li>
                        <li>Pack the item securely in its original packaging.</li>
                        <li>Ship the package to our designated returns address.</li>
                    </ul>
                    <p>Refunds are processed to the original payment method within 5-7 business days after we receive and inspect the returned item.</p>
                ',
                'order_level' => 2,
                'template' => 'default',
                'feature_list' => [
                    '30-Day Return Window',
                    'Full Refund for Unopened Items',
                    'Easy RMA Process',
                    'Refunds to Original Payment Method'
                ],
                'faqs' => [
                    ['label' => 'Can I return an opened perfume?', 'detail' => 'No. Due to health and safety regulations, we can only accept returns for items that are unopened, unused, and in their original sealed packaging.'],
                    ['label' => 'How long does it take to get my refund?', 'detail' => 'Once we receive and inspect your return, your refund will be processed to your original payment method within 5-7 business days.'],
                    ['label' => 'Do I have to pay for return shipping?', 'detail' => 'Customers are responsible for return shipping costs unless the item arrived damaged or incorrect. We recommend using a trackable shipping service.']
                ],
                'meta_keywords' => 'return policy, refund, exchange, 30 days return, unopened perfume',
                'meta_description' => 'Read the Caroline’s House of Fragrances return policy. We accept returns of unopened items within 30 days for a full refund.',
                'status' => true
            ],
            [
                'name' => 'Shipping Info',
                'slug' => 'shipping-info',
                'display_on' => 'footer',
                'excerpt' => 'Shipping policies, rates, and delivery times for Caroline’s House of Fragrances.',
                'description' => '
                    <h2>Fast & Reliable Shipping</h2>
                    <p>Caroline’s House of Fragrances offers fast and reliable shipping worldwide. We process and ship orders from our New York facility, offering multiple shipping options including Standard, Expedited, and International delivery.</p>
                    <h3>Ground Shipping for Fragrances</h3>
                    <p>Please note that due to FAA and safety regulations, perfumes and colognes containing alcohol can only be shipped via <strong>ground transportation</strong> within the contiguous US. This may affect delivery times compared to standard air freight.</p>
                    <h3>International Orders</h3>
                    <p>We ship to most countries worldwide. International customers are responsible for any customs duties, taxes, or import fees imposed by their local government. These fees are not included in our shipping rates.</p>
                ',
                'order_level' => 3,
                'template' => 'default',
                'feature_list' => [
                    'Fast Order Processing',
                    'Ground Shipping for Perfumes',
                    'Worldwide International Delivery',
                    'Real-Time Order Tracking'
                ],
                'faqs' => [
                    ['label' => 'How long does shipping take?', 'detail' => 'Standard ground shipping within the US typically takes 3-7 business days. Expedited options are available at checkout. International shipping times vary by destination.'],
                    ['label' => 'Why can\'t my perfume be shipped by air?', 'detail' => 'Due to safety regulations regarding flammable liquids (alcohol in perfumes), fragrances must be shipped via ground transportation within the contiguous United States.'],
                    ['label' => 'Do you ship internationally?', 'detail' => 'Yes! We ship to most countries worldwide. Please note that international customers are responsible for any customs duties or taxes.']
                ],
                'meta_keywords' => 'shipping info, delivery times, international shipping, ground shipping perfume',
                'meta_description' => 'View Caroline’s House of Fragrances shipping policies, delivery times, and rates for domestic and international fragrance orders.',
                'status' => true
            ],
            [
                'name' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'display_on' => 'footer',
                'excerpt' => 'How Caroline’s House of Fragrances protects your personal information and data.',
                'description' => '
                    <h2>Your Privacy Matters</h2>
                    <p>At Caroline’s House of Fragrances, we are committed to protecting your privacy and ensuring the security of your personal information. This policy outlines how we collect, use, and safeguard your data when you visit our website or make a purchase.</p>
                    <h3>Data Security</h3>
                    <p>We use industry-standard SSL encryption to protect your credit card information and personal data during transmission. We never sell or share your personal data with unauthorized third parties.</p>
                    <h3>How We Use Your Information</h3>
                    <ul>
                        <li>To process and fulfill your orders.</li>
                        <li>To improve your shopping experience and customer service.</li>
                        <li>To send you promotional offers and newsletters (only if you have opted in).</li>
                    </ul>
                ',
                'order_level' => 4,
                'template' => 'default',
                'feature_list' => [
                    'Industry-Standard SSL Encryption',
                    'No Third-Party Data Selling',
                    'Secure Payment Processing',
                    'Opt-In Marketing Only'
                ],
                'faqs' => [
                    ['label' => 'Do you sell my personal information?', 'detail' => 'No. We strictly prohibit the selling of your personal data to unauthorized third parties. Your information is only used to process your orders and improve your experience.'],
                    ['label' => 'Is my credit card information safe?', 'detail' => 'Yes. All transactions are processed through a secure, PCI-compliant payment gateway using SSL encryption. We do not store your full credit card details on our servers.'],
                    ['label' => 'How can I unsubscribe from emails?', 'detail' => 'You can easily unsubscribe from our marketing emails by clicking the "Unsubscribe" link at the bottom of any email we send you.']
                ],
                'meta_keywords' => 'privacy policy, data protection, secure shopping, ssl encryption',
                'meta_description' => 'Read the Caroline’s House of Fragrances privacy policy to understand how we collect, use, and protect your personal data.',
                'status' => true
            ],
            [
                'name' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'display_on' => 'footer',
                'excerpt' => 'The rules and guidelines for using the Caroline’s House of Fragrances website.',
                'description' => '
                    <h2>Terms of Service</h2>
                    <p>Welcome to Caroline’s House of Fragrances. By accessing and using our website, you agree to be bound by these Terms and Conditions. These guidelines govern your use of our site, including account creation, placing orders, payment terms, and intellectual property rights.</p>
                    <h3>Account Responsibility</h3>
                    <p>You are responsible for maintaining the confidentiality of your account and password. You agree to accept responsibility for all activities that occur under your account.</p>
                    <h3>Product Information</h3>
                    <p>We strive to ensure all product descriptions, ingredients, and prices are accurate. However, we do not warrant that they are error-free. If a product is not as described, your sole remedy is to return it for a refund.</p>
                    <h3>Changes to Terms</h3>
                    <p>We reserve the right to update these terms at any time. Please review them periodically. By continuing to use the site, you accept any changes.</p>
                ',
                'order_level' => 5,
                'template' => 'default',
                'feature_list' => [
                    'Clear Account Guidelines',
                    'Accurate Product Descriptions',
                    'Fair Pricing Policies',
                    'Regular Policy Updates'
                ],
                'faqs' => [
                    ['label' => 'What if there is a pricing error on the website?', 'detail' => 'While we strive for accuracy, pricing errors may occur. If we discover an error, we will contact you to confirm the correct price or offer to cancel your order.'],
                    ['label' => 'Can I use your product images for my own website?', 'detail' => 'No. All content on this site, including images, text, and logos, is the intellectual property of Caroline’s House of Fragrances and may not be used without explicit written permission.'],
                    ['label' => 'Do you have a minimum age requirement to purchase?', 'detail' => 'You must be at least 18 years old to create an account and purchase products from our website.']
                ],
                'meta_keywords' => 'terms and conditions, website policies, terms of service, user agreement',
                'meta_description' => 'Review the terms and conditions for using the Caroline’s House of Fragrances website and purchasing products.',
                'status' => true
            ],
            [
                'name' => 'Safe Shopping Guarantee',
                'slug' => 'safe-shopping-guarantee',
                'display_on' => 'footer',
                'excerpt' => 'Shop with confidence knowing your transactions and products are 100% secure and authentic.',
                'description' => '
                    <h2>100% Authenticity Guarantee</h2>
                    <p>At Caroline’s House of Fragrances, your security and satisfaction are our top priorities. Our Safe Shopping Guarantee ensures that all your personal and payment information is protected by advanced SSL encryption.</p>
                    <h3>Genuine Products Only</h3>
                    <p>We guarantee that every single product we sell is <strong>100% authentic, brand new, and sourced directly from authorized distributors</strong>. We never sell knock-offs, imitations, or diluted products. You are getting the real deal at the best price.</p>
                    <h3>Secure Checkout</h3>
                    <p>Our checkout process is fully encrypted and PCI-compliant. Your credit card information is processed securely and is never stored on our servers.</p>
                ',
                'order_level' => 6,
                'template' => 'default',
                'feature_list' => [
                    '100% Authentic Fragrances',
                    'Authorized Distributors Only',
                    'Secure SSL Encrypted Checkout',
                    'No Knock-offs or Imitations'
                ],
                'faqs' => [
                    ['label' => 'Are your perfumes 100% authentic?', 'detail' => 'Absolutely. We source all our products directly from authorized distributors and brand representatives. We guarantee 100% authenticity on every item we sell.'],
                    ['label' => 'Is my credit card information safe on your site?', 'detail' => 'Yes. We use industry-standard SSL encryption and a PCI-compliant payment gateway. Your credit card details are never stored on our servers.'],
                    ['label' => 'What if I receive a fake product?', 'detail' => 'This has never happened, but if you ever suspect a product is not authentic, please contact us immediately. We will investigate and provide a full refund or replacement.']
                ],
                'meta_keywords' => 'safe shopping guarantee, 100% authentic perfume, secure checkout, genuine fragrances',
                'meta_description' => 'Shop safely at Caroline’s House of Fragrances with our 100% authenticity guarantee and secure SSL encrypted checkout.',
                'status' => true
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}