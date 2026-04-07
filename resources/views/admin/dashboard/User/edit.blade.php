@extends('admin.layouts.app')

@section('title', 'تعديل المستخدم')

@section('content')
    <div class="main-content">
        <div class="container-fluid py-4">
            <!-- Page Header -->
            <div class="page-header mb-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h4 class="page-title mb-2">تعديل المستخدم</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.index') }}">الرئيسية</a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('admin.users.index') }}">المستخدمون</a>
                                </li>
                                <li class="breadcrumb-item active">تعديل</li>
                            </ol>
                        </nav>
                    </div>

                    <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-right ms-2"></i>
                        رجوع
                    </a>
                </div>
            </div>

            {{-- Success/Error Messages --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @php
                $errors = $errors ?? session('errors');
            @endphp

            <div class="row g-4">
                <div class="col-lg-8 col-md-12">
                    <form action="{{ route('admin.users.update') }}" method="POST" class="simple-form" id="userForm">
                        @csrf

                        <div class="form-section">
                            <h6 class="section-title">بيانات المستخدم</h6>

                            {{-- الاسم --}}
                            @php $nameError = $errors && $errors->has('name') ? 'is-invalid' : ''; @endphp
                            <div class="form-group mb-3">
                                <label for="name" class="form-label">
                                    الاسم الكامل <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control {{ $nameError }}"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="مثال: أحمد محمد"
                                       required>
                                @if ($errors && $errors->has('name'))
                                    <div class="invalid-feedback">{{ $errors->first('name') }}</div>
                                @endif
                            </div>

                            {{-- البريد الإلكتروني --}}
                            @php $emailError = $errors && $errors->has('email') ? 'is-invalid' : ''; @endphp
                            <div class="form-group mb-3">
                                <label for="email" class="form-label">
                                    البريد الإلكتروني <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                       class="form-control {{ $emailError }}"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="example@email.com"
                                       required>
                                @if ($errors && $errors->has('email'))
                                    <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                                @endif
                            </div>

                            {{-- رقم الهاتف --}}
                            @php $phoneError = $errors && $errors->has('phone') ? 'is-invalid' : ''; @endphp
                            <div class="form-group mb-3">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="text"
                                       class="form-control {{ $phoneError }}"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $user->phone) }}"
                                       placeholder="مثال: 01012345678">
                                @if ($errors && $errors->has('phone'))
                                    <div class="invalid-feedback">{{ $errors->first('phone') }}</div>
                                @endif
                            </div>

                            <div class="row g-3">
                                {{-- النوع --}}
                                @php $genderError = $errors && $errors->has('gender') ? 'is-invalid' : ''; @endphp
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="gender" class="form-label">النوع</label>
                                        <select class="form-control {{ $genderError }}"
                                                id="gender"
                                                name="gender">
                                            <option value="">غير محدد</option>
                                            <option value="male" {{ old('gender', $user->gender) === 'male' ? 'selected' : '' }}>
                                                ذكر
                                            </option>
                                            <option value="female" {{ old('gender', $user->gender) === 'female' ? 'selected' : '' }}>
                                                أنثى
                                            </option>
                                        </select>
                                        @if ($errors && $errors->has('gender'))
                                            <div class="invalid-feedback">{{ $errors->first('gender') }}</div>
                                        @endif
                                    </div>
                                </div>

                                {{-- تاريخ الميلاد --}}
                                @php $birthdayError = $errors && $errors->has('birthday') ? 'is-invalid' : ''; @endphp
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="birthday" class="form-label">تاريخ الميلاد</label>
                                        <input type="date"
                                               class="form-control {{ $birthdayError }}"
                                               id="birthday"
                                               name="birthday"
                                               value="{{ old('birthday', $user->birthday) }}"
                                               max="{{ date('Y-m-d') }}">
                                        @if ($errors && $errors->has('birthday'))
                                            <div class="invalid-feedback">{{ $errors->first('birthday') }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h6 class="section-title">كلمة المرور والحالة</h6>

                            {{-- كلمة المرور (اختياري) --}}
                            @php $passwordError = $errors && $errors->has('password') ? 'is-invalid' : ''; @endphp
                            <div class="form-group mb-3">
                                <label for="password" class="form-label">
                                    كلمة المرور الجديدة (اختياري)
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control {{ $passwordError }}"
                                           id="password"
                                           name="password"
                                           placeholder="اتركها فارغة إذا لم ترد التغيير">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @if ($errors && $errors->has('password'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('password') }}</div>
                                @endif
                                <small class="form-text text-muted">كلمة المرور يجب أن تكون 8 أحرف على الأقل</small>
                            </div>

                            {{-- تأكيد كلمة المرور --}}
                            <div class="form-group mb-3">
                                <label for="password_confirmation" class="form-label">
                                    تأكيد كلمة المرور
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           placeholder="أعد إدخال كلمة المرور الجديدة">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- الحالة --}}
                            <div class="form-group">
                                <div class="d-flex justify-content-between align-items-center p-3 border rounded bg-light">
                                    <div>
                                        <label class="form-label mb-0">حالة الحساب</label>
                                        <small class="d-block text-muted">تفعيل أو تعطيل حساب المستخدم</small>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               id="is_active"
                                               name="is_active"
                                               value="1"
                                               {{ old('is_active', $user->is_active) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            <span id="statusText" class="fw-bold"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-actions mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ms-2"></i>
                                تحديث
                            </button>
                            <a href="{{ route('admin.users.index') }}" class="btn btn-light">
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="form-section info-card">
                        <h6 class="section-title">
                            <i class="fas fa-info-circle me-2"></i>
                            ملاحظات
                        </h6>
                        <ul class="info-list mb-0">
                            <li>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                اترك حقل كلمة المرور فارغاً إذا لم ترد تغييرها
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                البريد الإلكتروني يجب أن يظل فريداً وغير مكرر
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                يمكنك تعطيل الحساب من خلال مفتاح الحالة
                            </li>
                            <li>
                                <i class="fas fa-check-circle text-success me-2"></i>
                                كلمة المرور يجب أن تكون 8 أحرف على الأقل
                            </li>
                        </ul>
                    </div>

                    {{-- User Info Card --}}
                    <div class="form-section info-card mt-3">
                        <h6 class="section-title">
                            <i class="fas fa-user me-2"></i>
                            معلومات المستخدم
                        </h6>
                        <div class="user-info">
                            <div class="info-item">
                                <span class="label">تاريخ التسجيل:</span>
                                <span class="value">{{ $user->created_at->format('Y-m-d') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">آخر تحديث:</span>
                                <span class="value">{{ $user->updated_at->format('Y-m-d') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="label">الحالة الحالية:</span>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $user->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Main Container */
        .main-content {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        }

        /* Page Header Styles */
        .page-header {
            animation: slideDown 0.5s ease-out;
        }

        .page-title {
            font-size: clamp(1.5rem, 3vw, 2rem);
            font-weight: 700;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 0;
            font-size: 0.875rem;
        }

        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
            transition: all 0.2s;
        }

        .breadcrumb-item a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        /* Form Container */
        .simple-form {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: clamp(1.25rem, 3vw, 2rem);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out;
        }

        .simple-form:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1), 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        /* Form Sections */
        .form-section {
            margin-bottom: clamp(1.5rem, 3vw, 2rem);
        }

        .info-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: clamp(1rem, 3vw, 1.5rem);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            animation: fadeInUp 0.7s ease-out;
        }

        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }

        /* Section Titles */
        .section-title {
            font-size: clamp(1rem, 2.5vw, 1.25rem);
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            font-size: 1.25rem;
            color: #667eea;
        }

        /* Form Labels & Controls */
        .form-label {
            font-weight: 600;
            color: #4a5568;
            margin-bottom: 0.5rem;
            font-size: clamp(0.875rem, 2vw, 1rem);
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #cbd5e0;
            border-radius: 10px;
            padding: clamp(0.5rem, 2vw, 0.75rem) clamp(0.75rem, 2.5vw, 1rem);
            font-size: clamp(0.875rem, 2vw, 1rem);
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background: #fff;
            transform: translateY(-1px);
        }

        .form-control.is-invalid {
            border-color: #e53e3e;
            background: #fff5f5;
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(229, 62, 62, 0.15);
        }

        /* Invalid Feedback */
        .invalid-feedback {
            display: block;
            color: #e53e3e;
            font-size: clamp(0.75rem, 1.8vw, 0.875rem);
            margin-top: 0.35rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .invalid-feedback::before {
            content: "\f06a";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
        }

        /* Input Group Styles */
        .input-group {
            position: relative;
        }

        .input-group .btn-outline-secondary {
            border: 2px solid #cbd5e0;
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: #f8fafc;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
        }

        .input-group .btn-outline-secondary:hover {
            background: #667eea;
            border-color: #667eea;
            color: #fff;
        }

        .input-group .btn-outline-secondary i {
            font-size: 1.1rem;
        }

        .input-group .form-control {
            border-radius: 10px 0 0 10px;
            border-right: none;
        }

        .input-group .form-control:focus + .btn-outline-secondary {
            border-color: #667eea;
        }

        /* Buttons */
        .btn {
            font-weight: 600;
            padding: clamp(0.5rem, 2vw, 0.75rem) clamp(1rem, 3vw, 1.5rem);
            border-radius: 10px;
            font-size: clamp(0.875rem, 2vw, 1rem);
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .btn i {
            font-size: 1.1em;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: #fff;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.5);
            background: linear-gradient(135deg, #5568d3 0%, #6a3f8f 100%);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .btn-light {
            border: 2px solid #e2e8f0;
            background: #fff;
            color: #4a5568;
        }

        .btn-light:hover {
            background: #f7fafc;
            border-color: #cbd5e0;
            color: #2d3748;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Form Switch */
        .form-check-input {
            width: clamp(2.5rem, 5vw, 3rem);
            height: clamp(1.25rem, 2.5vw, 1.5rem);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-check-input:checked {
            background-color: #48bb78;
            border-color: #48bb78;
            box-shadow: 0 2px 8px rgba(72, 187, 120, 0.4);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 4px rgba(72, 187, 120, 0.2);
        }

        /* Info Lists */
        .info-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .info-list li {
            padding: clamp(0.5rem, 2vw, 0.75rem) 0;
            border-bottom: 1px solid #f7fafc;
            display: flex;
            align-items: flex-start;
            color: #4a5568;
            font-size: clamp(0.813rem, 2vw, 0.938rem);
            line-height: 1.6;
            gap: 0.5rem;
        }

        .info-list li:last-child {
            border-bottom: none;
        }

        .info-list li i {
            margin-top: 0.15rem;
            flex-shrink: 0;
        }

        /* User Info Card */
        .user-info .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: clamp(0.5rem, 2vw, 0.75rem) 0;
            border-bottom: 1px solid #f7fafc;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .user-info .info-item:last-child {
            border-bottom: none;
        }

        .user-info .label {
            color: #718096;
            font-size: clamp(0.813rem, 2vw, 0.938rem);
            font-weight: 500;
        }

        .user-info .value {
            color: #2d3748;
            font-weight: 600;
            font-size: clamp(0.813rem, 2vw, 0.938rem);
        }

        .user-info .badge {
            font-size: clamp(0.75rem, 1.8vw, 0.875rem);
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
        }

        /* Alerts */
        .alert {
            border-radius: 12px;
            border: none;
            padding: clamp(0.875rem, 2.5vw, 1.25rem);
            font-size: clamp(0.875rem, 2vw, 1rem);
            animation: slideDown 0.5s ease-out;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .alert i {
            font-size: 1.25em;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            flex-wrap: wrap;
            gap: clamp(0.5rem, 2vw, 1rem);
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Styles */
        @media (max-width: 991px) {
            .page-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .form-actions {
                flex-direction: column;
            }

            .form-actions .btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .simple-form,
            .info-card {
                padding: 1rem;
            }

            .section-title {
                font-size: 1rem;
            }

            .form-check-input {
                width: 2.5rem;
                height: 1.25rem;
            }

            .row.g-3 {
                gap: 0.75rem !important;
            }

            .user-info .info-item {
                font-size: 0.875rem;
            }

            .breadcrumb {
                font-size: 0.813rem;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 1.25rem;
            }

            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.875rem;
            }

            .form-control,
            .form-select {
                font-size: 0.875rem;
                padding: 0.5rem 0.75rem;
            }

            .alert {
                padding: 0.75rem 1rem;
                font-size: 0.875rem;
            }

            .info-list li {
                font-size: 0.813rem;
            }
        }

        /* Print Styles */
        @media print {
            .btn,
            .alert,
            .breadcrumb,
            .page-header .btn-light {
                display: none !important;
            }

            .simple-form,
            .info-card {
                box-shadow: none;
                border: 1px solid #000;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Status switch functionality
            const statusSwitch = document.getElementById('is_active');
            const statusText = document.getElementById('statusText');

            function updateStatusText() {
                if (!statusSwitch || !statusText) return;
                statusText.textContent = statusSwitch.checked ? 'نشط' : 'غير نشط';
                statusText.classList.toggle('text-success', statusSwitch.checked);
                statusText.classList.toggle('text-danger', !statusSwitch.checked);
            }

            updateStatusText();

            if (statusSwitch) {
                statusSwitch.addEventListener('change', updateStatusText);
            }

            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function() {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }

            // Toggle password confirmation visibility
            const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
            const passwordConfirmInput = document.getElementById('password_confirmation');

            if (togglePasswordConfirm && passwordConfirmInput) {
                togglePasswordConfirm.addEventListener('click', function() {
                    const type = passwordConfirmInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordConfirmInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }

            // Form validation
            const form = document.getElementById('userForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const password = passwordInput.value;
                    const passwordConfirm = passwordConfirmInput.value;

                    if (password && password !== passwordConfirm) {
                        e.preventDefault();
                        alert('كلمة المرور وتأكيد كلمة المرور غير متطابقين');
                        return false;
                    }
                });
            }

            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Alert) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }
                }, 5000);
            });
        });
    </script>
@endsection
