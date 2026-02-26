

<?php $__env->startSection('title', 'Laporan & Statistik'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px; }
    .stat-card { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }
    .stat-card:hover { transform: translateY(-5px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15); }
    .stat-icon { font-size: 32px; color: #d4af37; margin-bottom: 12px; }
    .stat-value { font-size: 28px; font-weight: 700; margin-bottom: 8px; }
    .stat-label { font-size: 14px; color: #a8d5ba; }
    
    .section-title { font-size: 20px; font-weight: 700; color: #1a3a3a; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .section-title i { color: #d4af37; }
    
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); margin-bottom: 30px; }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8f9fa; }
    
    .badge { display: inline-block; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
    .badge-approved { background-color: #d4edda; color: #155724; }
    
    .buttons-section { display: flex; gap: 12px; margin-bottom: 30px; }
    .btn-export { background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%); color: #1a3a3a; padding: 12px 24px; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .btn-export:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3); }
    
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 20px; }
    
    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr; }
        .page-header { flex-direction: column; gap: 15px; }
        .buttons-section { flex-direction: column; }
        .btn-export { width: 100%; justify-content: center; }
    }
</style>

<div class="page-wrapper">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-file-alt"></i>
            Laporan & Statistik
        </h1>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value"><?php echo e($totalUsers ?? 0); ?></div>
            <div class="stat-label">Total User</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-book-open"></i></div>
            <div class="stat-value"><?php echo e($totalBuku ?? 0); ?></div>
            <div class="stat-label">Total Buku</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-hands-helping"></i></div>
            <div class="stat-value"><?php echo e($totalPeminjaman ?? 0); ?></div>
            <div class="stat-label">Peminjaman Aktif</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-undo"></i></div>
            <div class="stat-value"><?php echo e($totalPengembalian ?? 0); ?></div>
            <div class="stat-label">Pengembalian</div>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="buttons-section">
        <button class="btn-export" onclick="printLaporan()">
            <i class="fas fa-print"></i>
            Print Laporan
        </button>
        <button class="btn-export" onclick="exportToExcel()">
            <i class="fas fa-download"></i>
            Export Excel
        </button>
    </div>

    <!-- Recent Activity -->
    <h3 class="section-title">
        <i class="fas fa-history"></i>
        Peminjaman Terbaru
    </h3>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $recentPeminjaman ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $pinjam): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><?php echo e($pinjam->user->name ?? '-'); ?></td>
                        <td><?php echo e($pinjam->buku->judul ?? '-'); ?></td>
                        <td><?php echo e(($pinjam->tanggal_peminjaman ? \Carbon\Carbon::parse($pinjam->tanggal_peminjaman)->format('d M Y H:i') : '-')); ?></td>
                        <td>
                            <span class="badge badge-approved"><i class="fas fa-check"></i> <?php echo e(ucfirst($pinjam->status ?? 'pending')); ?></span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada data peminjaman</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function printLaporan() {
        const printWindow = window.open('', '', 'width=900,height=600');
        
        // Ambil konten halaman
        const pageContent = document.querySelector('.page-wrapper').innerHTML;
        
        // Format HTML untuk print
        const printHTML = `
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="UTF-8">
                <title>Laporan & Statistik</title>
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
                <style>
                    * { margin: 0; padding: 0; box-sizing: border-box; }
                    body { font-family: Arial, sans-serif; padding: 20px; background: white; }
                    .print-header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                    .print-header h1 { font-size: 24px; margin-bottom: 5px; }
                    .print-header p { color: #666; font-size: 12px; }
                    .print-date { text-align: right; color: #999; font-size: 12px; margin-bottom: 20px; }
                    
                    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px; }
                    .stat-card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; text-align: center; }
                    .stat-icon { font-size: 24px; color: #d4af37; margin-bottom: 8px; }
                    .stat-value { font-size: 22px; font-weight: bold; margin-bottom: 5px; }
                    .stat-label { font-size: 12px; color: #666; }
                    
                    .section-title { font-size: 16px; font-weight: bold; margin-top: 30px; margin-bottom: 15px; color: #1a3a3a; }
                    
                    table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
                    th { background: #1a3a3a; color: white; padding: 12px; text-align: left; font-weight: bold; font-size: 12px; }
                    td { padding: 12px; border-bottom: 1px solid #ddd; font-size: 12px; }
                    tbody tr:nth-child(even) { background: #f9f9f9; }
                    
                    .badge { display: inline-block; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; }
                    .badge-approved { background: #d4edda; color: #155724; }
                    
                    .print-footer { margin-top: 40px; padding-top: 20px; border-top: 1px solid #ddd; text-align: center; color: #999; font-size: 11px; }
                    
                    @media print {
                        body { padding: 0; }
                        .no-print { display: none !important; }
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>📊 LAPORAN & STATISTIK PERPUSTAKAAN</h1>
                    <p>Laporan Detail Sistem Manajemen Perpustakaan Digital</p>
                </div>
                
                <div class="print-date">
                    <strong>Tanggal Cetak:</strong> ${new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' })}
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-value">${document.querySelectorAll('.stat-value')[0].textContent}</div>
                        <div class="stat-label">Total User</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-book-open"></i></div>
                        <div class="stat-value">${document.querySelectorAll('.stat-value')[1].textContent}</div>
                        <div class="stat-label">Total Buku</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-hands-helping"></i></div>
                        <div class="stat-value">${document.querySelectorAll('.stat-value')[2].textContent}</div>
                        <div class="stat-label">Peminjaman Aktif</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-undo"></i></div>
                        <div class="stat-value">${document.querySelectorAll('.stat-value')[3].textContent}</div>
                        <div class="stat-label">Pengembalian</div>
                    </div>
                </div>
                
                <h3 class="section-title">📚 Peminjaman Terbaru</h3>
                ${document.querySelector('.table-wrapper table').outerHTML}
                
                <div class="print-footer">
                    <p>Laporan ini dicetak secara otomatis dari sistem. Untuk informasi lebih lanjut, hubungi administrasi.</p>
                    <p>&copy; 2026 PustakaKita - Perpustakaan Digital</p>
                </div>
            </body>
            </html>
        `;
        
        printWindow.document.write(printHTML);
        printWindow.document.close();
        
        // Auto print setelah document loaded
        printWindow.onload = function() {
            printWindow.print();
        };
    }

    function exportToExcel() {
        const table = document.querySelector('.table-wrapper table');
        const stats = document.querySelectorAll('.stat-card');
        const rows = [];
        
        // Header
        rows.push(['LAPORAN & STATISTIK PERPUSTAKAAN']);
        rows.push(['Tanggal Cetak: ' + new Date().toLocaleDateString('id-ID')]);
        rows.push([]);
        
        // Statistics
        rows.push(['STATISTIK']);
        rows.push(['Keterangan', 'Jumlah']);
        const statLabels = ['Total User', 'Total Buku', 'Peminjaman Aktif', 'Pengembalian'];
        stats.forEach((stat, idx) => {
            const value = stat.querySelector('.stat-value').textContent;
            const label = statLabels[idx];
            rows.push([label, value]);
        });
        rows.push([]);
        
        // Table data
        rows.push(['PEMINJAMAN TERBARU']);
        const headers = [];
        table.querySelectorAll('thead th').forEach(th => {
            headers.push(th.textContent.trim());
        });
        rows.push(headers);
        
        table.querySelectorAll('tbody tr').forEach(tr => {
            const cells = [];
            tr.querySelectorAll('td').forEach(td => {
                cells.push(td.textContent.trim());
            });
            if (cells.length > 0 && !cells[0].includes('Tidak ada')) {
                rows.push(cells);
            }
        });
        
        // Generate CSV
        let csvContent = rows.map(row => row.map(cell => `"${cell}"`).join(',')).join('\n');
        
        // Download
        const blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', `Laporan_Statistik_${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<style>
    @media print {
        .buttons-section { display: none !important; }
        .page-header { display: none !important; }
        body { background: white !important; }
        .page-wrapper { box-shadow: none !important; padding: 0 !important; }
    }
</style>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/admin/laporan/statistik.blade.php ENDPATH**/ ?>