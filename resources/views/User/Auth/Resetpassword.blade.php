<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set New Password - {{ config('app.name') }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
            background: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .page-wrapper {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 16px;
        }

        .card {
            max-width: 420px;
            margin: 0 auto;
            text-align: center;
        }

        .title {
            font-size: 22px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 12px;
            color: #6B7280;
            line-height: 1.5;
            margin-bottom: 22px;
        }

        form {
            text-align: left;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 5px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            height: 46px;
            border-radius: 10px;
            border: 1px solid #E5E7EB;
            background: #F9FAFB;
            padding: 0 40px 0 14px;
            font-size: 14px;
            color: #111827;
            transition: all 0.2s ease;
        }

        .input-field::placeholder {
            color: #9CA3AF;
        }

        .input-field:focus {
            outline: none;
            border-color: #4F46E5;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .toggle-visibility {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            border: none;
            background: none;
            cursor: pointer;
            color: #9CA3AF;
            padding: 0;
        }

        .toggle-visibility svg {
            width: 18px;
            height: 18px;
        }

        .btn-primary {
            width: 100%;
            height: 46px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #FFFFFF;
            background: #4F46E5;
            transition: box-shadow 0.2s ease, transform 0.1s ease, background 0.2s ease;
            margin-top: 4px;
        }

        .btn-primary:hover {
            background: #4338CA;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
            transform: translateY(-1px);
        }

        .btn-primary:active {
            transform: translateY(0);
            box-shadow: none;
        }

        .error-message {
            margin-top: 4px;
            font-size: 12px;
            color: #EF4444;
        }

        @media (max-width: 640px) {
            .page-wrapper {
                padding: 32px 16px;
            }

            .card {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
<div class="page-wrapper">
    <div class="card">
        <h1 class="title">Set New Password</h1>
        <p class="subtitle">
            Your new password must be different<br>
            from previously used passwords.
        </p>

        @if(session('status'))
            <p style="font-size:13px;color:#16A34A;margin-bottom:10px;">
                {{ session('status') }}
            </p>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ request('email') ?? old('email') }}">

            <div class="form-group">
                <label for="password">New Password</label>
                <div class="input-wrapper">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="input-field"
                        placeholder="Enter new password"
                        required
                    >
                    <button type="button" class="toggle-visibility" data-target="password">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 5C7 5 2.73 8.11 1 12c1.73 3.89 6 7 11 7s9.27-3.11 11-7c-1.73-3.89-6-7-11-7Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            ircle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <div class="input-wrapper">
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="input-field"
                        placeholder="Confirm new password"
                        required
                    >
                    <button type="button" class="toggle-visibility" data-target="password_confirmation">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M12 5C7 5 2.73 8.11 1 12c1.73 3.89 6 7 11 7s9.27-3.11 11-7c-1.73-3.89-6-7-11-7Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            ircle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
                @error('password_confirmation')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">
                Reset Password
            </button>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.toggle-visibility').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
        });
    });
</script>
</body>
</html>
