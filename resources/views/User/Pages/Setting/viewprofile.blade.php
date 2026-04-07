@extends('user.layouts.app')

@section('content')
    <style>
        body {
            background-color: #f8f9fa;
        }

        .dashboard-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
        }

        .content-area {
            flex: 1;
            padding: 32px 40px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto 32px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #212529;
            letter-spacing: -0.5px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            padding: 28px 32px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            max-width: 900px;
        }

        .card-header {
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        .card-subtitle {
            font-size: 13px;
            color: #6B7280;
            margin-top: 4px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-label {
            font-size: 13px;
            color: #4B5563;
            font-weight: 500;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #E5E7EB;
            padding: 10px 12px;
            font-size: 14px;
            outline: none;
            transition: all 0.15s;
            background: #fff;
        }

        .form-control:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .text-error {
            color: #DC2626;
            font-size: 12px;
        }

        .gender-group {
            display: flex;
            gap: 16px;
        }

        .gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 14px;
            color: #374151;
        }

        .gender-option input[type="radio"] {
            appearance: none;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid #D1D5DB;
            position: relative;
            cursor: pointer;
            transition: all 0.15s;
        }

        .gender-option input[type="radio"]:checked {
            border-color: #4F46E5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.25);
        }

        .gender-option input[type="radio"]:checked::before {
            content: "";
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: #4F46E5;
        }

        .btn-primary {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            background: #4F46E5;
            color: #fff;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            background: #4338CA;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .alert-success {
            background: #ECFDF3;
            border: 1px solid #BBF7D0;
            color: #166534;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            max-width: 900px;
        }

        .alert-success svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .page-footer {
            background: #fff;
            border-top: 1px solid #E5E7EB;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6B7280;
        }

        .footer-nav {
            display: flex;
            gap: 16px;
        }

        .footer-nav a {
            color: #6B7280;
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-nav a:hover {
            color: #4F46E5;
        }

        @media (max-width: 991px) {
            .dashboard-wrapper {
                flex-direction: column;
            }

            .content-area {
                padding: 24px 20px;
            }
        }

        @media (max-width: 640px) {
            .content-area {
                padding: 20px 16px 24px;
            }

            .page-title {
                font-size: 22px;
            }

            .card {
                padding: 20px 16px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .btn-primary {
                width: 100%;
            }

            .page-footer {
                flex-direction: column;
                gap: 12px;
            }

            .footer-nav {
                flex-wrap: wrap;
                justify-content: center;
                gap: 12px;
            }
        }
    </style>

    <div class="dashboard-wrapper">
        @include('user.layouts.sidebar')

        <main class="content-area">
            <div class="page-header">
                <h1 class="page-title">Profile</h1>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                        <polyline points="22 4 12 14.01 9 11.01" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Account Details</div>
                    <div class="card-subtitle">Update your personal information.</div>
                </div>

                <form action="{{ route('setting.updateprofile') }}" method="POST">
                    @csrf

                    <div class="form-grid">
                        {{-- Name --}}
                        <div class="form-group">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                                class="form-control" placeholder="Enter your name">
                            @error('name')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Birthday --}}
                        <div class="form-group">
                            <label class="form-label">Birthday</label>
                            <input type="date" name="birthday" value="{{ old('birthday', auth()->user()->birthday) }}"
                                class="form-control">
                            @error('birthday')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                class="form-control" placeholder="Enter your email">
                            @error('email')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                                class="form-control" placeholder="Enter your phone">
                            @error('phone')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Gender --}}
                        <div class="form-group">
                            <label class="form-label">Gender</label>
                            <div class="gender-group">
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="male"
                                        {{ old('gender', auth()->user()->gender) === 'male' ? 'checked' : '' }}>
                                    <span>Male</span>
                                </label>
                                <label class="gender-option">
                                    <input type="radio" name="gender" value="female"
                                        {{ old('gender', auth()->user()->gender) === 'female' ? 'checked' : '' }}>
                                    <span>Female</span>
                                </label>
                            </div>
                            @error('gender')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-top: 24px;">
                        <button type="submit" class="btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </main>
    </div>

    <footer class="page-footer">
        <div>© 2025 · All rights reserved</div>
        <nav class="footer-nav">
            <a href="#">Customer Happiness Center</a>
            <a href="#">Warranty policy</a>
            <a href="#">Return policy</a>
            <a href="#">Terms of use</a>
            <a href="#">Terms of sale</a>
            <a href="#">Privacy policy</a>
        </nav>
    </footer>
@endsection
