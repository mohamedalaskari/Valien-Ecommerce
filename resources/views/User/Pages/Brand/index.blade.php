@extends('user.layouts.app')

@section('content')
    <section class="brands-section">
        <div class="brands-container">
            <div class="brands-header">
                <h2 class="brands-title">{{ __('user/home.choose_by_brand') }}</h2>
            </div>

            <div class="brands-grid">
                @foreach ($Brands as $brand)
                    <a href="{{ route('brand.show', $brand->id) }}" class="brand-card">
                        <div class="brand-card-inner">
                            <div class="brand-logo">
                                @if ($brand->logo)
                                    <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                                @else
                                    <span class="brand-logo-placeholder">
                                        {{ strtoupper(substr($brand->name, 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="brand-info">
                                <h3 class="brand-name">{{ $brand->name }}</h3>
                                <p class="brand-items">
                                    include {{ $brand->products_count }} item
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($Brands->hasPages())
                <div class="custom-pagination-wrapper mt-5">
                    <div class="custom-pagination">
                        {{-- Previous Button --}}
                        @if ($Brands->onFirstPage())
                            <span class="custom-pagination-arrow disabled">
                                <i class="bi bi-chevron-left"></i>
                            </span>
                        @else
                            <a href="{{ $Brands->previousPageUrl() }}" class="custom-pagination-arrow">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($Brands->getUrlRange(1, $Brands->lastPage()) as $page => $url)
                            @if ($page == $Brands->currentPage())
                                <span class="custom-pagination-number active">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="custom-pagination-number">{{ $page }}</a>
                            @endif
                        @endforeach

                        {{-- Next Button --}}
                        @if ($Brands->hasMorePages())
                            <a href="{{ $Brands->nextPageUrl() }}" class="custom-pagination-arrow next">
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

    <style>
        .brands-section {
            padding: 32px 0;
        }

        .brands-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .brands-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .brands-title {
            font-size: 22px;
            font-weight: 600;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .brand-card {
            text-decoration: none;
            color: inherit;
        }

        .brand-card-inner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid #f3f4f6;
            box-shadow: 0 0 0 1px #f3f4f6;
        }

        .brand-logo {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-logo-placeholder {
            font-size: 14px;
            font-weight: 600;
            color: #6b7280;
        }

        .brand-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            text-transform: lowercase;
        }

        .brand-items {
            font-size: 12px;
            color: #9ca3af;
        }

        /* Custom Pagination (نفس اللي عندك) */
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
            width: 60px;
            height: 60px;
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
            width: 60px;
            height: 60px;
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

        @media (max-width: 768px) {
            .brands-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
    </style>
@endsection
