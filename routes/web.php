<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\AiChat\CategoryAiController as AiChatCategoryAiController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\User\Auth\ForgetpasswordController;
use App\Http\Controllers\User\Auth\LoginController;
use App\Http\Controllers\User\Auth\LogoutController;
use App\Http\Controllers\User\Auth\RegisterController;
use App\Http\Controllers\User\Auth\SocialiteController;
use App\Http\Controllers\User\Auth\verifyOtpController;
use App\Http\Controllers\Paymob\PaymobController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductDetails\ProductDetailsController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SpinRewardController;
use App\Http\Controllers\User\Page\CheckoutController;
use App\Http\Controllers\User\Page\DealController;
use App\Http\Controllers\User\Page\HomepageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;



Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    // product routes
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    //brands routes
    Route::get('/brand', [BrandController::class, 'index'])->name('brand.index');
    Route::get('/brand/{brand}', [BrandController::class, 'show'])
        ->name('brand.show');


    //Auth routes start
    // homepage route
    Route::get('/', [HomepageController::class, 'index'])->name('home');

    // Registration routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register/store', [RegisterController::class, 'register'])->name('register.post');


    //login routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');


    // OTP Verification routes
    Route::get('/email/verify', [verifyOtpController::class, 'showOtpForm'])->name('otp.blade');
    Route::post('/verify/otp', [verifyOtpController::class, 'verifyOtp'])->name('otp.verify');
    Route::get('/resend-otp', [verifyOtpController::class, 'resendOtp'])->name('resend.otp');


    // Socialite routes
    Route::get('/auth/google', [SocialiteController::class, 'redirectToGoogle'])
        ->name('google.login');
    Route::get('/auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])
        ->name('google.callback');
    Route::get('/auth/facebook', [SocialiteController::class, 'redirectToFacebook'])
        ->name('facebook.login');
    Route::get('/auth/facebook/callback', [SocialiteController::class, 'handleFacebookCallback'])
        ->name('facebook.callback');

    //reset password routes
    Route::get('/forgot-password', [ForgetpasswordController::class, 'showForgotPasswordForm'])
        ->name('password.request');
    Route::post('/forgot-password', [ForgetpasswordController::class, 'forgot_password'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [ForgetpasswordController::class, 'reset_password'])
        ->name('password.reset');
    Route::post('/reset-password', [ForgetpasswordController::class, 'reset'])
        ->name('password.update');

    //Category and product routes
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('/category/all', [CategoryController::class, 'show_all'])->name('category.showall');
    Route::get('/category/show/{category}', [CategoryController::class, 'show'])->name('category.show');
    //deals routes
    Route::get('/Deal', [DealController::class, 'index'])->name('Deal.index');
    //New Arrivals routes
    Route::get('/new_arrivals', [DealController::class, 'new_arrivals'])->name('newarrivals.index');


    Route::get('/orders/{order}/placed', [OrderController::class, 'placed'])
        ->name('orders.placed');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [LogoutController::class, 'logout'])
            ->name('logout');
        Route::post('/logout-all', [LogoutController::class, 'logoutAllDevices'])
            ->name('logout.all');
        // checkout routes
        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
        //cart routes
        Route::post('/cart/store', [CartController::class, 'store'])->name('cart.store');
        Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
        Route::post('/cart/remove', [CartController::class, 'remove'])
            ->name('cart.remove');
        Route::post('/cart/clear', [CartController::class, 'clear'])
            ->name('cart.clear');
        Route::post('/applyCoupon', [CouponController::class, 'applyCoupon'])->name('coupon.apply');

        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
        Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::post('/wishlist/generate-share-link', [WishlistController::class, 'generateShareLink'])
            ->name('wishlist.generate-share-link');
        Route::get('/wishlist/shared/{token}', [WishlistController::class, 'viewShared'])
            ->name('wishlist.shared');
        Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
        Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
        Route::put('/addresses/{address}', [AddressController::class, 'update'])->name('addresses.update');
        Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
        Route::post('/addresses/{address}/set-default', [AddressController::class, 'setDefault'])->name('addresses.setDefault');

        Route::post('/profile/update-phone', [CheckoutController::class, 'updatePhone'])
            ->name('profile.update_phone')->middleware('auth');


        //order setting route

        Route::get('/setting/order', [OrderController::class, 'setting'])->name('setting.order');
        Route::get('/setting/orders/{id}', [OrderController::class, 'show'])->name('setting.orders.show');
        Route::get('/setting/viewprofile', [UserController::class, 'viewprofile'])->name('setting.viewprofile');
        route::post('/setting/updateprofile', [UserController::class, 'updateprofile'])->name('setting.updateprofile');
        Route::get('/setting/notifications', [AccountController::class, 'notifications'])
            ->name('setting.notifications');
        Route::put('/setting/notifications', [AccountController::class, 'updateNotifications'])
            ->name('setting.notifications.update');
        Route::get('/setting/security', [AccountController::class, 'security'])
            ->name('setting.security');
        Route::post('/setting/security', [AccountController::class, 'updateSecurity'])
            ->name('setting.security.update');
        Route::post('/settings/security/verify', [AccountController::class, 'verify'])
            ->name('setting.security.verify');
    });





    //Auth routes end

    // ========================Ai Chat============================


    Route::get('/category-ai-chat', [AiChatCategoryAiController::class, 'showChat'])->name('category.ai.chat');
    Route::post('/category-ai-chat', [AiChatCategoryAiController::class, 'handleChat'])->name('category.ai.chat.handle');


    // ========================paymob============================
    // wallet
    Route::prefix('paymob')->name('paymob.')->group(function () {
        Route::get('getToken', [PaymobController::class, 'GetPaymobToken'])->name('token');
        Route::get('processed', [PaymobController::class, 'processed'])->name('processed');
        Route::get('response', [PaymobController::class, 'response'])->name('response');

        // mobile
        Route::get('payWithCash', [PaymobController::class, 'payWithCash'])->name('pay.cash');
        Route::get('response/mobile', [PaymobController::class, 'responseMobile'])->name('response.mobile');
    });

    // ========================paymob============================

    // ========================spin==============================
    Route::post('spin/store', [SpinRewardController::class, 'store'])->name('spin.store');
    // ========================spin==============================

    //Category routes
    Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
    //Category routes


    Route::get('/product/details/{id}', [ProductDetailsController::class, 'index'])->name('product.details.index');
});
