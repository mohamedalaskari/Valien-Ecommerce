<div class="offers-container">
    <h2 class="offers-title">{{ $title }}</h2>

    <div class="offers-grid">
        @forelse($products as $product)
            <div class="product-card">
                @if ($product->discount_price)
                    @php
                        $discountPercent = round(
                            (($product->price - $product->discount_price) / $product->price) * 100,
                        );
                    @endphp
                    <span class="discount-badges">-{{ $discountPercent }}%</span>
                @endif
                @php
                    $isInWishlist = $product->is_wished ?? false;
                @endphp
                <button class="wishlist-btn {{ $isInWishlist ? 'active' : '' }}" data-url="{{ $route2 }}"
                    data-product-id="{{ $product->id }}">
                    <i class="bi {{ $isInWishlist ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                </button>

                <div class="product-image"
                    onclick="window.location.href='{{ route('product.details.index', $product->id) }}'">
                    @php
                        // ✅ SAFE JSON parsing مع validation كامل
                        $images = [];
                        if (is_string($product->images) && !empty(trim($product->images))) {
                            $decoded = json_decode($product->images, true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                $images = $decoded;
                            }
                        } elseif (is_array($product->images)) {
                            $images = $product->images;
                        }

                        // ✅ SAFE first image and color
                        $firstImage = 'img/userHome/default-img.png';
                        $firstColor = null;
                        if (is_array($images) && !empty($images)) {
                            $firstColor = array_key_first($images);
                            if (is_array($images[$firstColor] ?? []) && !empty($images[$firstColor])) {
                                $firstImage = Storage::url($images[$firstColor][0]);
                            }
                        }
                    @endphp

                    <img src="{{ $firstImage }}" alt="{{ $product->name }}" class="product-main-image">
                </div>

                <div class="product-info">
                    <h3 class="product-name">{{ $product->name }}</h3>
                    <p class="product-brand">{{ $product->brand->name ?? 'Unknown Brand' }}</p>

                    {{-- ✅ SAFE Colors section with selection --}}
                    @if (is_array($images) && count($images) > 0)
                        <div class="product-colors" data-product-id="{{ $product->id }}">
                            @foreach ($images as $color => $colorImages)
                                @php
                                    $hasImages = is_array($colorImages) && count($colorImages) > 0;
                                @endphp
                                @if ($hasImages)
                                    <div class="color-circle {{ $loop->first ? 'active' : '' }}"
                                        style="background-color: #{{ $color }};"
                                        data-color="{{ $color }}"
                                        data-image="{{ Storage::url($colorImages[0]) }}" title="#{{ $color }}">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    {{-- التقييمات --}}
                    @php
                        $avgRating = $product->average_rating ?? 0;
                        $fullStars = floor($avgRating);
                        $halfStar = $avgRating - $fullStars >= 0.5;
                        $reviewCount = $product->reviews_count ?? 0;
                    @endphp
                    <div class="product-rating">
                        <div class="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $fullStars)
                                    <i class="bi bi-star-fill"></i>
                                @elseif ($i == $fullStars + 1 && $halfStar)
                                    <i class="bi bi-star-half"></i>
                                @else
                                    <i class="bi bi-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-count">({{ $reviewCount }})</span>
                    </div>

                    <div class="product-footer">
                        @if ($product->discount_price)
                            <div class="price-wrapper">
                                <span class="product-price">
                                    ${{ number_format($product->discount_price, 2) }}
                                </span>
                                <span class="product-price-old text-muted text-decoration-line-through small ms-2">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                            </div>
                        @else
                            <span class="product-price">
                                ${{ number_format($product->price, 2) }}
                            </span>
                        @endif
                        <button class="add-to-cart-btn" data-product-id="{{ $product->id }}"
                            data-url="{{ $route1 }}" data-selected-color="{{ $firstColor }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                    viewBox="0 0 23 23" fill="none">
                                    <path
                                        d="M3.83536 15.8338C3.02707 12.6878 2.62293 11.1157 3.47173 10.0578C4.32053 9 5.98704 9 9.31912 9H13.6809C17.0139 9 18.6795 9 19.5283 10.0578C20.3771 11.1157 19.9729 12.6887 19.1646 15.8338C18.6503 17.8348 18.394 18.8349 17.6272 19.4179C16.8603 20 15.8005 20 13.6809 20H9.31912C7.19948 20 6.13965 20 5.37281 19.4179C4.60597 18.8349 4.34879 17.8348 3.83536 15.8338Z"
                                        stroke="#0A0A0A" stroke-width="0.958217" />
                                    <path
                                        d="M18 9L17.3373 6.63182C17.0816 5.71818 16.9537 5.26182 16.6915 4.91727C16.43 4.57497 16.0748 4.31127 15.6667 4.15636C15.256 4 14.7707 4 13.8 4M4 9L4.66267 6.63182C4.9184 5.71818 5.04627 5.26182 5.30853 4.91727C5.57003 4.57497 5.92518 4.31127 6.33333 4.15636C6.744 4 7.22933 4 8.2 4"
                                        stroke="#0A0A0A" stroke-width="0.958217" />
                                    <path
                                        d="M9 4C9 3.73478 9.10536 3.48043 9.29289 3.29289C9.48043 3.10536 9.73478 3 10 3H14C14.2652 3 14.5196 3.10536 14.7071 3.29289C14.8946 3.48043 15 3.73478 15 4C15 4.26522 14.8946 4.51957 14.7071 4.70711C14.5196 4.89464 14.2652 5 14 5H10C9.73478 5 9.48043 4.89464 9.29289 4.70711C9.10536 4.51957 9 4.26522 9 4Z"
                                        stroke="#0A0A0A" stroke-width="0.958217" />
                                    <path d="M8 12V16M16 12V16M12 12V16" stroke="#0A0A0A" stroke-width="0.958217"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            <span>{{ __('user/home.add_to_cart') }}</span>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-products">
                <p>{{ __('user/home.no_products_available') }}</p>
            </div>
        @endforelse
    </div>
</div>

<div id="toast-container"></div>

@vite(['resources/css/userlayout/component-product.css', 'resources/js/userlayout/component-product.js'])
