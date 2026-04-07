<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authenticate Your Account - Valien E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 60px 80px;
            max-width: 550px;
            width: 100%;
            text-align: center;
        }

        h1 {
            font-size: 32px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 12px;
            line-height: 1.3;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 40px;
        }

        .code-label {
            font-size: 13px;
            font-weight: 500;
            color: #333;
            margin-bottom: 16px;
            text-align: left;
        }

        .code-inputs {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .code-input {
            width: 64px;
            height: 64px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 28px;
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            background: #fafafa;
        }

        .code-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: #fff;
        }

        .code-input:hover {
            border-color: #c0c0c0;
            background: #fff;
        }

        .verify-btn {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-bottom: 20px;
        }

        .verify-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .verify-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .resend-section {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #666;
        }

        .resend-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        .resend-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .success-message,
        .error-message {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            display: none;
        }

        .success-message {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }

        .error-message {
            background: #fee;
            color: #ef4444;
            border: 1px solid #fca5a5;
        }

        .success-message.show,
        .error-message.show {
            display: block;
        }

        @media (max-width: 640px) {
            .container {
                padding: 40px 30px;
            }

            h1 {
                font-size: 26px;
            }

            .code-input {
                width: 56px;
                height: 56px;
                font-size: 24px;
            }

            .code-inputs {
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Authenticate Your Account</h1>
        <p class="subtitle">Enter the 4-digit code sent to your email.</p>

        <div id="successMessage" class="success-message"></div>
        <div id="errorMessage" class="error-message"></div>

        <form id="verifyForm" method="POST" action="{{ route('otp.verify') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email ?? '' }}">

            <label class="code-label">Verification Code</label>
            <div class="code-inputs">
                <input type="text" class="code-input" maxlength="1" data-index="0" autocomplete="off">
                <input type="text" class="code-input" maxlength="1" data-index="1" autocomplete="off">
                <input type="text" class="code-input" maxlength="1" data-index="2" autocomplete="off">
                <input type="text" class="code-input" maxlength="1" data-index="3" autocomplete="off">
            </div>

            <input type="hidden" name="otp" id="fullCode">

            <button type="submit" class="verify-btn" id="verifyBtn">Verify Code</button>
        </form>

        <div class="resend-section">
            <span>Didn't receive the code?</span>
            <a href="{{ route('resend.otp') }}" class="resend-link" id="resendLink">Resend</a>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('.code-input');
        const verifyBtn = document.getElementById('verifyBtn');
        const fullCodeInput = document.getElementById('fullCode');
        const resendLink = document.getElementById('resendLink');
        const successMessage = document.getElementById('successMessage');
        const errorMessage = document.getElementById('errorMessage');
        const form = document.getElementById('verifyForm');

        // Auto focus and move between inputs
        inputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                const value = e.target.value;

                // Only allow digits
                if (value && !/^\d$/.test(value)) {
                    e.target.value = '';
                    return;
                }

                if (value.length === 1) {
                    if (index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                } else if (value.length > 1) {
                    e.target.value = value.slice(0, 1);
                }

                updateFullCode();
            });

            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !input.value && index > 0) {
                    inputs[index - 1].focus();
                    inputs[index - 1].value = '';
                    updateFullCode();
                } else if (e.key === 'ArrowLeft' && index > 0) {
                    inputs[index - 1].focus();
                } else if (e.key === 'ArrowRight' && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pastedData = e.clipboardData.getData('text').trim();

                if (/^\d{4}$/.test(pastedData)) {
                    pastedData.split('').forEach((char, i) => {
                        if (inputs[i]) {
                            inputs[i].value = char;
                        }
                    });
                    inputs[3].focus();
                    updateFullCode();
                }
            });
        });

        function updateFullCode() {
            const code = Array.from(inputs).map(input => input.value).join('');
            fullCodeInput.value = code;

            if (code.length === 4) {
                verifyBtn.disabled = false;
            } else {
                verifyBtn.disabled = true;
            }
        }

        // Handle form submission
        form.addEventListener('submit', function(e) {
            const code = fullCodeInput.value;

            if (code.length !== 4) {
                e.preventDefault();
                showError('Please enter a complete 4-digit code');
                return;
            }
        });

        // Handle resend
        resendLink.addEventListener('click', function(e) {
            e.preventDefault();

            if (resendLink.classList.contains('disabled')) return;

            resendLink.classList.add('disabled');
            resendLink.textContent = 'Sending...';

            // Send request to resend OTP
            fetch(resendLink.href, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Verification code sent successfully!');
                    clearInputs();

                    // Countdown timer
                    let countdown = 60;
                    resendLink.textContent = `Resend (${countdown}s)`;

                    const timer = setInterval(() => {
                        countdown--;
                        if (countdown > 0) {
                            resendLink.textContent = `Resend (${countdown}s)`;
                        } else {
                            clearInterval(timer);
                            resendLink.textContent = 'Resend';
                            resendLink.classList.remove('disabled');
                        }
                    }, 1000);
                } else {
                    showError(data.message || 'Failed to resend code');
                    resendLink.classList.remove('disabled');
                    resendLink.textContent = 'Resend';
                }
            })
            .catch(error => {
                showError('Something went wrong. Please try again.');
                resendLink.classList.remove('disabled');
                resendLink.textContent = 'Resend';
            });
        });

        function clearInputs() {
            inputs.forEach(input => input.value = '');
            inputs[0].focus();
            updateFullCode();
        }

        function showSuccess(message) {
            successMessage.textContent = message;
            successMessage.classList.add('show');
            errorMessage.classList.remove('show');

            setTimeout(() => {
                successMessage.classList.remove('show');
            }, 5000);
        }

        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.classList.add('show');
            successMessage.classList.remove('show');

            setTimeout(() => {
                errorMessage.classList.remove('show');
            }, 5000);
        }

        // Show Laravel session messages
        @if(session('success'))
            showSuccess('{{ session('success') }}');
        @endif

        @if(session('error'))
            showError('{{ session('error') }}');
        @endif

        @if($errors->any())
            showError('{{ $errors->first() }}');
        @endif

        // Focus first input on load
        inputs[0].focus();
        updateFullCode();
    </script>
</body>
</html>
