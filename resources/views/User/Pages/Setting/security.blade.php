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

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 18px;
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
            max-width: 400px;
        }

        .form-control:focus {
            border-color: #4F46E5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .text-error {
            color: #DC2626;
            font-size: 12px;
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

        .btn-primary:disabled {
            background: #9CA3AF;
            cursor: not-allowed;
            transform: none;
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

        .password-hint {
            font-size: 12px;
            color: #6B7280;
            margin-top: 4px;
        }

        .hidden {
            display: none !important;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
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
            .form-control {
                max-width: 100%;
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
                <h1 class="page-title">Security</h1>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="card-title">Change Password</div>
                    <div class="card-subtitle">Update your password to keep your account secure.</div>
                </div>

                <form action="{{ route('setting.security.update') }}" method="POST" id="passwordForm">
                    @csrf

                    {{-- Step 1: Current Password --}}
                    <div id="step1">
                        <div class="form-group">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" id="currentPassword" class="form-control" placeholder="Enter current password">
                            <div class="text-error" id="currentPasswordError"></div>
                        </div>

                        <div style="margin-top: 24px;">
                            <button type="button" id="verifyBtn" class="btn-primary">
                                <span id="verifyBtnText">Verify Password</span>
                                <span id="verifyBtnSpinner" class="spinner hidden"></span>
                            </button>
                        </div>
                    </div>

                    {{-- Step 2: New Password --}}
                    <div id="step2" class="hidden">
                        <div class="form-group">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" id="newPassword" class="form-control" placeholder="Enter new password">
                            <div class="password-hint">Must be at least 8 characters long</div>
                            @error('new_password')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" id="confirmPassword" class="form-control" placeholder="Confirm new password">
                            @error('new_password_confirmation')
                                <div class="text-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="margin-top: 24px; display: flex; gap: 12px;">
                            <button type="button" id="backBtn" class="btn-primary" style="background: #6B7280;">Back</button>
                            <button type="submit" class="btn-primary">Update Password</button>
                        </div>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const verifyBtn = document.getElementById('verifyBtn');
            const backBtn = document.getElementById('backBtn');
            const currentPasswordInput = document.getElementById('currentPassword');
            const currentPasswordError = document.getElementById('currentPasswordError');
            const verifyBtnText = document.getElementById('verifyBtnText');
            const verifyBtnSpinner = document.getElementById('verifyBtnSpinner');

            // Verify current password
            verifyBtn.addEventListener('click', async function() {
                const currentPassword = currentPasswordInput.value;

                if (!currentPassword) {
                    currentPasswordError.textContent = 'Please enter your current password';
                    return;
                }

                // Show loading
                verifyBtn.disabled = true;
                verifyBtnText.classList.add('hidden');
                verifyBtnSpinner.classList.remove('hidden');
                currentPasswordError.textContent = '';

                try {
                    const response = await fetch('{{ route("setting.security.verify") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            current_password: currentPassword
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Hide step 1, show step 2
                        step1.classList.add('hidden');
                        step2.classList.remove('hidden');
                        step2.classList.add('fade-in');
                    } else {
                        currentPasswordError.textContent = data.message || 'Current password is incorrect';
                    }
                } catch (error) {
                    currentPasswordError.textContent = 'An error occurred. Please try again.';
                } finally {
                    verifyBtn.disabled = false;
                    verifyBtnText.classList.remove('hidden');
                    verifyBtnSpinner.classList.add('hidden');
                }
            });

            // Back button
            backBtn.addEventListener('click', function() {
                step2.classList.add('hidden');
                step1.classList.remove('hidden');
                currentPasswordInput.value = '';
                currentPasswordError.textContent = '';
            });

            // Enter key on current password
            currentPasswordInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    verifyBtn.click();
                }
            });
        });
    </script>
@endsection
