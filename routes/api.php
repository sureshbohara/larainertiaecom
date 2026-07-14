<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\HomeCategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



    
Route::prefix('v1')->group(function () {
    Route::get('/settings', [HomeController::class, 'getSettingData']);
    Route::get('/banners', [HomeController::class, 'getBannerData']);
    Route::get('/nav-categories', [HomeController::class, 'getNavbarCategoryData']);
    Route::get('/get-offer-product', [HomeController::class, 'getFlashSaleData']);
    
    Route::get('/get-latest-product', [HomeController::class, 'getLatestProductData']);
    Route::get('/get-new-product ', [HomeController::class, 'getNewProductData']);
    
    Route::get('/get-home-category', [HomeController::class, 'getHomeCategoryData']);
    Route::get('/get-faqs', [HomeController::class, 'getFaqsData']);
    
    Route::post('/analytics', [HomeController::class, 'analyticsStore']);

    Route::get('/page/{slug?}', [HomeController::class, 'getCmsData']);

    Route::get('/categories/{slug}/products', [HomeCategoryController::class, 'categoryProducts']);
    Route::get('/search', [HomeCategoryController::class, 'searchProducts']);

    Route::get('/products/{slug}', [HomeCategoryController::class, 'detailsProducts']);

    Route::get('/instagram-feed', [HomeCategoryController::class, 'instagramFeedData']);
});






