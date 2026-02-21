<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Login - PustakaKita Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            width: 100%;
        }

        body {
            font-family: 'Segoe UI', 'Georgia', 'Garamond', serif;
            background: linear-gradient(-45deg, #1a5f3f 0%, #2d7a5c 25%, #1e6b47 50%, #0d4a2f 75%, #0a3d27 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-container {
            display: flex;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.8s cubic-bezier(0.34, 1.56, 0.64, 1);
            max-width: 1000px;
            width: 90%;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(80px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .branding-section {
            flex: 1;
            background: linear-gradient(135deg, #2e8b57 0%, #1a5a3f 100%);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .branding-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 300%;
            height: 300%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 30s linear infinite;
            opacity: 0.3;
        }

        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .branding-content {
            position: relative;
            z-index: 2;
        }

        .logo-wrapper {
            margin-bottom: 40px;
            animation: logoZoom 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes logoZoom {
            0% {
                opacity: 0;
                transform: scale(0.4) rotateZ(-15deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotateZ(0deg);
            }
        }

        .logo-wrapper i {
            font-size: 80px;
            color: white;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .branding-title {
            font-size: 40px;
            font-weight: 900;
            color: white;
            margin-bottom: 8px;
            letter-spacing: 2px;
            text-shadow: 2px 4px 8px rgba(0, 0, 0, 0.4);
            animation: titleSlide 0.8s ease-out 0.3s both;
        }

        @keyframes titleSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .branding-subtitle {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 20px;
            animation: subtitleSlide 0.8s ease-out 0.4s both;
        }

        @keyframes subtitleSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .branding-description {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.95);
            line-height: 1.8;
            margin-bottom: 35px;
            max-width: 350px;
            animation: descSlide 0.8s ease-out 0.5s both;
        }

        @keyframes descSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-section {
            flex: 1;
            padding: 70px 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 45px;
            animation: headerSlide 0.8s ease-out 0.2s both;
        }

        @keyframes headerSlide {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .login-header h1 {
            font-size: 32px;
            font-weight: 900;
            color: #1a3a3a;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }

        .login-header p {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .header-divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #2e8b57, #1a5a3f);
            border-radius: 2px;
            margin-top: 15px;
        }

        .login-form {
            animation: formSlide 0.8s ease-out 0.3s both;
        }

        @keyframes formSlide {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group {
            margin-bottom: 28px;
            animation: inputSlide 0.6s ease-out both;
        }

        .form-group:nth-child(1) { animation-delay: 0.4s; }
        .form-group:nth-child(2) { animation-delay: 0.5s; }
        .form-group:nth-child(3) { animation-delay: 0.6s; }

        @keyframes inputSlide {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-group label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
            font-weight: 700;
            font-size: 12px;
            color: #2d5a4d;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .form-group label i {
            font-size: 15px;
            color: #2e8b57;
            width: 18px;
            text-align: center;
        }

        .form-group input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Segoe UI', sans-serif;
            transition: all 0.3s ease;
            background: #f9f9f9;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2e8b57;
            background: white;
            box-shadow: 0 0 0 4px rgba(46, 139, 87, 0.1);
            transform: translateY(-2px);
        }

        .form-group input::placeholder {
            color: #999;
            font-weight: 500;
        }

        .btn-login {
            width: 100%;
            padding: 16px 20px;
            background: linear-gradient(135deg, #2e8b57 0%, #1a5a3f 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(46, 139, 87, 0.3);
            animation: buttonSlide 0.6s ease-out 0.8s both;
        }

        @keyframes buttonSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 45px rgba(46, 139, 87, 0.4);
            background: linear-gradient(135deg, #52b788 0%, #2e8b57 100%);
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        .error-message {
            background: #fee;
            color: #c33;
            padding: 15px 18px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            border-left: 4px solid #c33;
            animation: errorBounce 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes errorBounce {
            0% {
                opacity: 0;
                transform: scale(0.8) translateX(-20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateX(0);
            }
        }

        .error-message i {
            margin-right: 10px;
        }

        .info-box {
            margin-top: 20px;
            padding: 12px;
            background-color: #e3f2fd;
            border: 1px solid #90caf9;
            border-radius: 8px;
            color: #1565c0;
            font-size: 13px;
        }

        .info-box i {
            margin-right: 8px;
        }

        .info-box code {
            background: white;
            padding: 2px 6px;
            border-radius: 3px;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                border-radius: 15px;
            }

            .branding-section {
                padding: 50px 30px;
                border-radius: 15px 15px 0 0;
                min-height: 300px;
            }

            .login-section {
                padding: 40px 30px;
                border-radius: 0 0 15px 15px;
            }

            .branding-title {
                font-size: 28px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .form-group input {
                padding: 14px 16px;
                font-size: 13px;
            }

            .btn-login {
                padding: 14px 16px;
                font-size: 13px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 20px;
            }

            .login-container {
                width: 100%;
            }

            .branding-section {
                padding: 40px 20px;
            }

            .login-section {
                padding: 30px 20px;
            }

            .branding-title {
                font-size: 24px;
            }

            .branding-subtitle {
                font-size: 12px;
            }

            .login-header h1 {
                font-size: 20px;
            }

            .form-group input {
                padding: 12px 14px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="branding-section">
            <div class="branding-content">
                <div class="logo-wrapper">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="branding-title">PETUGAS</h2>
                <p class="branding-subtitle">Library Staff</p>
                <p class="branding-description">Portal login khusus untuk petugas perpustakaan. Kelola peminjaman dan pengembalian buku dengan mudah.</p>
            </div>
        </div>

        <div class="login-section">
            <div class="login-header">
                <h1><i class="fas fa-sign-in-alt" style="color: #3498db; margin-right: 15px;"></i>Petugas Login</h1>
                <p>Masuk ke akun petugas Anda</p>
                <div class="header-divider"></div>
            </div>

            @if($errors->any())
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('auth.loginPetugas') }}" class="login-form">
                @csrf

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        placeholder="Masukkan email petugas"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-arrow-right" style="margin-right: 10px;"></i>
                    Masuk
                </button>

                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <strong>Test Credentials:</strong><br>
                    📧 Email: <code>petugas@pustaka.com</code><br>
                    🔑 Password: <code>petugas123</code>
                </div>
            </form>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.transform = 'translateY(-2px)';
            });
            input.addEventListener('blur', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
