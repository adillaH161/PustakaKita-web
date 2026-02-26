

<?php $__env->startSection('title', 'Pengaturan'); ?>

<?php $__env->startSection('content'); ?>
<style>
    * {
        box-sizing: border-box;
    }

    .page-container {
        width: 100%;
        margin: 0;
        padding: 40px;
        background: #f5f7fa;
        min-height: 100vh;
    }

    .pengaturan-header {
        margin-bottom: 30px;
        padding: 30px 40px;
        border-bottom: 3px solid #d4af37;
        background: linear-gradient(135deg, rgba(42, 90, 90, 0.05) 0%, rgba(212, 175, 55, 0.05) 100%);
        border-radius: 12px;
        margin-left: -40px;
        margin-right: -40px;
        margin-top: -40px;
        margin-bottom: 30px;
    }

    .pengaturan-header h1 {
        font-size: 36px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 15px;
        margin: 0;
    }

    .pengaturan-header h1 i {
        color: #d4af37;
        font-size: 40px;
    }

    .pengaturan-subtitle {
        font-size: 14px;
        color: #999;
        margin: 10px 0 0 55px;
    }

    .pengaturan-content {
        display: block;
        width: 100%;
    }

    .setting-sidebar {
        display: none;
    }

    .setting-section {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border-left: 6px solid #2a5a5a;
        margin-bottom: 25px;
    }

    .setting-section.active {
        display: block;
    }

    .setting-section h2 {
        font-size: 22px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 0;
    }

    .setting-section h2 i {
        color: #d4af37;
        font-size: 28px;
    }

    .setting-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .setting-row:last-child {
        border-bottom: none;
    }

    .setting-label {
        display: flex;
        flex-direction: column;
        gap: 5px;
        flex: 1;
    }

    .setting-title {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .setting-desc {
        font-size: 13px;
        color: #999;
    }

    .setting-control {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 150px;
        justify-content: flex-end;
    }

    .toggle-switch {
        width: 50px;
        height: 26px;
        background: #ddd;
        border-radius: 13px;
        cursor: pointer;
        position: relative;
        transition: background 0.3s ease;
    }

    .toggle-switch.active {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
    }

    .toggle-switch::after {
        content: '';
        width: 22px;
        height: 22px;
        background: white;
        border-radius: 50%;
        position: absolute;
        top: 2px;
        left: 2px;
        transition: left 0.3s ease;
    }

    .toggle-switch.active::after {
        left: 26px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #1a1a1a;
        font-size: 14px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.3s ease;
    }

    .form-group input:focus {
        outline: none;
        border-color: #2a5a5a;
        box-shadow: 0 0 0 3px rgba(42, 90, 90, 0.1);
    }

    .form-group small {
        color: #999;
        display: block;
        margin-top: 6px;
        font-size: 13px;
    }

    .form-group.error input {
        border-color: #f44336;
        background: rgba(244, 67, 54, 0.05);
    }

    .alert {
        padding: 14px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
        line-height: 1.5;
    }

    .alert ul {
        margin: 8px 0 0 20px;
        padding: 0;
    }

    .alert li {
        margin: 4px 0;
    }

    .alert-error {
        background: #ffebee;
        color: #c62828;
        border-left: 4px solid #f44336;
    }

    .alert-success {
        background: #e8f5e9;
        color: #2e7d32;
        border-left: 4px solid #4caf50;
    }

    .btn-group {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        border: none;
        padding: 12px 28px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 1;
        max-width: 200px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(42, 90, 90, 0.3);
    }

    .btn-secondary {
        background: white;
        color: #2a5a5a;
        border: 2px solid #2a5a5a;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 1;
        max-width: 200px;
    }

    .btn-secondary:hover {
        background: linear-gradient(135deg, rgba(42, 90, 90, 0.1) 0%, rgba(42, 90, 90, 0.05) 100%);
    }

    .edit-toggle-btn {
        padding: 8px 16px;
    }

    @media (max-width: 1024px) {
        .page-container {
            padding: 30px;
        }

        .pengaturan-header {
            margin-left: -30px;
            margin-right: -30px;
            margin-top: -30px;
            padding: 25px 30px;
        }

        .setting-section {
            padding: 25px;
            margin-bottom: 20px;
        }

        .setting-section h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 768px) {
        .page-container {
            padding: 20px;
        }

        .pengaturan-header {
            margin-left: -20px;
            margin-right: -20px;
            margin-top: -20px;
            padding: 20px;
        }

        .pengaturan-header h1 {
            font-size: 28px;
        }

        .pengaturan-header h1 i {
            font-size: 32px;
        }

        .pengaturan-subtitle {
            margin-left: 47px;
            font-size: 13px;
        }

        .setting-section {
            padding: 20px;
            margin-bottom: 20px;
        }

        .setting-section h2 {
            font-size: 18px;
            margin-bottom: 18px;
        }

        .setting-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 0;
        }

        .setting-control {
            width: 100%;
            justify-content: flex-start;
        }

        .btn-group {
            flex-direction: column;
            margin-top: 20px;
        }

        .btn-group button {
            max-width: 100%;
        }

        .form-group input {
            padding: 10px 12px;
            font-size: 16px;
        }
    }
</style>

<div class="page-container">
    <!-- HEADER -->
    <div class="pengaturan-header">
        <h1>
            <i class="fas fa-gear"></i>
            Pengaturan
        </h1>
        <p class="pengaturan-subtitle">Atur preferensi dan akun Anda</p>
    </div>

    <div class="pengaturan-content">
        <!-- MAIN CONTENT -->
            <!-- Profile Section -->
            <div class="setting-section active" id="profil-section">
                <h2>
                    <i class="fas fa-user-circle"></i>
                    Profil Pengguna
                </h2>
                
                <?php if(session('success')): ?>
                    <div class="alert alert-success" style="margin-bottom: 20px;">
                        <strong>Berhasil!</strong> <?php echo e(session('success')); ?>

                    </div>
                <?php endif; ?>

                <div class="setting-row" id="profileView">
                    <div class="setting-label">
                        <span class="setting-title">Nama Lengkap</span>
                        <span class="setting-desc">Nama yang ditampilkan di profil Anda</span>
                    </div>
                    <div class="setting-control">
                        <span style="font-weight: 600; color: #1a1a1a;"><?php echo e(Auth::user()->name ?? 'Nama Pengguna'); ?></span>
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Email</span>
                        <span class="setting-desc">Alamat email akun Anda</span>
                    </div>
                    <div class="setting-control">
                        <span style="font-weight: 600; color: #1a1a1a;"><?php echo e(Auth::user()->email ?? 'email@example.com'); ?></span>
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Telepon</span>
                        <span class="setting-desc">Nomor telepon untuk komunikasi</span>
                    </div>
                    <div class="setting-control">
                        <span style="font-weight: 600; color: #1a1a1a;"><?php echo e(Auth::user()->phone ?? '-'); ?></span>
                    </div>
                </div>

                <div style="padding-top: 20px; border-top: 1px solid #f0f0f0;">
                    <button class="btn-secondary edit-toggle-btn" onclick="toggleEditProfile()">
                        <i class="fas fa-edit"></i> Edit Profil
                    </button>
                </div>

                <!-- Edit Profile Form (Hidden) -->
                <form id="editProfileForm" action="<?php echo e(route('user.updateProfile')); ?>" method="POST" style="display: none; margin-top: 20px;">
                    <?php echo csrf_field(); ?>
                    <?php if($errors->any()): ?>
                        <div class="alert alert-error">
                            <strong>Kesalahan:</strong>
                            <ul>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="<?php echo e(Auth::user()->name); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo e(Auth::user()->email); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="tel" name="phone" value="<?php echo e(Auth::user()->phone ?? ''); ?>">
                        <small>Opsional</small>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Simpan Perubahan</button>
                        <button type="button" class="btn-secondary" onclick="toggleEditProfile()">Batal</button>
                    </div>
                </form>
            </div>

            <!-- Notification Section -->
            <div class="setting-section" id="notifikasi-section">
                <h2>
                    <i class="fas fa-bell"></i>
                    Notifikasi
                </h2>
                
                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Notifikasi Email</span>
                        <span class="setting-desc">Terima notifikasi penting melalui email</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch active" onclick="toggleNotification(this, 'email_notifications')"></div>
                        <input type="hidden" name="email_notifications" id="email_notifications" value="1">
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Update Buku Terbaru</span>
                        <span class="setting-desc">Notifikasi buku baru dalam koleksi yang diminati</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch active" onclick="toggleNotification(this, 'book_updates')"></div>
                        <input type="hidden" name="book_updates" id="book_updates" value="1">
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Rekomendasi Buku</span>
                        <span class="setting-desc">Dapatkan rekomendasi buku yang dipersonalisasi</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch" onclick="toggleNotification(this, 'recommendations')"></div>
                        <input type="hidden" name="recommendations" id="recommendations" value="0">
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Pengingat Pengembalian</span>
                        <span class="setting-desc">Reminder untuk pengembalian buku yang sudah dipinjam</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch active" onclick="toggleNotification(this, 'return_reminders')"></div>
                        <input type="hidden" name="return_reminders" id="return_reminders" value="1">
                    </div>
                </div>

                <div style="padding-top: 20px; border-top: 1px solid #f0f0f0; margin-top: 20px;">
                    <button type="button" class="btn-primary" onclick="saveNotificationPreferences()">
                        <i class="fas fa-save"></i> Simpan Preferensi Notifikasi
                    </button>
                    <small style="display: block; margin-top: 10px; color: #999;">Preferensi notifikasi akan disimpan secara otomatis</small>
                </div>
            </div>

            <!-- Privacy Section -->
            <div class="setting-section" id="keamanan-section">
                <h2>
                    <i class="fas fa-lock"></i>
                    Keamanan & Privasi
                </h2>
                
                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Ubah Password</span>
                        <span class="setting-desc">Ganti password akun Anda</span>
                    </div>
                    <div class="setting-control">
                        <button class="btn-secondary edit-toggle-btn" onclick="toggleChangePassword()">Ubah</button>
                    </div>
                </div>

                <!-- Change Password Form (Hidden) -->
                <form id="changePasswordForm" action="<?php echo e(route('user.updatePassword')); ?>" method="POST" style="display: none; margin-top: 20px; padding-top: 20px; border-top: 1px solid #f0f0f0;">
                    <?php echo csrf_field(); ?>
                    <?php if($errors->any()): ?>
                        <div class="alert alert-error">
                            <strong>Kesalahan:</strong>
                            <ul>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Password Saat Ini</label>
                        <input type="password" name="current_password" required>
                        <small>Masukkan password Anda saat ini untuk keamanan</small>
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" name="password" required>
                        <small>Minimal 8 karakter</small>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required>
                        <small>Masukkan password baru Anda lagi</small>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn-primary">Simpan Password Baru</button>
                        <button type="button" class="btn-secondary" onclick="toggleChangePassword()">Batal</button>
                    </div>
                </form>

                <div class="setting-row" style="margin-top: 20px;">
                    <div class="setting-label">
                        <span class="setting-title">Profil Publik</span>
                        <span class="setting-desc">Biarkan orang lain melihat profil Anda</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch active" onclick="togglePublicProfile(this)"></div>
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Riwayat Aktivitas</span>
                        <span class="setting-desc">Simpan riwayat membaca Anda</span>
                    </div>
                    <div class="setting-control">
                        <div class="toggle-switch active" onclick="toggleActivityHistory(this)"></div>
                    </div>
                </div>
            </div>

            <!-- Account Section -->
            <div class="setting-section" id="akun-section" style="border-left-color: #f44336;">
                <h2 style="color: #f44336;">
                    <i class="fas fa-exclamation-triangle"></i>
                    Akun
                </h2>
                
                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title">Logout</span>
                        <span class="setting-desc">Keluar dari akun Anda</span>
                    </div>
                    <div class="setting-control">
                        <form action="<?php echo e(route('logout')); ?>" method="POST" style="margin: 0;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-secondary">Logout</button>
                        </form>
                    </div>
                </div>

                <div class="setting-row">
                    <div class="setting-label">
                        <span class="setting-title" style="color: #f44336;">Hapus Akun</span>
                        <span class="setting-desc">Hapus akun dan semua data Anda secara permanen</span>
                    </div>
                    <div class="setting-control">
                        <button class="btn-secondary" style="border-color: #f44336; color: #f44336;" onclick="if(confirm('Apakah Anda yakin? Tindakan ini tidak dapat dibatalkan.')) { alert('Fitur menghapus akun akan segera tersedia'); }">Hapus</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    // Toggle edit profile form
    function toggleEditProfile() {
        const form = document.getElementById('editProfileForm');
        const profileView = document.getElementById('profileView');
        const allRows = profileView.closest('.setting-section').querySelectorAll('.setting-row');
        const editButton = document.querySelector('[onclick="toggleEditProfile()"]');
        
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
            // Hide only the profile data rows, not the entire card
            allRows.forEach((row, index) => {
                if (index < allRows.length - 1) {  // Hide all except the button row
                    row.style.display = 'none';
                }
            });
        } else {
            form.style.display = 'none';
            // Show the profile data rows again
            allRows.forEach((row, index) => {
                if (index < allRows.length - 1) {
                    row.style.display = 'flex';
                }
            });
        }
    }

    // Toggle change password form
    function toggleChangePassword() {
        const form = document.getElementById('changePasswordForm');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    // Toggle notification
    function toggleNotification(element, fieldId) {
        element.classList.toggle('active');
        
        // Update hidden input value
        if (fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.value = element.classList.contains('active') ? '1' : '0';
            }
        }
    }

    // Toggle public profile
    function togglePublicProfile(element) {
        element.classList.toggle('active');
    }

    // Toggle activity history
    function toggleActivityHistory(element) {
        element.classList.toggle('active');
    }

    // Save notification preferences
    function saveNotificationPreferences() {
        const preferences = {
            email_notifications: document.getElementById('email_notifications')?.value === '1',
            book_updates: document.getElementById('book_updates')?.value === '1',
            recommendations: document.getElementById('recommendations')?.value === '1',
            return_reminders: document.getElementById('return_reminders')?.value === '1'
        };
        
        // Save to localStorage (for future enhancement with backend)
        localStorage.setItem('notificationPreferences', JSON.stringify(preferences));
        
        showSuccessMessage('Preferensi notifikasi berhasil disimpan!');
    }

    // Show success message if available
    <?php if(session('success')): ?>
        showSuccessMessage("<?php echo e(session('success')); ?>");
    <?php endif; ?>

    function showSuccessMessage(message) {
        const alertDiv = document.createElement('div');
        alertDiv.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: #4CAF50;
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 9999;
            font-weight: 600;
            animation: slideIn 0.3s ease;
        `;
        alertDiv.textContent = message;
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => alertDiv.remove(), 300);
        }, 3000);
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);

    // Load notification preferences on page load
    window.addEventListener('DOMContentLoaded', function() {
        const saved = localStorage.getItem('notificationPreferences');
        if (saved) {
            const preferences = JSON.parse(saved);
            // Update UI based on saved preferences
            if (!preferences.email_notifications) {
                document.querySelector('#email_notifications').parentElement.querySelector('.toggle-switch').classList.remove('active');
            }
            if (!preferences.book_updates) {
                document.querySelector('#book_updates').parentElement.querySelector('.toggle-switch').classList.remove('active');
            }
            if (preferences.recommendations) {
                document.querySelector('#recommendations').parentElement.querySelector('.toggle-switch').classList.add('active');
            }
            if (!preferences.return_reminders) {
                document.querySelector('#return_reminders').parentElement.querySelector('.toggle-switch').classList.remove('active');
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/user/pengaturan.blade.php ENDPATH**/ ?>