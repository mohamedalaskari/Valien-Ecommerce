@extends('user.layouts.app')

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
            background: #f8f9fa;
        }

        .content-area {
            flex: 1;
            padding: 32px 40px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto 32px;
        }

        .order-details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .order-details-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
        }

        .order-meta {
            font-size: 13px;
            color: #6B7280;
            margin-top: 4px;
        }

        .back-link {
            font-size: 13px;
            color: #4F46E5;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s;
        }

        .back-link:hover {
            color: #4338CA;
        }

        .back-link svg {
            width: 16px;
            height: 16px;
        }

        .order-details-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1.3fr);
            gap: 20px;
            align-items: flex-start;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            padding: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .card-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .card-subtitle {
            font-size: 13px;
            color: #6B7280;
            margin-top: 2px;
        }

        .badge-status {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge-status.pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-status.processing {
            background: #E0F2FE;
            color: #075985;
        }

        .badge-status.shipped {
            background: #E0E7FF;
            color: #3730A3;
        }

        .badge-status.delivered {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-status.cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .order-items-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .order-item-row {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }

        .order-item-img {
            width: 70px;
            height: 70px;
            min-width: 70px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .order-item-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-img svg {
            width: 32px;
            height: 32px;
            color: #D1D5DB;
        }

        .order-item-info {
            flex: 1;
            min-width: 0;
        }

        .order-item-title {
            font-size: 14px;
            color: #111827;
            margin-bottom: 4px;
            font-weight: 500;
            word-wrap: break-word;
        }

        .order-item-meta {
            font-size: 13px;
            color: #6B7280;
            margin-bottom: 6px;
        }

        .order-item-price {
            font-size: 14px;
            color: #111827;
            font-weight: 600;
        }

        .divider {
            border: none;
            border-top: 1px solid #F3F4F6;
            margin: 16px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            margin-bottom: 8px;
            gap: 12px;
        }

        .summary-row span:first-child {
            color: #6B7280;
        }

        .summary-row span:last-child {
            color: #111827;
            font-weight: 500;
            text-align: right;
        }

        .summary-row.total {
            margin-top: 4px;
        }

        .summary-row.total span:first-child {
            font-weight: 600;
            color: #111827;
        }

        .summary-row.total span:last-child {
            font-size: 18px;
            font-weight: 700;
        }

        .address-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #9CA3AF;
            margin-bottom: 6px;
            letter-spacing: 0.05em;
            font-weight: 500;
        }

        .address-block,
        .receiver-block {
            font-size: 14px;
            color: #374151;
            line-height: 1.6;
        }

        /* Tablet */
        @media (max-width: 991px) {
            .dashboard-wrapper {
                flex-direction: column;
            }

            .content-area {
                padding: 24px 16px;
            }

            .order-details-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }
        }

        /* Mobile */
        @media (max-width: 640px) {
            .content-area {
                padding: 20px 16px 24px;
            }

            .order-details-header {
                margin-bottom: 20px;
            }

            .order-details-title {
                font-size: 20px;
            }

            .order-meta {
                font-size: 12px;
            }

            .card {
                padding: 16px;
                border-radius: 12px;
            }

            .order-item-img {
                width: 60px;
                height: 60px;
                min-width: 60px;
            }

            .order-item-img svg {
                width: 28px;
                height: 28px;
            }

            .order-item-row {
                gap: 12px;
            }

            .order-item-title {
                font-size: 13px;
            }

            .order-item-meta {
                font-size: 12px;
            }

            .order-item-price {
                font-size: 13px;
            }

            .summary-row {
                font-size: 13px;
            }

            .summary-row.total span:last-child {
                font-size: 16px;
            }

            .address-block,
            .receiver-block {
                font-size: 13px;
            }

            .back-link {
                font-size: 12px;
            }
        }

        @media (max-width: 400px) {
            .card {
                padding: 14px;
            }

            .order-item-img {
                width: 55px;
                height: 55px;
                min-width: 55px;
            }

            .badge-status {
                font-size: 11px;
                padding: 3px 8px;
            }
        }

        .page-footer {
            background: white;
            border-top: 1px solid #E5E7EB;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6B7280;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-nav {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-nav a {
            color: #6B7280;
            text-decoration: none;
            transition: color 0.2s ease;
            font-size: 13px;
        }

        .footer-nav a:hover {
            color: #4F46E5;
        }
    </style>

    <div class="dashboard-wrapper">
        @include('user.layouts.sidebar')

        <main class="content-area">
            <div class="order-details-header">
                <div>
                    <div class="order-details-title">
                        Order #{{ str_pad($order->id, 10, '0', STR_PAD_LEFT) }}
                    </div>
                    <div class="order-meta">
                        Placed on {{ $order->created_at?->format('M d, Y H:i') }} ·
                        Payment: {{ ucfirst($order->payment_method) }}
                    </div>
                </div>
                <a href="{{ route('setting.order') }}" class="back-link">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                    Back to orders
                </a>
            </div>

            <div class="order-details-grid">
                {{-- Left: items --}}
                <div class="card">
                    <div class="card-header">
                        <div>
                            <div class="card-title">Items</div>
                            <div class="card-subtitle">
                                {{ $order->items->count() }} {{ $order->items->count() == 1 ? 'item' : 'items' }}
                            </div>
                        </div>
                        @php
                            $statusClass = match ($order->order_status) {
                                'pending' => 'badge-status pending',
                                'processing' => 'badge-status processing',
                                'shipped' => 'badge-status shipped',
                                'delivered' => 'badge-status delivered',
                                'cancelled' => 'badge-status cancelled',
                                default => 'badge-status',
                            };
                        @endphp
                        <span class="{{ $statusClass }}">{{ ucfirst($order->order_status) }}</span>
                    </div>

                    <div class="order-items-list">
                        @foreach ($order->items as $item)
                            <div class="order-item-row">
                                <div class="order-item-img">
                                    @if ($item->product && $item->display_image)
                                        <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}">
                                    @else
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                                            <circle cx="9" cy="9" r="2" />
                                            <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                        </svg>
                                    @endif
                                </div>
                                <div class="order-item-info">
                                    @if ($item->product)
                                        <div class="order-item-title">{{ $item->product->name }}</div>
                                        <div class="order-item-meta">
                                            {{ $item->product->brand->name ?? 'Unknown Brand' }} ·
                                            Qty: {{ $item->quantity }}
                                            @if ($item->selected_color)
                                                · Color: <span
                                                    style="display: inline-block; width: 16px; height: 16px; background: #{{ $item->selected_color }}; border: 1px solid #ddd; border-radius: 3px; vertical-align: middle;"></span>
                                            @endif
                                        </div>
                                    @else
                                        <div class="order-item-title">Product unavailable</div>
                                        <div class="order-item-meta">This product is no longer available.</div>
                                    @endif
                                    <div class="order-item-price">
                                        EGP {{ number_format($item->price, 2) }}
                                    </div>
                                </div>
                            </div>

                            @if (!$loop->last)
                                <hr class="divider">
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- Right: summary, address, receiver --}}
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Order Summary</div>
                    </div>

                    <div>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>EGP {{ number_format($order->subtotal, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <span>EGP {{ number_format($order->tax, 2) }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>EGP {{ number_format($order->shipping, 2) }}</span>
                        </div>
                        @if ($order->coupon)
                            @php
                                // حساب قيمة الخصم بناءً على نوع الكوبون
                                $discountAmount = 0;

                                if ($order->coupon->type === 'fixed') {
                                    // خصم ثابت
                                    $discountAmount = $order->coupon->value;
                                } elseif ($order->coupon->type === 'percent') {
                                    // خصم نسبة مئوية
                                    $discountAmount = ($order->subtotal * $order->coupon->value) / 100;

                                    // تطبيق الحد الأقصى للخصم إذا كان موجود
                                    if (
                                        $order->coupon->max_discount &&
                                        $discountAmount > $order->coupon->max_discount
                                    ) {
                                        $discountAmount = $order->coupon->max_discount;
                                    }
                                }
                            @endphp
                            <div class="summary-row">
                                <span>Coupon ({{ $order->coupon->code }})
                                    @if ($order->coupon->type === 'percent')
                                        <small style="color: #10B981;">{{ $order->coupon->value }}% off</small>
                                    @endif
                                </span>
                                <span style="color: #10B981;">- EGP {{ number_format($discountAmount, 2) }}</span>
                            </div>
                        @endif
                        <hr class="divider">
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>EGP {{ number_format($order->total, 2) }}</span>
                        </div>
                        <div class="summary-row" style="margin-top: 8px;">
                            <span>Payment status</span>
                            <span>{{ ucfirst($order->payment_status) }}</span>
                        </div>
                    </div>

                    <hr class="divider">

                    <div style="margin-bottom: 16px;">
                        <div class="address-label">Shipping Address</div>
                        <div class="address-block">
                            @if ($order->address)
                                {{ $order->address->name ?? '' }}<br>
                                {{ $order->address->street ?? '' }}<br>
                                {{ $order->address->city ?? '' }}@if (isset($order->address->city, $order->address->country))
                                    ,
                                @endif{{ $order->address->country ?? '' }}<br>
                                @if (!empty($order->address->phone))
                                    {{ $order->address->phone }}
                                @endif
                            @else
                                No address information.
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="address-label">Receiver</div>
                        <div class="receiver-block">
                            @if ($order->receiver)
                                {{ $order->receiver->name ?? '' }}<br>
                                @if (!empty($order->receiver->phone))
                                    {{ $order->receiver->phone }}<br>
                                @endif
                                @if (!empty($order->receiver->notes))
                                    <span style="font-size: 13px; color: #6B7280;">
                                        {{ $order->receiver->notes }}
                                    </span>
                                @endif
                            @else
                                Same as account owner.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <footer class="page-footer">
        <div>© 2025 · All rights reserved</div>
        <nav class="footer-nav">
            <a href="#">Customer Happiness Center</a>
            <a href="#">Warranty policy</a>
            <a href="#">Return policy</a>
            <a href="#">Terms of use</a>
            <a href="#">Terms of sale</a>
            <a href="#">Privacy policy</a>
        </nav>
    </footer>
@endsection
