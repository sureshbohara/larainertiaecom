<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\FaqsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;

use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\TaxController;

use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DefaultController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\MarketingController;

// Admin login routes
Route::get('/admin', [AuthController::class, 'showAdminLoginForm'])
->middleware(['authenticated-user', 'throttle:10,1'])
->name('admin.login');

Route::post('/admin', [AuthController::class, 'adminLoginSubmit'])
->name('admin.login.submit');

// Group all admin routes
Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {

    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('logout');
    Route::delete('/account/delete', [AuthController::class, 'deleteAccount'])->name('account.delete');

    Route::match(['get', 'post'], '/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    Route::match(['get', 'post'], '/password', [AdminProfileController::class, 'changePassword'])->name('password.update');


    // Log Activity Route
    Route::post('/log-activity', [ActivityController::class, 'storeActivity']);
    Route::get('/activities', [ActivityController::class, 'index'])->name('users.activities');
    Route::post('activity/all/delete', [ActivityController::class,'activityAllDelete'])->name('activity.all.delete');


    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::resource('users', AdminController::class)->parameters(['users' => 'admin']);
    Route::post('status/users', [AdminController::class, 'adminStatus'])->name('status.users');

    Route::resource('permission', PermissionController::class);

    Route::resource('banner', BannerController::class);
    Route::post('banner/status', [BannerController::class, 'bannerStatus'])->name('banner.status');
    Route::post('banner/order-level', [BannerController::class, 'updateOrderLevel'])->name('banner.order-level');

    Route::resource('faqs', FaqsController::class);
    Route::post('faqs/status', [FaqsController::class, 'faqsStatus'])->name('faqs.status');
    Route::post('faqs/order-level', [FaqsController::class, 'updateOrderLevel'])->name('faqs.order-level');
    Route::post('faqs/type/update', [FaqsController::class, 'updateFaqsType'])->name('faqs.type');


    Route::resource('gallery', GalleryController::class);
    Route::post('gallery/status', [GalleryController::class, 'galleryStatus'])->name('gallery.status');
    Route::post('gallery/order-level', [GalleryController::class, 'updateOrderLevel'])->name('gallery.order-level');
    Route::post('gallery/type/update', [GalleryController::class, 'updateGalleryType'])->name('gallery.type');


    Route::resource('review', ReviewController::class);
    Route::post('review/status', [ReviewController::class, 'reviewStatus'])->name('review.status');
    Route::post('review/order-level', [ReviewController::class, 'updateOrderLevel'])->name('review.order-level');
    Route::post('review/type/update', [ReviewController::class, 'updateReviewType'])->name('review.type');


    Route::resource('page', PageController::class);
    Route::post('page/status', [PageController::class, 'pageStatus'])->name('page.status');
    Route::post('page/order-level', [PageController::class, 'updateOrderLevel'])->name('page.order-level');
    Route::post('page/type/update', [PageController::class, 'updatePageType'])->name('page.type');
    Route::post('page/update-slug', [PageController::class, 'updateSlugs'])->name('page.update-slugs');



    Route::resource('brand', BrandController::class);
    Route::post('brand/status', [BrandController::class, 'brandStatus'])->name('brand.status');
    Route::post('brand/order-level', [BrandController::class, 'updateOrderLevel'])->name('brand.order-level');



    Route::resource('category', CategoryController::class);
    Route::post('category/status', [CategoryController::class, 'categoryStatus'])->name('category.status');
    Route::post('category/order-level', [CategoryController::class, 'updateOrderLevel'])->name('category.order-level');
    Route::post('category/type/update', [CategoryController::class, 'updateCategoryType'])->name('category.type');


    Route::resource('coupon', CouponController::class);
    Route::post('coupon/status', [CouponController::class, 'couponStatus'])->name('coupon.status');

    Route::resource('shipping', ShippingController::class);

    Route::resource('tax', TaxController::class);



    
    
    Route::post('products/status', [ProductController::class, 'productsStatus'])->name('products.status');

    Route::post('/products/{product}/delete-gallery', [ProductController::class, 'deleteGalleryImage'])
    ->name('products.delete-gallery');

    Route::get('/products/{product}/variants', [ProductController::class, 'addProductAttributesVariants'])
    ->name('products.attributes.variants');

    Route::post('/products/{product}/variants', [ProductController::class,'storeProductVariants'])
    ->name('products.attributes.variants.store');


    Route::get('products/stock-out', [ProductController::class, 'stockOut'])->name('products.stock.out');
    Route::post('products/update-stock', [ProductController::class, 'updateStock'])->name('products.updateStock');


    Route::match(['get','post'],'products/free-promotion', [ProductController::class, 'freeInPromotions'])->name('products.free.promotion');
    Route::delete('free-promotion-delete/{id}', [ProductController::class, 'freeInPromotionsDelete'])
    ->name('products.free.promotion.delete');
    
    
    Route::post('products/free-qty', [ProductController::class, 'freeQtyUpdate'])->name('products.free.qty');


    Route::post('products/section/update', [ProductController::class, 'updateSectionType'])->name('products.section');


    Route::get('products/review', [ProductController::class, 'productReview'])->name('products.review');
    Route::patch('/product-review/status/{id}', [ProductController::class, 'updateReviewStatus'])->name('products.review.status');
    Route::delete('/product-review/{id}', [ProductController::class, 'destroyReview'])->name('products.review.destroy');

    
    Route::resource('products', ProductController::class);





    Route::get('/product/attributes/{attributeId}', [DefaultController::class, 'getAttributeTerm'])->name('get-attr-term');


    Route::get('/orders', [DefaultController::class, 'getOrders'])->name('orders.index');
    Route::post('/orders/{order}/status', [DefaultController::class, 'updateOrderStatus'])->name('orders.status');
    Route::delete('/orders/{order}', [DefaultController::class, 'destroyOrder'])->name('orders.destroy');



    Route::resource('customer', CustomerController::class);
    Route::post('customer/status', [CustomerController::class, 'customerStatus'])->name('customer.status');
    Route::post('/customers/send-offer', [CustomerController::class, 'sendOfferEmail'])->name('customers.send-offer');

    Route::get('flash-sales', [FlashSaleController::class, 'flashSales'])->name('flash.sales');
    Route::post('flash-sales-add', [FlashSaleController::class, 'flashSalesAdd'])->name('flash.sales.add');
    Route::post('flash-sales-price-update', [FlashSaleController::class, 'flashSalesPriceUpdate'])->name('flash.sales.price.update');
    Route::delete('flash-sales-delete/{id}', [FlashSaleController::class, 'flashSalesDelete'])->name('flash.sales.delete');



     Route::get('marketing', [MarketingController::class, 'index'])->name('marketing.index');
     Route::post('marketing/send', [MarketingController::class, 'sendBulkEmail'])->name('marketing.send');



});



