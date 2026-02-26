<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - PustakaKita Perpustakaan Digital</title>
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
            background: linear-gradient(-45deg, #2c3e50 0%, #34495e 25%, #1a5276 50%, #154360 75%, #0c1e2e 100%);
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

        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(212, 175, 55, 0.5);
            border-radius: 50%;
            animation: float 25s infinite ease-in-out;
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.6);
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) translateX(0) scale(1); opacity: 0.4; }
            25% { transform: translateY(-80px) translateX(80px) scale(1.3); opacity: 0.6; }
            50% { transform: translateY(-120px) translateX(0) scale(1.5); opacity: 0.3; }
            75% { transform: translateY(-80px) translateX(-80px) scale(1.2); opacity: 0.5; }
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
            background: linear-gradient(135deg, #1a4d3a 0%, #0d3a2e 100%);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .branding-title {
            font-size: 32px;
            font-weight: 700;
            color: #d4af37;
            margin: 20px 0 5px 0;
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
            color: #a8d5ba;
            letter-spacing: 2px;
            font-weight: 600;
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
            background: linear-gradient(90deg, #d4af37, #b8941f);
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
            color: #d4af37;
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
            border-color: #d4af37;
            background: white;
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
            transform: translateY(-2px);
        }

        .form-group input::placeholder {
            color: #999;
            font-weight: 500;
        }

        .form-group button {
            width: 100%;
            padding: 16px 20px;
            background: linear-gradient(135deg, #d4af37 0%, #b8941f 100%);
            color: #1a3a3a;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
            animation: buttonSlide 0.6s ease-out 0.6s both;
            margin-top: 10px;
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

        .form-group button:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }

        .form-group button:active {
            transform: translateY(-1px);
        }

        .error-box {
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-size: 13px;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cred-box {
            margin-top: 30px;
            padding: 18px;
            background: #e3f2fd;
            border: 2px solid #bbdefb;
            border-radius: 8px;
            font-size: 12px;
            color: #1565c0;
            animation: slideUp 0.6s ease-out 0.7s both;
        }

        .cred-title {
            font-weight: 700;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .cred-item {
            margin: 8px 0;
            padding: 8px;
            background: white;
            border-left: 3px solid #1565c0;
            border-radius: 4px;
        }

        .cred-item code {
            background: #f5f5f5;
            padding: 3px 8px;
            border-radius: 3px;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }

        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                width: 95%;
            }

            .branding-section {
                padding: 40px 30px;
                display: none;
            }

            .login-section {
                padding: 40px 25px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .form-group input {
                padding: 12px 14px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation" id="bgAnimation"></div>

    <div class="login-container">
        <div class="branding-section">
            <div>
                <h2 class="branding-title">PustakaKita</h2>
                <p class="branding-subtitle">Perpustakaan Digital</p>
                <p style="color: #a8d5ba; margin-top: 20px; font-size: 13px; line-height: 1.6;">
                    Platform manajemen perpustakaan modern dengan teknologi terdepan. 
                    Kelola koleksi buku, peminjaman, dan data pengguna dengan mudah.
                </p>
            </div>
        </div>

        <div class="login-section">
            <div class="login-header">
                <h1><i class="fas fa-sign-in-alt" style="color: #d4af37; margin-right: 15px;"></i>Admin Login</h1>
                <p>Masuk ke panel administrasi</p>
                <div class="header-divider"></div>
            </div>

            <?php if($errors->any()): ?>
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i> <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('auth.loginAdmin')); ?>" class="login-form">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input 
                        type="email" 
                        name="email" 
                        id="email"
                        placeholder="Masukkan email admin"
                        value="<?php echo e(old('email')); ?>"
                        required
                        autofocus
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

                <div class="form-group">
                    <button type="submit">
                        <i class="fas fa-arrow-right" style="margin-right: 10px;"></i>
                        Masuk ke Dashboard
                    </button>
                </div>
            </form>

            <div class="cred-box">
                <div class="cred-title">📋 Kredensial Admin</div>
                <div class="cred-item">
                    Email: <code>admin@pustaka.com</code><br>
                    Password: <code>admin123</code>
                </div>
            </div>
        </div>
    </div>

    <script>
        function createParticles() {
            const container = document.getElementById('bgAnimation');
            const particleCount = 20;

            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 20 + 's';
                particle.style.opacity = Math.random() * 0.3 + 0.1;
                container.appendChild(particle);
            }
        }

        window.addEventListener('load', createParticles);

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
<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/login.blade.php ENDPATH**/ ?>