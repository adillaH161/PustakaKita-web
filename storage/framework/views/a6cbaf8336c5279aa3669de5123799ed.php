<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - PustakaKita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Tahoma', 'Geneva', 'Verdana', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-container {
            display: flex;
            width: 95%;
            max-width: 1200px;
            height: auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-height: 700px;
        }

        .auth-left-content {
            max-width: 400px;
        }

        .auth-left h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: 700;
            animation: slideInLeft 0.8s ease;
        }

        .auth-left h1 span {
            color: #ffd700;
            display: inline-block;
        }

        .auth-left-icon {
            font-size: 80px;
            margin-bottom: 30px;
            opacity: 0.9;
            animation: bounce 2s infinite;
        }

        .auth-left p {
            font-size: 16px;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .features {
            display: flex;
            flex-direction: column;
            gap: 15px;
            text-align: left;
            margin-top: 40px;
        }

        .feature {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
        }

        .feature i {
            font-size: 24px;
            color: #ffd700;
        }

        .auth-right {
            flex: 1;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 700px;
            overflow-y: auto;
        }

        .auth-card {
            width: 100%;
        }

        .auth-header {
            margin-bottom: 40px;
        }

        .auth-tabs {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab {
            padding: 15px 30px;
            text-decoration: none;
            color: #999;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
            margin-bottom: -5px;
        }

        .tab:hover {
            color: #2e8b57;
        }

        .tab.active {
            color: #2e8b57;
            border-bottom-color: #2e8b57;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #2e8b57;
            box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
            background: #f0fdf4;
        }

        .form-error {
            display: none;
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-error.show {
            display: block;
        }

        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46, 139, 87, 0.4);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .toggle-form {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }

        .toggle-form a {
            color: #2e8b57;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .toggle-form a:hover {
            color: #1e5a3f;
            text-decoration: underline;
        }

        .social-login {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #e0e0e0;
        }

        .social-title {
            text-align: center;
            font-size: 12px;
            color: #999;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .social-buttons {
            display: flex;
            gap: 15px;
        }

        .social-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            background: white;
            color: #333;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-weight: 600;
            font-size: 12px;
        }

        .social-btn:hover {
            border-color: #2e8b57;
            color: #2e8b57;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            animation: slideIn 0.3s ease;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }

        .alert-errors {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-errors ul {
            list-style-position: inside;
            margin: 0;
            padding: 0;
        }

        .password-input-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #999;
            font-size: 16px;
            padding: 5px;
            transition: all 0.3s ease;
        }

        .password-toggle:hover {
            color: #2e8b57;
        }

        input[type="password"] {
            padding-right: 40px;
        }

        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }

            .auth-left {
                min-height: 300px;
                padding: 40px 20px;
            }

            .auth-left h1 {
                font-size: 32px;
            }

            .auth-left-icon {
                font-size: 50px;
            }

            .auth-right {
                min-height: auto;
                padding: 40px 20px;
            }

            .features {
                flex-direction: row;
                justify-content: space-around;
            }

            .feature {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <!-- KIRI -->
    <div class="auth-left">
        <div class="auth-left-content">
            <div class="auth-left-icon">
                <i class="fas fa-book"></i>
            </div>
            <h1><span>Pustaka</span>Kita</h1>
            <p>Bergabunglah dengan ribuan pembaca lainnya</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-infinity"></i>
                    <span>Akses Unlimited ke ribuan buku</span>
                </div>
                <div class="feature">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Baca kapan saja, di mana saja</span>
                </div>
                <div class="feature">
                    <i class="fas fa-users"></i>
                    <span>Bergabung dengan komunitas pembaca</span>
                </div>
                <div class="feature">
                    <i class="fas fa-star"></i>
                    <span>Rating dan ulasan dari pembaca</span>
                </div>
            </div>
        </div>
    </div>

    <!-- KANAN -->
    <div class="auth-right">
        <div class="auth-card">
            <?php if($errors->any()): ?>
                <div class="alert-errors">
                    <strong>Perbaiki error berikut:</strong>
                    <ul>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="auth-tabs">
                <a href="<?php echo e(route('login')); ?>" class="tab">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="<?php echo e(route('register')); ?>" class="tab active">
                    <i class="fas fa-user-plus"></i> Daftar
                </a>
            </div>

            <form method="POST" action="<?php echo e(route('auth.register')); ?>" id="registerForm">
                <?php echo csrf_field(); ?>
                
                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="<?php echo e(old('name')); ?>"
                        placeholder="Masukkan nama lengkap Anda"
                        required
                    >
                    <div class="form-error"><?php echo e($errors->first('name')); ?></div>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="<?php echo e(old('email')); ?>"
                        placeholder="nama@example.com"
                        required
                    >
                    <div class="form-error"><?php echo e($errors->first('email')); ?></div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Minimal 6 karakter"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-error"><?php echo e($errors->first('password')); ?></div>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <div class="password-input-wrapper">
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="Ulangi password Anda"
                            required
                        >
                        <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="form-error"><?php echo e($errors->first('password_confirmation')); ?></div>
                </div>

                <div class="form-group" style="margin-top: 25px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 400; text-transform: none; letter-spacing: normal;">
                        <input type="checkbox" required style="width: auto; margin: 0;">
                        Saya setuju dengan <a href="#" style="color: #667eea;">Syarat dan Ketentuan</a> serta <a href="#" style="color: #667eea;">Kebijakan Privasi</a>
                    </label>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </form>

            <div class="toggle-form">
                Sudah punya akun? <a href="<?php echo e(route('login')); ?>">Masuk di sini</a>
            </div>

            <div class="social-login">
                <div class="social-title">atau daftar dengan</div>
                <div class="social-buttons">
                    <button class="social-btn">
                        <i class="fab fa-google"></i> Google
                    </button>
                    <button class="social-btn">
                        <i class="fab fa-facebook"></i> Facebook
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const btn = event.target.closest('.password-toggle');
    const icon = btn.querySelector('i');

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Tampilkan error
<?php if($errors->any()): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const errorElements = document.querySelectorAll('.form-error');
        errorElements.forEach(el => {
            if (el.textContent.trim()) {
                el.classList.add('show');
            }
        });
    });
<?php endif; ?>
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/user/register.blade.php ENDPATH**/ ?>