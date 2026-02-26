

<?php $__env->startSection('title', 'Buku Favorit'); ?>

<?php $__env->startSection('content'); ?>
<style>
    .favorit-header {
        background: linear-gradient(135deg, #e6c038 0%, #1e5a3f 100%);
        color: #ffffff;
        padding: 40px 30px;
        border-radius: 15px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .favorit-header-content h1 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .favorit-header-content p {
        font-size: 15px;
        opacity: 0.9;
    }

    .favorit-stats {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .stat-box {
        background: rgba(255, 255, 255, 0.1);
        padding: 15px 20px;
        border-radius: 10px;
        backdrop-filter: blur(10px);
    }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 12px;
        text-transform: uppercase;
        opacity: 0.9;
    }

    .filter-section {
        margin-bottom: 30px;
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
    }

    .filter-btn {
        background: #f0f0f0;
        border: 2px solid #ddd;
        padding: 8px 16px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
        color: #666;
    }

    .filter-btn:hover, .filter-btn.active {
        background: #2e8b57;
        color: white;
        border-color: #2e8b57;
    }

    .favorit-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }

    .favorit-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 420px;
    }

    .favorit-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
    }

    .favorit-image {
        position: relative;
        width: 100%;
        height: 240px;
        overflow: hidden;
        background: #f5f5f5;
    }

    .favorit-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .favorit-card:hover .favorit-image img {
        transform: scale(1.05);
    }

    .favorit-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #ef5350;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .favorit-content {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .favorit-title {
        font-size: 14px;
        font-weight: 700;
        color: #333;
        margin-bottom: 4px;
        line-height: 1.3;
    }

    .favorit-author {
        font-size: 12px;
        color: #999;
        margin-bottom: 8px;
    }

    .favorit-rating {
        color: #ffc107;
        font-size: 13px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .favorit-rating .rating-stars {
        display: flex;
        gap: 2px;
    }

    .favorit-rating .rating-stars i {
        font-size: 12px;
    }

    .favorit-description {
        font-size: 12px;
        color: #666;
        line-height: 1.4;
        margin-bottom: 10px;
        flex: 1;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .favorit-actions {
        display: flex;
        gap: 8px;
    }

    .btn-favorit {
        flex: 1;
        padding: 10px 12px;
        border: none;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .btn-baca {
        background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
        color: white;
    }

    .btn-baca:hover {
        background: linear-gradient(135deg, #1e5a3f 0%, #0d3d27 100%);
        box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
        transform: translateY(-2px);
    }

    .btn-baca:active {
        transform: translateY(0);
    }

    .btn-hapus {
        background: rgba(239, 83, 80, 0.15);
        color: #ef5350;
        border: 1.5px solid rgba(239, 83, 80, 0.3);
        font-size: 12px;
    }

    .btn-hapus:hover {
        background: #ef5350;
        color: white;
        border: 1.5px solid #ef5350;
        box-shadow: 0 4px 12px rgba(239, 83, 80, 0.3);
        transform: translateY(-2px);
    }

    .btn-hapus:active {
        transform: translateY(0);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        grid-column: 1 / -1;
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

    .empty-state .btn-favorit {
        width: auto;
        flex: none;
        padding: 12px 28px;
    }

    .page-container {
        width: 100%;
        padding: 30px;
    }

    @media (max-width: 768px) {
        .favorit-header {
            flex-direction: column;
            text-align: center;
            gap: 20px;
        }

        .favorit-header-content h1 {
            justify-content: center;
        }

        .favorit-container {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="page-container">
    <!-- HEADER -->
    <div class="favorit-header">
        <div class="favorit-header-content">
            <h1>
                <i class="fa-solid fa-heart"></i>
                Buku Favorit
            </h1>
            <p>Koleksi buku pilihan Anda yang ingin dibaca kembali</p>
        </div>
        <div class="favorit-stats">
            <div class="stat-box">
                <div class="stat-number"><?php echo e(count($bukuFavorit ?? [])); ?></div>
                <div class="stat-label">Total Favorit</div>
            </div>
        </div>
    </div>

    <!-- FILTER -->
    <div class="filter-section">
        <span style="font-weight: 600; color: #333;">Filter:</span>
        <button class="filter-btn active" onclick="filterFavorit('semua');">Semua</button>
        <button class="filter-btn" onclick="filterFavorit('romance');">Romance</button>
        <button class="filter-btn" onclick="filterFavorit('fantasi');">Fantasi</button>
        <button class="filter-btn" onclick="filterFavorit('pendidikan');">Pendidikan</button>
    </div>

    <!-- FAVORIT CARDS -->
    <div class="favorit-container">
        <?php if($bukuFavorit && count($bukuFavorit) > 0): ?>
            <?php $__currentLoopData = $bukuFavorit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $buku): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                // Smart category detection based on title and content
                $judul = strtolower($buku['judul'] ?? '');
                $sinopsis = strtolower($buku['sinopsis'] ?? $buku['deskripsi'] ?? '');
                
                if (str_contains($judul, 'lover') || str_contains($judul, 'love') || str_contains($sinopsis, 'cinta') || str_contains($sinopsis, 'romance')) {
                    $autoCategory = 'romance';
                } elseif (str_contains($judul, 'pend') || str_contains($judul, 'educ') || str_contains($judul, 'utbk') || str_contains($judul, 'belajar') || str_contains($sinopsis, 'pendidikan')) {
                    $autoCategory = 'pendidikan';
                } elseif (str_contains($judul, 'fantasi') || str_contains($judul, 'fantasy') || str_contains($judul, 'magic') || str_contains($sinopsis, 'fantasi')) {
                    $autoCategory = 'fantasi';
                } else {
                    $autoCategory = 'semua';
                }
            ?>
            <div class="favorit-card" data-buku-id="<?php echo e($buku['id'] ?? 1); ?>" data-category="<?php echo e($autoCategory); ?>" data-judul="<?php echo e(strtolower($buku['judul'] ?? '')); ?>">
                <div class="favorit-image">
                    <img src="<?php echo e(asset($buku['image'] ?? 'images/default-book.jpg')); ?>" alt="<?php echo e($buku['judul'] ?? 'Book'); ?>">
                    <div class="favorit-badge">
                        <i class="fa-solid fa-heart"></i> Favorit
                    </div>
                </div>
                <div class="favorit-content">
                    <div class="favorit-title"><?php echo e($buku['judul'] ?? 'Buku Tanpa Judul'); ?></div>
                    <div class="favorit-author"><?php echo e($buku['penulis'] ?? '-'); ?></div>
                    <div class="favorit-rating">
                        <div class="rating-stars">
                            <?php
                                $rating = intval($buku['rating'] ?? 4);
                                $hasHalf = (($buku['rating'] ?? 4) - $rating) >= 0.5;
                            ?>
                            <?php for($i = 0; $i < $rating; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                            <?php if($hasHalf): ?>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            <?php endif; ?>
                        </div>
                        <span style="font-size: 11px; color: #999;"><?php echo e(number_format($buku['rating'] ?? 4, 1)); ?></span>
                    </div>
                    <div class="favorit-description"><?php echo e(Str::limit($buku['sinopsis'] ?? $buku['deskripsi'] ?? 'Deskripsi tidak tersedia', 80)); ?></div>
                    <div class="favorit-actions">
                        <a href="<?php echo e(route('buku.read', $buku['id'] ?? 1)); ?>" class="btn-favorit btn-baca">
                            <i class="fa-solid fa-book-open"></i> Baca
                        </a>
                        <button class="btn-favorit btn-hapus" onclick="hapusFavorit(<?php echo e($buku['id'] ?? 1); ?>);">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <div class="empty-state-title">Belum Ada Buku Favorit</div>
                <p class="empty-state-text">Mulai jelajahi koleksi buku dan tambahkan favorit Anda!</p>
                <a href="<?php echo e(route('index')); ?>" class="btn-favorit btn-baca">
                    <i class="fa-solid fa-book-open"></i> Jelajahi Buku
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    let allCards = [];
    let currentFilter = 'semua';

    // Store all cards on page load
    window.addEventListener('DOMContentLoaded', function() {
        allCards = Array.from(document.querySelectorAll('.favorit-card'));
    });

    function hapusFavorit(bukuId) {
        if (confirm('Yakin ingin menghapus dari favorit?')) {
            const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            
            fetch(baseUrl + '/buku/toggle-like', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    buku_id: bukuId,
                    action: 'unlike'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Remove card with animation
                    const card = document.querySelector(`[data-buku-id="${bukuId}"]`);
                    if (card) {
                        card.style.animation = 'slideOut 0.3s ease-out forwards';
                        setTimeout(() => {
                            card.remove();
                            // Check if all cards are gone
                            if (document.querySelectorAll('.favorit-card').length === 0) {
                                location.reload();
                            }
                        }, 300);
                    } else {
                        location.reload();
                    }
                } else {
                    alert('Gagal menghapus dari favorit');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan');
            });
        }
    }

    function filterFavorit(category) {
        currentFilter = category;
        
        // Update active button
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');
        
        // Filter cards
        const container = document.querySelector('.favorit-container');
        const cards = container.querySelectorAll('.favorit-card');
        
        let visibleCount = 0;
        
        cards.forEach(card => {
            const cardCategory = card.dataset.category || 'semua';
            let shouldShow = false;
            
            if (category === 'semua') {
                shouldShow = true;
            } else if (category === cardCategory) {
                shouldShow = true;
            }
            
            if (shouldShow) {
                card.style.display = 'flex';
                card.style.animation = 'slideUp 0.3s ease-out';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });
        
        // Show message if no results
        if (visibleCount === 0) {
            console.log('Tidak ada buku dengan kategori: ' + category);
        }
    }

    // Add animations
    const style = document.createElement('style');
    style.textContent = `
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
        
        @keyframes slideOut {
            to {
                opacity: 0;
                transform: translateX(-20px);
            }
        }
    `;
    document.head.appendChild(style);
</script>

<!-- FOOTER -->
<footer style="background: linear-gradient(135deg, #e6c038 0%, #2e8b57 50%, #1e5a3f 100%); color: white; padding: 35px 30px 15px; margin-top: 60px; position: relative; overflow: hidden;">
    <!-- Background decoration -->
    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0.05; pointer-events: none;">
        <i class="fa-solid fa-book" style="position: absolute; top: 20px; left: 10%; font-size: 120px;"></i>
        <i class="fa-solid fa-heart" style="position: absolute; bottom: 30px; right: 5%; font-size: 100px;"></i>
    </div>

    <div style="max-width: 1200px; margin: 0 auto; position: relative; z-index: 1;">
        <!-- Footer Content Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-bottom: 40px;">
            <!-- Column 1: About -->
            <div>
                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                    <div style="width: 40px; height: 40px; background: rgba(255,255,255,0.3); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-book" style="font-size: 24px;"></i>
                    </div>
                    <h3 style="margin: 0; font-size: 20px; font-weight: 700;">PustakaKita</h3>
                </div>
                <p style="color: rgba(255,255,255,0.8); line-height: 1.6; margin: 0; font-size: 14px;">
                    Platform perpustakaan digital terpercaya dengan koleksi buku terlengkap. Baca, pinjam, dan bagikan pengalaman literasi Anda dengan komunitas Indonesia.
                </p>
            </div>

            <!-- Column 2: Quick Links -->
            <div>
                <h4 style="color: white; margin-bottom: 15px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-link"></i> Quick Links
                </h4>
                <ul style="list-style: none; padding: 0; margin: 0;">
                    <li style="margin-bottom: 12px;">
                        <a href="<?php echo e(route('index')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                            <i class="fa-solid fa-book-open" style="width: 16px;"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="<?php echo e(route('kategori.buku', 1)); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                            <i class="fa-solid fa-th" style="width: 16px;"></i>
                            <span>Koleksi Buku</span>
                        </a>
                    </li>
                    <li style="margin-bottom: 12px;">
                        <a href="<?php echo e(route('buku.favorit')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                            <i class="fa-solid fa-heart" style="width: 16px;"></i>
                            <span>Favorit</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo e(route('user.riwayat-peminjaman')); ?>" style="color: rgba(255,255,255,0.8); text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s;">
                            <i class="fa-solid fa-history" style="width: 16px;"></i>
                            <span>Riwayat</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Follow Us -->
            <div>
                <h4 style="color: white; margin-bottom: 15px; font-weight: 700; display: flex; align-items: center; gap: 10px;">
                    <i class="fa-solid fa-share-nodes"></i> Follow Us
                </h4>
                <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                    <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s; border: 2px solid transparent;" onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.borderColor='white';" onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.borderColor='transparent';">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s; border: 2px solid transparent;" onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.borderColor='white';" onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.borderColor='transparent';">
                        <i class="fa-brands fa-twitter"></i>
                    </a>
                    <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s; border: 2px solid transparent;" onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.borderColor='white';" onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.borderColor='transparent';">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" style="width: 45px; height: 45px; background: rgba(255,255,255,0.15); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: all 0.3s; border: 2px solid transparent;" onmouseover="this.style.background='rgba(255,255,255,0.25)'; this.style.borderColor='white';" onmouseout="this.style.background='rgba(255,255,255,0.15)'; this.style.borderColor='transparent';">
                        <i class="fa-brands fa-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <div style="border-top: 1px solid rgba(255,255,255,0.2); padding-top: 30px; margin-top: 30px;">
            <!-- Footer Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 30px; margin-bottom: 30px;">
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px;">10K+</div>
                    <div style="color: rgba(255,255,255,0.8); font-size: 14px;">Koleksi Buku</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px;">50K+</div>
                    <div style="color: rgba(255,255,255,0.8); font-size: 14px;">Pembaca Aktif</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 32px; font-weight: 700; margin-bottom: 5px;">98%</div>
                    <div style="color: rgba(255,255,255,0.8); font-size: 14px;">Kepuasan User</div>
                </div>
            </div>

            <!-- Copyright -->
            <div style="text-align: center; color: rgba(255,255,255,0.7); font-size: 13px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                <p style="margin: 0;">
                    &copy; 2026 PustakaKita. Semua hak dilindungi. | 
                    <a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Privacy Policy</a> | 
                    <a href="#" style="color: rgba(255,255,255,0.8); text-decoration: none;">Terms of Service</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.user', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/buku/favorit.blade.php ENDPATH**/ ?>