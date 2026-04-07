<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(length: 191);
        
        View::composer('*', function ($view) {
            $view->with('errors', session()->get('errors', new \Illuminate\Support\MessageBag()));
        });

        View::composer('user.layouts.sidebar', function ($view) {
            if (auth()->check()) {
                $view->with([
                    'profileCompletion' => auth()->user()->getProfileCompletionPercentage(),
                    'wishlistCount' => auth()->user()->wishlists()->count()
                ]);
            }
        });

        view()->composer('*', function ($view) {

            $wishlistIds = auth()->check()
                ? Wishlist::where('user_id', auth()->id())->pluck('product_id')->toArray()
                : [];

            $wishlistCount = count($wishlistIds);

            $cartCount = auth()->check()
                ? Cart::where('user_id', auth()->id())->sum('quantity')
                : 0;

            $view->with([
                'wishlistIds'   => $wishlistIds,
                'wishlistCount' => $wishlistCount,
                'cartCount'     => $cartCount,
            ]);
        });
    }
}
