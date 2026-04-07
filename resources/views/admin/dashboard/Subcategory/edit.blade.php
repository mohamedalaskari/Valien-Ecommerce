@extends('admin.layouts.app')

@section('title', 'تعديل الفئة')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="page-title mb-2">تعديل الفئة</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">الرئيسية</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">الفئات</a></li>
                            <li class="breadcrumb-item active">تعديل</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
                    <i class="fas fa-arrow-right ms-2"></i>
                    رجوع
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Form Column -->
            <div class="col-lg-7 col-md-12">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" id="categoryForm" class="simple-form">
                    @csrf
                    @method('POST')

                    <!-- Basic Information -->
                    <div class="form-section">
                        <h6 class="section-title">المعلومات الأساسية</h6>

                        <div class="form-group mb-4">
                            <label for="name" class="form-label">
                                اسم الفئة <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" placeholder="مثال: إلكترونيات، ملابس، كتب">
                            <small class="form-text text-muted">أدخل اسم الفئة بشكل واضح</small>
                        </div>

                        <!-- Gradient Colors -->
                        <div class="form-group mb-4">
                            <label class="form-label">
                                ألوان التدرج (Gradient) <span class="text-danger">*</span>
                            </label>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="color1" class="form-label small">اللون الأول</label>
                                    <div class="color-picker-wrapper">
                                        <input type="color" class="form-control form-control-color" id="color1" name="color1" value="{{ old('color1', $category->color1) }}">
                                        <input type="text" class="form-control color-text" id="colorText1" value="{{ old('color1', $category->color1) }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="color2" class="form-label small">اللون الثاني</label>
                                    <div class="color-picker-wrapper">
                                        <input type="color" class="form-control form-control-color" id="color2" name="color2" value="{{ old('color2', $category->color2) }}">
                                        <input type="text" class="form-control color-text" id="colorText2" value="{{ old('color2', $category->color2) }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <small class="form-text text-muted">اختر لونين لإنشاء تدرج جميل للفئة</small>
                        </div>

                        <!-- Opacity Control -->
                        <div class="mb-3">
                            <label class="form-label small d-flex justify-content-between align-items-center">
                                <span>شفافية اللون (Overlay)</span>
                                <span class="badge bg-secondary" id="opacityValue">{{ old('opacity', $category->opacity) }}%</span>
                            </label>
                            <input type="range" class="form-range" id="opacitySlider" name="opacity" min="0" max="100" value="{{ old('opacity', $category->opacity) }}">
                        </div>

                        <!-- Image Upload -->
                        <div class="form-group mb-4">
                            <label for="image" class="form-label">
                                صورة الفئة
                            </label>
                            
                            <!-- Current Image Preview -->
                            @if($category->image)
                            <div class="current-image mb-3">
                                <p class="text-muted small mb-2">الصورة الحالية:</p>
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="img-thumbnail" style="max-height: 150px;">
                            </div>
                            @endif

                            <div class="upload-area" id="uploadArea">
                                <input type="file" class="form-control d-none" id="image" name="image" accept="image/*">
                                <div class="upload-content" id="uploadContent">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <p class="mb-1">اضغط لاختيار صورة جديدة</p>
                                    <small class="text-muted">PNG, JPG, WEBP (Max: 2MB) - اختياري</small>
                                </div>
                                <div class="preview-image d-none" id="previewImage">
                                    <img src="" alt="Preview" id="imagePreview">
                                    <button type="button" class="btn btn-sm btn-danger remove-image" id="removeImage">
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
                            <div class="d-flex justify-content-between align-items-center p-3 border rounded bg-light">
                                <div>
                                    <label class="form-label mb-0">حالة الفئة</label>
                                    <small class="d-block text-muted">تفعيل أو تعطيل ظهور الفئة</small>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" {{ old('is_active', $category->is_active) == 1 ? 'checked' : '' }}>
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
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light">
                            إلغاء
                        </a>
                    </div>
                </form>
            </div>

            <!-- Preview Column -->
            <div class="col-lg-5 col-md-12">
                <div class="preview-section">
                    <h6 class="preview-title">معاينة البطاقة</h6>

                    <!-- Category Card with Overlay -->
                    <div class="category-card-wrapper" id="categoryPreview">
                        <!-- Background Image -->
                        <img src="{{ asset('storage/' . $category->image) }}" alt="Category" class="card-bg-image" id="cardBackgroundImage">

                        <!-- Color Overlay -->
                        <div class="card-overlay" id="cardOverlay"></div>

                        <!-- Content -->
                        <div class="card-content">
                            <h5 class="card-name" id="previewName">{{ $category->name }}</h5>
                        </div>

                        <!-- Badge -->
                        <div class="card-badge" id="previewBadge">
                            <span id="badgeStatus">{{ $category->is_active ? 'نشط' : 'غير نشط' }}</span>
                        </div>
                    </div>

                    <p class="text-success text-center mt-3 preview-note fw-bold" id="previewNote">
                        <i class="fas fa-check-circle me-1"></i> البطاقة جاهزة للتحديث
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Page Header */
    .page-header {
        padding-bottom: 1rem;
        border-bottom: 2px solid #e9ecef;
    }

    .page-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #2d3748;
        margin: 0;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 0.9rem;
    }

    .breadcrumb-item a {
        color: #718096;
        text-decoration: none;
    }

    .breadcrumb-item a:hover {
        color: #4a5568;
    }

    .breadcrumb-item.active {
        color: #a0aec0;
    }

    .breadcrumb-item+.breadcrumb-item::before {
        content: "›";
        color: #cbd5e0;
    }

    /* Simple Form */
    .simple-form {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .form-section:last-of-type {
        margin-bottom: 0;
    }

    .section-title {
        font-size: 1rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 1.25rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Form Controls */
    .form-label {
        font-weight: 500;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border: 1px solid #cbd5e0;
        border-radius: 6px;
        padding: 0.6rem 0.9rem;
        font-size: 0.95rem;
    }

    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.15rem rgba(102, 126, 234, 0.15);
    }

    .form-control.is-invalid {
        border-color: #e53e3e;
    }

    .invalid-feedback {
        color: #e53e3e;
        font-size: 0.875rem;
        margin-top: 0.35rem;
        display: block;
    }

    /* Color Picker */
    .color-picker-wrapper {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .form-control-color {
        width: 50px;
        height: 40px;
        padding: 0.25rem;
        cursor: pointer;
        border: 1px solid #cbd5e0;
    }

    .color-text {
        flex: 1;
        font-family: monospace;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
    }

    /* Upload Area */
    .upload-area {
        border: 2px dashed #cbd5e0;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        position: relative;
        min-height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .upload-area:hover {
        border-color: #667eea;
        background-color: #f7fafc;
    }

    .upload-area.border-danger {
        border-color: #e53e3e;
    }

    .upload-content {
        width: 100%;
    }

    .upload-content i {
        font-size: 3rem;
        color: #a0aec0;
        margin-bottom: 1rem;
        display: block;
    }

    .upload-content p {
        color: #4a5568;
        font-weight: 500;
        margin: 0;
    }

    .preview-image {
        width: 100%;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .preview-image img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        object-fit: cover;
    }

    .remove-image {
        position: absolute;
        top: -10px;
        right: 10px;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10;
    }

    /* Switch */
    .form-check-input {
        width: 45px;
        height: 24px;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #48bb78;
        border-color: #48bb78;
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 0.15rem rgba(72, 187, 120, 0.2);
    }

    .form-check-label #statusText {
        color: #4a5568;
        transition: color 0.2s;
    }

    /* Buttons */
    .btn {
        padding: 0.5rem 1.5rem;
        font-weight: 500;
        border-radius: 6px;
    }

    .btn-primary {
        background-color: #667eea;
        border-color: #667eea;
    }

    .btn-primary:hover {
        background-color: #5568d3;
        border-color: #5568d3;
    }

    .btn-light {
        background-color: #f7fafc;
        border: 1px solid #e2e8f0;
        color: #4a5568;
    }

    .btn-light:hover {
        background-color: #edf2f7;
        border-color: #cbd5e0;
    }

    .form-actions {
        padding-top: 1.5rem;
        border-top: 1px solid #e2e8f0;
        gap: 0.75rem;
    }

    /* Preview Section */
    .preview-section {
        background: white;
        padding: 2rem;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        position: sticky;
        top: 20px;
    }

    .preview-title {
        font-size: 1rem;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    /* Range Slider */
    .form-range {
        width: 100%;
        height: 6px;
        cursor: pointer;
    }

    .form-range::-webkit-slider-thumb {
        width: 18px;
        height: 18px;
        background: #667eea;
        border-radius: 50%;
    }

    .form-range::-moz-range-thumb {
        width: 18px;
        height: 18px;
        background: #667eea;
        border: none;
        border-radius: 50%;
    }

    /* Category Card with Overlay */
    .category-card-wrapper {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        min-height: 320px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .category-card-wrapper:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
    }

    /* Background Image */
    .card-bg-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: 1;
    }

    /* Color Overlay */
    .card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.85) 0%, rgba(118, 75, 162, 0.85) 100%);
        z-index: 2;
        transition: background 0.4s ease;
    }

    /* Content on top of overlay */
    .card-content {
        position: relative;
        z-index: 3;
        min-height: 320px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        text-align: center;
    }

    .card-name {
        color: white;
        font-weight: 700;
        margin: 0;
        font-size: 1.8rem;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        letter-spacing: 0.5px;
    }

    .card-badge {
        position: absolute;
        top: 20px;
        right: 20px;
        background: rgba(255, 255, 255, 0.95);
        padding: 0.4rem 1rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        z-index: 4;
    }

    .preview-note {
        font-size: 0.9rem;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .preview-section {
            position: relative;
            top: 0;
            margin-top: 2rem;
        }
    }

    @media (max-width: 768px) {
        .simple-form {
            padding: 1.5rem;
        }

        .page-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions .btn {
            width: 100%;
        }

        .color-picker-wrapper {
            flex-direction: column;
            align-items: stretch;
        }

        .form-control-color {
            width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview variables - Initialize with existing category data
        let previewName = '{{ $category->name }}';
        let previewColor1 = '{{ $category->color1 }}';
        let previewColor2 = '{{ $category->color2 }}';
        let previewImage = '{{ asset("storage/" . $category->image) }}';
        let isActive = {{ $category->is_active ? 'true' : 'false' }};
        let overlayOpacity = {{ $category->opacity / 100 }};

        // DOM Elements
        const statusSwitch = document.getElementById('is_active');
        const statusText = document.getElementById('statusText');
        const badgeStatus = document.getElementById('badgeStatus');
        const color1Input = document.getElementById('color1');
        const color2Input = document.getElementById('color2');
        const colorText1 = document.getElementById('colorText1');
        const colorText2 = document.getElementById('colorText2');
        const nameInput = document.getElementById('name');
        const uploadArea = document.getElementById('uploadArea');
        const imageInput = document.getElementById('image');
        const uploadContent = document.getElementById('uploadContent');
        const previewImageDiv = document.getElementById('previewImage');
        const imagePreview = document.getElementById('imagePreview');
        const removeImageBtn = document.getElementById('removeImage');
        const previewNameDiv = document.getElementById('previewName');
        const previewNote = document.getElementById('previewNote');
        const cardBackgroundImage = document.getElementById('cardBackgroundImage');
        const cardOverlay = document.getElementById('cardOverlay');
        const opacitySlider = document.getElementById('opacitySlider');
        const opacityValue = document.getElementById('opacityValue');

        // Initialize status text
        function updateStatusText() {
            isActive = statusSwitch.checked;
            const text = isActive ? 'نشط' : 'غير نشط';
            if (statusText) statusText.textContent = text;
            if (badgeStatus) {
                badgeStatus.textContent = text;
                badgeStatus.parentElement.style.background = isActive ?
                    'rgba(72, 187, 120, 0.95)' :
                    'rgba(229, 62, 62, 0.95)';
                badgeStatus.parentElement.style.color = 'white';
            }
        }

        updateStatusText();
        if (statusSwitch) statusSwitch.addEventListener('change', updateStatusText);

        // Color pickers sync
        if (color1Input && colorText1) {
            previewColor1 = color1Input.value;
            colorText1.value = color1Input.value;

            color1Input.addEventListener('input', function() {
                previewColor1 = this.value;
                colorText1.value = this.value;
                updatePreview();
            });
        }

        if (color2Input && colorText2) {
            previewColor2 = color2Input.value;
            colorText2.value = color2Input.value;

            color2Input.addEventListener('input', function() {
                previewColor2 = this.value;
                colorText2.value = this.value;
                updatePreview();
            });
        }

        // Opacity slider
        if (opacitySlider && opacityValue) {
            opacitySlider.addEventListener('input', function() {
                overlayOpacity = this.value / 100;
                opacityValue.textContent = `${this.value}%`;
                updatePreview();
            });
        }

        // Name input
        if (nameInput) {
            nameInput.addEventListener('input', function() {
                previewName = this.value.trim();
                updatePreview();
            });
        }

        // Image upload handling
        if (uploadArea && imageInput) {
            uploadArea.addEventListener('click', function(e) {
                if (!e.target.closest('.remove-image')) {
                    imageInput.click();
                }
            });

            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.borderColor = '#667eea';
                this.style.backgroundColor = '#f7fafc';
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.style.borderColor = '#cbd5e0';
                this.style.backgroundColor = 'transparent';
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '#cbd5e0';
                this.style.backgroundColor = 'transparent';

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleImageUpload(files[0]);
                }
            });

            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    handleImageUpload(file);
                }
            });
        }

        function handleImageUpload(file) {
            if (!file.type.startsWith('image/')) {
                alert('الرجاء اختيار صورة فقط');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('حجم الصورة يجب أن يكون أقل من 2 ميجابايت');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage = e.target.result;

                if (imagePreview) imagePreview.src = e.target.result;
                if (uploadContent) uploadContent.classList.add('d-none');
                if (previewImageDiv) previewImageDiv.classList.remove('d-none');

                updatePreview();
            };

            reader.onerror = function() {
                alert('حدث خطأ في قراءة الصورة');
            };

            reader.readAsDataURL(file);
        }

        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();

                imageInput.value = '';
                previewImage = '{{ asset("storage/" . $category->image) }}';

                if (uploadContent) uploadContent.classList.remove('d-none');
                if (previewImageDiv) previewImageDiv.classList.add('d-none');

                updatePreview();
            });
        }

        // Update preview card with overlay
        function updatePreview() {
            if (!cardOverlay || !previewNameDiv) return;

            // Update background image
            if (cardBackgroundImage && previewImage) {
                cardBackgroundImage.src = previewImage;
                cardBackgroundImage.classList.remove('d-none');
            } else if (cardBackgroundImage) {
                cardBackgroundImage.classList.add('d-none');
            }

            // Update overlay with gradient colors and opacity
            const rgb1 = hexToRgb(previewColor1);
            const rgb2 = hexToRgb(previewColor2);

            cardOverlay.style.background = `linear-gradient(135deg, 
                rgba(${rgb1.r}, ${rgb1.g}, ${rgb1.b}, ${overlayOpacity}) 0%, 
                rgba(${rgb2.r}, ${rgb2.g}, ${rgb2.b}, ${overlayOpacity}) 100%)`;

            // Update name
            previewNameDiv.textContent = previewName || 'اسم الفئة';

            // Check completion status
            const isComplete = previewName && previewColor1 && previewColor2 && previewImage;

            if (previewNote) {
                if (isComplete) {
                    previewNote.innerHTML = '<i class="fas fa-check-circle me-1"></i> البطاقة جاهزة للتحديث';
                    previewNote.className = 'text-success text-center mt-3 preview-note fw-bold';
                } else {
                    const missing = [];
                    if (!previewName) missing.push('الاسم');
                    if (!previewImage) missing.push('الصورة');

                    previewNote.textContent = missing.length > 0 ?
                        `يجب إكمال: ${missing.join(' و ')}` :
                        'أكمل البيانات لرؤية المعاينة';
                    previewNote.className = 'text-muted text-center mt-3 preview-note';
                }
            }
        }

        // Helper: Convert hex to RGB
        function hexToRgb(hex) {
            const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
            return result ? {
                r: parseInt(result[1], 16),
                g: parseInt(result[2], 16),
                b: parseInt(result[3], 16)
            } : {
                r: 102,
                g: 126,
                b: 234
            };
        }

        // Helper functions for form validation
        function showError(element, message) {
            const feedback = element.parentNode.querySelector('.invalid-feedback');
            if (!feedback) {
                const div = document.createElement('div');
                div.className = 'invalid-feedback';
                div.textContent = message;
                element.parentNode.appendChild(div);
            }
        }

        function showImageError(message) {
            const existing = uploadArea.parentNode.querySelector('.text-danger.small');
            if (existing) existing.remove();

            const div = document.createElement('div');
            div.className = 'text-danger small mt-1';
            div.textContent = message;
            uploadArea.parentNode.appendChild(div);
        }

        // Form validation
        const form = document.getElementById('categoryForm');

        if (form) {
            form.addEventListener('submit', function(e) {
                let isValid = true;

                // Remove previous errors
                document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                document.querySelectorAll('.invalid-feedback').forEach(el => el.remove());

                // Validate name only (image is optional on update)
                if (!nameInput.value.trim()) {
                    isValid = false;
                    nameInput.classList.add('is-invalid');
                    showError(nameInput, 'الرجاء إدخال اسم الفئة');
                }

                if (!isValid) {
                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'تنبيه',
                            text: 'الرجاء إكمال جميع الحقول المطلوبة',
                            confirmButtonText: 'حسناً'
                        });
                    }

                    return false;
                }
            });
        }

        // Remove errors on input
        if (nameInput) {
            nameInput.addEventListener('input', function() {
                this.classList.remove('is-invalid');
                const feedback = this.parentNode.querySelector('.invalid-feedback');
                if (feedback) feedback.remove();
            });
        }

        if (imageInput) {
            imageInput.addEventListener('change', function() {
                uploadArea.classList.remove('border-danger');
                const error = uploadArea.parentNode.querySelector('.text-danger.small');
                if (error) error.remove();
            });
        }

        // Initialize preview on page load
        updatePreview();

        // Success/Error notifications
        @if(session('success'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'تم بنجاح',
                text: '{{ session("success") }}',
                showConfirmButton: false,
                timer: 2000
            });
        }
        @endif

        @if(session('error'))
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'حدث خطأ',
                text: '{{ session("error") }}',
                confirmButtonText: 'حسناً'
            });
        }
        @endif
    });
</script>

@endsection
