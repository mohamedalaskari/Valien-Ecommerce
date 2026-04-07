@extends('admin.layouts.app')

@section('title', 'إعدادات رسوم الطلبات')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h4 class="page-title mb-2">إعدادات رسوم الطلبات</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item active">رسوم الطلبات</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('admin.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-right ms-2"></i>
                        رجوع
                    </a>
                </div>
            </div>

            @php
                $errors = $errors ?? session('errors');
            @endphp

            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-check-circle ms-2"></i>
                    <strong>تم بنجاح!</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors && $errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle ms-2"></i>
                    <strong>أخطاء التحقق:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-8">
                    <form action="{{ route('admin.order-charges.update') }}" method="POST" id="orderChargesForm">
                        @csrf
                        @method('PUT')

                        <!-- إعدادات الضريبة -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-percentage ms-2"></i>
                                    إعدادات الضريبة
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <!-- نسبة الضريبة -->
                                <div class="mb-4">
                                    <label for="tax" class="form-label required">نسبة الضريبة (%)</label>
                                    <div class="input-group">
                                        <input
                                            type="number"
                                            class="form-control {{ $errors && $errors->has('tax') ? 'is-invalid' : '' }}"
                                            id="tax"
                                            name="tax"
                                            value="{{ old('tax', $orderCharges->tax ?? 0) }}"
                                            step="0.01"
                                            min="0"
                                            max="100"
                                            placeholder="0.00"
                                            required>
                                        <span class="input-group-text">%</span>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        أدخل نسبة الضريبة التي سيتم تطبيقها على جميع الطلبات (0-100)
                                    </small>
                                    @if($errors && $errors->has('tax'))
                                        <div class="invalid-feedback">{{ $errors->first('tax') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- إعدادات الشحن -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-shipping-fast ms-2"></i>
                                    إعدادات الشحن
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3">
                                    <!-- الشحن العادي -->
                                    <div class="col-md-6">
                                        <label for="shipping" class="form-label required">تكلفة الشحن العادي</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-truck"></i>
                                            </span>
                                            <input
                                                type="number"
                                                class="form-control {{ $errors && $errors->has('shipping') ? 'is-invalid' : '' }}"
                                                id="shipping"
                                                name="shipping"
                                                value="{{ old('shipping', $orderCharges->shipping ?? 0) }}"
                                                step="0.01"
                                                min="0"
                                                placeholder="0.00"
                                                required>
                                            <span class="input-group-text">ج.م</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            تكلفة الشحن العادي (التوصيل في 3-5 أيام عمل)
                                        </small>
                                        @if($errors && $errors->has('shipping'))
                                            <div class="invalid-feedback">{{ $errors->first('shipping') }}</div>
                                        @endif
                                    </div>

                                    <!-- الشحن السريع -->
                                    <div class="col-md-6">
                                        <label for="shipping_tomorrow" class="form-label required">تكلفة الشحن السريع</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-rocket"></i>
                                            </span>
                                            <input
                                                type="number"
                                                class="form-control {{ $errors && $errors->has('shipping_tomorrow') ? 'is-invalid' : '' }}"
                                                id="shipping_tomorrow"
                                                name="shipping_tomorrow"
                                                value="{{ old('shipping_tomorrow', $orderCharges->shipping_tomorrow ?? 0) }}"
                                                step="0.01"
                                                min="0"
                                                placeholder="0.00"
                                                required>
                                            <span class="input-group-text">ج.م</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            تكلفة الشحن السريع (التوصيل في اليوم التالي)
                                        </small>
                                        @if($errors && $errors->has('shipping_tomorrow'))
                                            <div class="invalid-feedback">{{ $errors->first('shipping_tomorrow') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ملخص الإعدادات الحالية -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-chart-line ms-2"></i>
                                    ملخص الإعدادات الحالية
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3 text-center">
                                    <div class="col-md-4">
                                        <div class="summary-box">
                                            <i class="fas fa-percentage fa-2x text-primary mb-2"></i>
                                            <h4 class="mb-0">{{ $orderCharges->tax ?? 0 }}%</h4>
                                            <small class="text-muted">نسبة الضريبة</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-box">
                                            <i class="fas fa-shipping-fast fa-2x text-info mb-2"></i>
                                            <h4 class="mb-0">{{ number_format($orderCharges->shipping ?? 0, 2) }}</h4>
                                            <small class="text-muted">الشحن العادي</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-box">
                                            <i class="fas fa-rocket fa-2x text-warning mb-2"></i>
                                            <h4 class="mb-0">{{ number_format($orderCharges->shipping_tomorrow ?? 0, 2) }}</h4>
                                            <small class="text-muted">الشحن السريع</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save ms-2"></i>
                                حفظ التغييرات
                            </button>
                            <button type="reset" class="btn btn-light px-4">
                                <i class="fas fa-undo ms-2"></i>
                                إعادة تعيين
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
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
                                    يتم تطبيق الضريبة تلقائياً على جميع الطلبات
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    النطاق الصحيح للضريبة: من 0% إلى 100%
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    تكاليف الشحن ثابتة لكل طلب وليست لكل منتج
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    التغييرات تُطبق فوراً على الطلبات الجديدة
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- مثال على الحساب -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-calculator ms-2"></i>
                                مثال على الحساب
                            </h6>
                        </div>
                        <div class="info-card-body">
                            <div class="calculation-item">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">المجموع الفرعي:</span>
                                    <strong>100.00 ج.م</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">الضريبة ({{ $orderCharges->tax ?? 0 }}%):</span>
                                    <strong>{{ number_format(100 * ($orderCharges->tax ?? 0) / 100, 2) }} ج.م</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-3">
                                    <span class="text-muted">الشحن العادي:</span>
                                    <strong>{{ number_format($orderCharges->shipping ?? 0, 2) }} ج.م</strong>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold text-primary">الإجمالي:</span>
                                    <span class="fw-bold text-success fs-5">
                                        {{ number_format(100 + (100 * ($orderCharges->tax ?? 0) / 100) + ($orderCharges->shipping ?? 0), 2) }} ج.م
                                    </span>
                                </div>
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

        /* Summary Box */
        .summary-box {
            padding: 1.25rem;
            background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        .summary-box h4 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #111827;
        }

        /* Calculation Item */
        .calculation-item {
            font-size: 0.875rem;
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

        .invalid-feedback {
            display: block;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Alerts */
        .alert {
            border-radius: 10px;
            border: none;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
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

            .summary-box {
                padding: 1rem;
            }

            .summary-box h4 {
                font-size: 1.25rem;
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
            // Form validation
            const form = document.getElementById('orderChargesForm');
            const taxInput = document.getElementById('tax');

            if (form) {
                form.addEventListener('submit', function(e) {
                    const tax = parseFloat(taxInput.value);

                    if (tax < 0 || tax > 100) {
                        e.preventDefault();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'error',
                                title: 'خطأ',
                                text: 'يجب أن تكون نسبة الضريبة بين 0 و 100',
                                confirmButtonText: 'حسناً'
                            });
                        } else {
                            alert('يجب أن تكون نسبة الضريبة بين 0 و 100');
                        }
                        return false;
                    }
                });
            }

            // Prevent negative numbers
            const numberInputs = document.querySelectorAll('input[type="number"]');
            numberInputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value < 0) {
                        this.value = 0;
                    }
                });
            });

            // Auto-hide success message
            setTimeout(function() {
                const successAlert = document.querySelector('.alert-success');
                if (successAlert) {
                    successAlert.style.transition = 'opacity 0.5s';
                    successAlert.style.opacity = '0';
                    setTimeout(() => successAlert.remove(), 500);
                }
            }, 5000);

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
