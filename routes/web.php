<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\CartController;
use App\Http\Controllers\Front\CategoryController;
use App\Http\Controllers\Front\UserController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Controllers\Front\CmsPageController; 
use Inertia\Inertia;

// ============================================
// HOME & PAGES
// ============================================
Route::get('/', [HomeController::class, 'homePage'])->name('home');
Route::get('/about-us', [HomeController::class, 'aboutPage'])->name('about');
Route::get('/contact-us', [HomeController::class, 'contactPage'])->name('contact');
Route::post('/contact-submit', [HomeController::class, 'contactSubmit'])->name('contact.submit');

Route::get('/faqs', [HomeController::class, 'faqsPage'])->name('faqs');
Route::get('pages/{slug}', [CmsPageController::class, 'cmsPage'])->name('cms.pages');
 Route::post('/newsletter/subscribe', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

Route::get('/search/{slug?}', [CategoryController::class, 'searchProduct'])->name('search');
Route::get('/products/{slug}', [HomeController::class, 'productDetailsPage'])->name('product.details');
Route::post('/product/{productId}/review', [HomeController::class, 'storeReview'])->name('product.review.store');

// ============================================
// CART & CHECKOUT
// ============================================
Route::get('/cart', function () {
    return Inertia::render('Cart');
})->name('cart');


Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.apply-coupon');





// ============================================
// AUTHENTICATION
// ============================================

Route::post('/login', [UserController::class, 'login'])->name('login');
Route::post('/register', [UserController::class, 'register'])->name('register');



Route::get('/track-order/{orderNumber?}', [UserController::class, 'trackOrder'])->name('track.order');

Route::middleware('auth')->group(function () {

    Route::post('/logout', [UserController::class, 'logout'])->name('logout');

    Route::get('/checkout', [CheckoutController::class, 'checkoutPage'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'processCheckout'])->name('checkout.process');
    
     // Account Routes
    Route::get('/account', [UserController::class, 'userAccount'])->name('account');
    Route::post('/account/profile', [UserController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/account/password', [UserController::class, 'updatePassword'])->name('account.password.update');
    
   
    

});



Route::get('/clear-cache', function() {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('storage:link');
    return "Caches cleared!";
});
  

Route::get('/test-mail', function () {
    try {
        Mail::raw('This is a test email from Laravel XAMPP.', function ($message) {
            $message->to('boharas371@gmail.com')->subject('Test Email');
        });
        return "Email sent successfully! Check your inbox (and spam folder).";
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});



// ============================================
// ADMIN & SETTINGS
// ============================================
require __DIR__ . '/admin.php';
require __DIR__ . '/setting.php';