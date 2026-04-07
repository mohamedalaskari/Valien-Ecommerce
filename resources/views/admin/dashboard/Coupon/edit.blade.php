@extends('admin.layouts.app')

@section('title', 'تعديل كوبون')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h4 class="page-title mb-2">تعديل كوبون</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.coupons.index') }}">الكوبونات</a>
                                </li>
                                <li class="breadcrumb-item active">تعديل</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-light">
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
                    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" id="couponForm">
                        @csrf

                        <!-- بيانات الكوبون الأساسية -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-ticket-alt ms-2"></i>
                                    بيانات الكوبون
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <!-- كود الكوبون -->
                                <div class="mb-4">
                                    <label for="code" class="form-label required">كود الكوبون</label>
                                    <input
                                        type="text"
                                        class="form-control {{ $errors && $errors->has('code') ? 'is-invalid' : '' }}"
                                        id="code"
                                        name="code"
                                        value="{{ old('code', $coupon->code) }}"
                                        placeholder="مثال: WELCOME10"
                                        required>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        سيتم تحويل الكود تلقائياً إلى حروف كبيرة
                                    </small>
                                    @if($errors && $errors->has('code'))
                                        <div class="invalid-feedback">{{ $errors->first('code') }}</div>
                                    @endif
                                </div>

                                <div class="row g-3">
                                    <!-- نوع الخصم -->
                                    <div class="col-md-6">
                                        <label for="type" class="form-label required">نوع الخصم</label>
                                        <select
                                            class="form-select {{ $errors && $errors->has('type') ? 'is-invalid' : '' }}"
                                            id="type"
                                            name="type"
                                            required>
                                            <option value="">اختر النوع...</option>
                                            <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>
                                                نسبة مئوية (%)
                                            </option>
                                            <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>
                                                قيمة ثابتة (EGP)
                                            </option>
                                        </select>
                                        @if($errors && $errors->has('type'))
                                            <div class="invalid-feedback">{{ $errors->first('type') }}</div>
                                        @endif
                                    </div>

                                    <!-- قيمة الخصم -->
                                    <div class="col-md-6">
                                        <label for="value" class="form-label required">قيمة الخصم</label>
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            class="form-control {{ $errors && $errors->has('value') ? 'is-invalid' : '' }}"
                                            id="value"
                                            name="value"
                                            value="{{ old('value', $coupon->value) }}"
                                            placeholder="مثال: 10 أو 50"
                                            required>
                                        <small class="form-text text-muted d-block mt-1">
                                            <i class="fas fa-info-circle ms-1"></i>
                                            للنسبة المئوية: أدخل رقم من 0 إلى 100
                                        </small>
                                        @if($errors && $errors->has('value'))
                                            <div class="invalid-feedback">{{ $errors->first('value') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- شروط الاستخدام -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-cog ms-2"></i>
                                    شروط الاستخدام
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-3">
                                    <!-- أقل مبلغ للطلب -->
                                    <div class="col-md-6">
                                        <label for="min_purchase" class="form-label">أقل مبلغ للطلب</label>
                                        <div class="input-group">
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control {{ $errors && $errors->has('min_purchase') ? 'is-invalid' : '' }}"
                                                id="min_purchase"
                                                name="min_purchase"
                                                value="{{ old('min_purchase', $coupon->min_purchase) }}"
                                                placeholder="300">
                                            <span class="input-group-text">EGP</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            اختياري - اتركه فارغاً لعدم التحديد
                                        </small>
                                        @if($errors && $errors->has('min_purchase'))
                                            <div class="invalid-feedback">{{ $errors->first('min_purchase') }}</div>
                                        @endif
                                    </div>

                                    <!-- أقصى قيمة للخصم -->
                                    <div class="col-md-6">
                                        <label for="max_discount" class="form-label">أقصى قيمة للخصم</label>
                                        <div class="input-group">
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0"
                                                class="form-control {{ $errors && $errors->has('max_discount') ? 'is-invalid' : '' }}"
                                                id="max_discount"
                                                name="max_discount"
                                                value="{{ old('max_discount', $coupon->max_discount) }}"
                                                placeholder="100">
                                            <span class="input-group-text">EGP</span>
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            اختياري - مفيد مع الخصم بالنسبة المئوية
                                        </small>
                                        @if($errors && $errors->has('max_discount'))
                                            <div class="invalid-feedback">{{ $errors->first('max_discount') }}</div>
                                        @endif
                                    </div>

                                    <!-- عدد مرات الاستخدام -->
                                    <div class="col-md-6">
                                        <label for="usage_limit" class="form-label">عدد مرات الاستخدام</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-redo"></i>
                                            </span>
                                            <input
                                                type="number"
                                                min="1"
                                                class="form-control {{ $errors && $errors->has('usage_limit') ? 'is-invalid' : '' }}"
                                                id="usage_limit"
                                                name="usage_limit"
                                                value="{{ old('usage_limit', $coupon->usage_limit) }}"
                                                placeholder="100">
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            اختياري - اتركه فارغاً لعدد غير محدود
                                        </small>
                                        @if($errors && $errors->has('usage_limit'))
                                            <div class="invalid-feedback">{{ $errors->first('usage_limit') }}</div>
                                        @endif
                                    </div>

                                    <!-- تاريخ الانتهاء -->
                                    <div class="col-md-6">
                                        <label for="expire_at" class="form-label">تاريخ الانتهاء</label>
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-calendar"></i>
                                            </span>
                                            <input
                                                type="datetime-local"
                                                class="form-control {{ $errors && $errors->has('expire_at') ? 'is-invalid' : '' }}"
                                                id="expire_at"
                                                name="expire_at"
                                                value="{{ old('expire_at', $coupon->expire_at ? date('Y-m-d\TH:i', strtotime($coupon->expire_at)) : '') }}">
                                        </div>
                                        <small class="form-text text-muted d-block mt-1">
                                            اختياري - اتركه فارغاً لكوبون دائم
                                        </small>
                                        @if($errors && $errors->has('expire_at'))
                                            <div class="invalid-feedback">{{ $errors->first('expire_at') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save ms-2"></i>
                                تحديث الكوبون
                            </button>
                            <a href="{{ route('admin.coupons.index') }}" class="btn btn-light px-4">
                                <i class="fas fa-times ms-2"></i>
                                إلغاء
                            </a>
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
                                    يجب أن يكون كود الكوبون فريد وغير مكرر
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    اختر بين الخصم بالنسبة المئوية أو القيمة الثابتة
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    استخدم أقصى قيمة للخصم لتحديد سقف الخصم
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يمكنك تحديد عدد مرات الاستخدام أو تركه غير محدود
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- أمثلة -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-question-circle ms-2"></i>
                                أمثلة
                            </h6>
                        </div>
                        <div class="info-card-body">
                            <div class="example-item">
                                <strong>خصم 10%:</strong>
                                <ul class="small mt-2 mb-0">
                                    <li>النوع: نسبة مئوية</li>
                                    <li>القيمة: 10</li>
                                </ul>
                            </div>
                            <hr>
                            <div class="example-item">
                                <strong>خصم 50 جنيه:</strong>
                                <ul class="small mt-2 mb-0">
                                    <li>النوع: قيمة ثابتة</li>
                                    <li>القيمة: 50</li>
                                </ul>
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

        .example-item {
            font-size: 0.875rem;
        }

        .example-item strong {
            color: #374151;
            display: block;
            margin-bottom: 0.25rem;
        }

        .example-item ul {
            padding-right: 1.25rem;
            color: #6b7280;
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
            // تحويل كود الكوبون إلى حروف كبيرة
            const codeInput = document.getElementById('code');
            if (codeInput) {
                codeInput.addEventListener('input', function () {
                    this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                });
            }

            // إظهار/إخفاء معلومات إضافية حسب نوع الخصم
            const typeSelect = document.getElementById('type');
            const valueInput = document.getElementById('value');

            if (typeSelect && valueInput) {
                typeSelect.addEventListener('change', function() {
                    if (this.value === 'percent') {
                        valueInput.setAttribute('max', '100');
                        valueInput.setAttribute('placeholder', 'مثال: 10');
                    } else if (this.value === 'fixed') {
                        valueInput.removeAttribute('max');
                        valueInput.setAttribute('placeholder', 'مثال: 50');
                    }
                });
            }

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
