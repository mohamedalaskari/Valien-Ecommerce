@extends('user.layouts.app')

@section('content')
    <style>
        .dashboard-wrapper {
            display: flex;
            min-height: calc(100vh - 60px);
            background: #f8f9fa;
        }

        .content-area {
            flex: 1;
            padding: 32px 40px;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
            gap: 16px;
            flex-wrap: wrap;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: #212529;
            letter-spacing: -0.5px;
        }

        .settings-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #E5E7EB;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .settings-header {
            margin-bottom: 16px;
        }

        .settings-title {
            font-size: 18px;
            font-weight: 600;
            color: #111827;
        }

        .settings-subtitle {
            font-size: 14px;
            color: #6B7280;
            margin-top: 4px;
        }

        .settings-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #F3F4F6;
            gap: 16px;
            flex-wrap: wrap;
        }

        .settings-row:last-child {
            border-bottom: none;
        }

        .settings-row-info {
            max-width: 70%;
        }

        .settings-row-title {
            font-size: 15px;
            font-weight: 500;
            color: #111827;
        }

        .settings-row-desc {
            font-size: 13px;
            color: #6B7280;
            margin-top: 4px;
        }

        .toggle-switch {
            position: relative;
            width: 42px;
            height: 24px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #E5E7EB;
            transition: .2s;
            border-radius: 999px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 3px;
            top: 3px;
            background-color: white;
            transition: .2s;
            border-radius: 50%;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.15);
        }

        .toggle-switch input:checked + .toggle-slider {
            background-color: #4F46E5;
        }

        .toggle-switch input:checked + .toggle-slider:before {
            transform: translateX(18px);
        }

        @media (max-width: 991px) {
            .dashboard-wrapper {
                flex-direction: column;
            }

            .content-area {
                padding: 24px 16px;
            }

            .settings-row-info {
                max-width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 22px;
            }
        }
        .page-footer {
            background: white;
            border-top: 1px solid #E5E7EB;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            color: #6B7280;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-nav {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-nav a {
            color: #6B7280;
            text-decoration: none;
            transition: color 0.2s ease;
            font-size: 13px;
        }

        .footer-nav a:hover {
            color: #4F46E5;
        }
    </style>

    <div class="dashboard-wrapper">
        @include('user.layouts.sidebar')

        <main class="content-area">
            <div class="page-header">
                <h1 class="page-title">Notifications</h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('setting.notifications.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Receive Communications In --}}
                <div class="settings-card">
                    <div class="settings-header">
                        <div class="settings-title">Receive Communications In</div>
                        <div class="settings-subtitle">
                            Choose the language used for emails and messages.
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Language</label>
                        <select name="notification_language" class="form-select" style="max-width: 300px;">
                            <option value="en"
                                {{ old('notification_language', $user->notification_language ?? 'en') == 'en' ? 'selected' : '' }}>
                                English
                            </option>
                            <option value="ar"
                                {{ old('notification_language', $user->notification_language ?? 'en') == 'ar' ? 'selected' : '' }}>
                                العربية
                            </option>
                        </select>
                    </div>
                </div>

                {{-- Marketing Preferences ONLY --}}
                <div class="settings-card">
                    <div class="settings-header">
                        <div class="settings-title">Marketing Preferences</div>
                        <div class="settings-subtitle">
                            Control how you receive offers, promotions, and recommendations.
                        </div>
                    </div>

                    <div class="settings-row">
                        <div class="settings-row-info">
                            <div class="settings-row-title">Email</div>
                            <div class="settings-row-desc">
                                Receive marketing emails about offers and promotions.
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="notify_email_marketing" value="1"
                                   {{ old('notify_email_marketing', $user->notify_email_marketing ?? false) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="settings-row">
                        <div class="settings-row-info">
                            <div class="settings-row-title">SMS</div>
                            <div class="settings-row-desc">
                                Get promotional SMS about deals and order-related offers.
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="notify_sms_marketing" value="1"
                                   {{ old('notify_sms_marketing', $user->notify_sms_marketing ?? false) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="settings-row">
                        <div class="settings-row-info">
                            <div class="settings-row-title">WhatsApp</div>
                            <div class="settings-row-desc">
                                Receive marketing updates and reminders on WhatsApp.
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" name="notify_whatsapp_marketing" value="1"
                                   {{ old('notify_whatsapp_marketing', $user->notify_whatsapp_marketing ?? false) ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>

                    <div class="settings-subtitle mt-2">
                        Opting out halts promotional messages, but you'll still receive important service updates.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Save changes</button>
            </form>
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
