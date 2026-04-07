<?php

use App\Http\Controllers\Admin\Dashboard\Transaction\TransactionController;
use App\Http\Controllers\admin\Dashboard\Countdown\CountdownController;
use App\Http\Controllers\Admin\Dashboard\Brand\BrandController;
use App\Http\Controllers\admin\Dashboard\Category\CategoryController;
use App\Http\Controllers\Admin\Dashboard\Coupon\CouponController;
use App\Http\Controllers\admin\Dashboard\DashboardController;
use App\Http\Controllers\Admin\Dashboard\Order\OrderController;
use App\Http\Controllers\Admin\Dashboard\OrderCharges\OrderChargesController;
use App\Http\Controllers\Admin\Dashboard\Product\ProductController;
use App\Http\Controllers\Admin\Dashboard\SpinEntry\SpinEntryController;
use App\Http\Controllers\Admin\Dashboard\User\UserController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\admin\Dashboard\SubCategory\SubCategoryController;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('index');



        Route::prefix('orders')->name('orders.')->group(function () {

            Route::get('/', [OrderController::class, 'index'])
                ->name('index');

            Route::get('/{order}', [OrderController::class, 'show'])
                ->name('show');

            Route::PUT('/{id}',[OrderController::class,'update_status'])->name('update_status');
        });




        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [CategoryController::class, 'index'])->name('index');
            Route::get('/create', [CategoryController::class, 'create'])->name('create');
            Route::post('/store', [CategoryController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [CategoryController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [CategoryController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('spin_entries')->name('spin_entries.')->group(function () {
            Route::get('/', [SpinEntryController::class, 'index'])->name('index');
            Route::get('/data', [SpinEntryController::class, 'getData'])->name('data'); // جديد
            Route::get('/create', [SpinEntryController::class, 'create'])->name('create');
            Route::post('/store', [SpinEntryController::class, 'store'])->name('store');
            Route::get('/user-rewards', [SpinEntryController::class, 'userRewards'])->name('user-rewards');
            Route::get('/edit/{id}', [SpinEntryController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [SpinEntryController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [SpinEntryController::class, 'destroy'])->name('destroy');

            // New Routes
            Route::post('/bulk-destroy', [SpinEntryController::class, 'bulkDestroy'])->name('bulk-destroy');
            Route::post('/toggle-status/{id}', [SpinEntryController::class, 'toggleStatus'])->name('toggle-status');
            Route::post('/duplicate/{id}', [SpinEntryController::class, 'duplicate'])->name('duplicate');
            Route::get('/stats', [SpinEntryController::class, 'stats'])->name('stats');
        });
        Route::prefix('subcategories')->name('subcategories.')->group(function () {
            Route::get('/', [SubCategoryController::class, 'index'])->name('index');
            Route::get('/create', [SubCategoryController::class, 'create'])->name('create');
            Route::post('/store', [SubCategoryController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [SubCategoryController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [SubCategoryController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [SubCategoryController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/create', [UserController::class, 'create'])->name('create');
            Route::post('/store', [UserController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [UserController::class, 'edit'])->name('edit');
            Route::post('/update', [UserController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [UserController::class, 'destroy'])->name('destroy');
            Route::get('show/{id}', [UserController::class, 'showUser'])->name('show');
        });
        Route::prefix('transactions')->name('transactions.')->group(function () {
            Route::get('/', [TransactionController::class, 'index'])->name('index');
            Route::get('{id}', [TransactionController::class, 'show'])->name('show');
        });


        Route::prefix('brands')->name('brands.')->group(function () {
            Route::get('/', [BrandController::class, 'index'])->name('index');
            Route::get('/create', [BrandController::class, 'create'])->name('create');
            Route::post('/store', [BrandController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [BrandController::class, 'edit'])->name('edit');
            Route::post('/update/{brand}', [BrandController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [BrandController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('coupons')->name('coupons.')->group(function () {
            Route::get('/', [CouponController::class, 'index'])->name('index');
            Route::get('/create', [CouponController::class, 'create'])->name('create');
            Route::post('/store', [CouponController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [CouponController::class, 'edit'])->name('edit');
            Route::post('/update/{coupon}', [CouponController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [CouponController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('countdown_deals')->name('countdown_deals.')->group(function () {
            Route::get('/', [CountdownController::class, 'index'])->name('index');
            Route::get('/create', [CountdownController::class, 'create'])->name('create');
            Route::post('/store', [CountdownController::class, 'store'])->name('store');
            Route::get('/edit/{id}', [CountdownController::class, 'edit'])->name('edit');
            Route::put('/update/{coupon}', [CountdownController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [CountdownController::class, 'destroy'])->name('destroy');
        });
        Route::prefix('order-charges')->name('order-charges.')->group(function () {
            Route::get('/order-charges', [OrderChargesController::class, 'index'])->name('index');
            Route::put('/order-charges', [OrderChargesController::class, 'update'])->name('update');
        });



        Route::prefix('products')->name('products.')->group(function () {
            Route::get('/', [ProductController::class, 'index'])->name('index');
            Route::get('/create', [ProductController::class, 'create'])->name('create');
            Route::post('/', [ProductController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
            Route::put('/{id}', [ProductController::class, 'update'])->name('update');
            Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
            Route::delete('/{id}/image', [ProductController::class, 'deleteImage'])->name('delete-image');

            Route::delete('/{id}/video', [ProductController::class, 'deleteVideo'])->name('video.delete');

            Route::get('/{id}', [ProductController::class, 'show'])->name('show');
        });
    });
});
