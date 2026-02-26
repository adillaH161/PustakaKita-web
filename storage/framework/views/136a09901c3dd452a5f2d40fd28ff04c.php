

<?php $__env->startSection('title', 'Kelola Petugas'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; animation: fadeIn 0.4s ease-in-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    .btn-primary { background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%); color: #1a3a3a; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 8px; }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3); }
    .search-box { margin-bottom: 25px; }
    .search-input { width: 100%; max-width: 400px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-input:focus { outline: none; border-color: #d4af37; box-shadow: 0 0 10px rgba(212, 175, 55, 0.1); }
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; color: #333; }
    tbody tr:hover { background-color: #f8f9fa; }
    .badge { display: inline-block; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
    .badge-active { background-color: #d4edda; color: #155724; }
    .badge-inactive { background-color: #f8d7da; color: #721c24; }
    .action-buttons { display: flex; gap: 8px; }
    .btn-edit, .btn-delete { padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; display: flex; align-items: center; gap: 5px; }
    .btn-edit { background-color: #4caf50; color: white; }
    .btn-edit:hover { background-color: #45a049; transform: translateY(-2px); }
    .btn-delete { background-color: #f44336; color: white; }
    .btn-delete:hover { background-color: #da190b; transform: translateY(-2px); }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 20px; }
</style>

<div class="page-wrapper">
    <?php if(session('success')): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-user-tie"></i>
            Kelola Petugas
        </h1>
        <button class="btn-primary" onclick="openAddPetugasModal()">
            <i class="fas fa-plus"></i>
            Tambah Petugas
        </button>
    </div>

    <div class="search-box">
        <input type="text" class="search-input" placeholder="Cari petugas berdasarkan nama atau email...">
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Nomor HP</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $staff ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $petugas): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($petugas->name ?? '-'); ?></td>
                        <td><?php echo e($petugas->email ?? '-'); ?></td>
                        <td>-</td>
                        <td>
                            <span class="badge badge-active"><i class="fas fa-check"></i> Aktif</span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick="openEditPetugasModal(<?php echo e($petugas->id); ?>, '<?php echo e($petugas->name); ?>', '<?php echo e($petugas->email); ?>')"><i class="fas fa-edit"></i> Edit</button>
                                <form action="<?php echo e(route('admin.deletePetugas', $petugas->id)); ?>" method="POST" style="display: inline;" onsubmit="showConfirmModal('Yakin ingin menghapus petugas ini?', this); return false;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-user-tie"></i>
                                <p>Belum ada petugas</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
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
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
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
        font-size: 24px;
    }

    .form-group {
        margin-bottom: 20px;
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
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.2);
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-cancel {
        background-color: #f0f0f0;
        color: #333;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #e0e0e0;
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
</style>

<!-- Add Petugas Modal -->
<div id="addPetugasModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeAddPetugasModal()">&times;</span>
        <h2>
            <i class="fas fa-plus-circle" style="color: #d4af37;"></i>
            Tambah Petugas Baru
        </h2>
        <form action="<?php echo e(route('admin.addPetugas')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label for="petugasName">Nama</label>
                <input type="text" id="petugasName" name="name" required placeholder="Masukkan nama petugas">
            </div>
            <div class="form-group">
                <label for="petugasEmail">Email</label>
                <input type="email" id="petugasEmail" name="email" required placeholder="Masukkan email petugas">
            </div>
            <div class="form-group">
                <label for="petugasPassword">Password</label>
                <input type="password" id="petugasPassword" name="password" required placeholder="Masukkan password">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeAddPetugasModal()">Batal</button>
                <button type="submit" class="btn-submit">Tambah Petugas</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Petugas Modal -->
<div id="editPetugasModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeEditPetugasModal()">&times;</span>
        <h2>
            <i class="fas fa-edit" style="color: #d4af37;"></i>
            Edit Petugas
        </h2>
        <form id="editPetugasForm" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div class="form-group">
                <label for="editPetugasName">Nama</label>
                <input type="text" id="editPetugasName" name="name" required>
            </div>
            <div class="form-group">
                <label for="editPetugasEmail">Email</label>
                <input type="email" id="editPetugasEmail" name="email" required>
            </div>
            <div class="form-group">
                <label for="editPetugasPassword">Password (Kosongkan jika tidak ingin mengubah)</label>
                <input type="password" id="editPetugasPassword" name="password">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="closeEditPetugasModal()">Batal</button>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddPetugasModal() {
        document.getElementById('addPetugasModal').style.display = 'block';
    }

    function closeAddPetugasModal() {
        document.getElementById('addPetugasModal').style.display = 'none';
    }

    function openEditPetugasModal(petugasId, name, email) {
        document.getElementById('editPetugasName').value = name;
        document.getElementById('editPetugasEmail').value = email;
        document.getElementById('editPetugasForm').action = `/admin/petugas/${petugasId}`;
        document.getElementById('editPetugasModal').style.display = 'block';
    }

    function closeEditPetugasModal() {
        document.getElementById('editPetugasModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const addPetugasModal = document.getElementById('addPetugasModal');
        const editPetugasModal = document.getElementById('editPetugasModal');
        
        if (event.target === addPetugasModal) {
            addPetugasModal.style.display = 'none';
        }
        if (event.target === editPetugasModal) {
            editPetugasModal.style.display = 'none';
        }
    }

    document.querySelector('.search-input').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.querySelector('table tbody');
        const rows = table.getElementsByTagName('tr');

        for (let row of rows) {
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let cell of cells) {
                if (cell.textContent.toLowerCase().includes(searchTerm)) {
                    found = true;
                    break;
                }
            }

            row.style.display = found ? '' : 'none';
        }
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/petugas/index.blade.php ENDPATH**/ ?>