

<?php $__env->startSection('title', 'Kelola Kategori'); ?>

<?php $__env->startSection('content'); ?>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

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
        border-bottom: 3px solid #2a5a5a;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
    }

    .page-title i {
        color: #d4af37;
        font-size: 32px;
    }

    .page-subtitle {
        color: #666;
        font-size: 14px;
        margin-top: 5px;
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
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
        color: #1a3a3a;
    }

    .alert {
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-left: 5px solid;
    }

    .alert-success {
        background-color: #d4edda;
        border-left-color: #28a745;
        color: #155724;
    }

    .alert-danger {
        background-color: #f8d7da;
        border-left-color: #dc3545;
        color: #721c24;
    }

    .table-wrapper {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        background: white;
    }

    thead {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        border-bottom: 2px solid #d4af37;
    }

    th {
        padding: 16px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 14px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        color: #333;
    }

    tbody tr {
        transition: all 0.2s ease;
    }

    tbody tr:hover {
        background-color: #f9f9f9;
    }

    .kategori-foto {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 5px;
    }

    .foto-placeholder {
        width: 40px;
        height: 40px;
        background-color: #e0e0e0;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #999;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        background-color: #1a3a3a;
        color: white;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-group {
        display: flex;
        gap: 6px;
    }

    .btn-edit, .btn-delete {
        padding: 8px 12px;
        border: 2px solid;
        background: transparent;
        border-radius: 5px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-edit {
        border-color: #d4af37;
        color: #d4af37;
    }

    .btn-edit:hover {
        background-color: #d4af37;
        color: #1a3a3a;
    }

    .btn-delete {
        border-color: #dc3545;
        color: #dc3545;
    }

    .btn-delete:hover {
        background-color: #dc3545;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 3rem;
        color: #ddd;
        display: block;
        margin-bottom: 20px;
    }

    .empty-state h5 {
        color: #999;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #bbb;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 30px;
        flex-wrap: wrap;
        padding: 20px;
    }

    .pagination a, .pagination span {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        color: #1a3a3a;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        background-color: #d4af37;
        border-color: #d4af37;
        color: white;
    }

    .pagination .active span, .pagination .active a {
        background-color: #d4af37;
        border-color: #d4af37;
        color: white;
    }

    .pagination .disabled {
        color: #ccc;
    }

    .text-muted {
        color: #666;
    }
</style>

<div class="page-wrapper">
    <!-- Header Section -->
    <div class="page-header">
        <div>
            <h2 class="page-title">
                <i class="fas fa-list"></i>Kelola Kategori
            </h2>
            <p class="page-subtitle">Total: <strong><?php echo e($kategori->total()); ?></strong> kategori</p>
        </div>
        <a href="<?php echo e(route('admin.kategori.create')); ?>" class="btn-primary">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <!-- Alerts -->
    <?php if(session('success')): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> 
            <span><?php echo e(session('success')); ?></span>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> 
            <span><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?>

    <!-- Table Section -->
    <?php if($kategori->count() > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">No</th>
                        <th style="width: 50%;">Nama Kategori</th>
                        <th style="width: 15%;">Jumlah Buku</th>
                        <th style="width: 25%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $kategori; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($kategori->firstItem() + $index); ?></td>
                            <td>
                                <strong style="color: #1a3a3a;"><?php echo e($k->nama); ?></strong>
                            </td>
                            <td>
                                <span class="badge"><?php echo e($k->buku_count); ?></span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="<?php echo e(route('admin.kategori.edit', $k->id)); ?>" class="btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="<?php echo e(route('admin.kategori.delete', $k->id)); ?>" 
                                          method="POST" 
                                          style="display: inline;" 
                                          onsubmit="showConfirmModal('Apakah Anda yakin ingin menghapus kategori ini?', this); return false;">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-delete" title="Hapus">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            <?php echo e($kategori->links()); ?>

        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h5>Belum ada kategori</h5>
            <p>Mulai dengan menambahkan kategori baru untuk mengorganisir buku Anda</p>
            <a href="<?php echo e(route('admin.kategori.create')); ?>" class="btn-primary">
                <i class="fas fa-plus"></i> Tambah Kategori Pertama
            </a>
        </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/kategori/index.blade.php ENDPATH**/ ?>