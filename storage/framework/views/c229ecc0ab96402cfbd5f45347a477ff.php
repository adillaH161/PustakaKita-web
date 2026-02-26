

<?php $__env->startSection('title', 'Buku Saya'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .page-container {
        width: calc(100vw - 280px);
        padding: 40px 80px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.02) 0%, rgba(255, 140, 0, 0.02) 100%);
        min-height: 100vh;
    }

    .buku-saya-header {
        margin-bottom: 40px;
        padding: 30px;
        background: linear-gradient(135deg, #1a3a3a 0%, #2d5a5a 50%, #1a3a3a 100%);
        border-radius: 12px;
        margin: -40px -80px 40px -80px;
        border-left: 5px solid #d4af37;
    }

    .buku-saya-header h1 {
        font-size: 32px;
        font-weight: 700;
        color: white;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .buku-saya-header h1 i {
        color: #ffd700;
        font-size: 36px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
    }

    .buku-saya-subtitle {
        font-size: 14px;
        color: #ddd;
    }

    .buku-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .buku-reading-item {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        display: flex;
        gap: 20px;
        padding: 15px;
        align-items: flex-start;
    }

    .buku-reading-item:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }

    .buku-reading-cover {
        flex-shrink: 0;
        width: 140px;
        height: 190px;
    }

    .buku-reading-cover img {
        width: 140px;
        height: 190px;
        border-radius: 10px;
        object-fit: cover;
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
        transition: all 0.3s ease;
    }

    .buku-reading-item:hover .buku-reading-cover img {
        transform: scale(1.05);
        box-shadow: 0 10px 24px rgba(0,0,0,0.18);
    }

    .buku-reading-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 5px 0;
    }

    .buku-reading-header {
        margin-bottom: 18px;
    }

    .buku-reading-title {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 6px;
        line-height: 1.3;
    }

    .buku-reading-author {
        font-size: 13px;
        color: #999;
        margin-bottom: 12px;
        font-weight: 500;
    }

    .buku-reading-badge {
        background: rgba(255, 152, 0, 0.15);
        color: #ff9800;
        padding: 6px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 8px;
        display: inline-block;
        border: 1.5px solid rgba(255, 152, 0, 0.3);
        box-shadow: none;
        transition: all 0.3s ease;
    }

    .buku-reading-item:hover .buku-reading-badge {
        background: rgba(255, 152, 0, 0.25);
        border-color: rgba(255, 152, 0, 0.5);
    }

    .buku-reading-progress {
        margin: 15px 0;
    }

    .progress-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 12px;
        color: #888;
        font-weight: 500;
    }

    .progress-bar {
        width: 100%;
        height: 10px;
        background: #e8e8e8;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.08);
        margin-bottom: 0;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #52b788 0%, #2a7a4a 100%);
        transition: width 0.4s ease;
        border-radius: 5px;
    }

    .buku-reading-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        flex-wrap: wrap;
    }

    .footer-left {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .footer-right {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .btn-continue {
        background: linear-gradient(135deg, #52b788 0%, #2a7a4a 100%);
        color: white;
        border: none;
        padding: 10px 22px;
        border-radius: 22px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(82, 183, 136, 0.3);
        flex-shrink: 0;
    }

    .btn-continue:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(82, 183, 136, 0.4);
        background: linear-gradient(135deg, #69c986 0%, #368a5d 100%);
    }

    .buku-stats {
        display: flex;
        gap: 15px;
        margin-left: auto;
        align-items: center;
    }

    .favorite-indicator {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: auto;
        padding: 6px 12px;
        background: rgba(244, 67, 54, 0.15);
        color: #f44336;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid rgba(244, 67, 54, 0.3);
    }

    .favorite-indicator i {
        color: #f44336;
        font-size: 12px;
    }

    .favorite-indicator.saved {
        background: rgba(76, 175, 80, 0.15);
        color: #4caf50;
        border-color: rgba(76, 175, 80, 0.3);
    }

    .favorite-indicator.saved i {
        color: #4caf50;
    }

    .stat-number {
        font-size: 14px;
        font-weight: 700;
        color: #2a5a5a;
        background: linear-gradient(135deg, #ff9800, #f57c00);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        font-size: 10px;
        color: #999;
        margin-top: 3px;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 100px 20px;
        background: linear-gradient(135deg, rgba(26, 58, 58, 0.05) 0%, rgba(255, 152, 0, 0.05) 100%);
        border-radius: 12px;
        border: 2px dashed #ddd;
    }

    .empty-state-icon {
        font-size: 80px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state-title {
        font-size: 22px;
        font-weight: 700;
        color: #888;
        margin-bottom: 10px;
    }

    .empty-state-text {
        font-size: 14px;
        color: #aaa;
        margin-bottom: 30px;
    }

    .empty-state-btn {
        background: linear-gradient(135deg, #1a3a3a 0%, #2d5a5a 100%);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 30px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(26, 58, 58, 0.25);
    }

    .empty-state-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 58, 58, 0.35);
        background: linear-gradient(135deg, #2d5a5a 0%, #3d7a7a 100%);
    }

    @media (max-width: 768px) {
        .buku-reading-item {
            flex-direction: column;
        }

        .buku-stats {
            margin-left: 0;
            margin-top: 15px;
        }

        .buku-saya-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="page-container">
    <!-- HEADER -->
    <div class="buku-saya-header">
        <h1>
            <i class="fas fa-book"></i>
            Buku Saya
        </h1>
        <p class="buku-saya-subtitle">Buku yang sedang atau baru saja Anda baca</p>
    </div>

    <?php if($bukuSaya && $bukuSaya->count() > 0): ?>
        <div class="buku-list">
            <?php $__currentLoopData = $bukuSaya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $riwayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($riwayat->buku): ?>
                <div class="buku-reading-item">
                    <div class="buku-reading-cover">
                        <?php if($riwayat->buku->cover): ?>
                            <img src="<?php echo e(asset('storage/buku/' . $riwayat->buku->cover)); ?>" alt="<?php echo e($riwayat->buku->judul); ?>">
                        <?php else: ?>
                            <div style="width: 140px; height: 190px; background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; border-radius: 10px;">
                                <i class="fas fa-book"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="buku-reading-info">
                        <div>
                            <div class="buku-reading-header">
                                <div class="buku-reading-title"><?php echo e($riwayat->buku->judul); ?></div>
                                <div class="buku-reading-author"><?php echo e($riwayat->buku->pengarang ?? '-'); ?></div>
                                <span class="buku-reading-badge"><?php echo e($riwayat->buku->kategori->nama ?? 'Umum'); ?></span>
                            </div>

                            <div class="buku-reading-progress">
                                <div class="progress-label">
                                    <span>Progress Membaca</span>
                                    <span class="progress-percentage"><?php echo e(round(min(($riwayat->page ?? 1) / 100 * 100, 100))); ?>%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo e(min(($riwayat->page ?? 1) / 100 * 100, 100)); ?>%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="buku-reading-footer">
                            <div class="footer-left">
                                <a href="<?php echo e(route('buku.read', ['id' => $riwayat->buku->id, 'page' => $riwayat->page ?? 1])); ?>" class="btn-continue">
                                    <i class="fas fa-bookmark"></i> Lanjutkan Membaca
                                </a>
                                

                            </div>

                            <div class="footer-right">
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo e(number_format($riwayat->buku->rating ?? 0, 1)); ?></div>
                                    <div class="stat-label">Rating</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-number"><?php echo e(number_format($riwayat->buku->views ?? 0)); ?></div>
                                    <div class="stat-label">Views</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <!-- Pagination -->
        <?php if($bukuSaya->hasPages()): ?>
            <div style="margin-top: 30px; display: flex; justify-content: center; gap: 10px;">
                <?php echo e($bukuSaya->links()); ?>

            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fa-regular fa-book"></i>
            </div>
            <div class="empty-state-title">Belum Ada Buku yang Dibaca</div>
            <p class="empty-state-text">Mulai jelajahi koleksi buku dan nikmati pengalaman membaca</p>
            <a href="<?php echo e(route('index')); ?>" class="empty-state-btn">
                <i class="fa-solid fa-book-open"></i> Jelajahi Buku
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/user/buku-saya.blade.php ENDPATH**/ ?>