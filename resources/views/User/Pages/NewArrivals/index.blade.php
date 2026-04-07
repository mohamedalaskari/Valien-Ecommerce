@extends('user.layouts.app')

@section('content')
    <div class="products-page">
        <!-- Header with Categories and Filter Button -->
        <div class="products-header">
            <div class="category-tabs">
                <button class="category-tab {{ request('category', 'all') === 'all' ? 'active' : '' }}" data-category="all">
                    All Products
                </button>

                @foreach ($categories as $category)
                    <button
                        class="category-tab {{ (string) request('category') === (string) $category->id ? 'active' : '' }}"
                        data-category="{{ $category->id }}">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>

            <button class="filters-btn" id="toggleMobileFilters">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="4" y1="21" x2="4" y2="14"></line>
                    <line x1="4" y1="10" x2="4" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12" y2="3"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                    <line x1="20" y1="12" x2="20" y2="3"></line>
                    <line x1="1" y1="14" x2="7" y2="14"></line>
                    <line x1="9" y1="8" x2="15" y2="8"></line>
                    <line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
                Filters
            </button>
        </div>

        <!-- Main Content: Filter + Products -->
        <div class="products-content">
            <!-- Price Filter Sidebar -->
            <div class="price-filter-sidebar" id="priceFilterSidebar">
                <div class="filter-title">
                    <span>Price Range</span>
                    <span class="reset-filter" id="resetPrice">Reset</span>
                </div>

                <div class="price-inputs">
                    <div class="price-input">
                        <label>Min Price</label>
                        <input type="number" id="minPrice" placeholder="200" value="{{ request('min_price', 200) }}">
                    </div>
                    <span class="price-divider">—</span>
                    <div class="price-input">
                        <label>Max Price</label>
                        <input type="number" id="maxPrice" placeholder="800" value="{{ request('max_price', 10000) }}">
                    </div>
                </div>

                <div class="price-slider">
                    <div class="slider-track">
                        <div class="slider-range" id="sliderRange"></div>
                    </div>
                    <div class="slider-handles">
                        <div class="slider-handle" id="minHandle"></div>
                        <div class="slider-handle" id="maxHandle"></div>
                    </div>
                </div>

                <button class="set-price-btn" id="setPriceBtn">Apply Filter</button>
            </div>

            <!-- Products Grid -->
            <div class="products-grid-wrapper">
                <x-products-component :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$products" />
            </div>
        </div>

        <!-- Pagination at the bottom of the page -->
        @if ($products->hasPages())
            <div class="custom-pagination-wrapper mt-5">
                <div class="custom-pagination">
                    {{-- Previous Button --}}
                    @if ($products->onFirstPage())
                        <span class="custom-pagination-arrow disabled">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $products->appends(request()->query())->previousPageUrl() }}"
                            class="custom-pagination-arrow">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @php
                            $pageUrl = $products->appends(request()->query())->url($page);
                        @endphp

                        @if ($page == $products->currentPage())
                            <span class="custom-pagination-number active">{{ $page }}</span>
                        @else
                            <a href="{{ $pageUrl }}" class="custom-pagination-number">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next Button --}}
                    @if ($products->hasMorePages())
                        <a href="{{ $products->appends(request()->query())->nextPageUrl() }}"
                            class="custom-pagination-arrow next">
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    @else
                        <span class="custom-pagination-arrow next disabled">
                            <i class="bi bi-chevron-right"></i>
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <style>
        /* Custom Pagination */
        .custom-pagination-wrapper {
            display: flex;
            justify-content: center;
            margin: 30px 0;
        }

        .custom-pagination {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .custom-pagination-number {
            width: 40px;
            height: 40px;
            border: 2px solid #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            color: #555;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
        }

        .custom-pagination-number:hover {
            border-color: #ff6a00;
            color: #ff6a00;
        }

        .custom-pagination-number.active {
            background-color: #ff6a00;
            color: #fff;
            border-color: #ff6a00;
            cursor: default;
        }

        .custom-pagination-arrow {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 40px;
            height: 40px;
            border: 2px solid #ccc;
            border-radius: 50%;
            color: #555;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
        }

        .custom-pagination-arrow:hover {
            border-color: #ff6a00;
            color: #ff6a00;
        }

        .custom-pagination-arrow.disabled {
            border-color: #ccc !important;
            color: #ccc !important;
            cursor: default;
        }

        .custom-pagination-arrow.next {
            margin-left: 5px;
        }
    </style>

    @vite(['resources/css/userlayout/product.css', 'resources/js/userlayout/product.js'])

@endsection
