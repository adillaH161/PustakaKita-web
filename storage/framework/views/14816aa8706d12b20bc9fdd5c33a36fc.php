

<?php $__env->startSection('title', 'Riwayat Baca'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-container {
        width: calc(100vw - 280px);
        margin: 0;
        padding: 40px 80px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.02) 0%, rgba(255, 140, 0, 0.02) 100%);
        min-height: 100vh;
    }

    .riwayat-header {
        margin-bottom: 40px;
        padding: 30px;
        background: linear-gradient(135deg, #1a3a3a 0%, #2d5a5a 50%, #1a3a3a 100%);
        border-radius: 12px;
        margin: -40px -80px 40px -80px;
        border-left: 5px solid #d4af37;
    }

    .riwayat-header h1 {
        font-size: 36px;
        font-weight: 800;
        color: white;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .riwayat-header h1 i {
        color: #ffd700;
        font-size: 42px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .riwayat-subtitle {
        font-size: 14px;
        color: #ddd;
    }

    .riwayat-list {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .riwayat-item {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        display: flex;
        gap: 30px;
        align-items: flex-start;
        margin-left: 0;
    }

    .riwayat-item:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    }

    .riwayat-cover {
        position: relative;
        overflow: hidden;
        height: 200px;
        width: 150px;
        flex-shrink: 0;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        border-radius: 8px;
    }

    .riwayat-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .riwayat-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #4CAF50;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .riwayat-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .riwayat-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .riwayat-author {
        font-size: 13px;
        color: #666;
    }

    .riwayat-date {
        font-size: 13px;
        color: #999;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .riwayat-date i {
        color: #d4af37;
    }

    .riwayat-actions {
        display: flex;
        gap: 12px;
        margin-top: 12px;
    }

    .riwayat-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        border: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-baca {
        background: linear-gradient(135deg, #0D4726 0%, #1B5E20 50%, #2E7D32 100%);
        color: white;
    }

    .btn-baca:hover {
        background: linear-gradient(135deg, #1B5E20 0%, #2E7D32 50%, #388E3C 100%);
        transform: translateY(-2px);
    }

    .btn-hapus {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
        border: none;
    }

    .btn-hapus:hover {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: white;
        transform: translateY(-2px);
    }

    .kategori-badge {
        display: inline-flex;
        align-items: center;
        background: rgba(76, 175, 80, 0.3);
        color: #4CAF50;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        width: fit-content;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state-title {
        font-size: 20px;
        font-weight: 700;
        color: #999;
        margin-bottom: 10px;
    }

    .empty-state-text {
        font-size: 14px;
        color: #bbb;
        margin-bottom: 30px;
    }

    .empty-state-btn {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 30px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .empty-state-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(42, 90, 90, 0.3);
    }

    @media (max-width: 768px) {
        .riwayat-list {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .riwayat-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="page-container">
    <!-- HEADER -->
    <div class="riwayat-header">
        <h1>
            <i class="fas fa-clock"></i>
            Riwayat Baca
        </h1>
        <p class="riwayat-subtitle">Riwayat semua buku yang pernah Anda baca (bisa dihapus)</p>
    </div>

    <?php if($riwayatBaca && $riwayatBaca->count() > 0): ?>
        <div class="riwayat-list">
            <?php $__currentLoopData = $riwayatBaca; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($riwayat->buku): ?>
                <div class="riwayat-item">
                    <div class="riwayat-cover">
                        <?php if($riwayat->buku->cover): ?>
                            <img src="<?php echo e(asset($riwayat->buku->cover)); ?>" alt="<?php echo e($riwayat->buku->judul); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px;">
                                <i class="fas fa-book"></i>
                            </div>
                        <?php endif; ?>
                        <span class="riwayat-badge">Halaman <?php echo e($riwayat->page ?? 1); ?></span>
                    </div>
                    <div class="riwayat-info">
                        <div class="riwayat-title"><?php echo e($riwayat->buku->judul); ?></div>
                        <div class="riwayat-author">Oleh <?php echo e($riwayat->buku->pengarang ?? '-'); ?></div>
                        <div class="riwayat-date">
                            <i class="fas fa-calendar-alt"></i>
                            Dibaca: <?php echo e($riwayat->created_at->format('d M Y')); ?>

                        </div>
                        <?php if($riwayat->buku->kategori): ?>
                            <div class="kategori-badge">
                                <?php echo e($riwayat->buku->kategori->nama); ?>

                            </div>
                        <?php endif; ?>
                        <div class="riwayat-actions">
                            <a href="<?php echo e(route('buku.read', ['id' => $riwayat->buku->id, 'page' => $riwayat->page ?? 1])); ?>" class="riwayat-btn btn-baca">
                                <i class="fas fa-book-open"></i> Baca Lagi
                            </a>
                            <button class="riwayat-btn btn-hapus" onclick="hapusRiwayat(<?php echo e($riwayat->id); ?>)">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Pagination -->
        <?php if($riwayatBaca->hasPages()): ?>
            <div style="margin-top: 30px; display: flex; justify-content: center; gap: 10px;">
                <?php echo e($riwayatBaca->links()); ?>

            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fa-regular fa-bookmark"></i>
            </div>
            <div class="empty-state-title">Belum Ada Riwayat Baca</div>
            <p class="empty-state-text">Mulai membaca buku dan riwayat Anda akan tersimpan di sini</p>
            <a href="<?php echo e(route('index')); ?>" class="empty-state-btn">
                <i class="fa-solid fa-book-open"></i> Jelajahi Buku
            </a>
        </div>
    <?php endif; ?>
</div>

<script>
function hapusRiwayat(riwayatId) {
    if (confirm('Apakah Anda yakin ingin menghapus riwayat baca ini?')) {
        fetch('/riwayat-baca/' + riwayatId, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Hapus dari DOM dengan animasi
                const item = event.target.closest('.riwayat-item');
                item.style.opacity = '0';
                item.style.transform = 'translateX(-20px)';
                setTimeout(() => {
                    item.remove();
                    
                    // Cek jika semua item sudah dihapus
                    const remainingItems = document.querySelectorAll('.riwayat-item').length;
                    if (remainingItems === 0) {
                        location.reload();
                    }
                }, 300);
            } else {
                alert('Error: ' + (data.message || 'Gagal menghapus riwayat'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus riwayat');
        });
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/user/riwayat-baca.blade.php ENDPATH**/ ?>