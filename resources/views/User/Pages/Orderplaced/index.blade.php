<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order placed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #0f6fff;
            color: #ffffff;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .back-btn {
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
            transition: all 0.2s;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .main {
            padding: 24px;
        }

        .container {
            max-width: 960px;
            margin: 0 auto;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            margin-bottom: 16px;
        }

        .card-success {
            text-align: center;
            padding: 32px 24px;
        }

        .success-circle-outer {
            width: 72px;
            height: 72px;
            border-radius: 999px;
            background: #22c55e1a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        .success-circle-inner {
            width: 46px;
            height: 46px;
            border-radius: 999px;
            background: #22c55e;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 24px;
        }

        .card-success h1 {
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 8px;
        }

        .card-success p {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 24px;
        }

        .btn-row {
            display: flex;
            justify-content: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-outline-primary {
            background: #ffffff;
            color: #0f6fff;
            border-color: #0f6fff;
        }

        .btn-outline-primary:hover {
            background: #f0f7ff;
        }

        .btn-primary {
            background: #0f6fff;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #0d5dd9;
        }

        .card-address {
            padding: 20px 22px;
        }

        .address-title {
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .address-title span {
            color: #6b7280;
        }

        .address-box {
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            background: #f9fafb;
            padding: 14px 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .address-icon {
            width: 32px;
            height: 32px;
            border-radius: 999px;
            background: #d2c7fe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #155DFC;
            flex-shrink: 0;
        }

        .address-text {
            flex: 1;
            font-size: 13px;
            color: #374151;
            line-height: 1.5;
        }

        .address-name {
            font-weight: 600;
            margin-bottom: 2px;
        }

        .address-check {
            color: #22c55e;
            font-size: 18px;
        }

        /* Order Details Section */
        .card-order-details {
            padding: 20px 22px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }

        .order-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
        }

        .shipment-badge {
            font-size: 13px;
            color: #6b7280;
        }

        .shipment-card {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
        }

        .shipment-info {
            flex: 1;
        }

        .shipment-count {
            font-size: 13px;
            color: #374151;
            margin-bottom: 4px;
        }

        .delivery-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .delivery-date {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }

        .express-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #6366f1;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
        }

        .express-badge i {
            font-size: 20px;
        }

        /* Bestsellers Carousel */
        .carousel-section {
            margin-top: 24px;
            margin-bottom: 24px;
        }

        .carousel-container {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            border-radius: 16px;
            padding: 70px;
            position: relative;
            overflow: hidden;
            min-height: 240px;
            display: flex;
            align-items: center;
        }

        .carousel-content {
            flex: 1;
            z-index: 2;
        }

        .carousel-title {
            font-size: 24px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 8px;
        }

        .carousel-subtitle {
            font-size: 16px;
            color: #374151;
            margin: 0;
        }

        .carousel-image {
            position: absolute;
            right: 60px;
            top: 50%;
            transform: translateY(-50%);
            width: 280px;
            height: 280px;
            background: radial-gradient(circle, #fff9e6 0%, transparent 70%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1;
        }

        .carousel-image img {
            width: 200px;
            height: 200px;
            object-fit: contain;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ffffff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
            transition: all 0.2s;
            z-index: 3;
        }

        .carousel-nav:hover {
            background: #f9fafb;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .carousel-nav.prev {
            left: 20px;
        }

        .carousel-nav.next {
            right: 20px;
        }

        .carousel-dots {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 8px;
            z-index: 3;
        }

        .carousel-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.2s;
        }

        .carousel-dot.active {
            background: #ffffff;
            width: 24px;
            border-radius: 4px;
        }

        /* Brand Stores Section */
        .brands-section {
            margin-bottom: 24px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 20px;
            letter-spacing: 0.5px;
        }

        .brands-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .brand-card {
            background: #000000;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        .brand-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 111, 255, 0.1) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .brand-card:hover::before {
            opacity: 1;
        }

        .brand-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .brand-name {
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.3;
        }

        .brand-link {
            color: #0f6fff;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: all 0.3s ease;
        }

        .brand-link:hover {
            gap: 8px;
            color: #3d8fff;
        }

        .brand-link i {
            font-size: 12px;
            transition: transform 0.3s ease;
        }

        .brand-card:hover .brand-link i {
            transform: translateX(-4px);
        }

        .brands-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 16px;
        }

        .brand-dot {
            width: 32px;
            height: 4px;
            background: #d1d5db;
            border-radius: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .brand-dot.active {
            background: #111827;
        }

        .brand-dot:hover {
            background: #9ca3af;
        }

        /* Valu Payment Section */
        .valu-section {
            margin-bottom: 24px;
        }

        .valu-card {
            background: linear-gradient(135deg, #14b8a6 0%, #06b6d4 100%);
            border-radius: 16px;
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 40px;
            position: relative;
            overflow: hidden;
        }

        .valu-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }

        .valu-left {
            display: flex;
            align-items: center;
            gap: 24px;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .valu-logo {
            font-size: 32px;
            font-weight: 900;
            color: #ffffff;
            font-family: 'Arial', sans-serif;
        }

        .valu-offer {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .offer-title {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }

        .offer-badge {
            background: #dc2626;
            color: #ffffff;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
            width: fit-content;
        }

        .valu-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 32px;
        }

        .valu-right {
            display: flex;
            gap: 20px;
            position: relative;
            z-index: 2;
        }

        .valu-stat {
            background: #ffffff;
            padding: 16px 24px;
            border-radius: 12px;
            text-align: center;
            min-width: 120px;
        }

        .stat-value {
            font-size: 32px;
            font-weight: 900;
            color: #f97316;
            line-height: 1;
            margin-bottom: 4px;
        }

        .stat-symbol {
            font-size: 24px;
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: #6b7280;
            letter-spacing: 0.5px;
        }

        /* Responsive for Brand Stores */
        @media (max-width: 1024px) {
            .brands-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .brands-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .section-title {
                font-size: 16px;
            }

            .brand-card {
                padding: 16px;
            }

            .brand-name {
                font-size: 14px;
            }

            .valu-card {
                flex-direction: column;
                padding: 30px 24px;
                gap: 24px;
            }

            .valu-left {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }

            .valu-right {
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }

            .valu-stat {
                min-width: 100px;
                padding: 12px 16px;
            }

            .stat-value {
                font-size: 24px;
            }

            .offer-title {
                font-size: 18px;
            }

            .valu-logo {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .brands-grid {
                grid-template-columns: 1fr;
            }

            .valu-card {
                padding: 24px 16px;
            }

            .valu-right {
                width: 100%;
            }

            .valu-stat {
                flex: 1;
                min-width: 90px;
                padding: 10px 12px;
            }

            .stat-value {
                font-size: 20px;
            }

            .stat-label {
                font-size: 10px;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main {
                padding: 16px;
            }

            .topbar {
                padding: 12px 16px;
            }

            .topbar>div:last-child {
                display: none;
            }

            .card-success {
                padding: 24px 16px;
            }

            .btn-row {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
            }

            .order-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }

            .shipment-card {
                flex-direction: column;
            }

            .express-badge {
                align-self: flex-start;
            }

            .carousel-container {
                padding: 24px 20px;
                min-height: 200px;
            }

            .carousel-title {
                font-size: 20px;
            }

            .carousel-subtitle {
                font-size: 14px;
            }

            .carousel-image {
                right: -20px;
                width: 180px;
                height: 180px;
                opacity: 0.6;
            }

            .carousel-image img {
                width: 140px;
                height: 140px;
            }

            .promo-circle {
                width: 140px;
                height: 140px;
            }

            .promo-percentage {
                font-size: 48px;
            }

            .promo-text {
                font-size: 18px;
            }

            .products-grid {
                width: 160px;
                height: 160px;
                gap: 8px;
            }

            .carousel-cta-btn {
                font-size: 13px;
                padding: 10px 20px;
            }

            .category-tags {
                gap: 6px;
            }

            .tag {
                font-size: 11px;
                padding: 6px 12px;
            }

            .carousel-nav {
                width: 36px;
                height: 36px;
            }

            .carousel-nav.prev {
                left: 12px;
            }

            .carousel-nav.next {
                right: 12px;
            }
        }

        @media (max-width: 480px) {
            .carousel-container {
                padding: 20px 16px;
                min-height: 160px;
            }

            .carousel-title {
                font-size: 18px;
            }

            .carousel-subtitle {
                font-size: 13px;
            }

            .carousel-image {
                width: 140px;
                height: 140px;
            }

            .carousel-image img {
                width: 100px;
                height: 100px;
            }

            .promo-circle {
                width: 110px;
                height: 110px;
            }

            .promo-percentage {
                font-size: 36px;
            }

            .promo-text {
                font-size: 14px;
            }

            .products-grid {
                width: 130px;
                height: 130px;
                gap: 6px;
            }

            .flash-badge {
                font-size: 11px;
                padding: 6px 12px;
            }

            .carousel-cta-btn {
                font-size: 12px;
                padding: 8px 16px;
            }
        }

        /* Order Details Card */
        .card-order-details {
            margin-bottom: 20px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e5e7eb;
        }

        .order-title {
            font-size: 18px;
            font-weight: 600;
            color: #111;
            margin: 0;
        }

        .order-meta {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .order-number {
            font-size: 13px;
            color: #6b7280;
        }

        .shipment-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-tag.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-tag.processing {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-tag.shipped {
            background: #e0e7ff;
            color: #4338ca;
        }

        .status-tag.delivered {
            background: #d1fae5;
            color: #065f46;
        }

        .status-tag.cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Order Items Section */
        .order-items-section {
            margin-bottom: 25px;
        }

        .items-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #374151;
        }

        .order-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .item-image {
            width: 70px;
            height: 70px;
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
            flex-shrink: 0;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e5e7eb;
            color: #9ca3af;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: #111;
            margin-bottom: 4px;
        }

        .item-variant {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .item-quantity {
            font-size: 12px;
            color: #6b7280;
        }

        .item-price {
            text-align: right;
        }

        .price-current {
            font-size: 15px;
            font-weight: 600;
            color: #111;
        }

        .price-original {
            font-size: 12px;
            color: #9ca3af;
            text-decoration: line-through;
        }

        /* Shipment Section */
        .shipment-section {
            margin-bottom: 25px;
        }

        .shipment-header {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 15px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 12px;
        }

        .shipment-header i {
            font-size: 18px;
            color: #6366f1;
        }

        .shipment-card {
            background: #f8fafc;
            border-radius: 8px;
            padding: 16px;
            position: relative;
        }

        .shipment-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .shipment-count {
            font-size: 14px;
            font-weight: 500;
            color: #374151;
        }

        .delivery-status {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .delivery-label,
        .delivery-date {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        .delivery-label {
            color: #6b7280;
        }

        .delivery-date {
            color: #111;
            font-weight: 500;
        }

        .delivery-date.delivered {
            color: #059669;
        }

        .delivery-date.pending {
            color: #f59e0b;
        }

        .tracking-info {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px;
            background: #fff;
            border-radius: 6px;
            margin-top: 10px;
        }

        .tracking-label {
            font-size: 12px;
            color: #6b7280;
        }

        .tracking-number {
            font-size: 13px;
            font-weight: 600;
            color: #111;
            font-family: monospace;
        }

        .btn-copy {
            background: none;
            border: none;
            color: #6366f1;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 4px;
            transition: background 0.2s;
        }

        .btn-copy:hover {
            background: #eef2ff;
        }

        .express-badge {
            position: absolute;
            top: 16px;
            right: 16px;
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Order Summary */
        .order-summary {
            background: #f9fafb;
            padding: 16px;
            border-radius: 8px;
        }

        .summary-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 12px;
            color: #374151;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            color: #374151;
        }

        .summary-row.discount {
            color: #059669;
        }

        .summary-row.total {
            font-size: 16px;
            font-weight: 600;
            color: #111;
            padding-top: 12px;
        }

        .summary-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 12px 0;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background: #fff;
            border-radius: 6px;
            margin-top: 12px;
            font-size: 13px;
            color: #374151;
        }

        .payment-method i {
            color: #6366f1;
        }

        .payment-status {
            margin-left: auto;
            padding: 4px 10px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 500;
        }

        .payment-status.paid {
            background: #d1fae5;
            color: #065f46;
        }

        .payment-status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .payment-status.failed {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
    <div class="page">

        <div class="topbar">
            <div class="topbar-left">
                <button type="button" class="back-btn" onclick="window.history.back()">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <span>Cart</span>
            </div>
            <div style="font-size:13px;opacity:.9;">
                For assistance, call 16368
            </div>
        </div>

        <main class="main">
            <div class="container">

                {{-- Success Card --}}
                <div class="card card-success">
                    <div class="success-circle-outer">
                        <div class="success-circle-inner">
                            <i class="bi bi-check-lg"></i>
                        </div>
                    </div>

                    <h1>Order placed</h1>
                    <p>Your order has been successfully placed.</p>

                    <div class="btn-row">
                        <a href="{{ route('setting.orders.show', $order->id) }}" class="btn btn-outline-primary">VIEW
                            ORDER DETAILS</a>
                        <a href="{{ route('home') }}" class="btn btn-primary">CONTINUE SHOPPING</a>
                    </div>
                </div>

                {{-- Delivery Address --}}
                <div class="card card-address">
                    <div class="address-title">
                        Delivery address <span>({{ $order->address->type ?? 'Home' }})</span>
                    </div>

                    <div class="address-box">
                        <div class="address-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>

                        <div class="address-text">
                            <div class="address-name">{{ $order->address->name ?? $order->user->name }}</div>
                            <div>{{ $order->address->street }}, {{ $order->address->city }} -
                                {{ $order->address->state }} - {{ $order->address->country }}</div>
                            <div style="margin-top:4px;color:#6b7280;">{{ $order->address->phone }}</div>
                        </div>

                        <div class="address-check">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                    </div>
                </div>

                {{-- Order Details Section --}}
                <div class="card card-order-details">
                    <div class="order-header">
                        <h2 class="order-title">Order details</h2>
                        <div class="order-meta">
                            <span class="order-number">Order #{{ $order->id }}</span>
                            <span class="shipment-badge {{ $order->getStatusBadgeClass() }}">
                                {{ $order->getStatusText() }}
                            </span>
                        </div>
                    </div>

                    {{-- Order Items --}}
                    <div class="order-items-section">
                        <h3 class="items-title">Items in this order ({{ $order->items->count() }})</h3>

                        @foreach ($order->items as $item)
                            <div class="order-item">
                                {{-- ✅ عرض الصورة الصحيحة حسب اللون --}}
                                <div class="item-image">
                                    @if ($item->product)
                                        <img src="{{ $item->display_image }}" alt="{{ $item->product->name }}"
                                            style="width: 100%; height: 100%; object-fit: contain;">
                                    @else
                                        <div class="no-image">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </div>

                                <div class="item-details">
                                    {{-- ✅ اسم البراند --}}
                                    @if ($item->product && $item->product->brand)
                                        <div class="item-brand"
                                            style="font-size: 12px; color: #6b7280; margin-bottom: 4px;">
                                            {{ $item->product->brand->name }}
                                        </div>
                                    @endif

                                    {{-- ✅ اسم المنتج --}}
                                    <div class="item-name">
                                        {{ $item->product->name ?? 'Product' }}
                                    </div>

                                    {{-- ✅ عرض اللون المختار --}}
                                    @if ($item->selected_color)
                                        <div class="item-color"
                                            style="margin-top: 6px; display: flex; align-items: center; gap: 6px;">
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

                                    {{-- ✅ الكمية --}}
                                    <div class="item-quantity"
                                        style="margin-top: 6px; font-size: 13px; color: #6b7280;">
                                        Qty: {{ $item->quantity }}
                                    </div>
                                </div>

                                <div class="item-price">
                                    {{-- ✅ السعر الحالي --}}
                                    <div class="price-current">
                                        EGP {{ number_format($item->price, 2) }}
                                    </div>

                                    {{-- ✅ السعر الأصلي (مشطوب) إذا كان هناك خصم --}}
                                    @if ($item->product && $item->product->price > $item->price)
                                        <div class="price-original"
                                            style="text-decoration: line-through;
                                                        color: #9ca3af;
                                                        font-size: 12px;
                                                        margin-top: 4px;">
                                            EGP {{ number_format($item->product->price, 2) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Shipment Information --}}
                    <div class="shipment-section">
                        <div class="shipment-header">
                            <i class="bi bi-truck"></i>
                            <span>Shipment Information</span>
                        </div>

                        <div class="shipment-card">
                            <div class="shipment-info">
                                <div class="shipment-count">
                                    Shipment 1 of 1 ({{ $order->items->sum('quantity') }}
                                    {{ $order->items->sum('quantity') > 1 ? 'items' : 'item' }})
                                </div>

                                <div class="delivery-status">
                                    <div class="delivery-label">
                                        <i class="bi bi-clock"></i>
                                        {{ $order->getDeliveryText() }}
                                    </div>

                                    @if ($order->shipment && $order->shipment->estimated_delivery_date)
                                        <div class="delivery-date">
                                            <i class="bi bi-calendar-check"></i>
                                            Arriving by
                                            {{ $order->shipment->estimated_delivery_date->format('D, M d') }}
                                        </div>
                                    @elseif($order->order_status === 'delivered')
                                        <div class="delivery-date delivered">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Delivered on {{ $order->updated_at->format('D, M d, Y') }}
                                        </div>
                                    @else
                                        <div class="delivery-date pending">
                                            <i class="bi bi-hourglass-split"></i>
                                            Estimated delivery will be updated soon
                                        </div>
                                    @endif
                                </div>

                                @if ($order->shipment && $order->shipment->tracking_number)
                                    <div class="tracking-info">
                                        <span class="tracking-label">Tracking Number:</span>
                                        <span class="tracking-number">{{ $order->shipment->tracking_number }}</span>
                                        <button class="btn-copy"
                                            onclick="copyTracking('{{ $order->shipment->tracking_number }}')">
                                            <i class="bi bi-clipboard"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>

                            @if ($order->shipment && $order->shipment->shipping_method === 'express')
                                <div class="express-badge">
                                    <i class="bi bi-lightning-fill"></i>
                                    <span>express</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="order-summary">
                        <h3 class="summary-title">Order Summary</h3>

                        <div class="summary-row">
                            <span>Subtotal ({{ $order->items->sum('quantity') }} items)</span>
                            <span>EGP {{ number_format($order->subtotal, 2) }}</span>
                        </div>

                        @if ($order->coupon)
                            <div class="summary-row discount">
                                <span>
                                    <i class="bi bi-tag-fill"></i>
                                    Discount ({{ $order->coupon->code }})
                                </span>
                                <span class="text-success">-EGP
                                    {{ number_format($order->coupon->discount_amount, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>{{ $order->shipping > 0 ? 'EGP ' . number_format($order->shipping, 2) : 'FREE' }}</span>
                        </div>

                        @if ($order->tax > 0)
                            <div class="summary-row">
                                <span>Tax</span>
                                <span>EGP {{ number_format($order->tax, 2) }}</span>
                            </div>
                        @endif

                        <div class="summary-divider"></div>

                        <div class="summary-row total">
                            <span>Total</span>
                            <span>EGP {{ number_format($order->total, 2) }}</span>
                        </div>

                        <div class="payment-method">
                            <i class="bi bi-credit-card"></i>
                            <span>Paid via {{ ucfirst($order->payment_method) }}</span>
                            <span class="payment-status {{ $order->payment_status }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <script>
                    function copyTracking(trackingNumber) {
                        navigator.clipboard.writeText(trackingNumber).then(() => {
                            alert('Tracking number copied!');
                        });
                    }
                </script>

                {{-- Bestsellers Carousel Section --}}
                <div class="carousel-section">
                    <div class="carousel-container">
                        <button class="carousel-nav prev">
                            <i class="bi bi-chevron-left"></i>
                        </button>

                        <div class="carousel-content">
                            <h3 class="carousel-title">Bestsellers this season</h3>
                            <p class="carousel-subtitle">Discover your new favs!</p>
                        </div>

                        <div class="carousel-image">
                            <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=400&fit=crop"
                                alt="Headphones"
                                onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22200%22%3E%3Crect fill=%22%23ddd%22 width=%22200%22 height=%22200%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 dy=%22.3em%22 fill=%22%23999%22 font-size=%2220%22%3EHeadphones%3C/text%3E%3C/svg%3E'">
                        </div>

                        <button class="carousel-nav next">
                            <i class="bi bi-chevron-right"></i>
                        </button>

                        <div class="carousel-dots">
                            <span class="carousel-dot active"></span>
                            <span class="carousel-dot"></span>
                            <span class="carousel-dot"></span>
                        </div>
                    </div>
                </div>

                <div class="brands-section">
                    <h2 class="section-title">OFFICIAL BRAND STORES</h2>

                    <div class="brands-grid">
                        @forelse($brands as $brand)
                            <div class="brand-card">
                                <div class="brand-name">{{ $brand->name }}</div>
                                <a href="{{ route('brand.show', $brand->id) }}" class="brand-link">
                                    Visit the store
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </div>
                        @empty
                            <div class="brand-card">
                                <div class="brand-name">No brands available</div>
                            </div>
                        @endforelse
                    </div>

                    @if ($brands->count() > 6)
                        <div class="brands-dots">
                            <span class="brand-dot active"></span>
                            <span class="brand-dot"></span>
                        </div>
                    @endif
                </div>

                {{-- Valu Payment Section --}}
                <div class="valu-section">
                    <div class="valu-card">
                        <div class="valu-left">
                            <div class="valu-logo">valu+</div>
                            <div class="valu-offer">
                                <div class="offer-title">Buy now, pay later</div>
                                <div class="offer-badge">up to 3 months</div>
                            </div>
                            <div class="valu-icon">
                                <i class="bi bi-phone"></i>
                            </div>
                        </div>

                        <div class="valu-right">
                            <div class="valu-stat">
                                <div class="stat-value">0<span class="stat-symbol">%</span></div>
                                <div class="stat-label">INTEREST</div>
                            </div>
                            <div class="valu-stat">
                                <div class="stat-value">0</div>
                                <div class="stat-label">HIDDEN FEES</div>
                            </div>
                            <div class="valu-stat">
                                <div class="stat-value">0</div>
                                <div class="stat-label">DOWN PAYMENT</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        // Carousel functionality
        const slides = document.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        const prevBtn = document.querySelector('.carousel-nav.prev');
        const nextBtn = document.querySelector('.carousel-nav.next');
        let currentSlide = 0;
        let autoPlayInterval;

        function showSlide(index) {
            slides.forEach(slide => {
                slide.classList.remove('active');
            });

            slides[index].classList.add('active');

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        function startAutoPlay() {
            autoPlayInterval = setInterval(nextSlide, 5000);
        }

        function stopAutoPlay() {
            clearInterval(autoPlayInterval);
        }

        if (prevBtn && nextBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                stopAutoPlay();
                startAutoPlay();
            });

            nextBtn.addEventListener('click', () => {
                nextSlide();
                stopAutoPlay();
                startAutoPlay();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                showSlide(currentSlide);
                stopAutoPlay();
                startAutoPlay();
            });
        });

        if (slides.length > 0) {
            startAutoPlay();
        }

        const carouselWrapper = document.querySelector('.carousel-wrapper');
        if (carouselWrapper) {
            carouselWrapper.addEventListener('mouseenter', stopAutoPlay);
            carouselWrapper.addEventListener('mouseleave', startAutoPlay);
        }
    </script>
</body>

</html>
