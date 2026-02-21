<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Panel'); ?> - Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a3a3a 0%, #2a5a5a 100%);
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 25px;
            border-bottom: 2px solid rgba(212, 175, 55, 0.3);
            text-align: center;
        }

        .sidebar-logo {
            font-size: 28px;
            font-weight: 700;
            color: #d4af37;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #a8d5ba;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            padding: 20px 0;
            list-style: none;
        }

        .sidebar-menu li {
            margin: 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: #a8d5ba;
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background-color: rgba(212, 175, 55, 0.1);
            color: #d4af37;
            border-left-color: #d4af37;
            padding-left: 24px;
        }

        .sidebar-menu i {
            font-size: 16px;
            min-width: 20px;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 2px solid rgba(212, 175, 55, 0.3);
            background: rgba(0, 0, 0, 0.2);
        }

        .logout-btn {
            width: 100%;
            background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
            color: #1a3a3a;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
        }

        /* ===== MAIN CONTENT ===== */
        .admin-main {
            flex: 1;
            margin-left: 280px;
            background-color: #f5f7fa;
        }

        .admin-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-bottom: 2px solid #d4af37;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-header-title {
            font-size: 18px;
            color: #1a3a3a;
            font-weight: 700;
        }

        .admin-header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            text-align: right;
        }

        .user-info p {
            font-size: 12px;
            color: #999;
        }

        .user-info strong {
            color: #1a3a3a;
            display: block;
            font-size: 14px;
        }

        .admin-content {
            padding: 30px;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .admin-sidebar.active {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-header {
                padding: 15px 20px;
            }

            .admin-content {
                padding: 15px;
            }
        }

        /* Scroll styling */
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .admin-sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #d4af37;
            border-radius: 3px;
        }

        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: #e8c547;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-book"></i>
                    ADMIN
                </div>
                <div class="sidebar-subtitle">PERPUSTAKAAN DIGITAL</div>
            </div>

            <ul class="sidebar-menu">
                <li><a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php if(request()->routeIs('admin.dashboard')): ?> active <?php endif; ?>">
                    <i class="fas fa-chart-line"></i>
                    Dashboard
                </a></li>
                
                <li><a href="<?php echo e(route('admin.users')); ?>" class="<?php if(request()->routeIs('admin.users*')): ?> active <?php endif; ?>">
                    <i class="fas fa-users"></i>
                    Kelola User
                </a></li>
                
                <li><a href="<?php echo e(route('admin.buku')); ?>" class="<?php if(request()->routeIs('admin.buku*')): ?> active <?php endif; ?>">
                    <i class="fas fa-book-open"></i>
                    Kelola Buku
                </a></li>
                
                <li><a href="<?php echo e(route('admin.kategori')); ?>" class="<?php if(request()->routeIs('admin.kategori*')): ?> active <?php endif; ?>">
                    <i class="fas fa-list"></i>
                    Kelola Kategori
                </a></li>
                
                <li><a href="<?php echo e(route('admin.petugas')); ?>" class="<?php if(request()->routeIs('admin.petugas*')): ?> active <?php endif; ?>">
                    <i class="fas fa-user-tie"></i>
                    Kelola Petugas
                </a></li>
                
                <li><a href="<?php echo e(route('admin.peminjaman')); ?>" class="<?php if(request()->routeIs('admin.peminjaman*')): ?> active <?php endif; ?>">
                    <i class="fas fa-hands-helping"></i>
                    Approval Peminjaman
                </a></li>
                
                <li><a href="<?php echo e(route('admin.pengembalian')); ?>" class="<?php if(request()->routeIs('admin.pengembalian*')): ?> active <?php endif; ?>">
                    <i class="fas fa-undo"></i>
                    Pengembalian Buku
                </a></li>
                
                <li><a href="<?php echo e(route('admin.ulasan')); ?>" class="<?php if(request()->routeIs('admin.ulasan*')): ?> active <?php endif; ?>">
                    <i class="fas fa-comments"></i>
                    Kelola Ulasan
                </a></li>
                
                <li><a href="<?php echo e(route('admin.laporan')); ?>" class="<?php if(request()->routeIs('admin.laporan*')): ?> active <?php endif; ?>">
                    <i class="fas fa-file-alt"></i>
                    Laporan & Statistik
                </a></li>
            </ul>

            <div class="sidebar-footer">
                <form action="<?php echo e(route('logout')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <header class="admin-header">
                <div class="admin-header-title">
                    <i class="fas fa-bars" style="cursor: pointer;"></i>
                    <?php echo $__env->yieldContent('title', 'Admin Panel'); ?>
                </div>
                <div class="admin-header-right">
                    <div class="user-info">
                        <p>Logged in as:</p>
                        <strong><?php echo e(Auth::user()->name); ?></strong>
                    </div>
                </div>
            </header>

            <section class="admin-content">
                <?php echo $__env->yieldContent('content'); ?>
            </section>
        </main>
    </div>

    <!-- Custom Confirmation Modal -->
    <div id="confirmModal" class="confirm-modal" data-action="delete">
        <div class="confirm-modal-content">
            <div class="confirm-modal-header">
                <i class="fas fa-exclamation-triangle" style="font-size: 28px;"></i>
                <h2 id="confirmTitle">Konfirmasi Hapus</h2>
            </div>
            <div class="confirm-modal-body">
                <p id="confirmMessage">Anda yakin ingin menghapus data ini?</p>
            </div>
            <div class="confirm-modal-footer">
                <button class="btn-cancel-modal" onclick="closeConfirmModal()">Batal</button>
                <button class="btn-confirm-modal" onclick="confirmAction()">Hapus</button>
            </div>
        </div>
    </div>

    <style>
        .confirm-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            animation: fadeInModal 0.3s ease;
        }

        @keyframes fadeInModal {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .confirm-modal.show {
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        .confirm-modal-content {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 420px;
            animation: slideDown 0.3s ease;
            overflow: hidden;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .confirm-modal-header {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .confirm-modal-header i {
            color: #fca5a5;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .confirm-modal-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        .confirm-modal-body {
            padding: 25px;
            color: #333;
            font-size: 16px;
            line-height: 1.6;
        }

        .confirm-modal-body p {
            margin: 0;
        }

        .confirm-modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding: 20px 25px;
            border-top: 1px solid #f0f0f0;
            background-color: #f9f9f9;
        }

        .btn-cancel-modal,
        .btn-confirm-modal {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-cancel-modal {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-cancel-modal:hover {
            background-color: #d1d5db;
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-confirm-modal {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-confirm-modal:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(239, 68, 68, 0.4);
        }

        .btn-confirm-modal:active {
            transform: translateY(0);
        }
    </style>

    <script>
        let pendingForm = null;
        let pendingFormAction = null;

        function showConfirmModal(message, formOrCallback) {
            if (typeof message === 'string') {
                document.getElementById('confirmMessage').textContent = message;
            }
            
            // Handle both form and callback function
            if (typeof formOrCallback === 'function') {
                // It's a callback function
                pendingFormAction = formOrCallback;
                pendingForm = null;
            } else if (formOrCallback && typeof formOrCallback === 'object') {
                // It's a form object
                pendingForm = formOrCallback;
                pendingFormAction = null;
            }
            
            const modal = document.getElementById('confirmModal');
            modal.classList.add('show');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.remove('show');
            pendingForm = null;
            pendingFormAction = null;
        }

        function confirmAction() {
            if (pendingFormAction && typeof pendingFormAction === 'function') {
                // For custom actions (callback functions)
                pendingFormAction();
                closeConfirmModal();
                return;
            }
            
            if (pendingForm && pendingForm.submit) {
                pendingForm.submit();
            } else if (pendingForm && typeof pendingForm.submit === 'function') {
                pendingForm.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('confirmModal');
            if (event.target === modal) {
                closeConfirmModal();
            }
        }

        // Allow Enter key to confirm, Escape to cancel
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('confirmModal');
            if (modal.classList.contains('show')) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    confirmAction();
                } else if (event.key === 'Escape') {
                    event.preventDefault();
                    closeConfirmModal();
                }
            }
        });
    </script>
</body>
</html>

<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/layouts/admin.blade.php ENDPATH**/ ?>