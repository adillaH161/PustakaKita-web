

<?php $__env->startSection('title', 'Manajemen Peminjaman'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid #1e5a3f;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-title i {
        color: #ff8c00;
        font-size: 36px;
    }

    .stat-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        gap: 20px;
        transition: all 0.3s;
        border-left: 4px solid #1e5a3f;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
    }

    .stat-card.orange {
        border-left-color: #ff8c00;
    }

    .stat-card.green {
        border-left-color: #10b981;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(30, 90, 63, 0.05) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #1e5a3f;
        flex-shrink: 0;
    }

    .stat-card.orange .stat-icon {
        background: linear-gradient(135deg, rgba(255, 140, 0, 0.1) 0%, rgba(255, 140, 0, 0.05) 100%);
        color: #ff8c00;
    }

    .stat-card.green .stat-icon {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
        color: #10b981;
    }

    .stat-content h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1a3a3a;
        margin: 0;
    }

    .stat-content p {
        font-size: 13px;
        color: #888;
        margin: 5px 0 0;
    }

    .table-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .table-header {
        padding: 20px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        border-bottom: none;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 12px 12px 0 0;
    }

    .table-header h2 {
        font-size: 18px;
        font-weight: 700;
        color: white;
        margin: 0;
    }

    .filter-group {
        display: flex;
        gap: 10px;
    }

    .filter-btn {
        padding: 8px 16px;
        border: 2px solid white;
        border-radius: 6px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        font-size: 13px;
    }

    .filter-btn:hover,
    .filter-btn.active {
        background: white;
        color: #1e5a3f;
        border-color: white;
    }

    .peminjaman-table {
        width: 100%;
        border-collapse: collapse;
    }

    .peminjaman-table thead {
        background: #f9f9f9;
        border-bottom: 2px solid #e0e0e0;
    }

    .peminjaman-table th {
        padding: 15px 20px;
        text-align: left;
        font-weight: 700;
        color: #1a3a3a;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .peminjaman-table td {
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        font-size: 13px;
        color: #666;
    }

    .peminjaman-table tbody tr {
        transition: all 0.2s;
    }

    .peminjaman-table tbody tr:hover {
        background: #f9f9f9;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .user-details h4 {
        margin: 0;
        font-weight: 700;
        color: #1a3a3a;
        font-size: 13px;
    }

    .user-details p {
        margin: 3px 0 0;
        font-size: 11px;
        color: #999;
    }

    .book-info {
        font-weight: 600;
        color: #1a3a3a;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        background: #f5f5f5 !important;
        color: #666 !important;
        border: 1px solid #ddd !important;
    }

    .status-badge.badge-menunggu {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.2) 0%, rgba(255, 140, 0, 0.1) 100%) !important;
        color: #b45309 !important;
        border: 1px solid rgba(255, 193, 7, 0.3) !important;
    }

    .status-badge.badge-dipinjam {
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.2) 0%, rgba(30, 90, 63, 0.1) 100%) !important;
        color: #1e5a3f !important;
        border: 1px solid rgba(30, 90, 63, 0.3) !important;
    }

    .status-badge.badge-ditolak {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(239, 68, 68, 0.1) 100%) !important;
        color: #991b1b !important;
        border: 1px solid rgba(239, 68, 68, 0.3) !important;
    }

    .status-badge.badge-dikembalikan {
        background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(59, 130, 246, 0.1) 100%) !important;
        color: #1e40af !important;
        border: 1px solid rgba(59, 130, 246, 0.3) !important;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-approve,
    .btn-reject,
    .btn-detail {
        padding: 8px 14px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-approve {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
    }

    .btn-approve:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-reject {
        background: linear-gradient(135deg, #ef4444 0%, #fca5a5 100%);
        color: white;
    }

    .btn-reject:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-approve:disabled,
    .btn-reject:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-detail {
        background: linear-gradient(135deg, #2196f3 0%, #64b5f6 100%);
        color: white;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(33, 150, 243, 0.3);
    }

    .btn-detail:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .kode-badge {
        display: inline-block;
        padding: 6px 10px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        border-radius: 4px;
        font-family: 'Courier New', monospace;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 20px;
        font-weight: 600;
        color: #666;
        margin-bottom: 10px;
    }

    .empty-text {
        color: #aaa;
        margin-bottom: 30px;
    }

    .pagination-wrapper {
        padding: 20px;
        text-align: center;
    }

    .pagination-wrapper a,
    .pagination-wrapper span {
        padding: 8px 12px;
        margin: 0 4px;
        border: 1px solid #ddd;
        border-radius: 6px;
        text-decoration: none;
        color: #666;
        font-weight: 600;
        transition: all 0.3s;
    }

    .pagination-wrapper a:hover {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    .pagination-wrapper .active span {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    @media (max-width: 768px) {
        .peminjaman-table {
            font-size: 12px;
        }

        .peminjaman-table th,
        .peminjaman-table td {
            padding: 10px 12px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn-approve,
        .btn-reject {
            padding: 6px 10px;
            font-size: 11px;
        }

        .table-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
    }
</style>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-file-contract"></i>
            Manajemen Peminjaman
        </h1>
    </div>

    <?php
        $menungguCount = $peminjaman->total() > 0 ? $peminjaman->getCollection()->where('status', 'menunggu')->count() : 0;
        $dipinjamCount = $peminjaman->total() > 0 ? $peminjaman->getCollection()->where('status', 'dipinjam')->count() : 0;
        $ditolakCount = $peminjaman->total() > 0 ? $peminjaman->getCollection()->where('status', 'ditolak')->count() : 0;
        $dikembalikanCount = $peminjaman->total() > 0 ? $peminjaman->getCollection()->where('status', 'dikembalikan')->count() : 0;
    ?>

    <!-- Stat Cards -->
    <div class="stat-cards">
        <div class="stat-card orange">
            <div class="stat-icon">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo e($menungguCount); ?></h3>
                <p>Menunggu Persetujuan</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-book-open"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo e($dipinjamCount); ?></h3>
                <p>Sedang Dipinjam</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo e($ditolakCount); ?></h3>
                <p>Ditolak</p>
            </div>
        </div>

        <div class="stat-card green">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3><?php echo e($dikembalikanCount); ?></h3>
                <p>Sudah Dikembalikan</p>
            </div>
        </div>
    </div>

    <!-- Peminjaman Table -->
    <?php if($peminjaman->count() > 0): ?>
        <div class="table-container">
            <div class="table-header">
                <h2>Daftar Peminjaman</h2>
                <div class="filter-group">
                    <button class="filter-btn" onclick="filterByStatus('semua')">Semua</button>
                    <button class="filter-btn" onclick="filterByStatus('menunggu')">Menunggu</button>
                    <button class="filter-btn" onclick="filterByStatus('dipinjam')">Dipinjam</button>
                    <button class="filter-btn" onclick="filterByStatus('ditolak')">Ditolak</button>
                    <button class="filter-btn" onclick="filterByStatus('dikembalikan')">Dikembalikan</button>
                </div>
            </div>

            <table class="peminjaman-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Kode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pinjam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="row-<?php echo e($pinjam->status); ?>">
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?php echo e(strtoupper(substr($pinjam->user->name, 0, 1))); ?>

                                    </div>
                                    <div class="user-details">
                                        <h4><?php echo e($pinjam->user->name); ?></h4>
                                        <p><?php echo e($pinjam->user->email); ?></p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="book-info">
                                    <?php echo e($pinjam->buku->judul ?? 'Buku Tidak Ditemukan'); ?>

                                </div>
                            </td>
                            <td>
                                <?php echo e(\Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y')); ?>

                            </td>
                            <td>
                                <?php echo e(\Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y')); ?>

                            </td>
                            <td>
                                <span class="status-badge badge-<?php echo e($pinjam->status); ?>" title="<?php echo e($pinjam->status); ?>">
                                    <?php
                                        $status = strtolower(trim($pinjam->status));
                                    ?>
                                    <?php if($status === 'menunggu'): ?>
                                        <i class="fas fa-hourglass-half"></i> Menunggu
                                    <?php elseif($status === 'dipinjam'): ?>
                                        <i class="fas fa-book-open"></i> Dipinjam
                                    <?php elseif($status === 'dikembalikan'): ?>
                                        <i class="fas fa-check-circle"></i> Dikembalikan
                                    <?php elseif($status === 'ditolak'): ?>
                                        <i class="fas fa-times-circle"></i> Ditolak
                                    <?php else: ?>
                                        <i class="fas fa-question-circle"></i> <?php echo e(ucfirst($status)); ?>

                                    <?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($pinjam->kode_peminjaman && ($pinjam->status === 'dipinjam' || $pinjam->status === 'dikembalikan')): ?>
                                    <span class="kode-badge"><?php echo e($pinjam->kode_peminjaman); ?></span>
                                <?php else: ?>
                                    <span style="color: #ccc; font-size: 11px;">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($pinjam->status === 'menunggu'): ?>
                                    <div class="action-buttons">
                                        <button class="btn-approve" type="button" onclick="approvePeminjamanSimple(<?php echo e($pinjam->id); ?>)">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                        <button class="btn-reject" type="button" onclick="rejectPeminjamanSimple(<?php echo e($pinjam->id); ?>)">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <button class="btn-detail" type="button" 
                                        data-user="<?php echo e($pinjam->user->name ?? '-'); ?>"
                                        data-email="<?php echo e($pinjam->user->email ?? '-'); ?>"
                                        data-buku="<?php echo e($pinjam->buku->judul ?? '-'); ?>"
                                        data-pengarang="<?php echo e($pinjam->buku->pengarang ?? '-'); ?>"
                                        data-tgl-pinjam="<?php echo e($pinjam->tanggal_pinjam ? \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') : '-'); ?>"
                                        data-tgl-kembali="<?php echo e($pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') : '-'); ?>"
                                        data-status="<?php echo e($pinjam->status); ?>"
                                        data-kode="<?php echo e($pinjam->kode_peminjaman ?? '-'); ?>"
                                        data-created-at="<?php echo e($pinjam->created_at ? $pinjam->created_at->toIso8601String() : now()->toIso8601String()); ?>"
                                        onclick="showModalDetail(this)">
                                        <i class="fas fa-eye"></i> Lihat Detail
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>

            <?php if($peminjaman->hasPages()): ?>
                <div class="pagination-wrapper">
                    <?php echo e($peminjaman->links()); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="empty-title">Belum Ada Peminjaman</h2>
            <p class="empty-text">Tidak ada permintaan peminjaman pada saat ini</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Detail Peminjaman - SIMPLE & DIRECT -->
<div id="detailModal" style="visibility: hidden; opacity: 0; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; padding: 20px; font-family: Arial, sans-serif; display: flex; transition: opacity 0.3s ease;">
    <div style="background: white; border-radius: 16px; padding: 40px; max-width: 700px; width: 100%; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: slideUp 0.4s ease-out;">
        <button onclick="closeDetailModal()" style="position: absolute; top: 20px; right: 20px; background: #f0f0f0; border: none; border-radius: 50%; width: 40px; height: 40px; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
        
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #f0f0f0;">
            <i class="fas fa-book-reader" style="font-size: 32px; color: #ff8c00;"></i>
            <h2 style="margin: 0; color: #1a3a3a; font-size: 24px;">Detail Peminjaman Buku</h2>
        </div>

        <!-- Status Info -->
        <div style="background: linear-gradient(135deg, #f5f5f5 0%, #fff 100%); padding: 20px; border-radius: 12px; margin-bottom: 25px; border-left: 4px solid #ff8c00;">
            <div id="statusBadgeDetail" style="font-size: 18px; font-weight: bold; color: #ff8c00; margin-bottom: 10px;">-</div>
            <div id="statusTimeDetail" style="font-size: 14px; color: #666;">-</div>
        </div>

        <!-- Info User -->
        <div style="margin-bottom: 25px;">
            <h3 style="color: #1e5a3f; margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-user"></i> Data Peminjam</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Nama</label>
                    <p id="detailUserName" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Email</label>
                    <p id="detailUserEmail" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
            </div>
        </div>

        <!-- Info Buku -->
        <div style="margin-bottom: 25px;">
            <h3 style="color: #1e5a3f; margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-book"></i> Data Buku</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Judul</label>
                    <p id="detailBukuTitle" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Pengarang</label>
                    <p id="detailBukuAuthor" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
            </div>
        </div>

        <!-- Info Tanggal -->
        <div style="margin-bottom: 25px;">
            <h3 style="color: #1e5a3f; margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-calendar"></i> Jadwal Peminjaman</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Tanggal Pinjam</label>
                    <p id="detailTanggalPinjam" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
                <div>
                    <label style="font-size: 12px; color: #888; font-weight: bold;">Batas Kembali</label>
                    <p id="detailTanggalKembali" style="margin: 8px 0 0; color: #1a3a3a; font-size: 15px;">-</p>
                </div>
            </div>
        </div>

        <!-- Info Kode -->
        <div id="kodeSection" style="display: none; margin-bottom: 25px;">
            <h3 style="color: #1e5a3f; margin-bottom: 15px; font-size: 16px; display: flex; align-items: center; gap: 8px;"><i class="fas fa-barcode"></i> Kode Peminjaman</h3>
            <div id="detailKode" style="background: #f9f9f9; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 16px; font-weight: bold; color: #1e5a3f; text-align: center; letter-spacing: 2px;">-</div>
        </div>

        <!-- Footer Buttons -->
        <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 30px; padding-top: 20px; border-top: 2px solid #f0f0f0;">
            <button onclick="closeDetailModal()" style="padding: 12px 24px; background: #f0f0f0; border: none; border-radius: 8px; color: #666; font-weight: bold; cursor: pointer; transition: all 0.3s;">Tutup</button>
            <button onclick="printDetailModal()" style="padding: 12px 24px; background: #1e5a3f; border: none; border-radius: 8px; color: white; font-weight: bold; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px;"><i class="fas fa-print"></i> Cetak</button>
        </div>
    </div>
</div>

<style>
    /* Modal Overlay */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.6);
        z-index: 2000;
        justify-content: center;
        align-items: center;
        animation: fadeIn 0.3s ease;
        padding: 20px;
    }

    .modal-overlay.active {
        display: flex !important;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Modal Content */
    .modal-content-detail {
        background: white;
        border-radius: 16px;
        padding: 40px;
        max-width: 700px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        position: relative;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* Modal Close Button */
    .modal-close {
        position: absolute;
        top: 20px;
        right: 20px;
        background: #f0f0f0;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        font-size: 28px;
        cursor: pointer;
        color: #999;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        background: #e0e0e0;
        color: #333;
    }

    /* Modal Header */
    .modal-header {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #f0f0f0;
    }

    .modal-header i {
        font-size: 32px;
        color: #ff8c00;
    }

    .modal-header h2 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
    }

    /* Status Info Box */
    .status-info-box {
        background: linear-gradient(135deg, #f9f9f9 0%, #f5f5f5 100%);
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
    }

    .status-badge-detail {
        display: inline-block;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 14px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .status-badge-detail.status-menunggu {
        background: linear-gradient(135deg, rgba(255, 193, 7, 0.2) 0%, rgba(255, 140, 0, 0.1) 100%);
        color: #b45309;
        border: 2px solid rgba(255, 193, 7, 0.5);
    }

    .status-badge-detail.status-dipinjam {
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.2) 0%, rgba(30, 90, 63, 0.1) 100%);
        color: #1e5a3f;
        border: 2px solid rgba(30, 90, 63, 0.5);
    }

    .status-badge-detail.status-dikembalikan {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(16, 185, 129, 0.1) 100%);
        color: #065f46;
        border: 2px solid rgba(16, 185, 129, 0.5);
    }

    .status-badge-detail.status-ditolak {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(239, 68, 68, 0.1) 100%);
        color: #991b1b;
        border: 2px solid rgba(239, 68, 68, 0.5);
    }

    .status-time {
        font-size: 13px;
        color: #666;
        font-weight: 500;
        margin-top: 8px;
    }

    /* Info Section */
    .info-section {
        margin-bottom: 28px;
    }

    .info-section h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 0 16px 0;
        font-size: 15px;
        font-weight: 700;
        color: #1a3a3a;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-section h3 i {
        color: #ff8c00;
        font-size: 18px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .info-item {
        background: #f9f9f9;
        padding: 16px;
        border-radius: 10px;
        border-left: 4px solid #ff8c00;
    }

    .info-item label {
        display: block;
        font-size: 11px;
        color: #999;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .info-item p {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #1a3a3a;
        word-break: break-word;
    }

    /* Kode Box */
    .kode-detail-box {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        font-family: 'Courier New', monospace;
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 3px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(30, 90, 63, 0.3);
    }

    /* Modal Footer */
    .modal-footer {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 2px solid #f0f0f0;
        margin-top: 30px;
    }

    .btn-tutup,
    .btn-cetak {
        padding: 12px 28px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-tutup {
        background: #f0f0f0;
        color: #333;
    }

    .btn-tutup:hover {
        background: #e0e0e0;
        transform: translateY(-2px);
    }

    .btn-cetak {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cetak:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 140, 0, 0.4);
    }

    @media (max-width: 768px) {
        .modal-content-detail {
            padding: 24px;
            max-width: 100%;
        }

        .modal-header {
            flex-direction: column;
            text-align: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .modal-footer {
            flex-direction: column-reverse;
        }

        .btn-tutup,
        .btn-cetak {
            width: 100%;
        }
    }

    @media print {
        #detailModal {
            display: none;
        }
    }
</style>

<script>
console.log('⚙️ Initializing admin peminjaman script...');

function showModalDetail(btn) {
    console.log('[showModalDetail] Function called');
    
    const modal = document.getElementById('detailModal');
    console.log('[showModalDetail] Modal element:', modal);
    
    if (!modal) {
        console.error('[showModalDetail] Modal tidak ditemukan!');
        return;
    }
    
    try {
        // Get data
        const userName = btn.getAttribute('data-user');
        const userEmail = btn.getAttribute('data-email');
        const bukuJudul = btn.getAttribute('data-buku');
        const bukuPengarang = btn.getAttribute('data-pengarang');
        const tglPinjam = btn.getAttribute('data-tgl-pinjam');
        const tglKembali = btn.getAttribute('data-tgl-kembali');
        const status = btn.getAttribute('data-status'); // normalized in lowercase
        const kode = btn.getAttribute('data-kode');
        const createdAt = btn.getAttribute('data-created-at');
        
        console.log('[showModalDetail] Data extracted:', {userName, status, bukuJudul});
        
        // Update modal content - simple text update
        document.querySelector('#detailUserName').textContent = userName;
        document.querySelector('#detailUserEmail').textContent = userEmail;
        document.querySelector('#detailBukuTitle').textContent = bukuJudul;
        document.querySelector('#detailBukuAuthor').textContent = bukuPengarang;
        document.querySelector('#detailTanggalPinjam').textContent = tglPinjam;
        document.querySelector('#detailTanggalKembali').textContent = tglKembali;
        
        // Update status (normalize for comparison)
        let statusText = '';
        let statusIcon = '';
        let timeText = '';
        const normalizedStatus = status.toLowerCase().trim();
        
        if (normalizedStatus === 'menunggu') {
            statusText = 'Menunggu Persetujuan';
            statusIcon = '⏳ ';
            timeText = 'Menunggu keputusan admin...';
        } else if (normalizedStatus === 'dipinjam') {
            statusText = 'Sedang Dipinjam';

            statusIcon = '📖 ';
            timeText = 'Harus dikembalikan pada: ' + tglKembali;
        } else if (normalizedStatus === 'dipinjam') {
            statusText = 'Sedang Dipinjam';
            statusIcon = '📖 ';
            timeText = 'Harus dikembalikan pada: ' + tglKembali;
        } else if (normalizedStatus === 'dikembalikan') {
            statusText = 'Sudah Dikembalikan';
            statusIcon = '✅ ';
            timeText = 'Dikembalikan pada: ' + tglKembali;
        } else if (normalizedStatus === 'ditolak') {
            statusText = 'Ditolak';
            statusIcon = '❌ ';
            const createdDate = new Date(createdAt);
            const now = new Date();
            const diffMs = now - createdDate;
        const diffMins = Math.floor(diffMs / 60000);
        const diffHours = Math.floor(diffMins / 60);
        const diffDays = Math.floor(diffHours / 24);
        
        if (diffMins < 1) {
            timeText = 'Ditolak baru saja';
        } else if (diffMins < 60) {
            timeText = 'Ditolak ' + diffMins + ' menit yang lalu';
        } else if (diffHours < 24) {
            timeText = 'Ditolak ' + diffHours + ' jam yang lalu';
        } else {
            timeText = 'Ditolak ' + diffDays + ' hari yang lalu';
        }
    }
    
    document.querySelector('#statusBadgeDetail').textContent = statusIcon + statusText;
    document.querySelector('#statusTimeDetail').textContent = timeText;
    
    // Show kode if needed
        const kodeSection = document.querySelector('#kodeSection');
        if (kode !== '-' && normalizedStatus !== 'ditolak' && normalizedStatus !== 'menunggu') {
            kodeSection.style.display = 'block';
            document.querySelector('#detailKode').textContent = kode;
        } else {
            kodeSection.style.display = 'none';
        }
        
        // SHOW MODAL - BULLETPROOF
        console.log('[showModalDetail] Before showing - visibility:', modal.style.visibility, 'opacity:', modal.style.opacity);
        
        modal.style.visibility = 'visible';
        modal.style.opacity = '1';
        modal.style.display = 'flex'; // Extra assurance
        
        console.log('[showModalDetail] After showing - visibility:', modal.style.visibility, 'opacity:', modal.style.opacity, 'display:', modal.style.display);
        console.log('[showModalDetail] ✅ Modal should now be VISIBLE');
        
    } catch (error) {
        console.error('[showModalDetail] ERROR:', error);
    }
}

function closeDetailModal() {
    const modal = document.getElementById('detailModal');
    if (modal) {
        modal.style.visibility = 'hidden';
        modal.style.opacity = '0';
    }
}

function printDetailModal() {
    window.print();
}

// Close modal on outside click
document.addEventListener('click', function(event) {
    const modal = document.getElementById('detailModal');
    if (modal && event.target === modal) {
        closeDetailModal();
    }
});

// ====== FINALIZED FUNCTIONS ======

// Simple function untuk approve peminjaman
function approvePeminjamanSimple(id) {
    if (!confirm('Setujui peminjaman ini? Sistem akan menghasilkan kode peminjaman otomatis.')) {
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/admin/peminjaman/${id}/approve`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(`✓ Peminjaman berhasil disetujui!\n\nKode: ${data.data.kode}`);
            // Redirect ke halaman dengan filter status dipinjam
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                location.reload();
            }
        } else {
            alert(`✗ Gagal: ${data.message}`);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert(`✗ Error: ${err.message}`);
    });
}

// Simple function untuk reject peminjaman
function rejectPeminjamanSimple(id) {
    if (!confirm('Tolak peminjaman ini?')) {
        return;
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    
    fetch(`/admin/peminjaman/${id}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('✓ Peminjaman berhasil ditolak');
            // Redirect ke halaman dengan filter status ditolak
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                location.reload();
            }
        } else {
            alert(`✗ Gagal: ${data.message}`);
        }
    })
    .catch(err => {
        console.error('Error:', err);
        alert(`✗ Error: ${err.message}`);
    });
}



function filterByStatus(status) {
    const url = new URL(window.location.href);
    if (status !== 'semua') {
        url.searchParams.set('status', status);
    } else {
        url.searchParams.delete('status');
    }
    window.location.href = url.toString();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/peminjaman/list.blade.php ENDPATH**/ ?>