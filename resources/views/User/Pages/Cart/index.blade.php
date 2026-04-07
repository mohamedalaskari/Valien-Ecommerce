@extends('user.layouts.app')

@section('content')
    @vite('resources/css/userlayout/cart.css')
    <div class="shopping-cart-container" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
        <div class="cart-content">
            <!-- Left Section: Cart Items -->
            <div class="cart-items-section">
                <h1 class="cart-title">{{ __('Shopping Cart') }}</h1>

                @if ($cartItems->count() > 0)
                    <div class="cart-table-header">
                        <div class="header-product">{{ __('Product') }}</div>
                        <div class="header-quantity">{{ __('Quantity') }}</div>
                        <div class="header-price">{{ __('Price') }}</div>
                    </div>

                    @foreach ($cartItems as $item)
                        <div class="cart-item" data-id="{{ $item->id }}" data-price="{{ $item->product->final_price }}">
                            <div class="item-info">
                                <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}" class="item-image">

                                <div class="item-details">
                                    <h3 class="item-name">{{ $item->product->name }}</h3>

                                    {{-- ✅ عرض اللون المختار --}}
                                    @if ($item->selected_color)
                                        <p class="item-color">
                                            {{ __('Color') }}:
                                            <span class="color-preview"
                                                style="display: inline-block;
                                     width: 16px;
                                     height: 16px;
                                     background-color: #{{ $item->selected_color }};
                                     border-radius: 50%;
                                     vertical-align: middle;
                                     border: 1px solid #ddd;"></span>
                                            <span style="margin-left: 5px;">#{{ strtoupper($item->selected_color) }}</span>
                                        </p>
                                    @else
                                        <p class="item-color text-muted">
                                            {{ __('Color') }}: {{ __('Not selected') }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="item-quantity">
                                <button class="qty-btn minus" data-cart-id="{{ $item->id }}">−</button>
                                <input type="number" value="{{ $item->quantity }}" class="qty-input" readonly>
                                <button class="qty-btn plus" data-cart-id="{{ $item->id }}">+</button>
                            </div>

                            <div class="item-price-action">
                                <span class="item-price">
                                    ${{ number_format($item->product->final_price * $item->quantity, 2) }}
                                </span>
                                <button class="delete-btn" data-cart-id="{{ $item->id }}" title="{{ __('Delete') }}">
                                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none">
                                        <path
                                            d="M15.75 4.5L15.165 15.6C15.09 17.013 13.911 18 12.495 18H5.505C4.089 18 2.91 17.013 2.835 15.6L2.25 4.5M7.5 9V14.25M10.5 9V14.25M11.25 4.5V2.25C11.25 1.422 10.578 0.75 9.75 0.75H8.25C7.422 0.75 6.75 1.422 6.75 2.25V4.5M1.5 4.5H16.5"
                                            stroke="#9CA3AF" stroke-width="1.5" stroke-linecap="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach

                    <!-- Bottom Actions -->
                    <div class="cart-actions">
                        <button class="back-btn">{{ __('Back') }}</button>
                        <button class="remove-all-btn">{{ __('Remove all') }}</button>
                    </div>
                @else
                    <!-- Empty Cart Message -->
                    <div class="empty-cart-message">
                        <div class="empty-cart-icon">
                            <svg width="120" height="120" viewBox="0 0 120 120" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <!-- Background Circle -->
                                <circle cx="60" cy="60" r="58" fill="#F3F4F6" stroke="#E5E7EB"
                                    stroke-width="2" />

                                <!-- Shopping Cart -->
                                <path d="M30 35L35 35L40 60L75 60L80 40L42 40" stroke="#9CA3AF" stroke-width="3"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="45" cy="72" r="4" fill="#9CA3AF" />
                                <circle cx="70" cy="72" r="4" fill="#9CA3AF" />

                                <!-- Empty Box inside cart -->
                                <rect x="45" y="45" width="20" height="15" rx="2" stroke="#D1D5DB"
                                    stroke-width="2" fill="none" stroke-dasharray="3 3" />

                                <!-- Sad Face on the cart -->
                                <circle cx="55" cy="50" r="1.5" fill="#9CA3AF" />
                                <circle cx="63" cy="50" r="1.5" fill="#9CA3AF" />
                                <path d="M53 56C53 56 55 54 59 54C63 54 65 56 65 56" stroke="#9CA3AF" stroke-width="1.5"
                                    stroke-linecap="round" />

                                <!-- X mark indicating empty -->
                                <g opacity="0.6">
                                    <line x1="75" y1="28" x2="88" y2="41" stroke="#EF4444"
                                        stroke-width="3" stroke-linecap="round" />
                                    <line x1="88" y1="28" x2="75" y2="41" stroke="#EF4444"
                                        stroke-width="3" stroke-linecap="round" />
                                </g>
                            </svg>
                        </div>

                        <h3 class="empty-cart-title">{{ __('Your cart is empty') }}</h3>
                        <p class="empty-cart-description">{{ __('Add items to your cart to continue shopping') }}</p>

                        <a href="{{ url('/') }}" class="continue-shopping-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M3 3H5L5.4 5M7 13H17L21 5H5.4M7 13L5.4 5M7 13L5.70711 14.2929C5.07714 14.9229 5.52331 16 6.41421 16H17M17 16C15.8954 16 15 16.8954 15 18C15 19.1046 15.8954 20 17 20C18.1046 20 19 19.1046 19 18C19 16.8954 18.1046 16 17 16ZM9 18C9 19.1046 8.10457 20 7 20C5.89543 20 5 19.1046 5 18C5 16.8954 5.89543 16 7 16C8.10457 16 9 16.8954 9 18Z"
                                    stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ __('Continue Shopping') }}
                        </a>
                    </div>
                @endif
            </div>

            <!-- Right Section: Ordr Summary -->
            <div class="order-summary-section">
                <div class="coupon-box">
                    <h3 class="coupon-title">{{ __('Coupon Code') }}</h3>

                    @if (session('coupon_error'))
                        <p class="coupon-message error">{{ session('coupon_error') }}</p>
                    @endif

                    @if (session('coupon_success'))
                        <p class="coupon-message success">{{ session('coupon_success') }}</p>
                    @endif

                    <form action="{{ route('coupon.apply') }}" method="POST" class="coupon-form">
                        @csrf
                        <input type="text" name="code" placeholder="{{ __('Enter Your Coupon Code') }}"
                            class="coupon-input" value="{{ $couponData['code'] ?? '' }}">
                        <button class="apply-coupon-btn" type="submit">
                            {{ __('Apply Your Coupon') }}
                        </button>
                    </form>
                </div>

                <div class="order-summary-box">
                    <h3 class="summary-title">{{ __('Order Summary') }}</h3>

                    <div class="summary-row">
                        <span class="summary-label">{{ __('Subtotal') }}</span>
                        <span class="summary-value subtotal-value">
                            ${{ number_format($subtotal, 2) }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">{{ __('Discount') }}</span>
                        <span class="summary-value discount-value">
                            -${{ number_format($discount, 2) }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">{{ __('Delivery') }}</span>
                        <span class="summary-value delivery-value">
                            ${{ number_format($delivery, 2) }}
                        </span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">{{ __('Tax') }}</span>
                        <span class="summary-value tax-value">
                            ${{ number_format($tax, 2) }}
                        </span>
                    </div>

                    <div class="summary-total">
                        <span class="total-label">{{ __('Total') }}</span>
                        <span class="total-value">
                            ${{ number_format($total, 2) }}
                        </span>
                    </div>

                    <button class="checkout-btn"
                        @if ($cartItems->count() == 0) disabled @else
        onclick="window.location='{{ route('addresses.index') }}'" @endif>
                        {{ __('CHECK OUT') }}
                    </button>
                </div>
            </div>
        </div>
    </div>




    <!-- Top Products Section -->



    <!-- Cart JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (!document.querySelector('.shopping-cart-container')) {
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const isRTL = document.querySelector('.shopping-cart-container')?.getAttribute('dir') === 'rtl';

            const translations = {
                cartEmpty: isRTL ? 'سلة التسوق فارغة!' : 'Your cart is empty!',
                error: isRTL ? 'حدث خطأ، يرجى المحاولة مرة أخرى' : 'An error occurred, please try again',
                processing: isRTL ? 'جاري المعالجة...' : 'Processing...',
            };

            // ======== Quantity +/- ========
            document.querySelectorAll('.plus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('.cart-item');
                    const cartId = this.getAttribute('data-cart-id');
                    const input = row.querySelector('.qty-input');
                    const current = parseInt(input.value, 10) || 1;
                    const newQty = current + 1;
                    updateCartQuantity(cartId, newQty, row, input);
                });
            });

            document.querySelectorAll('.qty-btn.minus').forEach(btn => {
                btn.addEventListener('click', function() {
                    const row = this.closest('.cart-item');
                    const cartId = this.getAttribute('data-cart-id');
                    const input = row.querySelector('.qty-input');
                    const current = parseInt(input.value, 10) || 1;
                    if (current <= 1) return;
                    const newQty = current - 1;
                    updateCartQuantity(cartId, newQty, row, input);
                });
            });

            // ======== Delete single item ========
            function attachDeleteListeners() {
                document.querySelectorAll('.delete-btn').forEach(btn => {
                    btn.addEventListener('click', async function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const row = this.closest('.cart-item');
                        const cartId = this.getAttribute('data-cart-id');

                        deleteCartItem(cartId, row);
                    });
                });
            }

            attachDeleteListeners();

            // ======== Remove all ========
            const removeAllBtn = document.querySelector('.remove-all-btn');
            if (removeAllBtn) {
                removeAllBtn.addEventListener('click', async function(e) {
                    e.preventDefault();
                    e.stopPropagation();

                    clearCart();
                });
            }

            // ======== Back button ========
            const backBtn = document.querySelector('.back-btn');
            if (backBtn) {
                backBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    window.history.back();
                });
            }

            // ======== Apply coupon (Ajax) ========
            const couponForm = document.querySelector('.coupon-form');
            if (couponForm) {
                couponForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const codeInput = this.querySelector('input[name="code"]');
                    const code = codeInput.value.trim();
                    if (!code) {
                        showNotification(isRTL ? 'من فضلك أدخل كود الكوبون' : 'Please enter a coupon code',
                            'error');
                        return;
                    }

                    fetch("{{ route('coupon.apply') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({
                                code
                            }),
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (!data.success) {
                                showNotification(data.message || translations.error, 'error');
                                return;
                            }

                            if (data.totals) {
                                updateOrderSummary(data.totals);
                            }

                            showNotification(data.message, 'success');
                        })
                        .catch(err => {
                            console.error('Error:', err);
                            showNotification(translations.error, 'error');
                        });
                });
            }

            // ======== AJAX helpers ========
            function updateCartQuantity(cartId, quantity, row, input) {
                fetch("{{ route('cart.update') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({
                            cart_id: cartId,
                            quantity: quantity,
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            showNotification(data.message || translations.error, 'error');
                            return;
                        }

                        input.value = quantity;

                        const priceSpan = row.querySelector('.item-price');
                        if (priceSpan && data.totals?.item_total) {
                            priceSpan.textContent = '$' + data.totals.item_total;
                        }

                        updateOrderSummary(data.totals);
                        showNotification(data.message, 'success');
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        showNotification(translations.error, 'error');
                    });
            }

            function deleteCartItem(cartId, row) {
                fetch("{{ route('cart.remove') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            cart_id: cartId
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            showNotification(data.message || translations.error, 'error');
                            return;
                        }

                        row.style.transition = 'opacity 0.3s, transform 0.3s';
                        row.style.opacity = '0';
                        row.style.transform = isRTL ? 'translateX(-20px)' : 'translateX(20px)';

                        setTimeout(() => {
                            row.remove();
                            updateOrderSummary(data.totals);
                            checkEmptyCart();
                            showNotification(data.message, 'success');
                        }, 300);
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        showNotification(translations.error, 'error');
                    });
            }

            function clearCart() {
                fetch("{{ route('cart.clear') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) {
                            showNotification(data.message || translations.error, 'error');
                            return;
                        }

                        document.querySelectorAll('.cart-item').forEach(item => {
                            item.style.transition = 'opacity 0.3s';
                            item.style.opacity = '0';
                        });

                        setTimeout(() => {
                            location.reload();
                        }, 300);
                    })
                    .catch(err => {
                        console.error('Error:', err);
                        showNotification(translations.error, 'error');
                    });
            }

            function updateOrderSummary(totals) {
                if (!totals) return;

                const subtotalEl = document.querySelector('.subtotal-value');
                const discountEl = document.querySelector('.discount-value');
                const deliveryEl = document.querySelector('.delivery-value');
                const taxEl = document.querySelector('.tax-value');
                const totalEl = document.querySelector('.total-value');

                if (subtotalEl && totals.subtotal !== undefined) {
                    subtotalEl.textContent = '$' + totals.subtotal;
                }

                if (discountEl && totals.discount !== undefined) {
                    const val = parseFloat(totals.discount) || 0;
                    discountEl.textContent = val > 0 ? '-$' + totals.discount : '$0.00';
                }

                if (deliveryEl && totals.delivery !== undefined) {
                    deliveryEl.textContent = '$' + totals.delivery;
                }

                if (taxEl && totals.tax !== undefined) {
                    taxEl.textContent = '$' + totals.tax;
                }

                if (totalEl && totals.total !== undefined) {
                    totalEl.textContent = '$' + totals.total;
                }

                const checkoutBtn = document.querySelector('.checkout-btn');
                if (checkoutBtn && totals.total !== undefined) {
                    const isEmpty = parseFloat(totals.total) <= 0;
                    checkoutBtn.disabled = isEmpty;
                }
            }

            function checkEmptyCart() {
                const items = document.querySelectorAll('.cart-item');
                if (items.length === 0) {
                    location.reload();
                }
            }

            function showNotification(message, type = 'info') {
                const existing = document.querySelector('.cart-notification');
                if (existing) existing.remove();

                const notification = document.createElement('div');
                notification.className = `cart-notification cart-notification-${type}`;
                notification.textContent = message;
                notification.style.cssText = `
            position: fixed;
            top: 20px;
            ${isRTL ? 'right' : 'left'}: 50%;
            transform: translateX(-50%);
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 9999;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 90%;
            text-align: center;
            color: #fff;
            font-family: 'Cairo', sans-serif;
        `;

                if (type === 'success') {
                    notification.style.backgroundColor = '#16a34a';
                } else if (type === 'error') {
                    notification.style.backgroundColor = '#dc2626';
                } else {
                    notification.style.backgroundColor = '#2563eb';
                }

                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 300);
                }, 2500);
            }
        });
    </script>


@endsection
