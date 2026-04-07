@extends('user.layouts.app')

@section('content')
    <div class="brand-show-page container">
        {{-- Header --}}
        <div class="brand-show-header">
            <h1 class="brand-show-title">{{ $category->name ?? 'الفئة' }}</h1>
            <p class="brand-show-subtitle">
                {{ $products->total() }} منتج متاح
            </p>
        </div>

        {{-- Subcategories Filter --}}
        @if ($subcategories->count() > 0)
            <div class="subcategories-filter mb-4">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <!-- خيار الكل -->
                    <a href="{{ request()->fullUrlWithQuery(['subcategory' => null]) }}"
                        class="subcategory-pill {{ is_null($selectedSubcategory) ? 'active' : '' }}">
                        الكل
                        ({{ $category->subcategories()->withCount(['products' => function ($q) use ($category) {$q->where('category_id', $category->id);}])->get()->sum('products_count') }})
                    </a>

                    @foreach ($subcategories as $subcat)
                        @php
                            // عدد المنتجات في كل subcategory (لعرضه اختياري)
                            $productsCount = $subcat->products()->count();
                        @endphp
                        <a href="{{ request()->fullUrlWithQuery(['subcategory' => $subcat->slug]) }}"
                            class="subcategory-pill {{ $selectedSubcategory?->id == $subcat->id ? 'active' : '' }}">
                            {{ $subcat->name }} ({{ $productsCount }})
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Products --}}
        <div class="products-grid-wrapper">
            @if ($products->count() > 0)
                <x-products-component :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$products" />
            @else
                <div class="empty-state text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted mb-4"></i>
                    <h3 class="text-muted mb-3">لا توجد منتجات</h3>
                    <p class="text-muted mb-4">تحقق لاحقاً أو تصفح فئات أخرى</p>
                    <a href="{{ route('category.showall') }}" class="btn btn-primary">
                        عرض الفئات
                    </a>
                </div>
            @endif
        </div>

        {{-- Custom Pagination (يحتفظ بالفلتر تلقائياً بسبب app()->make('url')->current()) --}}
        @if ($products->hasPages())
            <div class="custom-pagination-wrapper">
                <div class="custom-pagination">
                    {{-- Previous --}}
                    @if ($products->onFirstPage())
                        <span class="custom-pagination-arrow disabled">
                            <i class="bi bi-chevron-left"></i>
                        </span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="custom-pagination-arrow">
                            <i class="bi bi-chevron-left"></i>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <span class="custom-pagination-number active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="custom-pagination-number">{{ $page }}</a>
                        @endif
                    @endforeach

                    {{-- Next --}}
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

                <div class="pagination-info small text-muted mt-2">
                    عرض {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}
                    من أصل {{ $products->total() }} نتيجة
                </div>
            </div>
        @endif
    </div>

    <style>
        .subcategories-filter {
        padding: 16px 0;
        border-bottom: 1px solid #e5e7eb;
    }

    .subcategory-pill {
        padding: 8px 16px;
        background: #f3f4f6;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        text-decoration: none;
        transition: all 0.2s;
    }

    .subcategory-pill:hover {
        background: #e5e7eb;
    }

    .subcategory-pill.active {
        background: #fb2c36;
        color: white;
    }
        .brand-show-page {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 16px;
        }

        .brand-show-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .brand-show-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 8px;
            text-transform: capitalize;
            color: #1f2937;
        }

        .brand-show-subtitle {
            font-size: 1.1rem;
            color: #6b7280;
            font-weight: 500;
        }

        .products-grid-wrapper {
            margin-top: 24px;
            margin-bottom: 40px;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .custom-pagination-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            margin: 40px 0;
        }

        .custom-pagination {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .custom-pagination-number {
            width: 44px;
            height: 44px;
            border: 2px solid #d1d5db;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            color: #374151;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            background: white;
            font-size: 14px;
        }

        .custom-pagination-number:hover:not(.active) {
            border-color: #ff6a00;
            color: #ff6a00;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.15);
        }

        .custom-pagination-number.active {
            background: linear-gradient(135deg, #ff6a00, #f59e0b);
            color: white;
            border-color: #ff6a00;
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
        }

        .custom-pagination-arrow {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 44px;
            height: 44px;
            border: 2px solid #d1d5db;
            border-radius: 50%;
            color: #374151;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            background: white;
            font-size: 16px;
        }

        .custom-pagination-arrow:hover:not(.disabled) {
            border-color: #ff6a00;
            color: #ff6a00;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 106, 0, 0.15);
        }

        .custom-pagination-arrow.disabled {
            border-color: #d1d5db !important;
            color: #d1d5db !important;
            cursor: default;
            opacity: 0.6;
        }

        .pagination-info {
            text-align: center;
        }

        @media (max-width: 768px) {
            .brand-show-page {
                padding: 24px 12px;
            }

            .brand-show-title {
                font-size: 2rem;
            }

            .custom-pagination-wrapper {
                gap: 12px;
            }
        }
    </style>
@endsection
