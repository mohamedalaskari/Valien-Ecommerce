@extends('user.layouts.app')

@section('content')
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #212529;
        }

        [dir="rtl"] body {
            font-family: 'Cairo', 'Segoe UI', sans-serif;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
            background: #f8f9fa;
        }

        [dir="rtl"] .dashboard-wrapper {
            direction: rtl;
        }

        .content-area {
            flex: 1;
            padding: 32px 40px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #212529;
            letter-spacing: -0.5px;
        }

        [dir="rtl"] .page-title {
            font-family: 'Cairo', Arial;
        }

        .search-box {
            position: relative;
            width: 320px;
            max-width: 100%;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px 12px 44px;
            border: 1px solid #E5E7EB;
            border-radius: 999px;
            font-size: 14px;
            outline: none;
            background: #FFFFFF;
            transition: all 0.2s ease;
        }

        [dir="rtl"] .search-box input {
            padding: 12px 44px 12px 16px;
            font-family: 'Cairo', Arial;
        }

        .search-box input:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .search-box .icon-search {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            width: 20px;
            height: 20px;
        }

        [dir="rtl"] .search-box .icon-search {
            left: auto;
            right: 14px;
        }

        .orders-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            margin-bottom: 24px;
        }

        .orders-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-bottom: 1px solid #F3F4F6;
            gap: 8px;
            flex-wrap: wrap;
        }

        .orders-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        [dir="rtl"] .orders-title {
            font-family: 'Cairo', Arial;
        }

        .orders-count {
            font-size: 14px;
            color: #6B7280;
            font-weight: 400;
        }

        [dir="rtl"] .orders-count {
            font-family: 'Cairo', Arial;
        }

        .order-item {
            padding: 20px;
            border-bottom: 1px solid #F9FAFB;
            transition: background 0.2s ease;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-item:hover {
            background: #FAFBFC;
        }

        .order-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
            gap: 12px;
            flex-wrap: wrap;
        }

        .delivery-section {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            flex: 1;
            min-width: 220px;
        }

        .delivery-icon-wrap {
            width: 44px;
            height: 44px;
            background: #F3F4F6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .delivery-icon-wrap svg {
            width: 22px;
            height: 22px;
            color: #6B7280;
        }

        .delivery-content {
            flex: 1;
            min-width: 0;
        }

        .delivery-time {
            font-size: 15px;
            font-weight: 500;
            color: #111827;
            margin-bottom: 8px;
        }

        [dir="rtl"] .delivery-time {
            font-family: 'Cairo', Arial;
        }

        .status-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .status-tag {
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 500;
            white-space: nowrap;
        }

        [dir="rtl"] .status-tag {
            font-family: 'Cairo', Arial;
        }

        .status-tag.ontime {
            background: #DBEAFE;
            color: #1E40AF;
        }

        .status-tag.pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-tag.processing {
            background: #E0F2FE;
            color: #075985;
        }

        .status-tag.shipped {
            background: #E0E7FF;
            color: #3730A3;
        }

        .status-tag.delivered {
            background: #D1FAE5;
            color: #065F46;
        }

        .status-tag.cancelled {
            background: #FEE2E2;
            color: #991B1B;
        }

        .options-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            color: #9CA3AF;
            border-radius: 6px;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .options-btn:hover {
            background: #F3F4F6;
            color: #6B7280;
        }

        .options-btn svg {
            width: 18px;
            height: 18px;
        }

        .product-display {
            display: flex;
            gap: 16px;
            align-items: flex-start;
            flex-wrap: wrap;
        }

        .product-img {
            width: 80px;
            height: 80px;
            background: #F9FAFB;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid #E5E7EB;
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-img svg {
            width: 36px;
            height: 36px;
            color: #D1D5DB;
        }

        .product-content {
            flex: 1;
            min-width: 180px;
        }

        .product-vendor {
            font-size: 13px;
            color: #6B7280;
            margin-bottom: 6px;
            font-weight: 400;
        }

        .product-title {
            font-size: 14px;
            color: #111827;
            line-height: 1.5;
            margin-bottom: 8px;
            font-weight: 400;
        }

        .product-cost {
            font-size: 15px;
            color: #111827;
            font-weight: 600;
        }

        .product-quantity {
            font-size: 13px;
            color: #6B7280;
            margin-top: 4px;
        }

        .order-number-section {
            text-align: right;
            flex-shrink: 0;
            margin-left: auto;
            min-width: 120px;
        }

        [dir="rtl"] .order-number-section {
            text-align: left;
            margin-left: 0;
            margin-right: auto;
        }

        .order-number-label {
            font-size: 11px;
            color: #9CA3AF;
            margin-bottom: 4px;
            text-transform: uppercase;
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .order-number-value {
            font-size: 13px;
            color: #6B7280;
            font-weight: 500;
            font-family: 'Courier New', monospace;
            word-break: break-all;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6B7280;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin: 0 auto 16px;
            color: #D1D5DB;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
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

        @media (max-width: 991px) {
            .dashboard-wrapper {
                flex-direction: column;
            }

            .content-area {
                padding: 24px 16px;
            }

            .order-top {
                flex-direction: column;
                align-items: stretch;
            }

            .order-number-section {
                text-align: left;
                margin-left: 0;
                margin-top: 8px;
            }

            [dir="rtl"] .order-number-section {
                text-align: right;
            }

            .product-display {
                align-items: stretch;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 22px;
            }

            .order-item {
                padding: 16px;
            }

            .product-img {
                width: 70px;
                height: 70px;
            }

            .search-box {
                width: 100%;
            }
        }

        .order-link {
            text-decoration: none;
            color: inherit;
        }
    </style>

    <div class="dashboard-wrapper">
        @include('user.layouts.sidebar')

        <main class="content-area">
            <div class="page-header">
                <h1 class="page-title">Orders</h1>
                <div class="search-box">
                    <svg class="icon-search" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                    <input type="text" placeholder="Find items" id="orderSearch">
                </div>
            </div>

            {{-- In Progress Orders --}}
            @if ($inProgressOrders->count() > 0)
                <div class="orders-container">
                    <div class="orders-header">
                        <h2 class="orders-title">In progress</h2>
                        <span class="orders-count">
                            ({{ $inProgressOrders->count() }} {{ $inProgressOrders->count() == 1 ? 'Item' : 'Items' }})
                        </span>
                    </div>

                    @foreach ($inProgressOrders as $order)
                        <a href="{{ route('setting.orders.show', $order->id) }}" class="order-link">
                            <div class="order-item" data-order-id="{{ $order->id }}">
                                <div class="order-top">
                                    <div class="delivery-section">
                                        <div class="delivery-icon-wrap">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="1" y="3" width="15" height="13" />
                                                <polygon points="16 8 20 8 23 11 23 16 16 16 16 8" />
                                                <circle cx="5.5" cy="18.5" r="2.5" />
                                                <circle cx="18.5" cy="18.5" r="2.5" />
                                            </svg>
                                        </div>
                                        <div class="delivery-content">
                                            <div class="delivery-time">
                                                Placed on {{ $order->created_at?->format('M d, Y') }}
                                            </div>
                                            <div class="status-tags">
                                                @php
                                                    $statusClass = match ($order->order_status) {
                                                        'pending' => 'status-tag pending',
                                                        'processing' => 'status-tag processing',
                                                        'shipped' => 'status-tag shipped',
                                                        'delivered' => 'status-tag delivered',
                                                        'cancelled' => 'status-tag cancelled',
                                                        default => 'status-tag unknown',
                                                    };
                                                @endphp
                                                <span class="{{ $statusClass }}">{{ ucfirst($order->order_status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="options-btn" type="button"
                                        onclick="event.stopPropagation(); event.preventDefault();">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                            <circle cx="12" cy="12" r="1" />
                                            <circle cx="12" cy="5" r="1" />
                                            <circle cx="12" cy="19" r="1" />
                                        </svg>
                                    </button>
                                </div>

                                @foreach ($order->items as $item)
                                    <div class="product-display">
                                        {{-- ✅ الصورة الصحيحة حسب اللون --}}
                                        <div class="product-img">
                                            @if ($item->product)
                                                <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}"
                                                    style="width: 100%; height: 100%; object-fit: contain;">
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"
                                                        ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="product-content">
                                            @if ($item->product)
                                                {{-- ✅ اسم البراند --}}
                                                <div class="product-vendor">
                                                    {{ $item->product->brand->name ?? 'Unknown Brand' }}
                                                </div>

                                                {{-- ✅ اسم المنتج --}}
                                                <div class="product-title">{{ $item->product->name }}</div>

                                                {{-- ✅ عرض اللون المختار --}}
                                                @if ($item->selected_color)
                                                    <div
                                                        style="display: flex; align-items: center; gap: 6px; margin-top: 6px;">
                                                        <span style="font-size: 12px; color: #6b7280;">Color:</span>
                                                        <span
                                                            style="display: inline-block;
                                                                 width: 16px;
                                                                 height: 16px;
                                                                 background-color: #{{ $item->selected_color }};
                                                                 border-radius: 50%;
                                                                 border: 1px solid #d1d5db;"></span>
                                                        <span
                                                            style="font-size: 11px; color: #9ca3af;">#{{ strtoupper($item->selected_color) }}</span>
                                                    </div>
                                                @endif

                                                {{-- ✅ السعر --}}
                                                <div class="product-cost">EGP {{ number_format($item->price, 2) }}</div>

                                                {{-- ✅ الكمية --}}
                                                <div class="product-quantity">Quantity: {{ $item->quantity }}</div>
                                            @else
                                                <div class="product-vendor">Product Unavailable</div>
                                                <div class="product-title">This product is no longer available</div>
                                                <div class="product-cost">EGP {{ number_format($item->price, 2) }}</div>
                                            @endif
                                        </div>

                                        <div class="order-number-section">
                                            <div class="order-number-label">Order ID</div>
                                            <div class="order-number-value">
                                                #{{ str_pad($order->id, 10, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>

                                    @if (!$loop->last)
                                        <hr style="margin: 16px 0; border: none; border-top: 1px solid #F3F4F6;">
                                    @endif
                                @endforeach
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Delivered Orders --}}
            @if ($deliveredOrders->count() > 0)
                <div class="orders-container">
                    <div class="orders-header">
                        <h2 class="orders-title">Delivered</h2>
                        <span class="orders-count">
                            ({{ $deliveredOrders->count() }} {{ $deliveredOrders->count() == 1 ? 'Item' : 'Items' }})
                        </span>
                    </div>

                    @foreach ($deliveredOrders as $order)
                        <a href="{{ route('setting.orders.show', $order->id) }}" class="order-link">
                            <div class="order-item" data-order-id="{{ $order->id }}">
                                <div class="order-top">
                                    <div class="delivery-section">
                                        <div class="delivery-icon-wrap">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                                <polyline points="22 4 12 14.01 9 11.01" />
                                            </svg>
                                        </div>
                                        <div class="delivery-content">
                                            <div class="delivery-time">
                                                Delivered on {{ $order->updated_at?->format('M d, Y') }}
                                            </div>
                                            <div class="status-tags">
                                                @php
                                                    $statusClass = match ($order->order_status) {
                                                        'pending' => 'status-tag pending',
                                                        'processing' => 'status-tag processing',
                                                        'shipped' => 'status-tag shipped',
                                                        'delivered' => 'status-tag delivered',
                                                        'cancelled' => 'status-tag cancelled',
                                                        default => 'status-tag unknown',
                                                    };
                                                @endphp
                                                <span
                                                    class="{{ $statusClass }}">{{ ucfirst($order->order_status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @foreach ($order->items as $item)
                                    <div class="product-display">
                                        {{-- ✅ الصورة الصحيحة حسب اللون --}}
                                        <div class="product-img">
                                            @if ($item->product)
                                                <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}"
                                                    style="width: 100%; height: 100%; object-fit: contain;">
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"
                                                        ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="product-content">
                                            @if ($item->product)
                                                {{-- ✅ اسم البراند --}}
                                                <div class="product-vendor">
                                                    {{ $item->product->brand->name ?? 'Unknown Brand' }}
                                                </div>

                                                {{-- ✅ اسم المنتج --}}
                                                <div class="product-title">{{ $item->product->name }}</div>

                                                {{-- ✅ عرض اللون المختار --}}
                                                @if ($item->selected_color)
                                                    <div
                                                        style="display: flex; align-items: center; gap: 6px; margin-top: 6px;">
                                                        <span style="font-size: 12px; color: #6b7280;">Color:</span>
                                                        <span
                                                            style="display: inline-block;
                                                                 width: 16px;
                                                                 height: 16px;
                                                                 background-color: #{{ $item->selected_color }};
                                                                 border-radius: 50%;
                                                                 border: 1px solid #d1d5db;"></span>
                                                        <span
                                                            style="font-size: 11px; color: #9ca3af;">#{{ strtoupper($item->selected_color) }}</span>
                                                    </div>
                                                @endif

                                                {{-- ✅ السعر --}}
                                                <div class="product-cost">EGP {{ number_format($item->price, 2) }}</div>

                                                {{-- ✅ الكمية --}}
                                                <div class="product-quantity">Quantity: {{ $item->quantity }}</div>
                                            @else
                                                <div class="product-title">Product Unavailable</div>
                                            @endif
                                        </div>

                                        <div class="order-number-section">
                                            <div class="order-number-label">Order ID</div>
                                            <div class="order-number-value">
                                                #{{ str_pad($order->id, 10, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>

                                    @if (!$loop->last)
                                        <hr style="margin: 16px 0; border: none; border-top: 1px solid #F3F4F6;">
                                    @endif
                                @endforeach
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Cancelled Orders --}}
            @if ($cancelledOrders->count() > 0)
                <div class="orders-container">
                    <div class="orders-header">
                        <h2 class="orders-title">Cancelled</h2>
                        <span class="orders-count">
                            ({{ $cancelledOrders->count() }} {{ $cancelledOrders->count() == 1 ? 'Item' : 'Items' }})
                        </span>
                    </div>

                    @foreach ($cancelledOrders as $order)
                        <a href="{{ route('setting.orders.show', $order->id) }}" class="order-link">
                            <div class="order-item" data-order-id="{{ $order->id }}">
                                <div class="order-top">
                                    <div class="delivery-section">
                                        <div class="delivery-icon-wrap">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                                <circle cx="12" cy="12" r="10" />
                                                <line x1="15" y1="9" x2="9" y2="15" />
                                                <line x1="9" y1="9" x2="15" y2="15" />
                                            </svg>
                                        </div>
                                        <div class="delivery-content">
                                            <div class="delivery-time">
                                                Cancelled on {{ $order->updated_at?->format('M d, Y') }}
                                            </div>
                                            <div class="status-tags">
                                                @php
                                                    $statusClass = match ($order->order_status) {
                                                        'pending' => 'status-tag pending',
                                                        'processing' => 'status-tag processing',
                                                        'shipped' => 'status-tag shipped',
                                                        'delivered' => 'status-tag delivered',
                                                        'cancelled' => 'status-tag cancelled',
                                                        default => 'status-tag unknown',
                                                    };
                                                @endphp
                                                <span
                                                    class="{{ $statusClass }}">{{ ucfirst($order->order_status) }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @foreach ($order->items as $item)
                                    <div class="product-display">
                                        {{-- ✅ الصورة الصحيحة حسب اللون --}}
                                        <div class="product-img">
                                            @if ($item->product)
                                                <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}"
                                                    style="width: 100%; height: 100%; object-fit: contain;">
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2"
                                                        ry="2" />
                                                    <circle cx="9" cy="9" r="2" />
                                                    <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="product-content">
                                            @if ($item->product)
                                                {{-- ✅ اسم البراند --}}
                                                <div class="product-vendor">
                                                    {{ $item->product->brand->name ?? 'Unknown Brand' }}
                                                </div>

                                                {{-- ✅ اسم المنتج --}}
                                                <div class="product-title">{{ $item->product->name }}</div>

                                                {{-- ✅ عرض اللون المختار --}}
                                                @if ($item->selected_color)
                                                    <div
                                                        style="display: flex; align-items: center; gap: 6px; margin-top: 6px;">
                                                        <span style="font-size: 12px; color: #6b7280;">Color:</span>
                                                        <span
                                                            style="display: inline-block;
                                                                 width: 16px;
                                                                 height: 16px;
                                                                 background-color: #{{ $item->selected_color }};
                                                                 border-radius: 50%;
                                                                 border: 1px solid #d1d5db;"></span>
                                                        <span
                                                            style="font-size: 11px; color: #9ca3af;">#{{ strtoupper($item->selected_color) }}</span>
                                                    </div>
                                                @endif

                                                {{-- ✅ السعر --}}
                                                <div class="product-cost">EGP {{ number_format($item->price, 2) }}</div>

                                                {{-- ✅ الكمية --}}
                                                <div class="product-quantity">Quantity: {{ $item->quantity }}</div>
                                            @else
                                                <div class="product-title">Product Unavailable</div>
                                            @endif
                                        </div>

                                        <div class="order-number-section">
                                            <div class="order-number-label">Order ID</div>
                                            <div class="order-number-value">
                                                #{{ str_pad($order->id, 10, '0', STR_PAD_LEFT) }}
                                            </div>
                                        </div>
                                    </div>

                                    @if (!$loop->last)
                                        <hr style="margin: 16px 0; border: none; border-top: 1px solid #F3F4F6;">
                                    @endif
                                @endforeach
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Empty State --}}
            @if ($orders->count() == 0)
                <div class="orders-container">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1" />
                            <circle cx="20" cy="21" r="1" />
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
                        </svg>
                        <h3>No orders yet</h3>
                        <p>You haven't placed any orders. Start shopping now!</p>
                    </div>
                </div>
            @endif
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

    <script>
        document.getElementById('orderSearch')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const orderItems = document.querySelectorAll('.order-item');

            orderItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    </script>
@endsection
