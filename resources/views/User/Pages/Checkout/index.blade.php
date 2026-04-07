<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0f6fff;
            --primary-soft: #eff6ff;
            --primary-border: #2563eb;
            --success: #16a34a;
            --success-soft: #ecfdf5;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-800: #111827;
            --yellow-soft: #ffe814;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--gray-100);
            color: var(--gray-800);
            direction: ltr;
        }

        .checkout-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .checkout-topbar {
            background: var(--primary);
            color: #ffffff;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .checkout-topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkout-back-btn {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            cursor: pointer;
        }

        .checkout-title {
            font-size: 16px;
            font-weight: 500;
        }

        .checkout-topbar-right {
            font-size: 13px;
            opacity: 0.9;
        }

        .checkout-main {
            padding: 24px;
        }

        .checkout-container {
            max-width: 1240px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(320px, 1.1fr);
            gap: 20px;
            align-items: flex-start;
        }

        @media (max-width: 960px) {
            .checkout-main {
                padding: 16px;
            }

            .checkout-container {
                grid-template-columns: 1fr;
            }

            .checkout-summary {
                position: static;
            }
        }

        .checkout-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--gray-200);
            padding: 18px 20px;
            margin-bottom: 12px;
        }

        .checkout-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .checkout-card-title {
            font-size: 15px;
            font-weight: 600;
        }

        .checkout-section-label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .checkout-card-link,
        .address-edit-link {
            font-size: 13px;
            color: var(--primary);
            text-decoration: none;
        }

        .checkout-card-link:hover,
        .address-edit-link:hover {
            text-decoration: underline;
        }

        .shipping-address-block {
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            background: var(--gray-50);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
            text-decoration: none;
            color: inherit;
        }

        .shipping-address-block.empty {
            border-style: dashed;
        }

        .shipping-address-main {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .shipping-address-icon {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 16px;
            flex-shrink: 0;
        }

        .shipping-address-text {
            font-size: 13px;
            color: var(--gray-700);
        }

        .shipping-address-text strong {
            display: block;
            font-size: 14px;
            color: var(--gray-800);
            margin-bottom: 2px;
        }

        .shipping-address-chevron {
            color: var(--gray-400);
            font-size: 18px;
        }

        .delivery-options {
            margin-top: 8px;
        }

        .delivery-option-row {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            cursor: pointer;
        }

        .delivery-option-icon {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-500);
            font-size: 16px;
            flex-shrink: 0;
        }

        .delivery-option-text {
            flex: 1;
            font-size: 14px;
            color: var(--gray-700);
        }

        .delivery-option-check {
            flex-shrink: 0;
        }

        .delivery-option-check input[type="checkbox"] {
            width: 18px;
            height: 18px;
        }

        .receiver-chip {
            margin-top: 10px;
            border-radius: 12px;
            border: 1px solid var(--primary-border);
            background: var(--primary-soft);
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--gray-800);
            cursor: pointer;
        }

        .receiver-chip-disabled {
            border-color: #fecaca;
            background: #fef2f2;
        }

        .receiver-chip-active {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .receiver-avatar {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #4b5563;
            flex-shrink: 0;
        }

        .receiver-info {
            flex: 1;
        }

        .receiver-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--gray-800);
        }

        .receiver-phone {
            font-size: 12px;
            color: var(--gray-500);
        }

        .receiver-check {
            color: var(--primary-border);
            font-size: 18px;
        }

        .receiver-warning-text {
            margin-top: 6px;
            font-size: 12px;
            color: #dc2626;
        }

        .receiver-alt-btn {
            margin-top: 8px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            background: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            font-size: 14px;
            color: var(--primary);
            cursor: pointer;
        }

        .receiver-link-icon {
            width: 28px;
            height: 28px;
            border-radius: 999px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            flex-shrink: 0;
        }

        .receiver-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 60;
        }

        .receiver-modal-backdrop.active {
            display: flex;
        }

        .receiver-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 640px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .receiver-modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .receiver-modal-header h2 {
            font-size: 18px;
            font-weight: 600;
        }

        .receiver-modal-close {
            border: none;
            background: none;
            font-size: 22px;
            cursor: pointer;
        }

        .receiver-modal-body {
            padding: 16px 20px;
            overflow-y: auto;
            flex: 1;
        }

        .receiver-tip-box {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            background: var(--primary-soft);
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 16px;
        }

        .receiver-tip-icon {
            font-size: 20px;
        }

        .receiver-tip-text {
            font-size: 13px;
            color: var(--gray-700);
        }

        .receiver-form-title {
            font-size: 14px;
            font-weight: 600;
            margin: 10px 0 6px;
        }

        .receiver-form-label {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 13px;
            color: #4b5563;
            margin-bottom: 10px;
        }

        .receiver-input {
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            padding: 9px 10px;
            font-size: 14px;
        }

        .receiver-phone-row {
            display: grid;
            grid-template-columns: 0.9fr 6.1fr;
            gap: 8px;
            margin-bottom: 12px;
        }

        .receiver-divider {
            margin: 12px 0;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }

        .receiver-saved-contact {
            margin-top: 6px;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .saved-avatar {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: #fef3c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
        }

        .saved-info {
            flex: 1;
        }

        .saved-name {
            font-size: 14px;
            font-weight: 500;
        }

        .saved-phone {
            font-size: 12px;
            color: #6b7280;
        }

        .saved-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 6px;
        }

        .saved-badge {
            padding: 2px 8px;
            border-radius: 999px;
            background: #e0edff;
            color: var(--primary-border);
            font-size: 11px;
        }

        .receiver-save-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            font-size: 13px;
            color: #4b5563;
        }

        .receiver-modal-footer {
            padding: 12px 20px 16px;
            border-top: 1px solid var(--gray-200);
        }

        .receiver-save-btn {
            width: 100%;
            border-radius: 999px;
            border: none;
            background: var(--primary);
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            padding: 10px 0;
            cursor: pointer;
        }

        .shipment-label {
            font-size: 13px;
            color: var(--gray-500);
            margin-bottom: 10px;
        }

        .order-item {
            display: flex;
            gap: 12px;
            margin-bottom: 14px;
            align-items: center;
        }

        .order-item-image {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: #e0f2fe;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .order-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-item-info {
            flex: 1;
        }

        .order-item-brand {
            font-size: 12px;
            color: var(--gray-400);
            margin-bottom: 2px;
        }

        .order-item-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .order-item-price {
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-800);
        }

        .badge-express {
            align-self: flex-start;
            margin-left: auto;
            background: var(--yellow-soft);
            color: var(--gray-800);
            font-size: 11px;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 600;
        }

        .shipping-option-row {
            margin-top: 8px;
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            background: #ffffff;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            font-size: 13px;
        }

        .shipping-option-row+.shipping-option-row {
            margin-top: 4px;
        }

        .shipping-option-row-active {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .shipping-option-row.free {
            border-color: var(--success);
        }

        .shipping-option-left {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .shipping-option-label {
            font-size: 14px;
            color: var(--gray-800);
        }

        .shipping-option-label .shipping-date {
            color: var(--success);
        }

        .shipping-option-sub {
            font-size: 12px;
            color: var(--success);
        }

        .shipping-option-right {
            font-size: 13px;
            font-weight: 600;
        }

        .shipping-option-price {
            color: var(--gray-800);
        }

        .shipping-option-price.free {
            color: #10b981;
        }

        .payment-list {
            margin-top: 10px;
            display: grid;
            gap: 12px;
        }

        .payment-list-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
            color: #4b5563;
            padding: 16px;
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .payment-list-item:hover {
            border-color: #3b82f6;
            background: #f8faff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.15);
        }

        .payment-list-item.payment-option-active {
            border-color: #3b82f6;
            background: var(--primary-soft);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
        }

        .payment-list-label {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            color: #1f2937;
        }

        .payment-list-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #d1d5db;
            flex-shrink: 0;
        }

        .payment-tag {
            font-size: 11px;
            color: #9ca3af;
            background: #f3f4f6;
            padding: 4px 10px;
            border-radius: 6px;
            font-weight: 500;
        }

        .payment-list-item:hover .payment-tag {
            background: #dbeafe;
            color: #3b82f6;
        }

        .payment-list-item.payment-option-active .payment-tag {
            background: #dbeafe;
            color: var(--primary-border);
        }

        #paymentCash {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .cod-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--success-soft);
            color: var(--success);
            font-size: 12px;
            margin-top: 6px;
            font-weight: 600;
        }

        .payment-list-item.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .payment-list-item {
                padding: 14px;
            }

            .payment-list-label {
                font-size: 13px;
            }
        }

        .checkout-summary {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid var(--gray-200);
            padding: 18px 20px;
            position: sticky;
            top: 20px;
        }

        .summary-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .summary-row.subtotal {
            margin-top: 4px;
        }

        .summary-label-muted {
            color: var(--gray-500);
        }

        .summary-total {
            border-top: 1px solid var(--gray-200);
            margin-top: 10px;
            padding-top: 10px;
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            font-weight: 600;
        }

        .summary-place-order-btn {
            width: 100%;
            margin-top: 14px;
            padding: 10px 0;
            border-radius: 999px;
            border: none;
            background: #d1d5db;
            color: #6b7280;
            font-size: 14px;
            font-weight: 600;
            cursor: not-allowed;
        }

        .summary-place-order-btn:not(:disabled) {
            background: var(--primary);
            color: #ffffff;
            cursor: pointer;
        }

        .summary-note {
            margin-top: 14px;
            font-size: 11px;
            color: #6b7280;
            line-height: 1.4;
        }

        .summary-note-title {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .summary-note-title i {
            color: #10b981;
        }

        .summary-footer-links {
            margin-top: 10px;
            font-size: 11px;
            color: #9ca3af;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .summary-footer-links a {
            color: #9ca3af;
            text-decoration: none;
        }

        .summary-payment-methods {
            margin-top: 12px;
        }

        .summary-payment-title {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .summary-payment-option {
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            padding: 10px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
            cursor: pointer;
            font-size: 13px;
            background: #ffffff;
        }

        .summary-payment-option.payment-option-active {
            border-color: var(--primary);
            background: var(--primary-soft);
        }

        .summary-payment-left {
            display: flex;
            align-items: center;
            gap: 8px;
            pointer-events: none;
        }

        .summary-payment-left input[type="radio"] {
            width: 16px;
            height: 16px;
            pointer-events: none;
        }

        .summary-payment-tag {
            font-size: 11px;
            color: var(--gray-500);
            background: #f3f4f6;
            padding: 3px 8px;
            border-radius: 999px;
        }
    </style>
</head>

<body>
    <form method="POST" action="{{ route('checkout.store') }}" id="checkoutForm">
        @csrf

        <div class="checkout-page">
            <div class="checkout-topbar">
                <div class="checkout-topbar-left">
                    <button type="button" class="checkout-back-btn" id="checkoutBackBtn">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="checkout-title">Cart</span>
                </div>
                <div class="checkout-topbar-right">
                    Checkout &nbsp;|&nbsp; For assistance, call 16363
                </div>
            </div>

            <main class="checkout-main">
                <div class="checkout-container">
                    <div>
                        <!-- Shipping Address -->
                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="checkout-card-title">Shipping Address</span>
                                <a href="{{ route('addresses.index') }}" class="address-edit-link">
                                    {{ $defaultAddress ? 'Edit address' : 'Add address' }}
                                </a>
                            </div>

                            <a href="{{ route('addresses.index') }}" class="shipping-address-block">
                                <div class="shipping-address-main">
                                    <div class="shipping-address-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 20 20" fill="none">
                                            <g clip-path="url(#clip0_260_451)">
                                                <path
                                                    d="M17 8.80009C17 13.0442 12.4996 17.4642 10.9883 18.8294C10.8475 18.9401 10.6761 19 10.5 19C10.3239 19 10.1525 18.9401 10.0117 18.8294C8.50044 17.4642 4 13.0442 4 8.80009C4 6.99659 4.68482 5.26696 5.90381 3.9917C7.12279 2.71644 8.77609 2 10.5 2C12.2239 2 13.8772 2.71644 15.0962 3.9917C16.3152 5.26696 17 6.99659 17 8.80009Z"
                                                    stroke="#111111" stroke-width="1.66667" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M10.5 11C11.8807 11 13 9.88071 13 8.5C13 7.11929 11.8807 6 10.5 6C9.11929 6 8 7.11929 8 8.5C8 9.88071 9.11929 11 10.5 11Z"
                                                    stroke="#111111" stroke-width="1.66667" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </g>
                                            <defs>
                                                <clipPath id="clip0_260_451">
                                                    <rect width="20" height="20" fill="white" />
                                                </clipPath>
                                            </defs>
                                        </svg>
                                    </div>

                                    @if ($defaultAddress)
                                        <div class="shipping-address-text">
                                            <strong>{{ $defaultAddress->title ?? 'Deliver to Home' }}</strong>
                                            {{ $defaultAddress->street }}, {{ $defaultAddress->region }},
                                            {{ $defaultAddress->city }}, {{ $defaultAddress->country }}
                                        </div>
                                    @else
                                        <div class="shipping-address-text">
                                            <strong>No address found</strong>
                                            Tap here to add your shipping address
                                        </div>
                                    @endif
                                </div>

                                <div class="shipping-address-chevron">
                                    <i class="bi bi-chevron-right"></i>
                                </div>
                            </a>
                        </div>

                        {{-- Delivery Instructions --}}
                        <input type="hidden" name="leave_at_door" id="leaveAtDoor" value="0">

                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="checkout-card-title">Delivery Instructions</span>
                                <i class="bi bi-info-circle text-muted"></i>
                            </div>

                            <div class="delivery-options">
                                <label class="delivery-option-row" for="leave-at-door">
                                    <span class="delivery-option-icon">
                                        <i class="bi bi-box"></i>
                                    </span>
                                    <span class="delivery-option-text">Leave at my door</span>
                                    <span class="delivery-option-check">
                                        <input type="checkbox" id="leave-at-door">
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- Who will receive this order --}}
                        @php
                            $user = auth()->user();
                            $hasPhone = !empty($user->phone);
                        @endphp

                        <input type="hidden" name="receiver_type" id="receiverType"
                            value="{{ $hasPhone ? 'self' : '' }}">
                        <input type="hidden" name="receiver_name" id="receiverName"
                            value="{{ $hasPhone ? $user->name : '' }}">
                        <input type="hidden" name="receiver_phone" id="receiverPhone"
                            value="{{ $hasPhone ? $user->phone : '' }}">
                        <input type="hidden" name="delivery_notes" id="deliveryNotes" value="">

                        <div class="checkout-card">
                            <div class="checkout-section-label">Who will receive this order?</div>

                            <div class="receiver-chip {{ $hasPhone ? 'receiver-chip-active' : 'receiver-chip-disabled' }}"
                                id="receiverSelf"
                                @unless ($hasPhone) data-missing-phone="1" @endunless>
                                <div class="receiver-avatar">
                                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                </div>
                                <div class="receiver-info">
                                    <div class="receiver-name">Self {{ $user->name }}</div>
                                    <div class="receiver-phone">
                                        {{ $hasPhone ? $user->phone : 'Phone number required' }}
                                    </div>
                                </div>
                                <div class="receiver-check">
                                    @if ($hasPhone)
                                        <i class="bi bi-check-circle-fill"></i>
                                    @else
                                        <i class="bi bi-exclamation-circle text-warning"></i>
                                    @endif
                                </div>
                            </div>

                            <button type="button" class="receiver-alt-btn" id="openReceiverModal">
                                <span class="receiver-link-icon">
                                    <i class="bi bi-person"></i>
                                </span>
                                <span>
                                    {{ $hasPhone ? 'Someone else will be at the door' : 'Add your phone number to receive this order' }}
                                </span>
                            </button>

                            @unless ($hasPhone)
                                <p class="receiver-warning-text" id="receiverPhoneWarning">
                                    To continue, please add a phone number for the receiver.
                                </p>
                            @endunless
                        </div>

                        <meta name="csrf-token" content="{{ csrf_token() }}">

                        <div class="receiver-modal-backdrop" id="receiverPhoneModal">
                            <div class="receiver-modal">
                                <div class="receiver-modal-header">
                                    <h2>Update your phone number</h2>
                                    <button type="button" class="receiver-modal-close"
                                        id="closeReceiverPhoneModal">&times;</button>
                                </div>

                                <div class="receiver-modal-body">
                                    <p class="receiver-tip-text" style="margin-bottom:12px;">
                                        Please add your phone number to receive this order.
                                    </p>

                                    <div class="receiver-form">
                                        <label class="receiver-form-label">
                                            Phone number
                                            <div class="receiver-phone-row">
                                                <select class="receiver-input receiver-phone-code"
                                                    id="accountCountryCode">
                                                    <option value="+20" selected>+20</option>
                                                </select>
                                                <input type="text" class="receiver-input receiver-phone-main"
                                                    id="accountPhoneInput" placeholder="Your phone number">
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="receiver-modal-footer">
                                    <button type="button" class="receiver-save-btn" id="saveAccountPhoneBtn">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="receiver-modal-backdrop" id="receiverModal">
                            <div class="receiver-modal">
                                <div class="receiver-modal-header">
                                    <h2>Someone else will be at the door</h2>
                                    <button type="button" class="receiver-modal-close"
                                        id="closeReceiverModal">&times;</button>
                                </div>

                                <div class="receiver-modal-body">
                                    <div class="receiver-tip-box">
                                        <span class="receiver-tip-icon">💡</span>
                                        <p class="receiver-tip-text">
                                            The delivery agent might contact the receiver if necessary and will only
                                            contact you if the receiver is unavailable.
                                        </p>
                                    </div>

                                    <div id="receiverForm" class="receiver-form">
                                        <h3 class="receiver-form-title">Add receiver contact</h3>

                                        <label class="receiver-form-label">
                                            Name
                                            <input type="text" class="receiver-input" id="modalReceiverName"
                                                placeholder="Full name">
                                        </label>

                                        <div class="receiver-phone-row">
                                            <select class="receiver-input receiver-phone-code" id="modalCountryCode">
                                                <option value="+20" selected>+20</option>
                                            </select>
                                            <input type="text" class="receiver-input receiver-phone-main"
                                                id="modalReceiverPhone" placeholder="Phone Number">
                                        </div>

                                        <label class="receiver-form-label">
                                            Delivery notes (optional)
                                            <textarea class="receiver-input" id="modalDeliveryNotes" rows="2"
                                                placeholder="Extra instructions for the driver"></textarea>
                                        </label>

                                        <div class="receiver-divider">OR</div>

                                        <h3 class="receiver-form-title">Use previously saved contact</h3>

                                        <label class="receiver-saved-contact">
                                            <div class="saved-avatar">{{ strtoupper(substr($user->name, 0, 2)) }}
                                            </div>
                                            <div class="saved-info">
                                                <div class="saved-name">{{ $user->name }}</div>
                                                <div class="saved-phone">{{ $user->phone }}</div>
                                            </div>
                                            <div class="saved-right">
                                                <span class="saved-badge">Primary</span>
                                                <input type="radio" name="saved_contact" id="savedPrimaryContact"
                                                    checked>
                                            </div>
                                        </label>

                                        <label class="receiver-save-checkbox">
                                            <input type="checkbox" id="modalSaveForFuture" checked>
                                            <span>Save this for future orders on this address</span>
                                        </label>
                                    </div>
                                </div>

                                <div class="receiver-modal-footer">
                                    <button type="button" class="receiver-save-btn"
                                        id="saveReceiverBtn">Save</button>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-card">
                            <div class="checkout-card-header">
                                <span class="checkout-card-title">Your Order</span>
                            </div>

                            <div class="shipment-label">
                                Shipment 1 of 1 ({{ $cartItems->sum('quantity') }}
                                item{{ $cartItems->sum('quantity') > 1 ? 's' : '' }})
                            </div>

                            @foreach ($cartItems as $item)
                                <div class="order-item">
                                    <div class="order-item-image">
                                        <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}"
                                            style="width: 100%; height: 100%; object-fit: contain;">
                                    </div>

                                    <div class="order-item-info">
                                        <div class="order-item-brand">
                                            {{ $item->product->brand->name ?? 'Generic' }}
                                        </div>
                                        <div class="order-item-name">
                                            {{ Str::limit($item->product->name, 80) }}
                                        </div>

                                        @if ($item->selected_color)
                                            <div class="order-item-color"
                                                style="margin-top: 4px; display: flex; align-items: center; gap: 6px;">
                                                <span style="font-size: 13px; color: #6b7280;">Color:</span>
                                                <span
                                                    style="display: inline-block;
                                     width: 18px;
                                     height: 18px;
                                     background-color: #{{ $item->selected_color }};
                                     border-radius: 50%;
                                     border: 1px solid #d1d5db;"></span>
                                                <span
                                                    style="font-size: 12px; color: #9ca3af;">#{{ strtoupper($item->selected_color) }}</span>
                                            </div>
                                        @endif

                                        <div class="order-item-price">
                                            EGP
                                            {{ number_format($item->product->discount_price ?? $item->product->price, 2) }}

                                            @if ($item->product->discount_price)
                                                <span
                                                    style="text-decoration: line-through;
                                     color: #9ca3af;
                                     font-size: 12px;
                                     margin-left: 8px;">
                                                    EGP {{ number_format($item->product->price, 2) }}
                                                </span>
                                            @endif
                                        </div>

                                        @if ($item->quantity > 1)
                                            <div style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                                                Qty: {{ $item->quantity }}
                                            </div>
                                        @endif
                                    </div>

                                    <span class="badge-express">express</span>
                                </div>
                            @endforeach

                            {{-- ✅ Express Shipping Option --}}
                            <div class="shipping-option-row" data-option="express"
                                data-price="{{ $deliveryTomorrow }}">
                                <div class="shipping-option-left">
                                    <div class="shipping-option-label">Get it Tomorrow</div>
                                </div>
                                <div class="shipping-option-right">
                                    <span class="shipping-option-price">+ EGP
                                        {{ number_format($expressExtraCharge, 2) }}</span>
                                </div>
                            </div>

                            {{-- ✅ Standard Shipping Option (FREE) --}}
                            <div class="shipping-option-row shipping-option-row-active free" data-option="standard"
                                data-price="{{ $deliveryStandard }}">
                                <div class="shipping-option-left">
                                    <div class="shipping-option-label">
                                        Get it by <span class="shipping-date">Sat, Dec 6</span>
                                    </div>
                                    <div class="shipping-option-sub">FREE</div>
                                </div>
                                <div class="shipping-option-right">
                                    <span class="shipping-option-price free">FREE</span>
                                </div>
                            </div>

                            <input type="hidden" name="shipping_method" id="shippingMethod" value="standard">
                        </div>
                    </div>

                    <input type="hidden" name="payment_method" id="paymentMethod" value="card">

                    <aside class="checkout-summary">
                        <div class="summary-title">Payment Summary</div>

                        <div class="summary-row subtotal">
                            <span class="summary-label-muted">Subtotal</span>
                            <span>EGP {{ number_format($subtotal, 2) }}</span>
                        </div>

                        @if ($discount > 0)
                            <div class="summary-row">
                                <span class="summary-label-muted">Discount</span>
                                <span style="color:#dc2626;">- EGP {{ number_format($discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row" id="shippingFeeRow">
                            <span class="summary-label-muted">Shipping Fee</span>
                            <span id="shippingFeeDisplay">
                                @if ($delivery > 0)
                                    EGP {{ number_format($delivery, 2) }}
                                @else
                                    <span style="color:#10b981;">FREE</span>
                                @endif
                            </span>
                        </div>

                        <div class="summary-row">

                            <span class="summary-label-muted">VAT ({{ ($tax/$subtotal) * 100 }}%)</span>
                            <span>EGP {{ number_format($tax, 2) }}</span>
                        </div>

                        <div class="summary-total">
                            <span>Total incl. VAT</span>
                            <span id="totalDisplay">EGP {{ number_format($total, 2) }}</span>
                        </div>

                        <div class="summary-payment-methods">
                            <div class="summary-payment-title">Payment method</div>

                            <div class="summary-payment-option payment-option payment-option-active"
                                data-method="card" id="paymentCard">
                                <div class="summary-payment-left">
                                    <input type="radio" name="payment_method_fake" checked>
                                    <span>Master Card / Visa</span>
                                </div>
                                <span class="summary-payment-tag">Card</span>
                            </div>

                            <div class="summary-payment-option payment-option" data-method="wallet"
                                id="paymentWallet">
                                <div class="summary-payment-left">
                                    <input type="radio" name="payment_method_fake">
                                    <span>Wallet (Vodafone / Orange / Etisalat / We)</span>
                                </div>
                                <span class="summary-payment-tag">Wallet</span>
                            </div>

                            <div class="summary-payment-option payment-option" data-method="cash" id="paymentCash">
                                <div class="summary-payment-left">
                                    <input type="radio" name="payment_method_fake">
                                    <span>Cash On Delivery</span>
                                </div>
                                <span class="summary-payment-tag">Cash</span>
                            </div>
                        </div>

                        <button type="submit" id="placeOrderBtn" class="summary-place-order-btn"
                            @if ($cartItems->isEmpty()) disabled @endif>
                            Payment Summary
                        </button>

                        <div class="summary-note">
                            <div class="summary-note-title">
                                <i class="bi bi-shield-check"></i>
                                <span>Security and Privacy</span>
                            </div>
                            <p>
                                Your checkout is safe and secure. Your personal and payment
                                information is securely transmitted via 128‑bit encryption.
                                We do not store any payment card information on our systems.
                            </p>
                            <div class="summary-footer-links">
                                <span>© 2025 your shop. All Rights Reserved.</span>
                                <a href="#">Terms of Use</a> ·
                                <a href="#">Terms of Sale</a> ·
                                <a href="#">Privacy Policy</a>
                            </div>
                        </div>
                    </aside>
                </div>
            </main>
        </div>
    </form>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🚀 Checkout page loaded');

            const updatePhoneUrl = "{{ route('profile.update_phone') }}";
            const hasPhone = @json($hasPhone);
            const userName = @json($user->name);
            const userPhone = @json($user->phone);

            // ========== PRICING DATA ==========
            const subtotal = {{ $subtotal }};
            const discount = {{ $discount }};
            const taxPercentage = {{ $charges->tax ?? 0 }};
            const deliveryStandard = {{ $deliveryStandard }};
            const deliveryTomorrow = {{ $deliveryTomorrow }};

            // ========== ELEMENTS ==========
            const receiverSelf = document.getElementById('receiverSelf');
            const receiverWarning = document.getElementById('receiverPhoneWarning');
            const openReceiverBtn = document.getElementById('openReceiverModal');
            const receiverModal = document.getElementById('receiverModal');
            const closeReceiverBtn = document.getElementById('closeReceiverModal');
            const saveReceiverBtn = document.getElementById('saveReceiverBtn');

            const receiverType = document.getElementById('receiverType');
            const receiverName = document.getElementById('receiverName');
            const receiverPhone = document.getElementById('receiverPhone');
            const deliveryNotes = document.getElementById('deliveryNotes');

            const leaveAtDoor = document.getElementById('leaveAtDoor');
            const leaveAtDoorChk = document.getElementById('leave-at-door');
            const paymentMethodInput = document.getElementById('paymentMethod');
            const paymentOptions = document.querySelectorAll('.payment-option');

            const receiverPhoneModal = document.getElementById('receiverPhoneModal');
            const closeReceiverPhoneBtn = document.getElementById('closeReceiverPhoneModal');
            const saveAccountPhoneBtn = document.getElementById('saveAccountPhoneBtn');
            const accountPhoneInput = document.getElementById('accountPhoneInput');
            const accountCountryCode = document.getElementById('accountCountryCode');

            const shippingFeeDisplay = document.getElementById('shippingFeeDisplay');
            const totalDisplay = document.getElementById('totalDisplay');

            // ========== HELPERS ==========
            function openModal(modal) {
                modal?.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeModal(modal) {
                modal?.classList.remove('active');
                document.body.style.overflow = '';
            }

            function hidePhoneWarning() {
                receiverWarning?.classList.add('d-none');
                receiverSelf?.classList.remove('receiver-chip-disabled');
            }

            function syncLeaveAtDoor() {
                if (leaveAtDoorChk && leaveAtDoor) {
                    leaveAtDoor.value = leaveAtDoorChk.checked ? '1' : '0';
                }
            }

            function updatePricingSummary(shippingCost) {
                const taxBase = Math.max(subtotal - discount, 0);
                const tax = Math.round(taxBase * (taxPercentage / 100) * 100) / 100;
                const newTotal = Math.round((taxBase + tax + shippingCost) * 100) / 100;

                if (shippingCost > 0) {
                    shippingFeeDisplay.innerHTML = `EGP ${shippingCost.toFixed(2)}`;
                } else {
                    shippingFeeDisplay.innerHTML = '<span style="color:#10b981;">FREE</span>';
                }

                totalDisplay.textContent = `EGP ${newTotal.toFixed(2)}`;
            }

            // ========== RECEIVER ==========
            receiverSelf?.addEventListener('click', function() {
                if (this.dataset.missingPhone === '1') {
                    openModal(receiverPhoneModal);
                    return;
                }

                receiverType.value = 'self';
                receiverName.value = userName;
                receiverPhone.value = userPhone;
            });

            openReceiverBtn?.addEventListener('click', function() {
                if (!hasPhone || receiverSelf?.dataset.missingPhone === '1') {
                    openModal(receiverPhoneModal);
                } else {
                    openModal(receiverModal);
                }
            });

            closeReceiverBtn?.addEventListener('click', () => closeModal(receiverModal));

            saveReceiverBtn?.addEventListener('click', function() {
                const name = document.getElementById('modalReceiverName').value.trim();
                const phone = document.getElementById('modalReceiverPhone').value.trim();
                const countryCode = document.getElementById('modalCountryCode').value;
                const notes = document.getElementById('modalDeliveryNotes').value.trim();

                if (!name || !phone) {
                    alert('Please fill in all required fields');
                    return;
                }

                receiverType.value = 'other';
                receiverName.value = name;
                receiverPhone.value = countryCode + phone;
                deliveryNotes.value = notes;

                hidePhoneWarning();
                closeModal(receiverModal);
            });

            // ========== UPDATE ACCOUNT PHONE ==========
            closeReceiverPhoneBtn?.addEventListener('click', () => closeModal(receiverPhoneModal));

            saveAccountPhoneBtn?.addEventListener('click', async function() {
                const phone = accountPhoneInput.value.trim();
                if (!phone) {
                    alert('Please enter a phone number');
                    return;
                }

                const fullPhone = accountCountryCode.value + phone;

                saveAccountPhoneBtn.disabled = true;
                saveAccountPhoneBtn.textContent = 'Saving...';

                try {
                    const response = await fetch(updatePhoneUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            phone: fullPhone
                        })
                    });

                    const data = await response.json();

                    if (!response.ok || data.status !== 'ok') {
                        throw new Error(data.message || 'Update failed');
                    }

                    receiverSelf.dataset.missingPhone = '0';
                    receiverType.value = 'self';
                    receiverName.value = data.name;
                    receiverPhone.value = data.phone;

                    receiverSelf.querySelector('.receiver-phone').textContent = data.phone;
                    receiverSelf.querySelector('.receiver-check i').className =
                        'bi bi-check-circle-fill';

                    hidePhoneWarning();
                    closeModal(receiverPhoneModal);

                    alert('Phone number updated successfully!');

                } catch (err) {
                    console.error('❌ Update phone error:', err);
                    alert('Failed to update phone number. Please try again.');
                } finally {
                    saveAccountPhoneBtn.disabled = false;
                    saveAccountPhoneBtn.textContent = 'Save';
                }
            });

            // ========== LEAVE AT DOOR ==========
            leaveAtDoorChk?.addEventListener('change', syncLeaveAtDoor);
            syncLeaveAtDoor();

            // ========== PAYMENT ==========
            function setActivePayment(option) {
                console.log('🔄 Setting active payment:', option.dataset.method);

                paymentOptions.forEach(o => o.classList.remove('payment-option-active'));
                option.classList.add('payment-option-active');

                const method = option.dataset.method;
                paymentMethodInput.value = method;

                const radioButtons = document.querySelectorAll('input[name="payment_method_fake"]');
                radioButtons.forEach(radio => {
                    radio.checked = radio.closest('.payment-option') === option;
                });

                console.log('✅ Payment method set to:', paymentMethodInput.value);
            }

            paymentOptions.forEach(option => {
                option.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    setActivePayment(this);
                });

                const radio = option.querySelector('input[type="radio"]');
                if (radio) {
                    radio.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                    });
                }
            });

            // ========== SHIPPING OPTIONS - مع تحديث السعر ==========
            const shippingOptions = document.querySelectorAll('.shipping-option-row');
            const shippingMethodInput = document.getElementById('shippingMethod');

            shippingOptions.forEach(option => {
                option.addEventListener('click', function() {
                    shippingOptions.forEach(o => o.classList.remove('shipping-option-row-active'));
                    this.classList.add('shipping-option-row-active');

                    const method = this.dataset.option;
                    const price = parseFloat(this.dataset.price) || 0;

                    shippingMethodInput.value = method;
                    updatePricingSummary(price);

                    console.log('✅ Shipping method changed to:', method, '- Price:', price);
                });
            });

            // ========== BACK BUTTON ==========
            const backBtn = document.getElementById('checkoutBackBtn');
            backBtn?.addEventListener('click', function() {
                window.history.back();
            });

            console.log('✅ Checkout JS fully loaded');
            console.log('Initial payment method:', paymentMethodInput.value);
            console.log('Initial shipping method:', shippingMethodInput.value);
        });
    </script>
</body>


</html>
