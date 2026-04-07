<head>

    @vite(['resources/css/userlayout/navbar.css', 'resources/js/userlayout/navbar.js'])
</head>

<body>
    <div class="header-container">
        {{-- Top Bar --}}
        <div class="top-bar">
            <div class="top-bar-left">
                <span>{{ __('Free shipping on orders over $50') }}</span>
                <span><i class="bi bi-box-seam"></i> {{ __('Admin') }}</span>
            </div>
            <div class="top-bar-right">
                <button class="icon-btn-top">
                    <i class="bi bi-moon"></i>
                </button>
                <div class="lang-dropdown">
                    <button class="lang-btn">
                        <i class="bi bi-globe"></i>
                        <span>{{ strtoupper(app()->getLocale()) }}</span>
                        <i class="bi bi-chevron-down" style="font-size: 10px;"></i>
                    </button>
                    <div class="lang-menu">
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                                class="{{ $localeCode === LaravelLocalization::getCurrentLocale() ? 'active' : '' }}">
                                <span>{{ $localeCode === 'ar' ? '🇸🇦' : '🇬🇧' }}</span>
                                {{ $properties['native'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Header --}}
        <div class="main-header">
            {{-- Logo --}}
            <a href="#" class="logo">
                <div class="logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none">
                        <path
                            d="M8 22C8.55228 22 9 21.5523 9 21C9 20.4477 8.55228 20 8 20C7.44772 20 7 20.4477 7 21C7 21.5523 7.44772 22 8 22Z"
                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M19 22C19.5523 22 20 21.5523 20 21C20 20.4477 19.5523 20 19 20C18.4477 20 18 20.4477 18 21C18 21.5523 18.4477 22 19 22Z"
                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M2.04999 2.0498H4.04999L6.70999 14.4698C6.80757 14.9247 7.06066 15.3313 7.4257 15.6197C7.79074 15.908 8.24489 16.0602 8.70999 16.0498H18.49C18.9452 16.0491 19.3865 15.8931 19.741 15.6076C20.0956 15.3222 20.3421 14.9243 20.44 14.4798L22.09 7.0498H5.11999"
                            stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <span>ShopHub</span>
            </a>

            {{-- Search Box --}}
            <div class="search-box">
                <i class="bi bi-search search-icon"></i>
                <input type="text" placeholder="{{ __('Search products...') }}">
            </div>

            {{-- Right Icons --}}
            <div class="header-icons">
                {{-- Notification Button with Popup --}}
                <div class="notification-btn-wrapper">
                    <button class="icon-btn" id="notificationBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M10.268 21C10.4435 21.304 10.696 21.5565 11 21.732C11.3041 21.9075 11.6489 21.9999 12 21.9999C12.3511 21.9999 12.6959 21.9075 13 21.732C13.304 21.5565 13.5565 21.304 13.732 21"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M3.262 15.326C3.13137 15.4692 3.04516 15.6472 3.01386 15.8385C2.98256 16.0298 3.00752 16.226 3.08571 16.4034C3.1639 16.5807 3.29194 16.7316 3.45426 16.8375C3.61658 16.9434 3.80618 16.9999 4 17H20C20.1938 17.0001 20.3834 16.9438 20.5459 16.8381C20.7083 16.7324 20.8365 16.5817 20.9149 16.4045C20.9933 16.2273 21.0185 16.0311 20.9874 15.8398C20.9564 15.6485 20.8704 15.4703 20.74 15.327C19.41 13.956 18 12.499 18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 12.499 4.589 13.956 3.262 15.326Z"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="badge">3</span>
                    </button>

                    {{-- Notification Popup --}}
                    <div class="notification-popup" id="notificationPopup">
                        <div class="notification-header">
                            <h3>{{ __('user/home.notifications') }}</h3>
                            <button class="mark-read">{{ __('user/home.mark_all_read') }}</button>
                        </div>
                        <ul class="notification-list">
                            <li class="notification-item unread">
                                <div class="notification-icon order">
                                    📦
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">{{ __('user/home.order_shipped') }}</p>
                                    <p class="notification-text">{{ __('user/home.order_shipped_text') }}</p>
                                    <span
                                        class="notification-time">{{ __('user/home.minutes_ago', ['minutes' => 5]) }}</span>
                                </div>
                            </li>
                            <li class="notification-item unread">
                                <div class="notification-icon promo">
                                    🎉
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">{{ __('user/home.special_offer') }}</p>
                                    <p class="notification-text">{{ __('user/home.special_offer_text') }}</p>
                                    <span
                                        class="notification-time">{{ __('user/home.hours_ago', ['hours' => 2]) }}</span>
                                </div>
                            </li>
                            <li class="notification-item unread">
                                <div class="notification-icon system">
                                    ℹ️
                                </div>
                                <div class="notification-content">
                                    <p class="notification-title">{{ __('user/home.account_update') }}</p>
                                    <p class="notification-text">{{ __('user/home.account_update_text') }}</p>
                                    <span class="notification-time">{{ __('user/home.yesterday') }}</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <a href="{{ route('wishlist.index') }}" style="position: relative; display: inline-block;">
                    <button class="icon-btn" style="position: relative;">

                        {{-- Badge --}}
                        @if (!empty($wishlistIds))
                            <span class="wishlist-badge">{{ count($wishlistIds) }}</span>
                        @endif


                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M2 9.50004C2.00002 8.38724 2.33759 7.30062 2.96813 6.3837C3.59867 5.46678 4.49252 4.7627 5.53161 4.36444C6.5707 3.96618 7.70616 3.89248 8.78801 4.15308C9.86987 4.41368 10.8472 4.99632 11.591 5.82404C11.6434 5.88005 11.7067 5.92471 11.7771 5.95524C11.8474 5.98577 11.9233 6.00152 12 6.00152C12.0767 6.00152 12.1526 5.98577 12.2229 5.95524C12.2933 5.92471 12.3566 5.88005 12.409 5.82404C13.1504 4.99094 14.128 4.40341 15.2116 4.13964C16.2952 3.87588 17.4335 3.94839 18.4749 4.34752C19.5163 4.74666 20.4114 5.45349 21.0411 6.37394C21.6708 7.29439 22.0053 8.3848 22 9.50004C22 11.79 20.5 13.5 19 15L13.508 20.313C13.3217 20.527 13.0919 20.699 12.834 20.8173C12.5762 20.9357 12.296 20.9979 12.0123 20.9997C11.7285 21.0015 11.4476 20.9429 11.1883 20.8278C10.9289 20.7127 10.697 20.5437 10.508 20.332L5 15C3.5 13.5 2 11.8 2 9.50004Z"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </button>
                </a>

                <a href="{{ route('cart.index') }}" style="display: inline-block; position: relative;">
                    <button class="icon-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M8 22C8.55228 22 9 21.5523 9 21C9 20.4477 8.55228 20 8 20C7.44772 20 7 20.4477 7 21C7 21.5523 7.44772 22 8 22Z"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M19 22C19.5523 22 20 21.5523 20 21C20 20.4477 19.5523 20 19 20C18.4477 20 18 20.4477 18 21C18 21.5523 18.4477 22 19 22Z"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M2.04999 2.0498H4.04999L6.70999 14.4698C6.80757 14.9247 7.06066 15.3313 7.4257 15.6197C7.79074 15.908 8.24489 16.0602 8.70999 16.0498H18.49C18.9452 16.0491 19.3865 15.8931 19.741 15.6076C20.0956 15.3222 20.3421 14.9243 20.44 14.4798L22.09 7.0498H5.11999"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>

                    @if ($cartCount > 0)
                        <span
                            style="
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: #fff;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
        ">{{ $cartCount }}</span>
                    @endif
                </a>

                <a href="{{ route('setting.order') }}" style="display: inline-block; position: relative;">
                    <button class="icon-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M19 21V19C19 17.9391 18.5786 16.9217 17.8284 16.1716C17.0783 15.4214 16.0609 15 15 15H9C7.93913 15 6.92172 15.4214 6.17157 16.1716C5.42143 16.9217 5 17.9391 5 19V21"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path
                                d="M12 11C14.2091 11 16 9.20914 16 7C16 4.79086 14.2091 3 12 3C9.79086 3 8 4.79086 8 7C8 9.20914 9.79086 11 12 11Z"
                                stroke="#314158" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </a>
            </div>
        </div>

        {{-- Navigation Menu --}}
        <div class="nav-menu">
            <ul>
                <li><a href="{{ route('home') }}" class="active">{{ __('user/home.home') }}</a></li>
                <li><a href="{{ route('product.index') }}">{{ __('user/home.products') }}</a></li>
                <li><a href="{{ route('category.index') }}">{{ __('user/home.categories') }}</a></li>
                <li><a href="{{ route('Deal.index') }}">{{ __('user/home.deals') }}</a></li>
                <li><a href="{{ route('newarrivals.index') }}">{{ __('user/home.new_arrivals') }}</a></li>
            </ul>
        </div>
    </div>
</body>

</html>
