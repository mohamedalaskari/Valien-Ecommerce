@extends('admin.layouts.app')

@section('title', 'إضافة تصنيف فرعي جديد')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h4 class="page-title mb-2">إضافة تصنيف فرعي جديد</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.subcategories.index') }}">التصنيفات الفرعية</a>
                                </li>
                                <li class="breadcrumb-item active">إضافة جديد</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('admin.subcategories.index') }}" class="btn btn-light">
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
                    <form action="{{ route('admin.subcategories.store') }}" method="POST" id="subcategoryForm">
                        @csrf

                        <!-- بيانات التصنيف الفرعي -->
                        <div class="form-card mb-4">
                            <div class="form-card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-layer-group ms-2"></i>
                                    بيانات التصنيف الفرعي
                                </h6>
                            </div>
                            <div class="form-card-body">
                                <!-- اسم التصنيف الفرعي -->
                                <div class="mb-4">
                                    <label for="name" class="form-label required">اسم التصنيف الفرعي</label>
                                    <input
                                        type="text"
                                        class="form-control {{ $errors && $errors->has('name') ? 'is-invalid' : '' }}"
                                        id="name"
                                        name="name"
                                        value="{{ old('name') }}"
                                        placeholder="أدخل اسم التصنيف الفرعي"
                                        required
                                        maxlength="255">
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        اسم واضح ومميز للتصنيف الفرعي (الحد الأقصى 255 حرف)
                                    </small>
                                    @if($errors && $errors->has('name'))
                                        <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                    @endif
                                </div>

                                <!-- اختيار التصنيف الرئيسي -->
                                <div class="mb-4">
                                    <label for="category_id" class="form-label required">التصنيف الرئيسي</label>
                                    <select
                                        class="form-select {{ $errors && $errors->has('category_id') ? 'is-invalid' : '' }}"
                                        id="category_id"
                                        name="category_id"
                                        required>
                                        <option value="">اختر التصنيف الرئيسي...</option>
                                        @foreach($categories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        اختر التصنيف الرئيسي الذي سيتبع له هذا التصنيف الفرعي
                                    </small>
                                    @if($errors && $errors->has('category_id'))
                                        <div class="invalid-feedback">{{ $errors->first('category_id') }}</div>
                                    @endif
                                </div>

                                <!-- معلومات التصنيف المختار -->
                                <div id="category-info" class="alert alert-info d-none mb-4">
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <strong>التصنيف الرئيسي المختار:</strong>
                                            <span id="selected-category-name" class="badge bg-primary ms-2">-</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- حالة التصنيف -->
                                <div class="mb-4">
                                    <label for="is_active" class="form-label">حالة التصنيف الفرعي</label>
                                    <div class="form-check form-switch">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            role="switch"
                                            id="is_active"
                                            name="is_active"
                                            value="1"
                                            {{ old('is_active', 1) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            <span class="status-text">نشط</span>
                                        </label>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        التصنيفات النشطة فقط تظهر في الموقع
                                    </small>
                                </div>

                                <!-- معاينة الـ Slug -->
                                <div class="mb-0">
                                    <label class="form-label">الرابط الدائم (Slug)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-link"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="slug-preview"
                                            readonly
                                            placeholder="سيتم إنشاؤه تلقائياً من الاسم">
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        يتم إنشاء الرابط تلقائياً من اسم التصنيف
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 flex-wrap">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fas fa-save ms-2"></i>
                                حفظ التصنيف الفرعي
                            </button>
                            <a href="{{ route('admin.subcategories.index') }}" class="btn btn-light px-4">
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
                                    اختر اسماً واضحاً ومميزاً للتصنيف الفرعي
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يجب اختيار التصنيف الرئيسي المناسب
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يتم إنشاء الرابط الدائم (Slug) تلقائياً
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    التصنيفات النشطة فقط تظهر للعملاء
                                </li>
                                <li>
                                    <i class="fas fa-check-circle text-success ms-2"></i>
                                    يمكنك تعديل التصنيف الفرعي في أي وقت
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- أمثلة -->
                    <div class="info-card">
                        <div class="info-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-question-circle ms-2"></i>
                                أمثلة على التصنيفات الفرعية
                            </h6>
                        </div>
                        <div class="info-card-body">
                            <div class="example-item">
                                <strong>مثال 1: الإلكترونيات</strong>
                                <ul class="small mt-2 mb-0">
                                    <li>التصنيف الرئيسي: الإلكترونيات</li>
                                    <li>التصنيفات الفرعية: هواتف، حواسيب، كاميرات</li>
                                </ul>
                            </div>
                            <hr>
                            <div class="example-item">
                                <strong>مثال 2: الملابس</strong>
                                <ul class="small mt-2 mb-0">
                                    <li>التصنيف الرئيسي: ملابس</li>
                                    <li>التصنيفات الفرعية: رجالي، نسائي، أطفال</li>
                                </ul>
                            </div>
                            <hr>
                            <div class="example-item">
                                <strong>مثال 3: الطعام</strong>
                                <ul class="small mt-2 mb-0">
                                    <li>التصنيف الرئيسي: طعام</li>
                                    <li>التصنيفات الفرعية: حلويات، مشروبات، وجبات</li>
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

        /* Form Switch */
        .form-check-input {
            width: 3rem;
            height: 1.5rem;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }

        .form-check-label {
            cursor: pointer;
            margin-right: 0.5rem;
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

        /* Alert Styles */
        .alert-info {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            border-radius: 8px;
        }

        /* Badge */
        .badge {
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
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
            const nameInput = document.getElementById('name');
            const categorySelect = document.getElementById('category_id');
            const slugPreview = document.getElementById('slug-preview');
            const categoryInfo = document.getElementById('category-info');
            const selectedCategoryName = document.getElementById('selected-category-name');
            const isActiveSwitch = document.getElementById('is_active');
            const statusText = document.querySelector('.status-text');

            // تحديث معاينة الـ Slug
            if (nameInput && slugPreview) {
                nameInput.addEventListener('input', function() {
                    const slug = generateSlug(this.value);
                    slugPreview.value = slug ? slug + '-' + 'xxxxx' : '';
                });
            }

            // دالة إنشاء Slug
            function generateSlug(text) {
                return text
                    .toLowerCase()
                    .trim()
                    .replace(/[\s_]+/g, '-')
                    .replace(/[^\w\u0600-\u06FF-]+/g, '')
                    .replace(/--+/g, '-')
                    .replace(/^-+/, '')
                    .replace(/-+$/, '');
            }

            // عند اختيار تصنيف رئيسي
            if (categorySelect) {
                categorySelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    if (selectedOption.value) {
                        const categoryName = selectedOption.text;
                        selectedCategoryName.textContent = categoryName;
                        categoryInfo.classList.remove('d-none');
                    } else {
                        categoryInfo.classList.add('d-none');
                    }
                });
            }

            // تحديث نص حالة التصنيف
            if (isActiveSwitch && statusText) {
                isActiveSwitch.addEventListener('change', function() {
                    statusText.textContent = this.checked ? 'نشط' : 'غير نشط';
                    statusText.style.color = this.checked ? '#10b981' : '#ef4444';
                });
            }

            // تفعيل tooltips إذا كان Bootstrap متاح
            if (typeof bootstrap !== 'undefined' && bootstrap.Tooltip) {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function (tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }

            // تحميل البيانات القديمة إذا كانت موجودة (بعد الأخطاء)
            if (categorySelect.value) {
                categorySelect.dispatchEvent(new Event('change'));
            }
            if (nameInput.value) {
                nameInput.dispatchEvent(new Event('input'));
            }
        });
    </script>
@endsection
