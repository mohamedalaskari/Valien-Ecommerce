<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - {{ config('app.name') }}</title>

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
            font-size: 26px;
            font-weight: 700;
            color: #111827; /* قريب من الأسود الرمادي */
            margin-bottom: 6px;
        }

        .subtitle {
            font-size: 13px;
            color: #6B7280; /* رمادي */
            margin-bottom: 24px;
        }

        form {
            text-align: left;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 6px;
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
            padding: 0 14px;
            font-size: 14px;
            color: #111827;
            transition: all 0.2s ease;
        }

        .input-field::placeholder {
            color: #9CA3AF;
        }

        .input-field:focus {
            outline: none;
            border-color: #4F46E5; /* بنفسجي */
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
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
            background: #4F46E5; /* زر بنفسجي */
            transition: box-shadow 0.2s ease, transform 0.1s ease, background 0.2s ease;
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

        .bottom-text {
            margin-top: 16px;
            font-size: 13px;
            color: #6B7280;
            text-align: center;
        }

        .bottom-text a {
            color: #4F46E5;
            font-weight: 500;
            text-decoration: none;
            margin-left: 4px;
        }

        .bottom-text a:hover {
            text-decoration: underline;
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
        <h1 class="title">Forgot Password?</h1>
        <p class="subtitle">
            Enter your email address and we’ll send you<br>
            instructions to reset your password.
        </p>

        @if(session('status'))
            <p style="font-size:13px;color:#16A34A;margin-bottom:10px;">
                {{ session('status') }}
            </p>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrapper">
                    <input
                        id="email"
                        type="email"
                        name="email"
                        class="input-field"
                        placeholder="you@example.com"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-primary">
                Send Reset Link
            </button>
        </form>

        <p class="bottom-text">
            Remember your password?
            <a href="{{ route('login') }}">Back to login</a>
        </p>
    </div>
</div>
</body>
</html>
