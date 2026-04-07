@extends('user.layouts.app')

@section('title', 'تفاصيل المنتج')

@section('content')
    @vite(['resources/css/userlayout/productDetails.css', 'resources/js/userlayout/productDetails.js'])
    <div class="product-container">
        <div class="product-grid">

            <!-- LEFT SIDE: Images مع دعم Colors JSON -->
            <div class="product-gallery-wrap">
                <div class="main-image-box">
                    @php
                        $defaultImage = 'https://placeholder.pics/svg/800x600/DEDEDE/555555/No%20Image';
                        $firstImage = null;

                        // ✅ استخراج أول صورة من images JSON حسب اللون الأول
                        if (is_array($product->images) && count($product->images)) {
                            $firstColor = array_key_first($product->images);
                            $firstImage = $product->images[$firstColor][0] ?? null;
                        }
                    @endphp
                    <img id="mainImage" src="{{ $firstImage ? asset('storage/' . $firstImage) : $defaultImage }}"
                        alt="{{ $product->name }}" style="display: block;">

                    @if ($product->has_video && $product->video)
                        <video id="mainVideo" controls style="display: none; width: 100%; height: 100%; object-fit: cover;">
                            <source src="{{ asset('storage/' . $product->video) }}" type="video/mp4">
                            المتصفح لا يدعم تشغيل الفيديو
                        </video>
                    @endif
                </div>

                <div class="thumbnails-row">
                    @php
                        $productImages = $product->images ?? [];
                        $currentColor = array_key_first($productImages);
                    @endphp

                    @if (!empty($productImages) && is_array($productImages))
                        {{-- Color Thumbnails --}}
                        @foreach ($productImages as $color => $images)
                            @if (count($images) > 0)
                                <div class="thumb-box color-thumb {{ $loop->first ? 'active' : '' }}"
                                    data-color="{{ $color }}" data-index="0">
                                    <div class="color-indicator" style="background-color: #{{ $color }}"></div>
                                    <img src="{{ asset('storage/' . $images[0]) }}" alt="Color #{{ $color }}">
                                </div>
                            @endif
                        @endforeach
                    @else
                        <div class="thumb-box active" data-index="0">
                            <img src="https://via.placeholder.com/200x200?text=No+Image" alt="No Image">
                        </div>
                    @endif

                    @if ($product->has_video)
                        <div class="thumb-box video-thumb" data-index="video">
                            <i class="bi bi-play-circle"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT SIDE: Product Details -->
            <div class="product-details">
                <h1 class="product-title">{{ $product->name }}</h1>

                {{-- Rating --}}
                <div class="product-rating">
                    @php
                        $avgRating = $product->average_rating ?? 0;
                        $fullStars = floor($avgRating);
                        $hasHalfStar = $avgRating - $fullStars >= 0.5;
                    @endphp

                    <span class="stars">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $fullStars)
                                ★
                            @elseif($i == $fullStars + 1 && $hasHalfStar)
                                <span class="half">★</span>
                            @else
                                <span class="empty">☆</span>
                            @endif
                        @endfor
                    </span>
                    <span class="rating-count">
                        ({{ $product->reviews_count ?? 0 }} تقييم)
                    </span>
                </div>

                {{-- Price --}}
                <div class="product-price-section">
                    <div class="price-main">
                        {{ number_format($product->final_price, 2) }} ج.م
                    </div>
                    @if ($product->has_discount)
                        <div class="old-price">
                            <del>{{ number_format($product->price, 2) }}</del>
                        </div>
                        <div class="discount-badge">
                            {{ round((($product->price - $product->final_price) / $product->price) * 100) }}% خصم
                        </div>
                    @endif
                    <div class="price-installment">
                        {{ __('user/productdetails.installment') }}
                    </div>
                </div>

                {{-- Description --}}
                <div class="product-description">
                    {!! $product->description ?: '<span class="muted-text">' . __('user/productdetails.no_description') . '</span>' !!}
                </div>

                {{-- Colors من JSON images --}}
                <div class="section-label">{{ __('user/productdetails.choose_color') }}</div>
                @if (is_array($product->images) && count($product->images))
                    <div class="color-options">
                        @foreach (array_keys($product->images) as $color)
                            @if (count($product->images[$color]) > 0)
                                <div class="color-circle {{ $loop->first ? 'active' : '' }}"
                                    style="background-color: #{{ $color }};" data-color="{{ $color }}">
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="no-colors">
                        <span class="muted-text">{{ __('user/productdetails.no_colors') }}</span>
                    </div>
                @endif

                {{-- Action Buttons --}}
                <div class="action-buttons">
                    @if ($product->stock > 0)
                        <button type="button" class="btn btn-primary"
                            onclick="window.location='{{ route('addresses.index') }}'">
                            {{ __('user/productdetails.buy_now') }}
                        </button>
                        <button type="button" class="btn btn-secondary add-to-cart" data-product-id="{{ $product->id }}"
                            data-url="{{ route('cart.store') }}">
                            <i class="bi bi-cart-plus"></i>
                            {{ __('user/productdetails.add_to_cart') }}
                        </button>
                    @else
                        <button class="btn btn-disabled" disabled>
                            {{ __('user/productdetails.not_available') }}
                        </button>
                    @endif
                </div>

                {{-- Info Cards --}}
                <div class="info-cards">
                    {{-- نفس الكود اللي موجود --}}
                </div>
            </div>
        </div>

        {{-- TABS SECTION --}}
        <div class="product-tabs-section">
            <div class="tabs-header">
                <button class="tab-btn active" data-tab="details">{{ __('user/productdetails.tab_details') }}</button>
                <button class="tab-btn" data-tab="reviews">{{ __('user/productdetails.tab_reviews') }}</button>
                <button class="tab-btn" data-tab="discussion">{{ __('user/productdetails.tab_discussion') }}</button>
            </div>

            <div class="tabs-content">
                {{-- Details Tab --}}
                <div class="tab-panel active" id="tab-details">
                    <div class="specifications-wrapper">
                        <h2 class="spec-title">{{ __('user/productdetails.spec_title') }}</h2>

                        {{-- General --}}
                        <div class="spec-section">
                            <h3>{{ __('user/productdetails.general') }}</h3>
                            <div class="spec-table">
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.brand') }}</div>
                                    <div class="spec-value">
                                        {{ $product->brand?->name ?? __('user/productdetails.no_brand') }}</div>
                                </div>
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.model') }}</div>
                                    <div class="spec-value">{{ $product->slug ?? __('user/productdetails.no_model') }}
                                    </div>
                                </div>
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.color') }}</div>
                                    <div class="spec-value">
                                        @if (is_array($product->images) && count($product->images))
                                            {{ count(array_keys($product->images)) }} لون متاح
                                        @else
                                            {{ __('user/productdetails.as_given_image') }}
                                        @endif
                                    </div>
                                </div>
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.stock') }}</div>
                                    <div class="spec-value">
                                        {{ $product->stock > 0 ? $product->stock : __('user/productdetails.out_of_stock') }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Product Details --}}
                        <div class="spec-section">
                            <h3>{{ __('user/productdetails.product_details') }}</h3>
                            <div class="spec-table">
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.category') }}</div>
                                    <div class="spec-value">
                                        {{ $product->subcategory?->category?->name ?? __('user/productdetails.no_category') }}
                                    </div>
                                </div>
                                <div class="spec-row">
                                    <div class="spec-label">{{ __('user/productdetails.created_at') }}</div>
                                    <div class="spec-value">{{ $product->created_at?->format('Y-m-d') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Reviews Tab --}}
                <div class="tab-panel" id="tab-reviews">
                    <div class="reviews-container">
                        {{-- Rating Summary --}}
                        <div class="rating-summary">
                            <div class="overall-rating">
                                <div class="rating-number">{{ number_format($product->average_rating ?? 0, 1) }}</div>
                                {{-- Stars --}}
                            </div>
                            {{-- Rating Bars --}}
                            <div class="rating-bars">
                                @foreach ([5, 4, 3, 2, 1] as $star)
                                    <div class="rating-bar-item">
                                        <span class="bar-label">{{ $star }}</span>
                                        <div class="bar-track">
                                            <div class="bar-fill" style="width: {{ $ratingPercentages[$star] ?? 0 }}%;">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Reviews List --}}
                        <div class="reviews-list">
                            @forelse ($product->reviews as $review)
                                {{-- Review Item --}}
                            @empty
                                <div class="empty-state">{{ __('user/productdetails.no_reviews') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Discussion Tab --}}
                <div class="tab-panel" id="tab-discussion">
                    <div class="empty-state">{{ __('user/productdetails.no_discussion') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Sections --}}
    @if (isset($topProductsToday) && $topProductsToday->count())
        <section class="top-products-today">
            <x-products-component title="Top Products Today" :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$topProductsToday" />
        </section>
    @endif

    @if (isset($weeklyPopularProducts) && $weeklyPopularProducts->count())
        <section class="weekly-popular-section py-5">
            <x-products-component title="Weekly Popular Products" :route1="route('cart.store')" :route2="route('wishlist.toggle')" :data="$weeklyPopularProducts" />
        </section>
    @endif

    {{-- JavaScript للتحكم في الصور والفيديو --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mainImage = document.getElementById('mainImage');
            const mainVideo = document.getElementById('mainVideo');
            const colorCircles = document.querySelectorAll('.color-circle');
            const colorThumbs = document.querySelectorAll('.color-thumb');
            const videoThumb = document.querySelector('.video-thumb');

            // بيانات الصور من PHP
            const productImages = @json($product->images ?? []);
            let currentColor = '{{ array_key_first($product->images ?? []) }}';

            // عند الضغط على اللون
            colorCircles.forEach(circle => {
                circle.addEventListener('click', function() {
                    const selectedColor = this.getAttribute('data-color');
                    currentColor = selectedColor;

                    // إزالة active من كل الألوان
                    colorCircles.forEach(c => c.classList.remove('active'));
                    this.classList.add('active');

                    // إخفاء الفيديو وإظهار الصورة
                    if (mainVideo) {
                        mainVideo.style.display = 'none';
                        mainVideo.pause();
                    }
                    mainImage.style.display = 'block';

                    // تغيير الصورة الرئيسية لأول صورة من اللون المختار
                    if (productImages[selectedColor] && productImages[selectedColor].length > 0) {
                        mainImage.src = "{{ asset('storage/') }}/" + productImages[selectedColor][0];
                    }

                    // تحديث الـ thumbnails للون المختار
                    updateThumbnails(selectedColor);
                });
            });

            // دالة تحديث الـ thumbnails
            function updateThumbnails(color) {
                const thumbnailsRow = document.querySelector('.thumbnails-row');

                // إزالة كل الـ thumbnails القديمة (ماعدا الفيديو)
                const oldThumbs = thumbnailsRow.querySelectorAll('.color-thumb');
                oldThumbs.forEach(thumb => thumb.remove());

                // إضافة thumbnails جديدة للون المختار
                if (productImages[color] && productImages[color].length > 0) {
                    productImages[color].forEach((image, index) => {
                        const thumbDiv = document.createElement('div');
                        thumbDiv.className = 'thumb-box color-thumb' + (index === 0 ? ' active' : '');
                        thumbDiv.setAttribute('data-color', color);
                        thumbDiv.setAttribute('data-index', index);

                        const colorIndicator = document.createElement('div');
                        colorIndicator.className = 'color-indicator';
                        colorIndicator.style.backgroundColor = '#' + color;

                        const img = document.createElement('img');
                        img.src = "{{ asset('storage/') }}/" + image;
                        img.alt = 'Color #' + color;

                        thumbDiv.appendChild(colorIndicator);
                        thumbDiv.appendChild(img);

                        // إضافة event listener للضغط على الصورة المصغرة
                        thumbDiv.addEventListener('click', function() {
                            document.querySelectorAll('.thumb-box').forEach(t => t.classList.remove('active'));
                            this.classList.add('active');

                            if (mainVideo) {
                                mainVideo.style.display = 'none';
                                mainVideo.pause();
                            }
                            mainImage.style.display = 'block';
                            mainImage.src = img.src;
                        });

                        // إضافة قبل الفيديو إذا كان موجود
                        if (videoThumb) {
                            thumbnailsRow.insertBefore(thumbDiv, videoThumb);
                        } else {
                            thumbnailsRow.appendChild(thumbDiv);
                        }
                    });
                }
            }

            // عند الضغط على الفيديو
            if (videoThumb && mainVideo) {
                videoThumb.addEventListener('click', function() {
                    document.querySelectorAll('.thumb-box').forEach(t => t.classList.remove('active'));
                    this.classList.add('active');

                    mainImage.style.display = 'none';
                    mainVideo.style.display = 'block';
                    mainVideo.play();
                });
            }
        });
    </script>
@endsection
