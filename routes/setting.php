<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CkeditorController;
use App\Http\Controllers\Admin\SiteHealthController;

  Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {
    Route::get('settings/{type}', [SettingController::class, 'show'])->name('settings.show');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
    Route::post('ckeditor/upload', [CkeditorController::class,'ckeditorUpload'])->name('ckeditor.upload');
    Route::post('ckeditor/delete', [CkeditorController::class,'ckeditorDeleteImage'])->name('ckeditor.delete');

    Route::get('/site-health', [SiteHealthController::class, 'index'])->name('site.health');
    
});