@extends('admin.layouts.app')

@section('title', 'تعديل عرض محدود')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h4 class="page-title mb-2">تعديل عرض محدود</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.countdown_deals.index') }}">العروض المحدودة</a>
                                </li>
                                <li class="breadcrumb-item active">تعديل</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('admin.countdown_deals.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-right ms-2"></i>
                        رجوع
                    </a>
                </div>
            </div>

            @php
                $errors = $errors ?? session('errors');
            @endphp

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-8">
                    <form action="{{ route('admin.countdown_deals.update', $deal) }}" method="POST" id="countdownForm">
                        @csrf
                        @method('PUT')

                        <!-- بيانات العرض الأساسية -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-clock ms-2"></i>
                                    بيانات العرض المحدود
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <!-- اختيار المنتج -->
                                <div class="mb-4">
                                    <label for="product_id" class="form-label required">المنتج</label>
                                    <select
                                        class="form-select {{ $errors && $errors->has('product_id') ? 'is-invalid' : '' }}"
                                        id="product_id"
                                        name="product_id"
                                        required>
                                        <option value="">اختر المنتج...</option>
                                        @foreach($products as $product)
                                            <option
                                                value="{{ $product->id }}"
                                                data-price="{{ $product->price }}"
                                                data-category="{{ $product->category->name ?? 'غير محدد' }}"
                                                {{ old('product_id', $deal->product_id) == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - {{ number_format($product->price, 2) }} جنيه
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        يظهر فقط المنتجات النشطة والمتوفرة في المخزون
                                    </small>
                                    @if($errors && $errors->has('product_id'))
                                        <div class="invalid-feedback">{{ $errors->first('product_id') }}</div>
                                    @endif
                                </div>

                                <!-- معلومات المنتج المختار -->
                                <div id="product-info" class="alert alert-info mb-4">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <strong>المنتج الحالي:</strong>
                                            <span>{{ $deal->product->name }}</span>
                                        </div>
                                        <div class="col-md-4">
                                            <strong>السعر الأصلي:</strong>
                                            <span id="original-price">{{ number_format($deal->product->price, 2) }}</span> جنيه
                                        </div>
                                        <div class="col-md-4">
                                            <strong>التصنيف:</strong>
                                            <span id="product-category">{{ $deal->product->category->name ?? 'غير محدد' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <!-- سعر العرض -->
                                    <div class="col-md-6">
                                        <label for="discount_price" class="form-label required">سعر العرض</label>
                                        <div class="input-group">
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0.01"
                                                class="form-control {{ $errors && $errors->has('discount_price') ? 'is-invalid' : '' }}"
                                                id="discount_price"
                                                name="discount_price"
                                                value="{{ old('discount_price', $deal->discount_price) }}"
                                                placeholder="مثال: 150.00"
                                                required>
                                            <span class="input-group-text">EGP</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            <i class="fas fa-info-circle ms-1"></i>
                                            يجب أن يكون أقل من السعر الأصلي
                                        </small>
                                        @if($errors && $errors->has('discount_price'))
                                            <div class="invalid-feedback">{{ $errors->first('discount_price') }}</div>
                                        @endif
                                    </div>

                                    <!-- نسبة التوفير -->
                                    <div class="col-md-6">
                                        <label class="form-label">نسبة التوفير</label>
                                        <div class="input-group">
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="discount-percentage"
                                                readonly
                                                value="{{ number_format((($deal->product->price - $deal->discount_price) / $deal->product->price) * 100, 2) }}"
                                                placeholder="سيتم الحساب تلقائياً">
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            يتم حساب النسبة تلقائياً
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توقيت العرض -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-calendar-alt ms-2"></i>
                                    توقيت العرض
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3">
                                    <!-- تاريخ البدء -->
                                    <div class="col-md-6">
                                        <label for="start_at" class="form-label required">تاريخ ووقت البدء</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-check"></i>
                                            </span>
                                            <input
                                                type="datetime-local"
                                                class="form-control {{ $errors && $errors->has('start_at') ? 'is-invalid' : '' }}"
                                                id="start_at"
                                                name="start_at"
                                                value="{{ old('start_at', $deal->start_at ? date('Y-m-d\TH:i', strtotime($deal->start_at)) : '') }}"
                                                required>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            تاريخ بدء العرض
                                        </small>
                                        @if($errors && $errors->has('start_at'))
                                            <div class="invalid-feedback">{{ $errors->first('start_at') }}</div>
                                        @endif
                                    </div>

                                    <!-- تاريخ الانتهاء -->
                                    <div class="col-md-6">
                                        <label for="end_at" class="form-label required">تاريخ ووقت الانتهاء</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar-times"></i>
                                            </span>
                                            <input
                                                type="datetime-local"
                                                class="form-control {{ $errors && $errors->has('end_at') ? 'is-invalid' : '' }}"
                                                id="end_at"
                                                name="end_at"
                                                value="{{ old('end_at', $deal->end_at ? date('Y-m-d\TH:i', strtotime($deal->end_at)) : '') }}"
                                                required>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            يجب أن يكون بعد تاريخ البدء
                                        </small>
                                        @if($errors && $errors->has('end_at'))
                                            <div class="invalid-feedback">{{ $errors->first('end_at') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <!-- مدة العرض -->
                                <div class="alert alert-light mt-3" id="deal-duration">
                                    <strong>مدة العرض:</strong>
                                    <span id="duration-text">قم باختيار التواريخ لحساب المدة</span>
                                </div>
                            </div>
                        </div>

                        <!-- معلومات إضافية -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-info-circle ms-2"></i>
                                    معلومات العرض
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <strong>تاريخ الإنشاء:</strong>
                                            <span>{{ $deal->created_at->format('Y-m-d H:i') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-item">
                                            <strong>آخر تحديث:</strong>
                                            <span>{{ $deal->updated_at->format('Y-m-d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save ms-2"></i>
                                تحديث العرض
                            </button>
                            <a href="{{ route('admin.countdown_deals.index') }}" class="btn btn-light px-4">
                                <i class="fas fa-times ms-2"></i>
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- حالة العرض -->
                    <div class="info-card mb-4">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-line ms-2"></i>
                                حالة العرض
                            </h6>
                        </div>
                        <div class="info-card-body">
                            @php
                                $now = now();
                                $startAt = \Carbon\Carbon::parse($deal->start_at);
                                $endAt = \Carbon\Carbon::parse($deal->end_at);

                                if ($now->lt($startAt)) {
                                    $status = 'قادم';
                                    $statusClass = 'info';
                                    $statusIcon = 'clock';
                                } elseif ($now->between($startAt, $endAt)) {
                                    $status = 'نشط';
                                    $statusClass = 'success';
                                    $statusIcon = 'check-circle';
                                } else {
                                    $status = 'منتهي';
                                    $statusClass = 'danger';
                                    $statusIcon = 'times-circle';
                                }
                            @endphp

                            <div class="status-badge status-{{ $statusClass }}">
                                <i class="fas fa-{{ $statusIcon }} ms-2"></i>
                                {{ $status }}
                            </div>

                            @if($status === 'قادم')
                                <p class="mt-3 mb-0 small text-muted">
                                    سيبدأ العرض في: {{ $startAt->diffForHumans() }}
                                </p>
                            @elseif($status === 'نشط')
                                <p class="mt-3 mb-0 small text-muted">
                                    ينتهي العرض في: {{ $endAt->diffForHumans() }}
                                </p>
                            @else
                                <p class="mt-3 mb-0 small text-muted">
                                    انتهى العرض منذ: {{ $endAt->diffForHumans() }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- ملاحظات -->
                    <div class="info-card mb-4">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-lightbulb ms-2"></i>
                                ملاحظات مهمة
                            </h6>
                        </div>
                        <div class="info-card-body">
                            <ul class="info-list">
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يجب أن يكون سعر العرض أقل من السعر الأصلي
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    لا يمكن أن تتداخل العروض لنفس المنتج
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    تأكد من صحة التواريخ والأوقات المدخلة
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    التعديلات تطبق فوراً على الموقع
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- معلومات المنتج -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-box ms-2"></i>
                                معلومات المنتج الحالي
                            </h6>
                        </div>
                        <div class="info-card-body">
                            <div class="product-info-item">
                                <strong>الاسم:</strong>
                                <p>{{ $deal->product->name }}</p>
                            </div>
                            <div class="product-info-item">
                                <strong>السعر الأصلي:</strong>
                                <p>{{ number_format($deal->product->price, 2) }} جنيه</p>
                            </div>
                            <div class="product-info-item">
                                <strong>سعر العرض الحالي:</strong>
                                <p class="text-danger">{{ number_format($deal->discount_price, 2) }} جنيه</p>
                            </div>
                            <div class="product-info-item mb-0">
                                <strong>التوفير:</strong>
                                <p class="text-success">
                                    {{ number_format($deal->product->price - $deal->discount_price, 2) }} جنيه
                                    ({{ number_format((($deal->product->price - $deal->discount_price) / $deal->product->price) * 100, 2) }}%)
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Form Cards */
        .form-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }

        .form-card-header {
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .form-card-header h6 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #374151;
        }

        .form-card-body {
            padding: 1.5rem;
        }

        /* Info Cards */
        .info-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .info-card-header {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #bfdbfe;
        }

        .info-card-header h6 {
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e40af;
        }

        .info-card-body {
            padding: 1.25rem;
        }

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: #374151;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }

        .form-label.required::after {
            content: ' *';
            color: #ef4444;
        }

        .form-control, .form-select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.625rem 0.875rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #ef4444;
        }

        .input-group-text {
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            color: #6b7280;
            font-size: 0.875rem;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-light {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            color: #374151;
        }

        .btn-light:hover {
            background-color: #f3f4f6;
        }

        /* Lists */
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: 0.625rem 0;
            font-size: 0.875rem;
            color: #4b5563;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        /* Page Header */
        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
            font-size: 0.875rem;
        }

        .breadcrumb-item a {
            color: #6b7280;
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            color: #667eea;
        }

        .breadcrumb-item.active {
            color: #9ca3af;
        }

        /* Alert Styles */
        .alert-info {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            border-radius: 8px;
        }

        .alert-light {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            color: #374151;
            border-radius: 8px;
        }

        /* Status Badge */
        .status-badge {
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            text-align: center;
            font-size: 1rem;
        }

        .status-badge.status-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .status-badge.status-info {
            background-color: #dbeafe;
            color: #1e40af;
            border: 1px solid #93c5fd;
        }

        .status-badge.status-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* Info Items */
        .info-item {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item strong {
            color: #6b7280;
            font-size: 0.875rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .info-item span {
            color: #374151;
            font-size: 0.9rem;
        }

        /* Product Info Items */
        .product-info-item {
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f3f4f6;
        }

        .product-info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .product-info-item strong {
            color: #6b7280;
            font-size: 0.875rem;
            display: block;
            margin-bottom: 0.25rem;
        }

        .product-info-item p {
            color: #374151;
            font-size: 0.95rem;
            margin: 0;
            font-weight: 500;
        }

        .invalid-feedback {
            display: block;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .form-card-body {
                padding: 1.25rem;
            }

            .page-title {
                font-size: 1.25rem;
            }
        }

        @media (max-width: 767.98px) {
            .form-card-body {
                padding: 1rem;
            }

            .form-card-header {
                padding: 0.875rem 1rem;
            }

            .info-card-header, .info-card-body {
                padding: 1rem;
            }

            .btn {
                width: 100%;
            }

            .page-header .btn {
                width: auto;
            }
        }

        @media (max-width: 575.98px) {
            .container-fluid {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .page-title {
                font-size: 1.1rem;
            }

            .breadcrumb {
                font-size: 0.8rem;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productSelect = document.getElementById('product_id');
            const discountPriceInput = document.getElementById('discount_price');
            const originalPriceSpan = document.getElementById('original-price');
            const productCategorySpan = document.getElementById('product-category');
            const discountPercentageInput = document.getElementById('discount-percentage');
            const startAtInput = document.getElementById('start_at');
            const endAtInput = document.getElementById('end_at');
            const durationText = document.getElementById('duration-text');

            let originalPrice = {{ $deal->product->price }};

            // عند اختيار منتج
            if (productSelect) {
                productSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        originalPrice = parseFloat(selectedOption.dataset.price);
                        const category = selectedOption.dataset.category;

                        originalPriceSpan.textContent = originalPrice.toFixed(2);
                        productCategorySpan.textContent = category;

                        // حساب نسبة التوفير إذا كان هناك سعر عرض مدخل
                        calculateDiscount();
                    }
                });
            }

            // عند تغيير سعر العرض
            if (discountPriceInput) {
                discountPriceInput.addEventListener('input', calculateDiscount);
            }

            // دالة حساب نسبة التوفير
            function calculateDiscount() {
                const discountPrice = parseFloat(discountPriceInput.value);

                if (originalPrice > 0 && discountPrice > 0) {
                    if (discountPrice >= originalPrice) {
                        discountPercentageInput.value = 'السعر يجب أن يكون أقل من الأصلي';
                        discountPercentageInput.style.color = '#ef4444';
                    } else {
                        const percentage = ((originalPrice - discountPrice) / originalPrice * 100).toFixed(2);
                        discountPercentageInput.value = percentage;
                        discountPercentageInput.style.color = '#10b981';
                    }
                } else {
                    discountPercentageInput.value = '';
                }
            }

            // حساب مدة العرض
            function calculateDuration() {
                const startAt = new Date(startAtInput.value);
                const endAt = new Date(endAtInput.value);

                if (startAtInput.value && endAtInput.value && endAt > startAt) {
                    const diffTime = Math.abs(endAt - startAt);
                    const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));
                    const diffHours = Math.floor((diffTime % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const diffMinutes = Math.floor((diffTime % (1000 * 60 * 60)) / (1000 * 60));

                    let durationStr = '';
                    if (diffDays > 0) durationStr += `${diffDays} يوم `;
                    if (diffHours > 0) durationStr += `${diffHours} ساعة `;
                    if (diffMinutes > 0) durationStr += `${diffMinutes} دقيقة`;

                    durationText.textContent = durationStr || 'أقل من دقيقة';
                    durationText.style.color = '#10b981';
                } else if (startAtInput.value && endAtInput.value) {
                    durationText.textContent = 'تاريخ الانتهاء يجب أن يكون بعد تاريخ البدء';
                    durationText.style.color = '#ef4444';
                } else {
                    durationText.textContent = 'قم باختيار التواريخ لحساب المدة';
                    durationText.style.color = '#6b7280';
                }
            }

            // عند تغيير التواريخ
            if (startAtInput && endAtInput) {
                startAtInput.addEventListener('change', calculateDuration);
                endAtInput.addEventListener('change', calculateDuration);

                // حساب المدة عند تحميل الصفحة
                calculateDuration();
            }

            // حساب نسبة التوفير عند تحميل الصفحة
            calculateDiscount();

            // تفعيل tooltips إذا كان Bootstrap متاح
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            // Success notification
            @if (session('success'))
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'تم بنجاح',
                        text: '{{ session('success') }}',
                        showConfirmButton: false,
                        timer: 2000
                    });
                }
            @endif
        });
    </script>
@endsection
