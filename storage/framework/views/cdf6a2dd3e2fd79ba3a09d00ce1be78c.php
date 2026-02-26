

<?php $__env->startSection('title', 'Pengembalian Buku'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    .search-input { width: 100%; max-width: 400px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; margin-bottom: 25px; font-size: 14px; }
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8f9fa; }
    .badge { display: inline-block; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
    .badge-pending { background-color: #fff3cd; color: #856404; }
    .badge-returned { background-color: #d4edda; color: #155724; }
    .badge-late { background-color: #f8d7da; color: #721c24; }
    .btn-approve { padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; background-color: #4caf50; color: white; cursor: pointer; display: flex; align-items: center; gap: 5px; }
    .btn-approve:hover { background-color: #45a049; }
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
            <i class="fas fa-undo"></i>
            Pengembalian Buku
        </h1>
        <div style="display: flex; gap: 10px;">
            <button onclick="printReport()" style="padding: 10px 16px; background: #2e8b57; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.3s;">
                <i class="fas fa-print"></i> Cetak
            </button>
            <button onclick="exportToExcel()" style="padding: 10px 16px; background: #27ae60; color: white; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: all 0.3s;">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </div>
    </div>

    <input type="text" class="search-input" placeholder="Cari pengembalian...">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tgl Peminjaman</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $returns ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $return): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($return->user->name ?? '-'); ?></td>
                        <td><?php echo e($return->buku->judul ?? '-'); ?></td>
                        <td><?php echo e(($return->tanggal_pinjam ? $return->tanggal_pinjam->format('d M Y') : '-')); ?></td>
                        <td>Rp <?php echo e(number_format($return->denda ?? 0, 0, ',', '.')); ?></td>
                        <td>
                            <?php if(($return->status ?? 'pending') === 'dipinjam'): ?>
                                <span class="badge badge-pending"><i class="fas fa-clock"></i> Menunggu Pengembalian</span>
                            <?php elseif(($return->status ?? 'pending') === 'dikembalikan'): ?>
                                <?php
                                    $dueDate = $return->tanggal_kembali ? \Carbon\Carbon::parse($return->tanggal_kembali) : null;
                                    $returnDate = $return->tanggal_kembali_aktual ? \Carbon\Carbon::parse($return->tanggal_kembali_aktual) : null;
                                    $isLate = $dueDate && $returnDate && $returnDate->isAfter($dueDate);
                                ?>
                                <?php if($isLate): ?>
                                    <span class="badge badge-late"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT</span><br>
                                    <small style="color: #e74c3c;">Denda: Rp <?php echo e(number_format($return->denda ?? 0, 0, ',', '.')); ?></small>
                                <?php else: ?>
                                    <span class="badge badge-returned"><i class="fas fa-check-circle"></i> TEPAT WAKTU</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge badge-pending"><i class="fas fa-hourglass"></i> <?php echo e(ucfirst($return->status)); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(($return->status ?? 'dipinjam') === 'dipinjam'): ?>
                                <form action="<?php echo e(route('admin.approvePengembalian', $return->id)); ?>" method="POST" style="display: inline;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn-approve" onclick="return confirm('Terima pengembalian buku ini?');"><i class="fas fa-check"></i> Terima</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada pengembalian</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function printReport() {
        window.print();
    }

    function exportToExcel() {
        const table = document.querySelector('table');
        const rows = [];
        
        // Ambil header
        const headers = [];
        table.querySelectorAll('thead th').forEach(th => {
            headers.push(th.textContent.trim());
        });
        rows.push(headers);
        
        // Ambil data body (kecuali aksi)
        table.querySelectorAll('tbody tr').forEach(tr => {
            const cells = [];
            tr.querySelectorAll('td').forEach((td, index) => {
                // Skip kolom aksi (kolom terakhir)
                if (index < tr.querySelectorAll('td').length - 1) {
                    cells.push(td.textContent.trim());
                }
            });
            if (cells.length > 0) rows.push(cells);
        });
        
        // Generate CSV
        let csvContent = rows.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
        
        // Download
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `Pengembalian_Buku_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Search functionality
    document.querySelector('.search-input')?.addEventListener('keyup', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        document.querySelectorAll('tbody tr').forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Print styling
    if (window.matchMedia) {
        const mediaQueryList = window.matchMedia('print');
        mediaQueryList.addListener((mql) => {
            if (mql.matches) {
                document.querySelectorAll('.page-header > div').forEach(el => el.style.display = 'none');
            }
        });
    }
</script>

<style>
    @media print {
        .page-header > div {
            display: none !important;
        }
        
        body {
            background: white !important;
        }
        
        .page-wrapper {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            border: 1px solid #333 !important;
            padding: 10px !important;
            text-align: left;
        }
        
        thead {
            background: #f0f0f0 !important;
            color: #000 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/pengembalian/index.blade.php ENDPATH**/ ?>