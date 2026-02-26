<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'PustakaKita'); ?> - Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('Css/page.css')); ?>">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .user-container {
            display: flex;
            flex: 1;
            flex-direction: row;
        }

        /* ===== SIDEBAR ===== */
        .user-sidebar {
            width: auto !important;
            padding: 0 !important;
            position: static !important;
            height: auto !important;
            overflow-y: auto !important;
            box-shadow: none !important;
            z-index: 1000 !important;
            background: transparent !important;
            color: inherit !important;
        }

        .user-sidebar .sidebar-header {
            padding: 0 !important;
            border-bottom: none !important;
            text-align: auto !important;
            background: transparent !important;
        }

        .user-sidebar .sidebar-logo {
            font-size: auto !important;
            font-weight: auto !important;
            color: inherit !important;
            margin-bottom: 0 !important;
            display: none !important;
            gap: 0 !important;
        }

        .user-sidebar .sidebar-subtitle {
            font-size: auto !important;
            color: inherit !important;
            letter-spacing: auto !important;
            display: none !important;
        }

        .sidebar-menu {
            padding: 0 !important;
            list-style: none !important;
            display: inherit !important;
        }

        .sidebar-menu li {
            margin: 0 !important;
        }

        .sidebar-menu a {
            display: inherit !important;
            align-items: auto !important;
            gap: auto !important;
            padding: auto !important;
            color: inherit !important;
            text-decoration: none !important;
            transition: auto !important;
            border-left: none !important;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: auto !important;
            color: inherit !important;
            border-left-color: auto !important;
            padding-left: auto !important;
        }

        .sidebar-menu i {
            font-size: auto !important;
            min-width: auto !important;
        }

        .sidebar-footer {
            position: static !important;
            bottom: auto !important;
            width: auto !important;
            padding: 0 !important;
            border-top: none !important;
            background: transparent !important;
        }

        /* ===== MAIN CONTENT ===== */
        .user-main {
            flex: 1;
            margin-left: 0;
            background-color: transparent;
            display: flex;
            flex-direction: column;
        }

        .user-header {
            background: transparent;
            padding: 0;
            display: none;
            justify-content: space-between;
            align-items: center;
            box-shadow: none;
            border-bottom: none;
            position: static;
            top: auto;
            z-index: auto;
        }

        .user-header-title {
            font-size: 18px;
            color: #1a3a3a;
            font-weight: 700;
        }

        .user-header-right {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            color: #666;
        }

        .user-header-user {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-header-user i {
            color: #2a5a5a;
            font-size: 18px;
        }

        .user-content {
            padding: 0;
            flex: 1;
        }
    </style>
</head>
<body>
    <div class="user-container" style="display: flex; flex: 1; flex-direction: row;">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="logo">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
            </div>

            <ul class="menu">
                <li class="<?php echo e(Route::currentRouteName() === 'index' ? 'active' : ''); ?>"><i class="fa-solid fa-house"></i> <a href="<?php echo e(route('index')); ?>" style="color: inherit; text-decoration: none;">Beranda</a></li>
                <?php if(auth()->guard()->check()): ?>
                <li class="<?php echo e(Route::currentRouteName() === 'user.buku-saya' ? 'active' : ''); ?>"><i class="fa-solid fa-book"></i> <a href="<?php echo e(route('user.buku-saya')); ?>" style="color: inherit; text-decoration: none;">Buku Saya</a></li>
                <li class="<?php echo e(Route::currentRouteName() === 'buku.favorit' ? 'active' : ''); ?>"><i class="fa-solid fa-heart"></i> <a href="<?php echo e(route('buku.favorit')); ?>" style="color: inherit; text-decoration: none;">Favorit</a></li>
                <li class="<?php echo e(Route::currentRouteName() === 'user.riwayat-baca' ? 'active' : ''); ?>"><i class="fa-solid fa-clock"></i> <a href="<?php echo e(route('user.riwayat-baca')); ?>" style="color: inherit; text-decoration: none;">Riwayat Baca</a></li>
                <li class="<?php echo e(Route::currentRouteName() === 'user.riwayat-peminjaman' ? 'active' : ''); ?>"><i class="fa-solid fa-barcode"></i> <a href="<?php echo e(route('user.riwayat-peminjaman')); ?>" style="color: inherit; text-decoration: none;">Peminjaman Buku</a></li>
                <li class="<?php echo e(Route::currentRouteName() === 'user.pengaturan' ? 'active' : ''); ?>"><i class="fa-solid fa-gear"></i> <a href="<?php echo e(route('user.pengaturan')); ?>" style="color: inherit; text-decoration: none;">Pengaturan</a></li>
                <?php endif; ?>
                <?php if(auth()->guard()->check()): ?>
                <li style="padding: 0; margin-bottom: 12px;">
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="width: 100%; padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; border-radius: 10px; transition: all 0.3s ease; margin: 0;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font-family: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%; font-size: 14px; font-weight: 500; color: #666;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                    </form>
                </li>
                <?php else: ?>
                <li><i class="fa-solid fa-right-from-bracket"></i> <a href="<?php echo e(route('login')); ?>" style="color: inherit; text-decoration: none;">Login</a></li>
                <li><i class="fa-solid fa-user-plus"></i> <a href="<?php echo e(route('register')); ?>" style="color: inherit; text-decoration: none;">Register</a></li>
                <?php endif; ?>
            </ul>
        </aside>

        <!-- MAIN -->
        <main class="main" style="flex: 1; display: flex; flex-direction: column;">
            <div class="user-content" style="flex: 1; display: flex; flex-direction: column;">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/layouts/user.blade.php ENDPATH**/ ?>