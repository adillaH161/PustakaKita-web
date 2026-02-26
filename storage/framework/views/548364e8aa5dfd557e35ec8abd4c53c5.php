

<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .dashboard-container {
        padding: 30px;
        background: #f5f7fa;
        min-height: 100vh;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title i {
        color: #d4af37;
        font-size: 36px;
    }

    /* STATS GRID */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        border-left: 5px solid #d4af37;
        transition: all 0.3s ease;
        animation: slideUp 0.5s ease-out backwards;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; border-left-color: #667eea; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; border-left-color: #764ba2; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; border-left-color: #f093fb; }
    .stat-card:nth-child(4) { animation-delay: 0.4s; border-left-color: #4CAF50; }
    .stat-card:nth-child(5) { animation-delay: 0.5s; border-left-color: #ff9800; }
    .stat-card:nth-child(6) { animation-delay: 0.6s; border-left-color: #2196f3; }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    }

    .stat-icon {
        font-size: 32px;
        margin-bottom: 12px;
        display: inline-block;
    }

    .stat-icon.users { color: #667eea; }
    .stat-icon.staff { color: #764ba2; }
    .stat-icon.books { color: #f093fb; }
    .stat-icon.active { color: #4CAF50; }
    .stat-icon.returns { color: #ff9800; }
    .stat-icon.reviews { color: #2196f3; }

    .stat-label {
        font-size: 13px;
        color: #999;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .stat-number {
        font-size: 36px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 8px;
    }

    .stat-subtitle {
        font-size: 12px;
        color: #999;
    }

    /* RECENT SECTION */
    .recent-container {
        background: white;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        animation: slideUp 0.6s ease-out 0.4s backwards;
    }

    .recent-title {
        font-size: 22px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .recent-title i {
        color: #d4af37;
        font-size: 24px;
    }

    /* TABLE STYLING */
    .table-responsive {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    table thead {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
    }

    table thead th {
        padding: 16px;
        text-align: left;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    table tbody tr {
        border-bottom: 1px solid #e8e8e8;
        transition: all 0.2s ease;
    }

    table tbody tr:hover {
        background-color: #f8f9fa;
    }

    table tbody td {
        padding: 14px 16px;
        font-size: 14px;
        color: #666;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .badge-active {
        background-color: #e8f5e9;
        color: #4CAF50;
    }

    .badge-pending {
        background-color: #fff3e0;
        color: #ff9800;
    }

    .badge-returned {
        background-color: #e3f2fd;
        color: #2196f3;
    }

    /* EMPTY STATE */
    .empty-state {
        text-align: center;
        padding: 40px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 15px;
        }

        .page-title {
            font-size: 24px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .recent-container {
            padding: 15px;
        }

        table {
            font-size: 12px;
        }

        table thead th,
        table tbody td {
            padding: 10px;
        }
    }
</style>

<div class="dashboard-container">
    <!-- PAGE TITLE -->
    <h1 class="page-title">
        <i class="fas fa-chart-line"></i>
        Dashboard Admin
    </h1>

    <!-- STATISTICS CARDS -->
    <div class="stats-grid">
        <!-- Total Users -->
        <div class="stat-card">
            <div class="stat-icon users">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-number"><?php echo e($totalUsers ?? 0); ?></div>
            <div class="stat-subtitle">Pengguna terdaftar</div>
        </div>

        <!-- Total Petugas -->
        <div class="stat-card">
            <div class="stat-icon staff">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-label">Total Petugas</div>
            <div class="stat-number"><?php echo e($totalPetugas ?? 0); ?></div>
            <div class="stat-subtitle">Staff perpustakaan</div>
        </div>

        <!-- Total Books -->
        <div class="stat-card">
            <div class="stat-icon books">
                <i class="fas fa-book"></i>
            </div>
            <div class="stat-label">Total Buku</div>
            <div class="stat-number"><?php echo e($totalBuku ?? 0); ?></div>
            <div class="stat-subtitle">Koleksi perpustakaan</div>
        </div>

        <!-- Active Borrowings -->
        <div class="stat-card">
            <div class="stat-icon active">
                <i class="fas fa-hand-holding-heart"></i>
            </div>
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-number"><?php echo e($totalPeminjaman ?? 0); ?></div>
            <div class="stat-subtitle">Sedang dipinjam</div>
        </div>

        <!-- Returned Books -->
        <div class="stat-card">
            <div class="stat-icon returns">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-label">Buku Dikembalikan</div>
            <div class="stat-number"><?php echo e($totalPengembalian ?? 0); ?></div>
            <div class="stat-subtitle">Bulan ini</div>
        </div>

        <!-- Total Reviews -->
        <div class="stat-card">
            <div class="stat-icon reviews">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-label">Total Ulasan</div>
            <div class="stat-number"><?php echo e($totalUlasan ?? 0); ?></div>
            <div class="stat-subtitle">Review pengguna</div>
        </div>
    </div>

    <!-- RECENT BORROWINGS -->
    <div class="recent-container">
        <h2 class="recent-title">
            <i class="fas fa-history"></i>
            Peminjaman Terbaru
        </h2>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Peminjam</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(isset($recentPeminjaman) && $recentPeminjaman->count() > 0): ?>
                        <?php $__currentLoopData = $recentPeminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $borrowing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>#<?php echo e($borrowing->id); ?></td>
                                <td><?php echo e($borrowing->user->name ?? '-'); ?></td>
                                <td><?php echo e($borrowing->buku->judul ?? '-'); ?></td>
                                <td><?php echo e($borrowing->tanggal_pinjam ? \Carbon\Carbon::parse($borrowing->tanggal_pinjam)->format('d/m/Y') : '-'); ?></td>
                                <td><?php echo e($borrowing->tanggal_kembali ? \Carbon\Carbon::parse($borrowing->tanggal_kembali)->format('d/m/Y') : '-'); ?></td>
                                <td>
                                    <?php if($borrowing->status === 'dipinjam'): ?>
                                        <span class="badge badge-active">Aktif</span>
                                    <?php elseif($borrowing->status === 'pending'): ?>
                                        <span class="badge badge-pending">Tertunda</span>
                                    <?php else: ?>
                                        <span class="badge badge-returned">Dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Belum ada data peminjaman</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    // Set active menu
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        if (link.getAttribute('href') === '/admin' || link.getAttribute('href') === '/admin/dashboard') {
            link.classList.add('active');
        }
    });
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>