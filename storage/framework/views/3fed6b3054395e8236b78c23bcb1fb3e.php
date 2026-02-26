

<?php $__env->startSection('title', 'Kelola User'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4af37;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: #d4af37;
        font-size: 32px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }

    .search-box {
        margin-bottom: 25px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    thead {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
    }

    th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        color: #333;
    }

    tbody tr {
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background-color: #f8f9fa;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge-user {
        background-color: #e3f2fd;
        color: #1976d2;
    }

    .badge-petugas {
        background-color: #f3e5f5;
        color: #7b1fa2;
    }

    .badge-admin {
        background-color: #fff3e0;
        color: #f57c00;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-edit, .btn-delete {
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit {
        background-color: #4caf50;
        color: white;
    }

    .btn-edit:hover {
        background-color: #45a049;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }

    .btn-delete {
        background-color: #f44336;
        color: white;
    }

    .btn-delete:hover {
        background-color: #da190b;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(244, 67, 54, 0.3);
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 2000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeInModal 0.3s ease;
    }

    @keyframes fadeInModal {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-modal:hover {
        color: #d4af37;
    }

    .modal h2 {
        color: #1a3a3a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        color: #1a3a3a;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
    }

    .modal-footer {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-cancel {
        background-color: #e0e0e0;
        color: #333;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #d0d0d0;
    }

    .btn-submit {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state p {
        font-size: 16px;
        color: #999;
    }

    .success-message {
        background-color: #d4edda;
        color: #155724;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInTop 0.4s ease;
    }

    @keyframes slideInTop {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .success-message i {
        font-size: 20px;
    }
</style>

<div class="page-wrapper">
    <?php if(session('success')): ?>
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- Auto-Sync Info -->
    <div style="padding: 12px 16px; background: #f0f4f8; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #d4af37;">
        <strong style="color: #1a3a3a; font-size: 13px;">⚡ Data terupdate otomatis setiap 5 detik</strong>
    </div>

    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-users"></i>
            Kelola User
        </h1>
        <button class="btn-primary" onclick="openAddUserModal()">
            <i class="fas fa-plus"></i>
            Tambah User
        </button>
    </div>

    <div class="search-box">
        <input type="text" class="search-input" id="searchInput" placeholder="Cari user berdasarkan nama atau email...">
    </div>

    <!-- User Count Info -->
    <div style="margin-bottom: 20px; padding: 12px 16px; background: #f5f5f5; border-radius: 8px; border-left: 4px solid #d4af37;">
        <strong style="color: #1a3a3a;">Total User: <?php echo e($users->total()); ?></strong>
        <span style="color: #666; margin-left: 20px;">Halaman <?php echo e($users->currentPage()); ?> dari <?php echo e($users->lastPage()); ?> | Tampil 15 per halaman</span>
    </div>

    <div class="table-wrapper">
        <table id="usersTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Daftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($user->name); ?></td>
                        <td><?php echo e($user->email); ?></td>
                        <td>
                            <?php if($user->role === 'admin'): ?>
                                <span class="badge badge-admin">Admin</span>
                            <?php elseif($user->role === 'petugas'): ?>
                                <span class="badge badge-petugas">Petugas</span>
                            <?php else: ?>
                                <span class="badge badge-user">User</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="openEditUserModal(<?php echo e($user->id); ?>, '<?php echo e($user->name); ?>', '<?php echo e($user->email); ?>', '<?php echo e($user->role); ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-delete" onclick="confirmDeleteUser(<?php echo e($user->id); ?>, '<?php echo e($user->name); ?>')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada user ditemukan</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div style="margin-top: 30px; display: flex; justify-content: center;">
        <?php echo e($users->links()); ?>

    </div>
</div>

<div id="addUserModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeAddUserModal()">&times;</span>
        <h2>
            <i class="fas fa-user-plus" style="color: #d4af37;"></i>
            Tambah User Baru
        </h2>
        <form action="<?php echo e(route('admin.addUser')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" required placeholder="Masukkan nama user">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required placeholder="Masukkan email user">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password">
            </div>
            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="user">User</option>
                    <option value="petugas">Petugas</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddUserModal()">Batal</button>
                <button type="submit" class="btn-submit">Tambah User</button>
            </div>
        </form>
    </div>
</div>

<div id="editUserModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeEditUserModal()">&times;</span>
        <h2>
            <i class="fas fa-user-edit" style="color: #d4af37;"></i>
            Ubah Role User
        </h2>
        <form id="editUserForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label for="editName">Nama</label>
                <input type="text" id="editName" name="name" readonly style="background-color: #f5f5f5; cursor: not-allowed; color: #999;">
            </div>
            <div class="form-group">
                <label for="editEmail">Email</label>
                <input type="email" id="editEmail" name="email" readonly style="background-color: #f5f5f5; cursor: not-allowed; color: #999;">
            </div>
            <div class="form-group">
                <label for="editRole">Role <span style="color: #d4af37; font-weight: 700;">*</span></label>
                <select id="editRole" name="role" required>
                    <option value="user">User</option>
                    <option value="petugas">Petugas</option>
                    <option value="admin">Admin</option>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditUserModal()">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    let syncInterval = null;
    let lastTimestamp = 0;

    // Sync users setiap 5 detik
    async function syncUsers() {
        try {
            const response = await fetch('<?php echo e(route("admin.api.usersData")); ?>');
            if (!response.ok) return;
            
            const result = await response.json();
            if (!result.success || !Array.isArray(result.data)) return;
            
            // Hanya update jika ada perubahan
            if (result.timestamp > lastTimestamp) {
                updateTable(result.data);
                lastTimestamp = result.timestamp;
            }
        } catch (error) {
            console.error('Sync error:', error);
        }
    }

    // Update tabel
    function updateTable(allUsers) {
        const tbody = document.querySelector('#usersTable tbody');
        if (!tbody) return;

        const displayUsers = allUsers.slice(0, 15);

        if (displayUsers.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state"><i class="fas fa-inbox"></i><p>Tidak ada user ditemukan</p></div></td></tr>`;
            return;
        }

        let html = '';
        displayUsers.forEach((user, index) => {
            const badgeClass = user.role === 'admin' ? 'badge-admin' : (user.role === 'petugas' ? 'badge-petugas' : 'badge-user');
            const roleText = user.role === 'admin' ? 'Admin' : (user.role === 'petugas' ? 'Petugas' : 'User');
            
            html += `<tr>
                <td>${index + 1}</td>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td><span class="badge ${badgeClass}">${roleText}</span></td>
                <td>${user.created_at}</td>
                <td>
                    <div class="action-buttons">
                        <button class="btn-edit" onclick="openEditUserModal(${user.id}, '${user.name.replace(/'/g, "\\'")}', '${user.email.replace(/'/g, "\\'")}', '${user.role}')">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <button class="btn-delete" onclick="deleteUser(${user.id})">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </div>
                </td>
            </tr>`;
        });

        tbody.innerHTML = html;
    }

    // Confirm and delete user
    function confirmDeleteUser(userId, userName) {
        showConfirmModal(`Yakin ingin menghapus user "${userName}"?`, () => {
            deleteUserDirectly(userId);
        });
    }

    // Delete user directly without form
    function deleteUserDirectly(id) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content || 
                      document.querySelector('input[name="_token"]')?.value;
        
        if (!token) {
            alert('❌ CSRF token tidak ditemukan!');
            return;
        }

        fetch(`/admin/users/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            credentials: 'include',
            body: JSON.stringify({})
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (response.status === 404) {
                throw new Error('User tidak ditemukan');
            }
            if (response.status === 403) {
                throw new Error('Anda tidak memiliki akses');
            }
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Delete response:', data);
            alert('✅ User berhasil dihapus!');
            syncUsers(); // Refresh table
        })
        .catch(error => {
            console.error('Delete error:', error);
            alert('❌ Gagal menghapus user: ' + error.message);
        });
    }

    // Old deleteUser function - tetap untuk kompatibilitas
    function deleteUser(id) {
        if (!confirm('Yakin ingin menghapus user ini?')) return;
        deleteUserDirectly(id);
    }

    // Modal functions
    function openAddUserModal() {
        document.getElementById('addUserModal').style.display = 'block';
    }

    function closeAddUserModal() {
        document.getElementById('addUserModal').style.display = 'none';
    }

    function openEditUserModal(userId, name, email, role) {
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editRole').value = role;
        document.getElementById('editUserForm').action = `/admin/users/${userId}`;
        document.getElementById('editUserModal').style.display = 'block';
    }

    function closeEditUserModal() {
        document.getElementById('editUserModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const addUserModal = document.getElementById('addUserModal');
        const editUserModal = document.getElementById('editUserModal');
        
        if (event.target === addUserModal) addUserModal.style.display = 'none';
        if (event.target === editUserModal) editUserModal.style.display = 'none';
    }

    // Search filter
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('#usersTable tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Start auto-sync saat page load
    document.addEventListener('DOMContentLoaded', function() {
        syncUsers(); // Initial sync
        syncInterval = setInterval(syncUsers, 5000); // Sync setiap 5 detik
    });

    // Stop saat leave
    window.addEventListener('beforeunload', () => {
        if (syncInterval) clearInterval(syncInterval);
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/users/index.blade.php ENDPATH**/ ?>