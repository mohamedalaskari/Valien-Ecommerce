@extends('user.layouts.app')

@section('content')
<div class="brand-show-page">
    <div class="brand-show-header">
        <h1 class="brand-show-title">{{ $brand->name }}</h1>
        <p class="brand-show-subtitle">
            {{ $products->total() }} منتج متاح
        </p>
    </div>

    {{-- Subcategories Filter --}}
    @if($subcategories->count() > 0)
        <div class="subcategories-filter mb-5">
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <!-- الكل -->
                <a href="{{ request()->fullUrlWithQuery(['subcategory' => null]) }}"
                   class="subcategory-pill {{ is_null($selectedSubcategory) ? 'active' : '' }}">
                    الكل ({{ $brand->products()->where('status', 'active')->count() }})
                </a>

                @foreach($subcategories as $subcat)
                    @php
                        $count = $subcat->products()->where('brand_id', $brand->id)->count();
                    @endphp
                    <a href="{{ request()->fullUrlWithQuery(['subcategory' => $subcat->slug]) }}"
                       class="subcategory-pill {{ $selectedSubcategory?->id == $subcat->id ? 'active' : '' }}">
                        {{ $subcat->name }} ({{ $count }})
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Products Grid --}}
    <div class="products-grid-wrapper">
        @if($products->count() > 0)
            <x-products-component
                :route1="route('cart.store')"
                :route2="route('wishlist.toggle')"
                :data="$products" />
        @else
            <div class="empty-state text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted mb-4"></i>
                <h3 class="text-muted mb-3">لا توجد منتجات متاحة حالياً</h3>
                <p class="text-muted">تحقق لاحقاً</p>
            </div>
        @endif
    </div>

    {{-- Pagination --}}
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

            <div class="pagination-info small text-muted mt-3 text-center">
                عرض {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}
                من أصل {{ $products->total() }} منتج
            </div>
        </div>
    @endif
</div>

<style>
    .brand-show-page {
        max-width: 1200px;
        margin: 0 auto;
        padding: 24px 16px 40px;
    }

    .brand-show-header {
        margin-bottom: 24px;
        text-align: center;
    }

    .brand-show-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 8px;
        color: #1f2937;
    }

    .brand-show-subtitle {
        font-size: 1.1rem;
        color: #6b7280;
        font-weight: 500;
    }

    .products-grid-wrapper {
        margin-top: 16px;
    }

    /* Subcategories Filter Pills */
    .subcategories-filter {
        padding: 20px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .subcategory-pill {
        padding: 10px 20px;
        background: #f3f4f6;
        border-radius: 999px;
        font-size: 15px;
        font-weight: 500;
        color: #374151;
        text-decoration: none;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .subcategory-pill:hover {
        background: #e5e7eb;
        transform: translateY(-2px);
    }

    .subcategory-pill.active {
        background: #fb2c36;
        color: white;
        box-shadow: 0 4px 12px rgba(255, 106, 0, 0.2);
    }

    /* Pagination */
    .custom-pagination-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .custom-pagination {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .custom-pagination-number,
    .custom-pagination-arrow {
        width: 44px;
        height: 44px;
        border: 2px solid #d1d5db;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        color: #374151;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .custom-pagination-number:hover:not(.active),
    .custom-pagination-arrow:hover:not(.disabled) {
        border-color: #ff6a00;
        color: #ff6a00;
        transform: translateY(-2px);
    }

    .custom-pagination-number.active {
        background: linear-gradient(135deg, #ff6a00, #f59e0b);
        color: white;
        border-color: #ff6a00;
    }

    .custom-pagination-arrow.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        border-color: #e5e7eb;
        color: #9ca3af;
    }

    @media (max-width: 768px) {
        .brand-show-title {
            font-size: 2rem;
        }

        .subcategory-pill {
            padding: 8px 16px;
            font-size: 14px;
        }

        .subcategories-filter .d-flex {
            gap: 10px;
            justify-content: flex-start;
            overflow-x: auto;
            padding-bottom: 10px;
        }

        .subcategories-filter::-webkit-scrollbar {
            display: none;
        }
    }
</style>
@endsection
