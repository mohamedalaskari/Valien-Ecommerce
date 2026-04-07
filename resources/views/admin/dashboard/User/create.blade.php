@extends('admin.layouts.app')

@section('title', 'إضافة مستخدم جديد')

@section('content')
<div class="main-content">
    <div class="container-fluid py-4">
        <!-- Page Header -->
        <div class="page-header mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h4 class="page-title mb-2">إضافة مستخدم جديد</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.index') }}">الرئيسية</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.users.index') }}">المستخدمون</a>
                            </li>
                            <li class="breadcrumb-item active">إضافة جديد</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light">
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
                <form action="{{ route('admin.users.store') }}" method="POST" id="userForm">
                    @csrf

                    <!-- بيانات المستخدم الأساسية -->
                    <div class="form-card mb-4">
                        <div class="form-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-user ms-2"></i>
                                بيانات المستخدم
                            </h6>
                        </div>
                        <div class="form-card-body">
                            <!-- الاسم الكامل -->
                            <div class="mb-4">
                                <label for="name" class="form-label required">الاسم الكامل</label>
                                <input
                                    type="text"
                                    class="form-control {{ $errors && $errors->has('name') ? 'is-invalid' : '' }}"
                                    id="name"
                                    name="name"
                                    placeholder="أدخل الاسم الكامل"
                                    required>
                                @if($errors && $errors->has('name'))
                                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                @endif
                            </div>

                            <div class="row g-3">
                                <!-- البريد الإلكتروني -->
                                <div class="col-md-6">
                                    <label for="email" class="form-label required">البريد الإلكتروني</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input
                                            type="email"
                                            class="form-control {{ $errors && $errors->has('email') ? 'is-invalid' : '' }}"
                                            id="email"
                                            name="email"
                                            placeholder="example@email.com"
                                            required>
                                    </div>
                                    @if($errors && $errors->has('email'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('email') }}</div>
                                    @endif
                                </div>

                                <!-- رقم الهاتف -->
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control {{ $errors && $errors->has('phone') ? 'is-invalid' : '' }}"
                                            id="phone"
                                            name="phone"
                                            placeholder="01012345678"
                                            required>
                                    </div>
                                    @if($errors && $errors->has('phone'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('phone') }}</div>
                                    @endif
                                </div>

                                <!-- النوع -->
                                <div class="col-md-6">
                                    <label for="gender" class="form-label">النوع</label>
                                    <select
                                        class="form-select {{ $errors && $errors->has('gender') ? 'is-invalid' : '' }}"
                                        id="gender"
                                        name="gender">
                                        <option value="">اختر النوع...</option>
                                        <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>ذكر</option>
                                        <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>أنثى</option>
                                    </select>
                                    @if($errors && $errors->has('gender'))
                                        <div class="invalid-feedback">{{ $errors->first('gender') }}</div>
                                    @endif
                                </div>

                                <!-- تاريخ الميلاد -->
                                <div class="col-md-6">
                                    <label for="birthday" class="form-label">تاريخ الميلاد</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-calendar"></i>
                                        </span>
                                        <input
                                            type="date"
                                            class="form-control {{ $errors && $errors->has('birthday') ? 'is-invalid' : '' }}"
                                            id="birthday"
                                            name="birthday"
                                            placeholder="YYYY-MM-DD">
                                    </div>
                                    @if($errors && $errors->has('birthday'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('birthday') }}</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- كلمة المرور والأمان -->
                    <div class="form-card mb-4">
                        <div class="form-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-lock ms-2"></i>
                                كلمة المرور والأمان
                            </h6>
                        </div>
                        <div class="form-card-body">
                            <div class="row g-3">
                                <!-- كلمة المرور -->
                                <div class="col-md-6">
                                    <label for="password" class="form-label required">كلمة المرور</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input
                                            type="password"
                                            class="form-control {{ $errors && $errors->has('password') ? 'is-invalid' : '' }}"
                                            id="password"
                                            name="password"
                                            placeholder="أدخل كلمة المرور"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                    <small class="form-text text-muted d-block mt-1">
                                        <i class="fas fa-info-circle ms-1"></i>
                                        يجب أن تكون 8 أحرف على الأقل
                                    </small>
                                    @if($errors && $errors->has('password'))
                                        <div class="invalid-feedback d-block">{{ $errors->first('password') }}</div>
                                    @endif
                                </div>

                                <!-- تأكيد كلمة المرور -->
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label required">تأكيد كلمة المرور</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input
                                            type="password"
                                            class="form-control"
                                            id="password_confirmation"
                                            name="password_confirmation"
                                            placeholder="أعد إدخال كلمة المرور"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                            <i class="fas fa-eye" id="toggleIconConfirm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- الإعدادات -->
                    <div class="form-card mb-4">
                        <div class="form-card-header">
                            <h6 class="mb-0">
                                <i class="fas fa-cog ms-2"></i>
                                الإعدادات
                            </h6>
                        </div>
                        <div class="form-card-body">
                            <div class="status-toggle-wrapper">
                                <div>
                                    <label class="form-label mb-0">حالة الحساب</label>
                                    <small class="d-block text-muted">تفعيل أو تعطيل حساب المستخدم</small>
                                </div>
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
                                        <span id="statusText" class="fw-bold"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-2 flex-wrap">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save ms-2"></i>
                            حفظ المستخدم
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4">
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
                                كلمة المرور يجب أن تكون 8 أحرف على الأقل
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success ms-2"></i>
                                البريد الإلكتروني يجب أن يكون فريداً وغير مكرر
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success ms-2"></i>
                                يمكنك تعطيل الحساب من خلال مفتاح الحالة
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success ms-2"></i>
                                الحقول المميزة بـ <span class="text-danger">*</span> إلزامية
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- معلومات إضافية -->
                <div class="info-card">
                    <div class="info-card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-info-circle ms-2"></i>
                            معلومات إضافية
                        </h6>
                    </div>
                    <div class="info-card-body">
                        <div class="info-item">
                            <strong>الحقول الإلزامية:</strong>
                            <ul class="small mt-2 mb-3">
                                <li>الاسم الكامل</li>
                                <li>البريد الإلكتروني</li>
                                <li>كلمة المرور</li>
                            </ul>
                        </div>
                        <div class="info-item">
                            <strong>الحقول الاختيارية:</strong>
                            <ul class="small mt-2 mb-0">
                                <li>رقم الهاتف</li>
                                <li>النوع</li>
                                <li>تاريخ الميلاد</li>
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

    .invalid-feedback {
        display: block;
        color: #ef4444;
        font-size: 0.875rem;
        margin-top: 0.25rem;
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

    .btn-outline-secondary {
        border-color: #d1d5db;
        color: #6b7280;
    }

    .btn-outline-secondary:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
        color: #374151;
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

    .info-item {
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }

    .info-item:last-child {
        margin-bottom: 0;
    }

    .info-item strong {
        color: #374151;
        display: block;
        margin-bottom: 0.25rem;
    }

    .info-item ul {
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

        .status-toggle-wrapper {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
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
        // Status toggle
        const statusSwitch = document.getElementById('is_active');
        const statusText = document.getElementById('statusText');

        function updateStatusText() {
            if (statusSwitch && statusText) {
                statusText.textContent = statusSwitch.checked ? 'نشط' : 'غير نشط';
            }
        }

        if (statusSwitch) {
            updateStatusText();
            statusSwitch.addEventListener('change', updateStatusText);
        }

        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (togglePassword && password) {
            togglePassword.addEventListener('click', function() {
                const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                password.setAttribute('type', type);
                toggleIcon.classList.toggle('fa-eye');
                toggleIcon.classList.toggle('fa-eye-slash');
            });
        }

        // Toggle password confirmation visibility
        const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
        const passwordConfirm = document.getElementById('password_confirmation');
        const toggleIconConfirm = document.getElementById('toggleIconConfirm');

        if (togglePasswordConfirm && passwordConfirm) {
            togglePasswordConfirm.addEventListener('click', function() {
                const type = passwordConfirm.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordConfirm.setAttribute('type', type);
                toggleIconConfirm.classList.toggle('fa-eye');
                toggleIconConfirm.classList.toggle('fa-eye-slash');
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
