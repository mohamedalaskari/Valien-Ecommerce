@extends('admin.layouts.app')

@section('title', 'تعديل البراند')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-2">تعديل البراند</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">الرئيسية</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.brands.index') }}">البراندات</a></li>
                                <li class="breadcrumb-item active">تعديل</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('admin.brands.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-right ms-2"></i>
                        رجوع
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-7 col-md-12">
                    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data"
                        id="brandForm" class="simple-form">
                        @csrf

                        <!-- Basic Information -->
                        <div class="form-section">
                            <h6 class="section-title">المعلومات الأساسية</h6>

                            <div class="form-group mb-4">
                                <label for="name" class="form-label">
                                    اسم البراند <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $brand->name) }}" placeholder="مثال: Apple, Samsung, Nike">
                                <small class="form-text text-muted">أدخل اسم البراند بشكل واضح</small>
                            </div>

                            <div class="form-group mb-4">
                                <label for="category_id" class="form-label">
                                    الفئة <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="category_id" name="category_id">
                                    <option value="">اختر الفئة...</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ old('category_id', $brand->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="form-text text-muted">اختر الفئة المناسبة للبراند</small>
                            </div>

                            <!-- Logo Upload -->
                            <div class="form-group mb-4">
                                <label for="logo" class="form-label">شعار البراند</label>

                                <!-- Current Logo Preview -->
                                @if ($brand->logo)
                                    <div class="current-logo-card mb-3">
                                        <div class="current-logo-header">
                                            <span class="current-logo-label">
                                                <i class="fas fa-image me-1"></i>
                                                الشعار الحالي
                                            </span>
                                        </div>
                                        <div class="current-logo-body">
                                            <img src="{{ asset('storage/' . $brand->logo) }}" alt="{{ $brand->name }}"
                                                class="current-logo-img">
                                        </div>
                                    </div>
                                @endif

                                <div class="modern-upload-area" id="uploadArea">
                                    <input type="file" class="form-control d-none" id="logo" name="logo"
                                        accept="image/*">
                                    <div class="upload-content" id="uploadContent">
                                        <div class="upload-icon">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                        </div>
                                        <p class="upload-title mb-1">اضغط لاختيار شعار جديد</p>
                                        <small class="upload-hint">PNG, JPG, SVG (Max: 2MB) - اختياري</small>
                                    </div>
                                    <div class="preview-image d-none" id="previewImage">
                                        <img src="" alt="Preview" id="logoPreview">
                                        <button type="button" class="btn-remove-image" id="removeImage">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="form-section">
                            <h6 class="section-title">الإعدادات</h6>

                            <div class="form-group">
                                <div class="status-toggle-wrapper">
                                    <div>
                                        <label class="form-label mb-0">حالة البراند</label>
                                        <small class="d-block text-muted">تفعيل أو تعطيل ظهور البراند</small>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="is_active"
                                            name="is_active" value="1"
                                            {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            <span id="statusText" class="fw-bold"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ms-2"></i>
                                تحديث
                            </button>
                            <a href="{{ route('admin.brands.index') }}" class="btn btn-light">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Preview Column -->
                <div class="col-lg-5 col-md-12">
                    <div class="preview-section">
                        <h6 class="preview-title">معاينة البراند</h6>

                        <div class="brand-card" id="brandPreview">
                            <!-- Logo -->
                            <div class="brand-logo-container">
                                @if ($brand->logo)
                                    <img src="{{ asset('storage/' . $brand->logo) }}" alt="Brand Logo"
                                        class="brand-logo" id="previewLogo">
                                @else
                                    <div class="logo-placeholder" id="logoPlaceholder">
                                        <i class="fas fa-building"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Brand Info -->
                            <div class="brand-info">
                                <h5 class="brand-name" id="previewName">{{ $brand->name }}</h5>
                                <p class="brand-category" id="previewCategory">
                                    {{ $brand->category->name ?? 'بدون فئة' }}</p>
                            </div>

                            <!-- Status Badge -->
                            <div class="status-badge {{ $brand->is_active ? '' : 'inactive' }}" id="previewBadge">
                                <span id="badgeStatus">{{ $brand->is_active ? 'نشط' : 'غير نشط' }}</span>
                            </div>
                        </div>

                        <p class="preview-note text-success fw-bold" id="previewNote">
                            <i class="fas fa-check-circle me-1"></i> البراند جاهز للتحديث
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Upload Area Styles */
        .modern-upload-area {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            padding: 2.5rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .modern-upload-area:hover {
            border-color: #667eea;
            background: #f3f4ff;
        }

        .modern-upload-area.border-danger {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .upload-content {
            transition: all 0.3s ease;
        }

        .upload-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .upload-title {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.25rem;
        }

        .upload-hint {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .preview-image {
            position: relative;
        }

        .preview-image img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .btn-remove-image {
            position: absolute;
            top: -10px;
            right: calc(50% - 85px);
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #ef4444;
            color: white;
            border: 3px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 0.875rem;
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-remove-image:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        /* Current Logo Card */
        .current-logo-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .current-logo-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .current-logo-header {
            background: #f9fafb;
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .current-logo-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: #374151;
        }

        .current-logo-body {
            padding: 1.5rem;
            text-align: center;
        }

        .current-logo-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .current-logo-img:hover {
            border-color: #667eea;
            transform: scale(1.05);
        }

        /* Brand Card Preview */
        .brand-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .brand-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .brand-logo-container {
            flex-shrink: 0;
            width: 60px;
            height: 60px;
            position: relative;
        }

        .brand-logo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }

        .logo-placeholder {
            width: 60px;
            height: 60px;
            background: #f3f4f6;
            border: 2px dashed #d1d5db;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 1.5rem;
        }

        .brand-info {
            flex: 1;
            min-width: 0;
        }

        .brand-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            margin: 0 0 0.25rem 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-category {
            font-size: 0.875rem;
            color: #6b7280;
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: #10b981;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-badge.inactive {
            background: #ef4444;
        }

        /* Preview Section */
        .preview-section {
            position: sticky;
            top: 20px;
        }

        .preview-title {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .preview-note {
            text-align: center;
            color: #10b981;
            font-size: 0.875rem;
            margin-top: 1rem;
            padding: 0.75rem;
            background: #f0fdf4;
            border-radius: 8px;
        }

        .preview-note i {
            font-size: 1rem;
        }

        /* Status Toggle */
        .status-toggle-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.25rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #f9fafb;
        }

        .form-check-input {
            width: 3rem;
            height: 1.5rem;
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }

        /* Form Sections */
        .form-section {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #f3f4f6;
        }

        .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        .form-control {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.625rem 0.875rem;
            font-size: 0.9375rem;
            transition: all 0.2s;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid {
            border-color: #ef4444;
        }

        .invalid-feedback {
            display: block;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .preview-section {
                position: static;
                margin-top: 2rem;
            }

            .brand-card {
                flex-direction: column;
                text-align: center;
            }

            .brand-logo-container {
                width: 80px;
                height: 80px;
            }

            .logo-placeholder {
                width: 80px;
                height: 80px;
            }

            .status-badge {
                top: 0.75rem;
                left: 0.75rem;
            }

            .brand-name,
            .brand-category {
                white-space: normal;
            }
        }

        @media (max-width: 575.98px) {
            .modern-upload-area {
                padding: 2rem 1rem;
            }

            .upload-icon {
                width: 50px;
                height: 50px;
                font-size: 1.25rem;
            }

            .preview-image img {
                width: 120px;
                height: 120px;
            }

            .btn-remove-image {
                right: calc(50% - 70px);
            }

            .form-section {
                padding: 1rem;
            }

            .status-toggle-wrapper {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .current-logo-body {
                padding: 1rem;
            }

            .current-logo-img {
                width: 80px;
                height: 80px;
            }
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .btn-light {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #374151;
            padding: 0.625rem 1.5rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .btn-light:hover {
            background: #e5e7eb;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const statusSwitch = document.getElementById('is_active');
            const statusText = document.getElementById('statusText');
            const badgeStatus = document.getElementById('badgeStatus');
            const previewBadge = document.getElementById('previewBadge');
            const nameInput = document.getElementById('name');
            const categorySelect = document.getElementById('category_id');
            const uploadArea = document.getElementById('uploadArea');
            const logoInput = document.getElementById('logo');
            const uploadContent = document.getElementById('uploadContent');
            const previewImageDiv = document.getElementById('previewImage');
            const logoPreview = document.getElementById('logoPreview');
            const removeImageBtn = document.getElementById('removeImage');
            const previewNameDiv = document.getElementById('previewName');
            const previewCategoryDiv = document.getElementById('previewCategory');
            const previewLogo = document.getElementById('previewLogo');
            const logoPlaceholder = document.getElementById('logoPlaceholder');

            let previewName = '{{ $brand->name }}';
            let previewCategory = '{{ $brand->category->name ?? 'include 0 item' }}';
            let originalLogo =
                @if ($brand->logo)
                    '{{ asset('storage/' . $brand->logo) }}'
                @else
                    null
                @endif ;
            let previewLogoImage = originalLogo;
            let isActive = {{ $brand->is_active ? 'true' : 'false' }};

            // Status switch
            function updateStatusText() {
                isActive = statusSwitch.checked;
                const text = isActive ? 'نشط' : 'غير نشط';
                if (statusText) statusText.textContent = text;
                if (badgeStatus) {
                    badgeStatus.textContent = text;
                    if (previewBadge) {
                        if (isActive) {
                            previewBadge.style.background = '#10b981';
                            previewBadge.classList.remove('inactive');
                        } else {
                            previewBadge.style.background = '#ef4444';
                            previewBadge.classList.add('inactive');
                        }
                    }
                }
            }

            if (statusSwitch) {
                updateStatusText();
                statusSwitch.addEventListener('change', updateStatusText);
            }

            // Name input
            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    previewName = this.value.trim();
                    if (previewNameDiv) {
                        previewNameDiv.textContent = previewName || 'اسم البراند';
                    }
                });
            }

            // Category select
            if (categorySelect) {
                categorySelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    previewCategory = selectedOption.value ? selectedOption.text : 'include 0 item';
                    if (previewCategoryDiv) {
                        previewCategoryDiv.textContent = previewCategory;
                    }
                });
            }

            // Logo upload
            if (uploadArea && logoInput) {
                uploadArea.addEventListener('click', function(e) {
                    if (!e.target.closest('.btn-remove-image')) {
                        logoInput.click();
                    }
                });

                logoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) handleLogoUpload(file);
                });

                // Drag and drop
                uploadArea.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '#667eea';
                    this.style.background = '#f3f4ff';
                });

                uploadArea.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '#d1d5db';
                    this.style.background = '#f9fafb';
                });

                uploadArea.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '#d1d5db';
                    this.style.background = '#f9fafb';
                    const file = e.dataTransfer.files[0];
                    if (file) handleLogoUpload(file);
                });
            }

            function handleLogoUpload(file) {
                if (!file.type.startsWith('image/')) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'الرجاء اختيار صورة فقط',
                            confirmButtonText: 'حسناً'
                        });
                    } else {
                        alert('الرجاء اختيار صورة فقط');
                    }
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطأ',
                            text: 'حجم الصورة يجب أن يكون أقل من 2 ميجابايت',
                            confirmButtonText: 'حسناً'
                        });
                    } else {
                        alert('حجم الصورة يجب أن يكون أقل من 2 ميجابايت');
                    }
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    previewLogoImage = e.target.result;
                    if (logoPreview) logoPreview.src = e.target.result;
                    if (uploadContent) uploadContent.classList.add('d-none');
                    if (previewImageDiv) previewImageDiv.classList.remove('d-none');
                    if (previewLogo) {
                        previewLogo.src = e.target.result;
                        previewLogo.classList.remove('d-none');
                    }
                    if (logoPlaceholder) logoPlaceholder.classList.add('d-none');
                    if (uploadArea) uploadArea.classList.remove('border-danger');
                };
                reader.readAsDataURL(file);
            }

            if (removeImageBtn) {
                removeImageBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    logoInput.value = '';
                    previewLogoImage = originalLogo;

                    if (uploadContent) uploadContent.classList.remove('d-none');
                    if (previewImageDiv) previewImageDiv.classList.add('d-none');

                    // Reset to original logo if exists
                    if (originalLogo && previewLogo) {
                        previewLogo.src = originalLogo;
                        previewLogo.classList.remove('d-none');
                        if (logoPlaceholder) logoPlaceholder.classList.add('d-none');
                    } else {
                        if (previewLogo) previewLogo.classList.add('d-none');
                        if (logoPlaceholder) logoPlaceholder.classList.remove('d-none');
                    }
                });
            }

            // Form validation
            const form = document.getElementById('brandForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    let errors = [];

                    // Clear previous errors
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                        'is-invalid'));

                    // Validate name
                    if (!nameInput.value.trim()) {
                        isValid = false;
                        nameInput.classList.add('is-invalid');
                        errors.push('اسم البراند مطلوب');
                    }

                    // Validate category
                    if (!categorySelect.value) {
                        isValid = false;
                        categorySelect.classList.add('is-invalid');
                        errors.push('الفئة مطلوبة');
                    }

                    if (!isValid) {
                        e.preventDefault();
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'تنبيه',
                                html: errors.join('<br>'),
                                confirmButtonText: 'حسناً'
                            });
                        } else {
                            alert(errors.join('\n'));
                        }
                    }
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
