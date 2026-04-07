@extends('admin.layouts.app')

@section('title', 'تعديل المنتج')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-2">
                            <i class="fas fa-edit me-2"></i>
                            تعديل المنتج: {{ $product->name }}
                        </h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.products.index') }}">المنتجات</a>
                                </li>
                                <li class="breadcrumb-item active">تعديل</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('admin.products.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-right ms-2"></i>
                            رجوع
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Form Column -->
                <div class="col-lg-7 col-md-12">
                    <form action="{{ route('admin.products.update', $product->id) }}" method="POST"
                        enctype="multipart/form-data" id="productForm" class="simple-form">
                        @csrf
                        @method('PUT')

                        {{-- Alerts --}}
                        @if (session('errors'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>يرجى تصحيح الأخطاء التالية:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach (session('errors')->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <!-- Basic Information -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-info-circle me-2"></i>
                                المعلومات الأساسية
                            </h6>

                            <div class="form-group mb-4">
                                <label for="name" class="form-label">
                                    اسم المنتج <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control {{ session('errors') && session('errors')->has('name') ? 'is-invalid' : '' }}"
                                    id="name" name="name" value="{{ old('name', $product->name) }}"
                                    placeholder="أدخل اسم المنتج">
                                @if (session('errors') && session('errors')->has('name'))
                                    <div class="invalid-feedback">{{ session('errors')->first('name') }}</div>
                                @endif
                                <small class="form-text text-muted">أدخل اسم المنتج بشكل واضح ومميز</small>
                            </div>

                            <div class="form-group mb-4">
                                <label for="description" class="form-label">الوصف</label>
                                <textarea class="form-control {{ session('errors') && session('errors')->has('description') ? 'is-invalid' : '' }}"
                                    id="description" name="description" rows="4" placeholder="أدخل وصف المنتج...">{{ old('description', $product->description) }}</textarea>
                                @if (session('errors') && session('errors')->has('description'))
                                    <div class="invalid-feedback">{{ session('errors')->first('description') }}</div>
                                @endif
                                <small class="form-text text-muted">وصف مفصل للمنتج (اختياري)</small>
                            </div>
                        </div>

                        <!-- Pricing & Stock -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-tag me-2"></i>
                                التسعير والمخزون
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-group mb-4">
                                        <label for="price" class="form-label">
                                            السعر <span class="text-danger">*</span>
                                        </label>
                                        <input type="number"
                                            class="form-control {{ session('errors') && session('errors')->has('price') ? 'is-invalid' : '' }}"
                                            id="price" name="price" value="{{ old('price', $product->price) }}"
                                            step="0.01" min="0" placeholder="0.00">
                                        @if (session('errors') && session('errors')->has('price'))
                                            <div class="invalid-feedback">{{ session('errors')->first('price') }}</div>
                                        @endif
                                        <small class="form-text text-muted">سعر المنتج بالجنيه المصري</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-4">
                                        <label for="discount_price" class="form-label">سعر الخصم</label>
                                        <input type="number"
                                            class="form-control {{ session('errors') && session('errors')->has('discount_price') ? 'is-invalid' : '' }}"
                                            id="discount_price" name="discount_price"
                                            value="{{ old('discount_price', $product->discount_price) }}" step="0.01"
                                            min="0" placeholder="0.00">
                                        @if (session('errors') && session('errors')->has('discount_price'))
                                            <div class="invalid-feedback">{{ session('errors')->first('discount_price') }}</div>
                                        @endif
                                        <small class="form-text text-muted">سعر بعد الخصم (اختياري)</small>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group mb-4">
                                        <label for="stock" class="form-label">
                                            المخزون <span class="text-danger">*</span>
                                        </label>
                                        <input type="number"
                                            class="form-control {{ session('errors') && session('errors')->has('stock') ? 'is-invalid' : '' }}"
                                            id="stock" name="stock" value="{{ old('stock', $product->stock) }}"
                                            min="0" placeholder="0">
                                        @if (session('errors') && session('errors')->has('stock'))
                                            <div class="invalid-feedback">{{ session('errors')->first('stock') }}</div>
                                        @endif
                                        <small class="form-text text-muted">عدد الوحدات المتاحة</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ✅ Subcategory & Brand Only -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-folder me-2"></i>
                                التصنيف
                            </h6>

                            <div class="row g-3">
                                {{-- ✅ الفئة الفرعية فقط - مطلوبة الآن --}}
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="subcategory_id" class="form-label">
                                            الفئة الفرعية <span class="text-danger">*</span>
                                        </label>
                                        <select
                                            class="form-select {{ session('errors') && session('errors')->has('subcategory_id') ? 'is-invalid' : '' }}"
                                            id="subcategory_id" name="subcategory_id">
                                            <option value="">اختر الفئة الفرعية...</option>
                                            @foreach ($subcategories as $subcategory)
                                                <option value="{{ $subcategory->id }}"
                                                    {{ old('subcategory_id', $product->subcategory_id) == $subcategory->id ? 'selected' : '' }}>
                                                    {{ $subcategory->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if (session('errors') && session('errors')->has('subcategory_id'))
                                            <div class="invalid-feedback">{{ session('errors')->first('subcategory_id') }}</div>
                                        @endif
                                        <small class="form-text text-muted">الفئة الفرعية للمنتج (مطلوبة)</small>
                                    </div>
                                </div>

                                {{-- العلامة التجارية --}}
                                <div class="col-md-6">
                                    <div class="form-group mb-4">
                                        <label for="brand_id" class="form-label">العلامة التجارية</label>
                                        <select
                                            class="form-select {{ session('errors') && session('errors')->has('brand_id') ? 'is-invalid' : '' }}"
                                            id="brand_id" name="brand_id">
                                            <option value="">اختر العلامة...</option>
                                            @foreach ($brands as $brand)
                                                <option value="{{ $brand->id }}"
                                                    {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                    {{ $brand->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @if (session('errors') && session('errors')->has('brand_id'))
                                            <div class="invalid-feedback">{{ session('errors')->first('brand_id') }}</div>
                                        @endif
                                        <small class="form-text text-muted">اختياري - العلامة التجارية</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Colors & Images -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-palette me-2"></i>
                                الألوان والصور <span class="text-danger">*</span>
                            </h6>

                            <div id="colorsContainer">
                                @php
                                    $existingColors = [];
                                    if ($product->images) {
                                        $decoded = is_string($product->images)
                                            ? json_decode($product->images, true)
                                            : $product->images;
                                        if (is_array($decoded)) {
                                            $existingColors = $decoded;
                                        }
                                    }
                                @endphp

                                @if (count($existingColors) > 0)
                                    @php $colorCounter = 0; @endphp
                                    @foreach ($existingColors as $colorHex => $images)
                                        <div class="color-section mb-4 p-4 border rounded-3 shadow-sm bg-white"
                                            data-color-index="{{ $colorCounter }}">
                                            <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                                                <div>
                                                    <h6 class="mb-1 text-primary">
                                                        <i class="fas fa-circle me-2 color-indicator"
                                                            style="color: #{{ $colorHex }}"></i>
                                                        لون المنتج {{ $colorCounter + 1 }}
                                                    </h6>
                                                    <small class="text-muted">عدد الصور الحالي: {{ count($images) }}</small>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="removeColorSection(this)">
                                                    <i class="fas fa-trash"></i> حذف
                                                </button>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        لون المنتج <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="color"
                                                        class="form-control form-control-color form-control-lg color-input"
                                                        name="colors[{{ $colorCounter }}][color]"
                                                        value="#{{ $colorHex }}" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        عدد الصور <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" class="form-control image-count-input"
                                                        name="colors[{{ $colorCounter }}][image_count]" min="1"
                                                        max="20" value="{{ count($images) }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">صور المنتج الجديدة <small>(اختياري)</small></label>
                                                    <input type="file" class="form-control images-input"
                                                        name="new_images[{{ $colorCounter }}][]" multiple
                                                        accept="image/*">
                                                    <div class="image-count-hint mt-1 text-muted small"></div>
                                                    <div class="images-preview-container mt-3">
                                                        @foreach ($images as $imageIndex => $imagePath)
                                                            <div class="image-preview-item existing-image"
                                                                data-image-index="{{ $imageIndex }}">
                                                                <img src="{{ asset('storage/' . $imagePath) }}"
                                                                    alt="صورة {{ $imageIndex + 1 }}">
                                                                <button type="button" class="remove-image"
                                                                    onclick="markImageForDeletion(this, '{{ $colorHex }}', {{ $imageIndex }})"
                                                                    title="حذف">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                                <input type="hidden" class="delete-marker"
                                                                    name="delete_images[{{ $colorHex }}][]"
                                                                    value="{{ $imagePath }}" disabled>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Hidden input to preserve existing color -->
                                            <input type="hidden" name="existing_colors[{{ $colorCounter }}]"
                                                value="{{ $colorHex }}">
                                        </div>
                                        @php $colorCounter++; @endphp
                                    @endforeach
                                @endif
                            </div>

                            <button type="button" class="btn btn-outline-primary w-100 mb-3"
                                onclick="addColorSection()">
                                <i class="fas fa-plus-circle me-2"></i>
                                إضافة لون جديد
                            </button>

                            <div class="alert alert-info border-start border-4 border-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>ملاحظة:</strong> يمكنك تعديل الألوان الحالية أو إضافة ألوان جديدة مع صور
                            </div>

                            @if (session('errors') && session('errors')->has('colors'))
                                <div class="alert alert-danger mt-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ session('errors')->first('colors') }}
                                </div>
                            @endif
                            @if (session('errors') && session('errors')->has('images'))
                                <div class="alert alert-danger mt-2">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    {{ session('errors')->first('images') }}
                                </div>
                            @endif
                        </div>

                        <!-- Video Upload Section - Edit -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-video me-2"></i>فيديو المنتج
                            </h6>

                            @if ($product->has_video)
                                <div class="video-upload-area has-video">
                                    <input type="file" id="videoInput" name="video" accept="video/*"
                                        style="display: none;">
                                    <input type="hidden" name="delete_old_video" value="0">

                                    <div class="video-preview-container">
                                        <div class="position-relative">
                                            <video class="existing-video-preview" controls preload="metadata"
                                                style="max-width: 100%; border-radius: 8px;">
                                                <source src="{{ $product->video_url }}" type="video/mp4">
                                                متصفحك لا يدعم الفيديو
                                            </video>
                                            <button type="button" class="existing-video-remove"
                                                title="حذف الفيديو الحالي">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <small class="d-block mt-2 text-success fw-bold">
                                        <i class="fas fa-check-circle me-1"></i>فيديو موجود:
                                        {{ basename($product->video) }}
                                    </small>
                                </div>
                            @else
                                <div class="video-upload-area" style="cursor: pointer;">
                                    <input type="file" id="videoInput" name="video" accept="video/*"
                                        style="display: none;">
                                    <input type="hidden" name="delete_old_video" value="0">

                                    <div class="video-preview-container">
                                        <i class="fas fa-video fa-3x text-muted"></i>
                                        <p class="mt-2 text-muted">قم برفع فيديو للمنتج (MP4, MOV, AVI - 100MB max)</p>
                                    </div>
                                    <small id="videoFileName" class="d-block mt-2 text-muted"></small>
                                </div>
                            @endif

                            @error('video')
                                <div class="invalid-feedback d-block mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="form-section">
                            <h6 class="section-title">
                                <i class="fas fa-toggle-on me-2"></i>
                                الإعدادات
                            </h6>

                            <div class="form-group">
                                <div class="status-toggle-wrapper">
                                    <div>
                                        <label class="form-label mb-0">حالة المنتج</label>
                                        <small class="d-block text-muted">تفعيل أو تعطيل ظهور المنتج</small>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="statusToggle"
                                            name="status" value="active"
                                            {{ old('status', $product->status) == 'active' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="statusToggle">
                                            <span id="statusText"
                                                class="fw-bold">{{ old('status', $product->status) == 'active' ? 'نشط' : 'غير نشط' }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="form-actions mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ms-2"></i>
                                تحديث المنتج
                            </button>
                            <a href="{{ route('admin.products.index') }}" class="btn btn-light">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Preview Column -->
                <div class="col-lg-5 col-md-12">
                    <div class="preview-section">
                        <h6 class="preview-title">
                            <i class="fas fa-eye me-2"></i>
                            معاينة المنتج
                        </h6>

                        <div class="product-card" id="productPreview">
                            <!-- Product Images -->
                            <div class="product-images-container">
                                @php
                                    $firstImage = null;
                                    if (!empty($existingColors)) {
                                        $firstColor = array_key_first($existingColors);
                                        if (isset($existingColors[$firstColor][0])) {
                                            $firstImage = $existingColors[$firstColor][0];
                                        }
                                    }
                                @endphp
                                @if ($firstImage)
                                    <img class="product-main-image" src="{{ asset('storage/' . $firstImage) }}"
                                        alt="{{ $product->name }}">
                                @else
                                    <div class="product-main-image" id="mainImagePlaceholder">
                                        <i class="fas fa-images"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Info -->
                            <div class="product-info">
                                <h5 class="product-name" id="previewName">{{ old('name', $product->name) }}</h5>
                                <div class="product-price" id="previewPrice">
                                    <span class="current-price" id="previewCurrentPrice">
                                        {{ number_format(old('price', $product->price), 2) }} جنيه
                                    </span>
                                    @if (old('discount_price', $product->discount_price))
                                        <span class="old-price" id="previewOldPrice">
                                            {{ number_format(old('discount_price', $product->discount_price), 2) }} جنيه
                                        </span>
                                    @endif
                                </div>
                                {{-- ✅ تغيير للفئة الفرعية --}}
                                <p class="product-category" id="previewCategory">
                                    {{ $subcategories->find(old('subcategory_id', $product->subcategory_id))?->name ?? 'الفئة الفرعية' }}
                                </p>
                                <div class="product-stock" id="previewStock">
                                    <i class="fas fa-box"></i>
                                    <span>المخزون: {{ old('stock', $product->stock) }}</span>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="status-badge" id="previewBadge">
                                <span id="badgeStatus">
                                    {{ old('status', $product->status) == 'active' ? 'نشط' : 'غير نشط' }}
                                </span>
                            </div>
                        </div>

                        <p class="preview-note text-success fw-bold" id="previewNote">
                            <i class="fas fa-check-circle me-1 text-success"></i>
                            المنتج جاهز للتحديث
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM Elements
            const statusSwitch = document.getElementById('statusToggle');
            const statusText = document.getElementById('statusText');
            const badgeStatus = document.getElementById('badgeStatus');
            const previewBadge = document.getElementById('previewBadge');
            const nameInput = document.getElementById('name');
            const priceInput = document.getElementById('price');
            const discountInput = document.getElementById('discount_price');
            const stockInput = document.getElementById('stock');
            const categorySelect = document.getElementById('category_id');
            const previewNameDiv = document.getElementById('previewName');
            const previewCurrentPrice = document.getElementById('previewCurrentPrice');
            const previewOldPrice = document.getElementById('previewOldPrice');
            const previewCategoryDiv = document.getElementById('previewCategory');
            const previewStockDiv = document.getElementById('previewStock');
            const previewNote = document.getElementById('previewNote');

            let previewName = nameInput?.value || '';
            let previewCategory = categorySelect ? categorySelect.options[categorySelect.selectedIndex]?.text ||
                '' : '';
            let previewPrice = priceInput?.value || '';
            let previewDiscount = discountInput?.value || '';
            let previewStock = stockInput?.value || '';
            let isActive = statusSwitch?.checked || {{ $product->status == 'active' ? 'true' : 'false' }};

            // Status switch
            function updateStatusText() {
                isActive = statusSwitch?.checked || false;
                const text = isActive ? 'نشط' : 'غير نشط';
                if (statusText) statusText.textContent = text;
                if (badgeStatus) badgeStatus.textContent = text;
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

            if (statusSwitch) {
                updateStatusText();
                statusSwitch.addEventListener('change', updateStatusText);
            }

            // Input listeners
            if (nameInput) {
                nameInput.addEventListener('input', function() {
                    previewName = this.value.trim();
                    updatePreview();
                });
            }

            if (priceInput) {
                priceInput.addEventListener('input', function() {
                    previewPrice = this.value;
                    updatePreview();
                });
            }

            if (discountInput) {
                discountInput.addEventListener('input', function() {
                    previewDiscount = this.value;
                    updatePreview();
                });
            }

            if (stockInput) {
                stockInput.addEventListener('input', function() {
                    previewStock = this.value;
                    updatePreview();
                });
            }

            if (categorySelect) {
                categorySelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    previewCategory = selectedOption.value ? selectedOption.text : 'الفئة الرئيسية';
                    updatePreview();
                });
            }

            function updatePreview() {
                if (previewNameDiv) previewNameDiv.textContent = previewName || 'اسم المنتج';

                if (previewCurrentPrice) {
                    previewCurrentPrice.textContent = previewPrice ? `${parseFloat(previewPrice).toFixed(2)} جنيه` :
                        '0.00 جنيه';
                }

                if (previewOldPrice) {
                    if (previewDiscount && parseFloat(previewDiscount) < parseFloat(previewPrice)) {
                        previewOldPrice.textContent = `${parseFloat(previewDiscount).toFixed(2)} جنيه`;
                        previewOldPrice.style.display = 'inline';
                    } else {
                        previewOldPrice.style.display = 'none';
                    }
                }

                if (previewCategoryDiv) previewCategoryDiv.textContent = previewCategory;

                if (previewStockDiv) {
                    previewStockDiv.innerHTML =
                        `<i class="fas fa-box"></i><span>المخزون: ${previewStock || 0}</span>`;
                }

                const isComplete = previewName && previewPrice && previewStock;
                if (previewNote) {
                    if (isComplete) {
                        previewNote.innerHTML =
                            '<i class="fas fa-check-circle me-1 text-success"></i>المنتج جاهز للتحديث';
                        previewNote.className = 'preview-note text-success fw-bold';
                    } else {
                        previewNote.innerHTML =
                            '<i class="fas fa-info-circle me-1"></i>أكمل البيانات لرؤية المعاينة';
                        previewNote.className = 'preview-note';
                    }
                }
            }

            // Color sections
            window.addColorSection = function() {
                const container = document.getElementById('colorsContainer');
                const index = container.children.length;
                const colorSection = document.createElement('div');
                colorSection.className = 'color-section mb-4 p-4 border rounded-3 shadow-sm bg-white';
                colorSection.innerHTML = `
                    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                        <div>
                            <h6 class="mb-1 text-primary">
                                <i class="fas fa-circle me-2 color-indicator" style="color: #ff0000;"></i>
                                لون المنتج ${index + 1}
                            </h6>
                            <small class="text-muted">اختر اللون وعدد الصور</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeColorSection(this)">
                            <i class="fas fa-trash"></i> حذف
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                لون المنتج <span class="text-danger">*</span>
                            </label>
                            <input type="color"
                                   class="form-control form-control-color form-control-lg color-input"
                                   name="colors[${index}][color]"
                                   value="#ff0000"
                                   required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">
                                عدد الصور <span class="text-danger">*</span>
                            </label>
                            <input type="number"
                                   class="form-control image-count-input"
                                   name="colors[${index}][image_count]"
                                   min="1" max="20"
                                   value="3"
                                   required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">صور المنتج <small>(اختياري)</small></label>
                            <input type="file"
                                   class="form-control images-input"
                                   name="images[]" multiple accept="image/*">
                            <div class="image-count-hint mt-1 text-muted small"></div>
                            <div class="images-preview-container mt-3"></div>
                        </div>
                    </div>
                `;

                container.appendChild(colorSection);

                // Add event listeners for this section
                const colorInput = colorSection.querySelector('.color-input');
                const imageCountInput = colorSection.querySelector('.image-count-input');
                const imagesInput = colorSection.querySelector('.images-input');
                const imageHint = colorSection.querySelector('.image-count-hint');
                const previewContainer = colorSection.querySelector('.images-preview-container');

                if (colorInput) {
                    colorInput.addEventListener('input', function() {
                        const indicator = colorSection.querySelector('.color-indicator');
                        if (indicator) indicator.style.color = this.value;
                    });
                }

                if (imageCountInput) {
                    imageCountInput.addEventListener('input', function() {
                        updateImageHint(this, imageHint, imagesInput);
                    });
                }

                if (imagesInput) {
                    imagesInput.addEventListener('change', function() {
                        updateImageHint(imageCountInput, imageHint, this);
                        displayImagePreviews(this, previewContainer);
                    });
                }

                // Initial hint
                updateImageHint(imageCountInput, imageHint, imagesInput);
            };

            window.removeColorSection = function(button) {
                button.closest('.color-section').remove();
            };

            // Update image hint based on uploaded files
            function updateImageHint(countInput, hintElement, fileInput) {
                if (!countInput || !hintElement) return;

                const expectedCount = parseInt(countInput.value) || 0;
                const uploadedCount = fileInput?.files?.length || 0;

                if (uploadedCount === 0) {
                    hintElement.innerHTML = `<i class="fas fa-info-circle me-1"></i>مطلوب ${expectedCount} صورة`;
                    hintElement.className = 'image-count-hint mt-1 text-muted small';
                } else if (uploadedCount < expectedCount) {
                    hintElement.innerHTML =
                        `<i class="fas fa-exclamation-triangle me-1"></i>${uploadedCount}/${expectedCount}`;
                    hintElement.className = 'image-count-hint mt-1 text-warning small fw-bold';
                } else if (uploadedCount === expectedCount) {
                    hintElement.innerHTML =
                        `<i class="fas fa-check-circle me-1"></i>${uploadedCount}/${expectedCount}`;
                    hintElement.className = 'image-count-hint mt-1 text-success small fw-bold';
                } else {
                    hintElement.innerHTML =
                        `<i class="fas fa-check-circle me-1"></i>${uploadedCount} > ${expectedCount}`;
                    hintElement.className = 'image-count-hint mt-1 text-info small fw-bold';
                }
            }

            // Display image previews
            function displayImagePreviews(fileInput, container) {
                if (!fileInput || !container) return;

                container.innerHTML = '';
                const files = Array.from(fileInput.files);

                if (files.length === 0) return;

                files.forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'image-preview-item';
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" alt="Preview ${index + 1}">
                            <button type="button" class="remove-image" onclick="removeImagePreview(this, ${index})" title="إزالة">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        container.appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                });
            }

            window.removeImagePreview = function(button, index) {
                const colorSection = button.closest('.color-section');
                const fileInput = colorSection.querySelector('.images-input');
                const previewContainer = colorSection.querySelector('.images-preview-container');
                const countInput = colorSection.querySelector('.image-count-input');
                const hintElement = colorSection.querySelector('.image-count-hint');

                if (!fileInput) return;

                // Create new FileList without the removed file
                const dt = new DataTransfer();
                const files = Array.from(fileInput.files);
                files.forEach((file, i) => {
                    if (i !== index) dt.items.add(file);
                });

                fileInput.files = dt.files;
                displayImagePreviews(fileInput, previewContainer);
                updateImageHint(countInput, hintElement, fileInput);
            };

            window.markImageForDeletion = function(button) {
                const previewItem = button.closest('.image-preview-item');
                previewItem.style.opacity = '0.5';
                previewItem.style.pointerEvents = 'none';
                button.innerHTML = '<i class="fas fa-check"></i>';
                button.classList.add('text-success');
            };

            // Form validation
            const form = document.getElementById('productForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    let errors = [];

                    // Clear previous errors
                    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove(
                        'is-invalid'));

                    // Basic fields validation
                    if (!nameInput?.value?.trim()) {
                        isValid = false;
                        nameInput?.classList.add('is-invalid');
                        errors.push('اسم المنتج مطلوب');
                    }

                    if (!priceInput?.value || parseFloat(priceInput.value) < 0) {
                        isValid = false;
                        priceInput?.classList.add('is-invalid');
                        errors.push('السعر مطلوب ويجب أن يكون أكبر من صفر');
                    }

                    if (!stockInput?.value || parseInt(stockInput.value) < 0) {
                        isValid = false;
                        stockInput?.classList.add('is-invalid');
                        errors.push('المخزون مطلوب ويجب أن يكون أكبر من صفر');
                    }



                    // Colors validation
                    const colorSections = document.querySelectorAll('.color-section');
                    if (colorSections.length === 0) {
                        isValid = false;
                        errors.push('يجب إضافة لون واحد على الأقل');
                    } else {
                        let totalExpectedImages = 0;
                        colorSections.forEach((section, index) => {
                            const colorInput = section.querySelector('input[name*="color"]');
                            const countInput = section.querySelector('input[name*="image_count"]');
                            const imagesInput = section.querySelector('input[type="file"]');

                            // Check color
                            if (!colorInput?.value) {
                                isValid = false;
                                colorInput?.classList.add('is-invalid');
                                errors.push(`لون المنتج ${index + 1} مطلوب`);
                            }

                            // Check image count
                            if (!countInput?.value || parseInt(countInput.value) < 1) {
                                isValid = false;
                                countInput?.classList.add('is-invalid');
                                errors.push(`عدد الصور للون ${index + 1} مطلوب`);
                            } else {
                                totalExpectedImages += parseInt(countInput.value);
                            }
                        });
                    }

                    if (!isValid) {
                        e.preventDefault();
                        e.stopPropagation();

                        // Scroll to first error
                        const firstError = document.querySelector('.is-invalid');
                        if (firstError) {
                            firstError.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                        }

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'خطأ في الإدخال',
                                html: errors.join('<br>'),
                                confirmButtonText: 'حسناً'
                            });
                        } else {
                            alert(errors.join('\n'));
                        }
                    }
                });
            }

            // Initialize
            updatePreview();
        });
    </script>


    <script>
        $(document).ready(function() {
            // ✅ Video Upload Handler - Edit Form (jQuery version)
            const $videoInput = $('#videoInput');
            const $uploadArea = $('.video-upload-area');
            const $previewContainer = $('.video-preview-container');
            const $fileNameSpan = $('#videoFileName');
            const $deleteOldVideo = $('input[name="delete_old_video"]');

            // New video upload
            $videoInput.on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validation
                    if (file.size > 100 * 1024 * 1000) {
                        Swal.fire('خطأ!', 'حجم الفيديو يجب أن لا يتجاوز 100 ميجابايت', 'error');
                        return;
                    }

                    const allowedTypes = ['video/mp4', 'video/quicktime', 'video/avi', 'video/x-msvideo'];
                    if (!allowedTypes.includes(file.type)) {
                        Swal.fire('خطأ!', 'الصيغة غير مدعومة. استخدم MP4, MOV, AVI', 'error');
                        return;
                    }

                    // Replace preview
                    const url = URL.createObjectURL(file);
                    $previewContainer.html(`
                <div class="position-relative">
                    <video class="video-preview" controls preload="metadata" style="max-width: 100%; border-radius: 8px;">
                        <source src="${url}" type="${file.type}">
                        متصفحك لا يدعم الفيديو
                    </video>
                    <button type="button" class="video-remove-btn" title="إلغاء الفيديو الجديد">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `);

                    $uploadArea.addClass('has-video');
                    $fileNameSpan.text(file.name);
                    $deleteOldVideo.val('1');
                    window.currentVideoFile = file;
                }
            });

            // Click to upload (only if no video)
            $uploadArea.on('click', function(e) {
                if (!$uploadArea.hasClass('has-video')) {
                    $videoInput.click();
                }
            });

            // ✅ Existing video remove - Event Delegation
            $(document).on('click', '.existing-video-remove', function(e) {
                e.preventDefault();
                e.stopPropagation();

                Swal.fire({
                    title: 'حذف الفيديو الحالي؟',
                    text: 'سيتم حذف الفيديو الموجود ويمكنك رفع واحد جديد',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '<i class="fas fa-trash me-1"></i>نعم، احذف!',
                    cancelButtonText: '<i class="fas fa-times me-1"></i>إلغاء',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        $previewContainer.html(`
                    <i class="fas fa-video fa-3x text-muted"></i>
                    <p class="mt-2 text-muted">قم برفع فيديو جديد (MP4, MOV, AVI - 100MB max)</p>
                `);
                        $uploadArea.removeClass('has-video');
                        $videoInput.val('');
                        $fileNameSpan.text('');
                        $deleteOldVideo.val('1');
                        delete window.currentVideoFile;
                    }
                });
            });

            // ✅ New video remove - Event Delegation
            $(document).on('click', '.video-remove-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();

                $previewContainer.html('<i class="fas fa-video fa-3x text-muted"></i>');
                $uploadArea.removeClass('has-video');
                $videoInput.val('');
                $fileNameSpan.text('');
                $deleteOldVideo.val('0');
                delete window.currentVideoFile;
            });
        });
    </script>



    <style>
        /* Video Upload Area - Edit Form */
        .video-upload-area {
            position: relative;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            background: #f9fafb;
            padding: 3rem 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            overflow: hidden;
            margin-bottom: 1rem;
        }

        .video-upload-area:hover:not(.has-video) {
            border-color: #667eea;
            background: #f3f4ff;
            transform: translateY(-2px);
        }

        .video-upload-area.has-video {
            border-color: #10b981;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }

        .video-upload-area.invalid {
            border-color: #ef4444;
            background: #fef2f2;
        }

        /* Existing Video Preview */
        .existing-video-preview {
            position: relative;
            width: 100%;
            max-height: 250px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .video-remove-btn,
        .existing-video-remove {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 32px;
            height: 32px;
            background: rgba(239, 68, 68, 0.95);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 0.875rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            z-index: 10;
        }

        .video-remove-btn:hover,
        .existing-video-remove:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        /* File Input Hidden */
        #videoInput {
            display: none;
        }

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

        /* Product Card Preview */
        .product-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            position: relative;
            transition: all 0.3s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .product-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .product-images-container {
            text-align: center;
            margin-bottom: 1rem;
        }

        .product-main-image {
            width: 120px;
            height: 120px;
            background: #f3f4f6;
            border: 2px dashed #d1d5db;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
            font-size: 2rem;
            margin: 0 auto;
            object-fit: cover;
        }

        .product-main-image.img-fluid {
            background: none;
            border: 2px solid #e5e7eb;
        }

        .product-info {
            text-align: center;
        }

        .product-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: #111827;
            margin: 0 0 0.5rem 0;
        }

        .product-price {
            margin-bottom: 0.75rem;
        }

        .current-price {
            font-size: 1.25rem;
            font-weight: 700;
            color: #059669;
        }

        .old-price {
            font-size: 1rem;
            color: #6b7280;
            text-decoration: line-through;
            margin-left: 0.5rem;
        }

        .product-category {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .product-stock {
            font-size: 0.875rem;
            color: #10b981;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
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
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 1rem;
            padding: 0.75rem;
            background: #f9fafb;
            border-radius: 8px;
        }

        .preview-note.text-success {
            color: #10b981 !important;
            background: #f0fdf4;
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

        .form-control,
        .form-select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.625rem 0.875rem;
            font-size: 0.9375rem;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #ef4444;
        }

        /* Color Section */
        .color-section {
            background: #fafbfc;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .color-section:hover {
            border-color: #cbd5e0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        /* Images Preview */
        .images-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 0.5rem;
            padding: 0.75rem;
            background: #f9fafb;
            border-radius: 8px;
            max-height: 200px;
            overflow-y: auto;
        }

        .image-preview-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid #e5e7eb;
            background: white;
        }

        .image-preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-preview-item .remove-image {
            position: absolute;
            top: 2px;
            right: 2px;
            width: 20px;
            height: 20px;
            background: rgba(239, 68, 68, 0.9);
            color: white;
            border: none;
            border-radius: 50%;
            font-size: 0.75rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .image-preview-item .remove-image:hover {
            background: #dc2626;
            transform: scale(1.1);
        }

        .existing-image .remove-image {
            background: rgba(239, 68, 68, 0.8);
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

        /* Responsive */
        @media (max-width: 991.98px) {
            .preview-section {
                position: static;
                margin-top: 2rem;
            }

            .product-card {
                text-align: center;
            }
        }

        @media (max-width: 575.98px) {
            .status-toggle-wrapper {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .form-section {
                padding: 1rem;
            }

            .images-preview-container {
                grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            }
        }
    </style>
@endsection
