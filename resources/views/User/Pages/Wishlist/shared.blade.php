@extends('user.layouts.app')

@section('content')
    @vite('resources/css/userlayout/wishlist.css')

    <div class="wishlist-page" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

        {{-- Header --}}
        <div class="wishlist-header">
            <div class="wishlist-header-left">
                <h1 class="wishlist-title">
                    {{ app()->getLocale() === 'ar' ? 'قائمة أمنيات' : 'Wishlist of' }}
                    {{ $user->name }}
                </h1>
                <span class="wishlist-count">
                    @if (app()->getLocale() === 'ar')
                        {{ $products->count() }}
                        {{ $products->count() == 1 ? 'عنصر' : 'عناصر' }}
                    @else
                        {{ $products->count() }}
                        {{ Str::plural('item', $products->count()) }}
                    @endif
                </span>
            </div>

            @auth
                @if(auth()->id() !== $user->id)
                    <div class="wishlist-actions">
                        <a href="{{ route('wishlist.index') }}" class="wishlist-btn-outline">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                            </svg>
                            {{ __('My Wishlist') }}
                        </a>
                    </div>
                @endif
            @endauth
        </div>

        {{-- Content --}}
        <div class="wishlist-content">
            @if($products->isEmpty())
                <div class="empty-wishlist" style="text-align: center; padding: 60px 20px;">
                    <svg width="120" height="120" viewBox="0 0 24 24" fill="none" stroke="#d1d5db" stroke-width="1" style="margin: 0 auto 20px;">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                    <h3 style="color: #6b7280; font-size: 20px; margin-bottom: 8px;">
                        {{ __('No items in wishlist') }}
                    </h3>
                    <p style="color: #9ca3af;">
                        {{ __('This wishlist is currently empty') }}
                    </p>
                </div>
            @else
                <x-products-component
                    :route1="route('cart.store')"
                    :route2="route('wishlist.toggle')"
                    :data="$products"
                />
            @endif
        </div>

    </div>

    {{-- Weekly Popular Products Section --}}
    <section class="Top Products Today" style="margin: 24px auto">
        <x-products-component
            title="Top Products Today"
            :route1="route('cart.store')"
            :route2="route('wishlist.toggle')"
            :data="$topProductsToday"
        />
    </section>
@endsection
