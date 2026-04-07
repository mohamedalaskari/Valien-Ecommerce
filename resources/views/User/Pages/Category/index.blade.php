@extends('user.layouts.app')

@section('content')
@vite(['resources/css/userlayout/category.css', 'resources/js/userlayout/category.js'])

    {{-- Mega Sale Section --}}
    <section class="mega-sale-section">
        <div class="mega-sale-banner">
            <img src="{{ asset('img/userHome/Container.png') }}" alt="Mega Sale Background" class="mega-sale-bg">

            <div class="mega-sale-overlay"></div>

            <div class="mega-sale-content">
                <span class="mega-sale-badge">
                    LIMITED TIME OFFER
                </span>

                <h1 class="mega-sale-title">
                    MEGA SALE
                </h1>

                <p class="mega-sale-subtitle">
                    Up to 70% OFF on selected items
                </p>

                <div class="mega-sale-timer-wrapper">
                    <x-counter-down class="mega-sale-timer" />
                </div>

                <a href="#products-section" class="mega-sale-btn">
                    See Offers Now
                </a>
            </div>
        </div>
    </section>

    {{-- Products Section --}}
    <section id="products-section" class="smart-watches-section py-5">
        {{-- Filter Bar --}}
        <form method="GET" action="{{ route('category.index') }}" id="filterForm">
            <div class="filter-bar">

                {{-- Category --}}
                <div class="filter-dropdown">
                    <button class="filter-btn" type="button" data-filter="category">
                        <span class="filter-text">
                            {{ $selectedCategory ? $selectedCategory->name : 'Smart watch type' }}
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="filter-menu" data-filter-menu="category">
                        <div class="filter-option" onclick="selectFilter('category_id', '')">
                            All Types
                        </div>
                        @foreach ($categories as $category)
                            <div class="filter-option {{ $categoryId == $category->id ? 'active' : '' }}"
                                onclick="selectFilter('category_id', '{{ $category->id }}')">
                                {{ $category->name }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Price --}}
                <div class="filter-dropdown">
                    <button class="filter-btn" type="button" data-filter="price">
                        <span class="filter-text">
                            @if ($minPrice || $maxPrice)
                                ${{ $minPrice ?? 0 }} - ${{ $maxPrice ?? '∞' }}
                            @else
                                Price
                            @endif
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="filter-menu price-menu" data-filter-menu="price">
                        <div class="price-inputs">
                            <div class="price-input-group">
                                <label>Min Price</label>
                                <input type="number" name="min_price_temp" value="{{ $minPrice }}" placeholder="0" min="0" class="price-input">
                            </div>
                            <div class="price-input-group">
                                <label>Max Price</label>
                                <input type="number" name="max_price_temp" value="{{ $maxPrice }}" placeholder="Any" min="0" class="price-input">
                            </div>
                        </div>
                        <button type="button" class="apply-price-btn" onclick="applyPrice()">
                            Apply
                        </button>
                    </div>
                </div>

                {{-- Review --}}
                <div class="filter-dropdown">
                    <button class="filter-btn" type="button" data-filter="review">
                        <span class="filter-text">
                            {{ $review ? $review . '+ Stars' : 'Review' }}
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="filter-menu" data-filter-menu="review">
                        <div class="filter-option" onclick="selectFilter('review', '')">
                            All Ratings
                        </div>
                        @for ($i = 5; $i >= 1; $i--)
                            <div class="filter-option {{ $review == $i ? 'active' : '' }}"
                                onclick="selectFilter('review', '{{ $i }}')">
                                <div class="stars-preview">
                                    @for ($j = 1; $j <= 5; $j++)
                                        <i class="bi bi-star-fill {{ $j <= $i ? 'active' : '' }}"></i>
                                    @endfor
                                </div>
                                {{ $i }}+ Stars
                            </div>
                        @endfor
                    </div>
                </div>



                {{-- Offer --}}
                <div class="filter-dropdown">
                    <button class="filter-btn" type="button" data-filter="offer">
                        <span class="filter-text">
                            {{ $offer ? 'With Offers' : 'Offer' }}
                        </span>
                        <i class="bi bi-chevron-down"></i>
                    </button>
                    <div class="filter-menu" data-filter-menu="offer">
                        <div class="filter-option" onclick="selectFilter('offer', '')">
                            All Products
                        </div>
                        <div class="filter-option {{ $offer ? 'active' : '' }}" onclick="selectFilter('offer', '1')">
                            Products with Offers
                        </div>
                    </div>
                </div>

                {{-- Clear All Filters --}}
                @if ($categoryId || $minPrice || $maxPrice || $review || $color || $offer)
                    <button type="button" class="filter-btn clear-all-btn" onclick="clearAllFilters()">
                        <span class="filter-text">Clear All</span>
                        <i class="bi bi-x-lg"></i>
                    </button>
                @else
                    <div class="filter-dropdown">
                        <button class="filter-btn" type="button" data-filter="all">
                            <span class="filter-text">All Filters</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="filter-menu all-filters-menu" data-filter-menu="all">
                            <div class="all-filters-notice">
                                Use the filters above to refine your search
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Hidden Inputs (اللي هتتبعت فعلياً) --}}
            <input type="hidden" name="category_id" id="category_id" value="{{ $categoryId }}">
            <input type="hidden" name="min_price" id="min_price" value="{{ $minPrice }}">
            <input type="hidden" name="max_price" id="max_price" value="{{ $maxPrice }}">
            <input type="hidden" name="review" id="review" value="{{ $review }}">
            <input type="hidden" name="color" id="color" value="{{ $color }}">
            <input type="hidden" name="offer" id="offer" value="{{ $offer ? '1' : '' }}">
        </form>

        <div class="container">
            {{-- Section Title --}}
            <h2 class="smart-title mb-4">
                Smart Watches For You
            </h2>

            {{-- Results Count --}}
            <div class="results-info mb-4 mt-3">
                <p class="text-muted small mb-0">
                    Showing <strong>{{ $products->firstItem() ?? 0 }}</strong> -
                    <strong>{{ $products->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $products->total() }}</strong> results
                </p>
            </div>

            {{-- Products Grid --}}
            <x-products-component
                :route1="route('cart.store')"
                :route2="route('wishlist.toggle')"
                :data="$products"
            />

            {{-- Custom Pagination --}}
            @if ($products->hasPages())
                <div class="custom-pagination-wrapper mt-5">
                    <div class="custom-pagination">
                        @if ($products->onFirstPage())
                            <span class="custom-pagination-arrow disabled">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="custom-pagination-arrow">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        @endif

                        @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if ($page == $products->currentPage())
                                <span class="custom-pagination-number active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="custom-pagination-number">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="custom-pagination-arrow next">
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
    </section>

    {{-- Weekly Popular Products Section --}}
    <section class="weekly-popular-section py-5">
        <div class="container">
            <h2 class="smart-title mb-4">Weekly Popular Products</h2>
            <x-products-component
                :route1="route('cart.store')"
                :route2="route('wishlist.toggle')"
                :data="$weeklyPopularProducts"
            />
        </div>
    </section>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle filter menus
        document.querySelectorAll('[data-filter]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const filterName = this.getAttribute('data-filter');
                const menu = document.querySelector(`[data-filter-menu="${filterName}"]`);

                // Close other menus
                document.querySelectorAll('.filter-menu').forEach(m => {
                    if (m !== menu) m.classList.remove('active');
                });

                // Toggle current
                if (menu) menu.classList.toggle('active');
            });
        });

        // Close on outside click
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.filter-dropdown')) {
                document.querySelectorAll('.filter-menu').forEach(menu => {
                    menu.classList.remove('active');
                });
            }
        });
    });

    function selectFilter(filterName, value) {
        const input = document.getElementById(filterName);
        if (input) {
            input.value = value;
            document.getElementById('filterForm').submit();
        }
    }

    function applyPrice() {
        const minTemp = document.querySelector('input[name="min_price_temp"]').value;
        const maxTemp = document.querySelector('input[name="max_price_temp"]').value;

        document.getElementById('min_price').value = minTemp || '';
        document.getElementById('max_price').value = maxTemp || '';

        document.getElementById('filterForm').submit();
    }

    function clearAllFilters() {
        window.location.href = window.location.pathname;
    }

    // Wishlist & Cart functions (من الـ products component)
    function toggleWishlist(productId) {
        event.preventDefault();
        event.stopPropagation();

        const btn = event.currentTarget;
        const icon = btn.querySelector('i');

        if (icon.classList.contains('bi-heart')) {
            icon.classList.remove('bi-heart');
            icon.classList.add('bi-heart-fill');
            btn.style.color = '#ff6b35';
        } else {
            icon.classList.remove('bi-heart-fill');
            icon.classList.add('bi-heart');
            btn.style.color = '';
        }
    }

    function addToCart(productId, event) {
        event.preventDefault();
        event.stopPropagation();

        const btn = event.currentTarget;
        const originalText = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-check-circle"></i> Added!';
        btn.style.background = '#10b981';
        btn.style.color = '#fff';
        btn.style.borderColor = '#10b981';

        setTimeout(() => {
            btn.disabled = false;
            btn.innerHTML = originalText;
            btn.style.background = '';
            btn.style.color = '';
            btn.style.borderColor = '';
        }, 2000);
    }
</script>
