<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CompanyDataController;
//use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\ContactNumberController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FeatureController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\LogoutController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TodaysSpecialController;
use App\Http\Controllers\Admin\SocialMediaController;
use Illuminate\Support\Facades\Route;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'loginPageShow'])->name('login');
        Route::post('/login', [LoginController::class, 'login'])->name('auth');
    });
    Route::middleware(['auth:admin'])->group(function () {

        Route::get('/logout', [LogoutController::class, 'logout'])->name('logout');

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::resource("aboutUs", AboutUsController::class);
        Route::resource("banners", BannerController::class);
        Route::resource("features", FeatureController::class);
        Route::resource("todaysSpecials", TodaysSpecialController::class);
        Route::resource("categories", CategoryController::class);
        Route::resource("products", ProductController::class);
//        Route::resource("contacts", ContactController::class);
        Route::resource("events", EventController::class);
        Route::resource("companyDatas", CompanyDataController::class);
        Route::resource("socialMedias", SocialMediaController::class);
        Route::resource("contactNumbers", ContactNumberController::class);

        Route::post('/media/store', [MediaController::class, 'store'])->name('media.store');
    });
});
