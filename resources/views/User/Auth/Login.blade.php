<!DOCTYPE html>
<html lang="{{ LaravelLocalization::getCurrentLocale() }}"
      dir="{{ LaravelLocalization::getCurrentLocaleDirection() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - {{ config('app.name') }}</title>

    @if(LaravelLocalization::getCurrentLocaleDirection() === 'rtl')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif

    {{-- Font Awesome 6 --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
          integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* نفس الـ CSS اللي عملناها قبل كدا - مش هكرره */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: '#fff';
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* باقي الـ CSS زي ما هو */
        .language-switcher {
            position: fixed;
            top: 20px;
            {{ LaravelLocalization::getCurrentLocaleDirection() === 'rtl' ? 'left' : 'right' }}: 20px;
            display: flex;
            gap: 8px;
            z-index: 1000;
        }

        .lang-btn {
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
            backdrop-filter: blur(10px);
        }

        .lang-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            border-color: rgba(255, 255, 255, 0.5);
        }

        .lang-btn.active {
            background: white;
            border-color: white;
            color: #667eea;
        }

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 50px 60px;
            max-width: 500px;
            width: 100%;
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1a1a1a;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #666;
            font-size: 15px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .alert-danger {
            background: #fee;
            color: #ef4444;
            border: 1px solid #fca5a5;
        }

        .social-login {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 25px;
        }

        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
        }

        .social-btn.google {
            background: white;
            color: #333;
        }

        .social-btn.google:hover {
            background: #f8f8f8;
            border-color: #667eea;
        }

        .social-btn.facebook {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }

        .social-btn.facebook:hover {
            background: #0c63d4;
        }

        .divider {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #e0e0e0;
        }

        .divider span {
            position: relative;
            background: white;
            padding: 0 20px;
            color: #999;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        /* INPUTS المحسنة */
        .form-control {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 48px;
            border: 2px solid #e0e0e0;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 500;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fafafa;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        [dir="rtl"] .form-control {
            padding: 0 48px 0 16px;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }

        .form-control:hover {
            border-color: #c0c0c0;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .form-control::placeholder {
            color: #999;
            font-weight: 400;
        }

        .input-group {
            position: relative;
            margin-bottom: 8px;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            color: #999;
            z-index: 2;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        [dir="ltr"] .input-group i {
            left: 18px;
        }

        [dir="rtl"] .input-group i {
            right: 18px;
        }

        .form-control:focus + .input-group i,
        .form-control:hover + .input-group i {
            color: #667eea;
        }

        .form-group:focus-within .form-label {
            color: #667eea;
            font-size: 12px;
            transform: translateY(-8px);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #667eea;
        }

        .forgot-link {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-signin {
            width: 100%;
            height: 52px;
            padding: 0 24px;
            background: linear-gradient(135deg, #4F39F6 0%, #667eea 100%);
            color: white;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(79, 57, 246, 0.4);
        }

        .btn-signin:active {
            transform: translateY(0);
        }

        .signup-link {
            text-align: center;
            margin-top: 25px;
            font-size: 15px;
            color: #666;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 700;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .login-container {
                padding: 40px 30px;
                margin: 10px;
            }

            .login-header h1 {
                font-size: 26px;
            }

            .form-control {
                height: 48px;
                padding: 0 14px 0 44px;
            }

            [dir="rtl"] .form-control {
                padding: 0 44px 0 14px;
            }

            [dir="ltr"] .input-group i {
                left: 16px;
                font-size: 16px;
            }

            [dir="rtl"] .input-group i {
                right: 16px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your account to continue</p>
        </div>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                @foreach($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        {{-- Social Login --}}
        <div class="social-login">
            <a href="{{ route('google.login') }}" class="social-btn google">
                <i class="fab fa-google"></i>
                Continue with Google
            </a>
            <a href="{{ route('facebook.login') }}" class="social-btn facebook">
                <i class="fab fa-facebook-f"></i>
                Continue with Facebook
            </a>
        </div>

        <div class="divider">
            <span>or continue with email</span>
        </div>

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email"
                           name="email"
                           class="form-control"
                           placeholder="your@example.com"
                           value="{{ old('email') }}"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="••••••••"
                           required>
                </div>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    <span>Remember me</span>
                </label>
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-signin">
                Sign In
            </button>
        </form>

        <div class="signup-link">
            Don't have an account?
            <a href="{{ route('register') }}">Sign Up</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
