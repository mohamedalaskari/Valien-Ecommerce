<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Valien E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #FFF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            display: flex;
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
            max-height: 580px;
            height: 580px;
        }

        .left-panel {
            background: linear-gradient(135deg, #4F39F6 0%, #8200DB 100%);
            padding: 32px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            flex: 0.7;
            min-width: 360px;
        }

        .user-icon {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .user-icon svg {
            width: 35px;
            height: 35px;
            fill: white;
        }

        .left-panel h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .left-panel p {
            font-size: 13px;
            opacity: 0.9;
            margin-bottom: 24px;
        }

        .social-buttons {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .social-btn {
            background: white;
            color: #333;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
        }

        .social-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .google-btn {
            background: white;
        }

        .facebook-btn {
            background: #1877f2;
            color: white;
        }

        .right-panel {
            padding: 24px 32px;
            flex: 1.3;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-panel h1 {
            color: #101828;
            font-family: Arial;
            font-size: 24px;
            font-style: normal;
            font-weight: 400;
            line-height: 36px;
        }

        .right-panel .subtitle {
            color: #4A5565;
            font-family: Arial;
            font-size: 16px;
            font-style: normal;
            font-weight: 400;
            line-height: 24px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 100%;
        }

        .form-group {
            margin-bottom: 0;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: #333;
            margin-bottom: 3px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="password"] {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Inter', sans-serif;
            background: #fafafa;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="tel"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
            background: #fff;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.15);
            transform: translateY(-1px);
        }

        input[type="text"]:hover,
        input[type="email"]:hover,
        input[type="tel"]:hover,
        input[type="password"]:hover {
            border-color: #c0c0c0;
            background: #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        input::placeholder {
            color: #999;
            font-weight: 400;
        }

        input[type="file"] {
            display: none;
        }

        .file-upload-wrapper {
            position: relative;
            width: 100%;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 8px;
            height: 44px;
            padding: 0 14px;
            border: 2px dashed #d0d0d0;
            border-radius: 10px;
            background: #fafafa;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .file-upload-label:hover {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .file-upload-label.has-file {
            border-style: solid;
            border-color: #667eea;
            background: #f8f9ff;
        }

        .file-icon {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .file-icon svg {
            width: 16px;
            height: 16px;
            fill: white;
        }

        .file-upload-text {
            flex: 1;
        }

        .file-upload-text .main-text {
            font-size: 14px;
            font-weight: 500;
            color: #333;
            display: block;
            margin-bottom: 1px;
        }

        .file-upload-text .sub-text {
            font-size: 11px;
            color: #999;
        }

        .file-upload-text .file-name {
            font-size: 13px;
            color: #667eea;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 180px;
            display: block;
        }

        .remove-file {
            background: #fee;
            color: #ef4444;
            border: none;
            width: 24px;
            height: 24px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .remove-file:hover {
            background: #ef4444;
            color: white;
        }

        .error-message {
            display: block;
            color: #ef4444;
            font-size: 11px;
            margin-top: 3px;
        }

        .password-hint {
            font-size: 10px;
            color: #999;
            margin-top: 3px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 8px 0 4px 0;
        }

        .checkbox-group input[type="checkbox"] {
            width: auto;
            cursor: pointer;
            accent-color: #667eea;
        }

        .checkbox-group label {
            margin: 0;
            font-size: 12px;
            font-weight: 400;
            color: #666;
            cursor: pointer;
        }

        .checkbox-group a {
            color: #667eea;
            text-decoration: none;
        }

        .checkbox-group a:hover {
            text-decoration: underline;
        }

        .submit-btn {
            width: 100%;
            height: 44px;
            background: linear-gradient(135deg, #4F39F6 0%, #8200DB 100%);
            color: white;
            border: none;
            padding: 0 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 4px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .sign-in-link {
            text-align: center;
            margin-top: 8px;
            font-size: 12px;
            color: #666;
        }

        .sign-in-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .sign-in-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                max-height: none;
                height: auto;
            }

            .left-panel {
                min-width: auto;
                padding: 32px 24px;
            }

            .right-panel {
                padding: 32px 24px;
                flex: 1;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="left-panel">
            <div class="user-icon">
                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                </svg>
            </div>
            <h2>Quick Sign Up</h2>
            <p>Use your social account</p>

            <div class="social-buttons">
                <a href="{{ route('google.login') }}" class="social-btn google-btn">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                        <path
                            d="M19.9895 10.1871C19.9895 9.36767 19.9214 8.76973 19.7742 8.14966H10.1992V11.848H15.8195C15.7062 12.7671 15.0943 14.1512 13.7346 15.0813L13.7155 15.2051L16.7429 17.4969L16.9527 17.5174C18.8789 15.7789 19.9895 13.221 19.9895 10.1871Z"
                            fill="#4285F4" />
                        <path
                            d="M10.1993 19.9313C12.9527 19.9313 15.2643 19.0454 16.9527 17.5174L13.7346 15.0813C12.8734 15.6682 11.7176 16.0779 10.1993 16.0779C7.50243 16.0779 5.21352 14.3395 4.39759 11.9366L4.27799 11.9465L1.13003 14.3273L1.08887 14.4391C2.76588 17.6945 6.21061 19.9313 10.1993 19.9313Z"
                            fill="#34A853" />
                        <path
                            d="M4.39748 11.9366C4.18219 11.3166 4.05759 10.6521 4.05759 9.96565C4.05759 9.27909 4.18219 8.61473 4.38615 7.99466L4.38045 7.8626L1.19304 5.44366L1.08875 5.49214C0.397576 6.84305 0.000976562 8.36008 0.000976562 9.96565C0.000976562 11.5712 0.397576 13.0882 1.08875 14.4391L4.39748 11.9366Z"
                            fill="#FBBC05" />
                        <path
                            d="M10.1993 3.85336C12.1142 3.85336 13.406 4.66168 14.1425 5.33717L17.0207 2.59107C15.253 0.985496 12.9527 0 10.1993 0C6.2106 0 2.76588 2.23672 1.08887 5.49214L4.38626 7.99466C5.21352 5.59183 7.50242 3.85336 10.1993 3.85336Z"
                            fill="#EB4335" />
                    </svg>
                    Sign up with Google
                </a>

                <a href="{{ route('facebook.login') }}" class="social-btn facebook-btn">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="white">
                        <path
                            d="M20 10C20 4.47715 15.5228 0 10 0C4.47715 0 0 4.47715 0 10C0 14.9912 3.65684 19.1283 8.4375 19.8785V12.8906H5.89844V10H8.4375V7.79688C8.4375 5.29063 9.93047 3.90625 12.2146 3.90625C13.3084 3.90625 14.4531 4.10156 14.4531 4.10156V6.5625H13.1922C11.95 6.5625 11.5625 7.3334 11.5625 8.125V10H14.3359L13.8926 12.8906H11.5625V19.8785C16.3432 19.1283 20 14.9912 20 10Z" />
                    </svg>
                    Sign up with Facebook
                </a>
            </div>
        </div>

        <div class="right-panel">
            <div style="margin-bottom: 20px;">

                <h1>Create Your Account</h1>
                <p class="subtitle">Fill in your details to get started</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="John Doe" required
                        value="{{ old('name') }}">
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" required
                        value="{{ old('email') }}">
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number (Optional)</label>
                    <input type="tel" id="phone" name="phone" placeholder="+20 123 456 7890"
                        value="{{ old('phone') }}">
                    @error('phone')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                    <p class="password-hint">Must be at least 6 characters</p>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        placeholder="••••••••" required>
                    @error('password_confirmation')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="submit-btn">Create Account</button>

                <p class="sign-in-link">
                    Already have an account? <a href="{{ route('login') }}">Sign in</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function updateFileName(input) {
            const label = document.getElementById('fileLabel');
            const fileText = document.getElementById('fileText');
            const fileSub = document.getElementById('fileSub');

            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);

                label.classList.add('has-file');
                fileText.innerHTML = '<span class="file-name">' + fileName + '</span>';
                fileSub.textContent = fileSize + ' MB';

                if (!document.getElementById('removeBtn')) {
                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.className = 'remove-file';
                    removeBtn.id = 'removeBtn';
                    removeBtn.innerHTML = '×';
                    removeBtn.onclick = function() {
                        input.value = '';
                        label.classList.remove('has-file');
                        fileText.textContent = 'Choose a photo';
                        fileSub.textContent = 'JPG, PNG or WEBP. Max 2MB';
                        this.remove();
                    };
                    label.appendChild(removeBtn);
                }
            }
        }
    </script>
</body>

</html>
