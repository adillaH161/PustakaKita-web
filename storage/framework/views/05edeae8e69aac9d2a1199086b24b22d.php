<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Membaca Buku - PustakaKita</title>
    <link rel="stylesheet" href="<?php echo e(asset('Css/page.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .reader-container {
            display: flex;
            flex-direction: column;
            padding: 30px;
            gap: 20px;
        }

        .book-header {
            background: linear-gradient(135deg, #e6c038 0%, #1e5a3f 100%);
            color: #ffffff;
            padding: 25px;
            border-radius: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
        }

        .book-header-left h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .book-header-left p {
            font-size: 14px;
            opacity: 0.9;
        }

        .book-progress {
            width: 300px;
            height: 6px;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
            overflow: hidden;
            margin-top: 10px;
        }

        .progress-bar {
            height: 100%;
            background: #f2b36d;
            width: 35%;
            transition: width 0.3s ease;
        }

        .reader-content {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .book-page {
            background: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .book-page {
            background: #ffffff;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-height: 600px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .page-number {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
        }

        .page-content {
            font-size: 16px;
            line-height: 2;
            color: #333;
            text-align: justify;
            font-family: 'Georgia', 'Garamond', serif;
        }

        .page-content p {
            margin-bottom: 24px;
            text-indent: 40px;
            letter-spacing: 0.5px;
        }

        .page-content p:first-child {
            text-indent: 0;
        }

        .chapter-header {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #1e5a3f;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #d4af37;
        }

        .page-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #f0f0f0;
            font-size: 14px;
            color: #666;
        }

        .page-info {
            display: flex;
            gap: 30px;
        }

        .page-indicator {
            font-weight: 600;
            color: #1e5a3f;
        }

        .reader-controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .btn-control {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .btn-control:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
        }

        .btn-control:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .sidebar-book-info {
            display: none;
            background: #ffffff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-book-cover {
            width: 100%;
            height: 200px;
            border-radius: 8px;
            object-fit: cover;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
            margin-bottom: 15px;
        }

        .sidebar-title {
            font-size: 14px;
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .sidebar-author {
            font-size: 12px;
            color: #666;
            margin-bottom: 15px;
        }

        .sidebar-rating {
            display: flex;
            gap: 3px;
            margin-bottom: 15px;
        }

        .sidebar-rating i {
            color: #F4B400;
            font-size: 13px;
        }

        .sidebar-action {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .btn-sidebar {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
            border: none;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-sidebar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 139, 87, 0.3);
        }

        .btn-sidebar.secondary {
            background: #f2b36d;
            color: #333;
        }

        .btn-sidebar.secondary:hover {
            background: #e6a85a;
        }

        .sidebar-stats {
            background: rgba(46, 139, 87, 0.1);
            border-left: 3px solid #2e8b57;
            padding: 12px;
            border-radius: 6px;
            margin-top: 15px;
            font-size: 12px;
        }

        .sidebar-stats p {
            margin: 8px 0;
            color: #333;
        }

        .sidebar-stats strong {
            color: #2e8b57;
        }

        @media (max-width: 1024px) {
            .reader-content {
                grid-template-columns: 1fr;
            }

            .sidebar-book-info {
                display: grid;
                grid-template-columns: 150px 1fr;
                gap: 15px;
                align-items: start;
            }

            .sidebar-book-cover {
                height: 150px;
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh; margin: 0; padding: 0;">

<div class="container" style="display: flex; flex: 1; flex-direction: row;">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
        </div>

        <ul class="menu">
            <li><i class="fa-solid fa-house"></i> <a href="<?php echo e(route('index')); ?>" style="color: inherit; text-decoration: none;">Beranda</a></li>
            <li><i class="fa-solid fa-book"></i> <a href="<?php echo e(route('user.buku-saya')); ?>" style="color: inherit; text-decoration: none;">Buku Saya</a></li>
            <li><i class="fa-solid fa-heart"></i> <a href="<?php echo e(route('buku.favorit')); ?>" style="color: inherit; text-decoration: none;">Favorit</a></li>
            <li><i class="fa-solid fa-clock"></i> <a href="<?php echo e(route('user.riwayat-baca')); ?>" style="color: inherit; text-decoration: none;">Riwayat Baca</a></li>
            <li class="active"><i class="fa-solid fa-book-open"></i> <a href="#" style="color: inherit; text-decoration: none;">Sedang Dibaca</a></li>
            <li><i class="fa-solid fa-barcode"></i> <a href="<?php echo e(route('user.riwayat-peminjaman')); ?>" style="color: inherit; text-decoration: none;">Peminjaman Buku</a></li>
            <li><i class="fa-solid fa-gear"></i> <a href="<?php echo e(route('user.pengaturan')); ?>" style="color: inherit; text-decoration: none;">Pengaturan</a></li>
            <li><i class="fa-solid fa-right-from-bracket"></i> <a href="#" style="color: inherit; text-decoration: none;">Logout</a></li>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main" style="flex: 1; display: flex; flex-direction: column;">

        <!-- TOP BAR -->
        <div class="topbar">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari buku...">
            </div>
            <div class="top-icon">
                <i class="fa-regular fa-bell"></i>
            </div>
        </div>

        <!-- READER SECTION -->
        <div class="reader-container">
            
            <!-- BOOK HEADER -->
            <div class="book-header">
                <div class="book-header-left">
                    <h2><i class="fa-solid fa-book-open"></i> <?php echo e($buku['judul'] ?? 'Judul Buku'); ?></h2>
                    <p>Oleh <?php echo e($buku['pengarang'] ?? $buku['penulis'] ?? 'Penulis'); ?></p>
                    <div class="book-progress">
                        <div class="progress-bar"></div>
                    </div>
                    <p style="font-size: 12px; margin-top: 8px;">Progres membaca: <?php echo e($progress ?? 0); ?>% (Halaman <?php echo e($page ?? 1); ?> dari <?php echo e($totalPages ?? 1); ?>)</p>
                </div>
                <div style="text-align: right;">
                    <p style="font-size: 14px; margin-bottom: 10px;">Waktu baca hari ini</p>
                    <p style="font-size: 24px; font-weight: 700; color: #f2b36d;"><?php echo e($readingTime ?? '--'); ?></p>
                </div>
            </div>

            <!-- READER CONTENT -->
            <div class="reader-content">
                
                <!-- BOOK PAGE -->
                <div class="book-page">
                    <div>
                        <div class="chapter-header"><?php echo e($chapterTitle ?? 'BAB 1'); ?></div>
                        
                        <div class="page-content">
                            <?php if(!empty($chapterContent)): ?>
                                <?php echo nl2br(e($chapterContent)); ?>

                            <?php else: ?>
                                <p style="color: #999; text-align: center;">Konten buku belum tersedia.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="page-navigation">
                        <div class="page-info">
                            <span><?php echo e($chapterInfo ?? 'Bab 1 - Halaman 1-2'); ?></span>
                            <span class="page-indicator">Progress: <?php echo e($progress ?? 5); ?>%</span>
                        </div>
                        <span style="color: #999;"><?php echo e($buku['judul'] ?? 'Judul Buku'); ?></span>
                    </div>
                </div>

                <!-- SIDEBAR BUKU -->
                <div class="sidebar-book-info">
                    <?php if(!empty($buku['image'])): ?>
                        <img src="<?php echo e($buku['image']); ?>" alt="Cover" class="sidebar-book-cover">
                    <?php else: ?>
                        <div style="width: 100%; height: 200px; background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white; font-size: 48px; margin-bottom: 15px;">
                            <i class="fas fa-book"></i>
                        </div>
                    <?php endif; ?>
                    
                    <div>
                        <div class="sidebar-title"><?php echo e($buku['judul'] ?? 'Judul Buku'); ?></div>
                        <div class="sidebar-author">Penulis: <?php echo e($buku['pengarang'] ?? $buku['penulis'] ?? '-'); ?></div>
                        
                        <div class="sidebar-rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>

                        <div class="sidebar-action">
                            <button class="btn-sidebar">
                                <i class="fa-solid fa-bookmark"></i> Tandai
                            </button>
                            <button class="btn-sidebar secondary">
                                <i class="fa-solid fa-heart"></i> Favorit
                            </button>
                            <button class="btn-sidebar secondary">
                                <i class="fa-solid fa-share"></i> Bagikan
                            </button>
                        </div>

                        <div class="sidebar-stats">
                            <p><strong>Kategori:</strong></p>
                            <p><?php echo e($buku['kategori'] ?? '-'); ?></p>
                            <p style="margin-top: 10px;"><strong>Durasi Baca:</strong></p>
                            <p><?php echo e($readingTime ?? '--'); ?> hari ini</p>
                            <p style="margin-top: 10px;"><strong>Total Dibaca:</strong></p>
                            <p><?php echo e($totalReadingTime ?? '--'); ?></p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- CONTROLS -->
            <div class="reader-controls">
                <button class="btn-control" onclick="previousChapter(); return false;">
                    <i class="fa-solid fa-chevron-left"></i> Bab Sebelumnya
                </button>
                <button class="btn-control" onclick="previousPage(); return false;">
                    <i class="fa-solid fa-chevron-left"></i> Halaman Sebelumnya
                </button>
                <button class="btn-control" onclick="nextPage(); return false;">
                    Halaman Berikutnya <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button class="btn-control" onclick="nextChapter(); return false;">
                    Bab Selanjutnya <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button class="btn-control" onclick="goToMenu(); return false;">
                    <i class="fa-solid fa-home"></i> Kembali
                </button>
            </div>

        </div>

    </main>

</div>

<!-- FOOTER -->
<footer class="footer" style="margin-top: auto;">
    <div class="footer-content">
        <div class="footer-section">
            <h4><i class="fa-solid fa-book"></i> PustakaKita</h4>
            <p>Platform membaca buku digital terlengkap dan terpercaya</p>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-link"></i> Quick Links</h4>
            <ul>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Beranda</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Koleksi Buku</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Bantuan</a></li>
                <li><a href="#"><i class="fa-solid fa-arrow-right"></i> Kontak</a></li>
            </ul>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-share-nodes"></i> Follow Us</h4>
            <div class="social-links">
                <a href="#"><i class="fa-brands fa-facebook"></i></a>
                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                <a href="#"><i class="fa-brands fa-youtube"></i></a>
            </div>
        </div>

        <div class="footer-section">
            <h4><i class="fa-solid fa-info"></i> Informasi</h4>
            <p>© 2026 PustakaKita. Hak Cipta Dilindungi.</p>
            <p style="font-size: 11px; color: #e0e0e0; margin-top: 5px;">Dibuat dengan <i class="fa-solid fa-heart" style="color: #e74c3c;"></i> untuk para pecinta buku</p>
        </div>
    </div>
</footer>

<script>
    // Chapter and page management
    let currentChapter = <?php echo e($chapter ?? 1); ?>;
    let currentPage = <?php echo e($page ?? 1); ?>;
    const totalChapters = <?php echo e($totalChapters ?? 4); ?>;
    const pagesPerChapter = <?php echo e($pagesPerChapter ?? 15); ?>;
    const bookId = <?php echo e($bookId ?? 1); ?>;
    
    // Chapter data from server - properly formatted
    const chapters = {
        <?php if(!empty($chapters) && is_array($chapters)): ?>
            <?php $__currentLoopData = $chapters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chNum => $chapter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <?php echo e($chNum); ?>: { 
                    title: <?php echo json_encode($chapter['judul'] ?? 'Halaman ' . $chNum); ?>,
                    content: <?php echo json_encode($chapter['konten'] ?? ''); ?>,
                    startPage: <?php echo e(($chNum - 1) * 15 + 1); ?> 
                },
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php else: ?>
            1: { 
                title: <?php echo json_encode($chapterTitle ?? 'Halaman 1'); ?>, 
                content: <?php echo json_encode($chapterContent ?? ''); ?>, 
                startPage: 1 
            },
        <?php endif; ?>
    };

    // Debug log
    console.log('Chapters loaded:', chapters);
    console.log('Current chapter:', currentChapter);
    console.log('Current page:', currentPage);
    console.log('Total chapters:', totalChapters);

    function nextPage() {
        if (currentPage < pagesPerChapter) {
            currentPage++;
            updatePageDisplay();
            showNotification(`Halaman ${currentPage} dari ${pagesPerChapter} (Bab ${currentChapter})`);
        } else {
            showNotification('Ini halaman terakhir bab ini. Lanjut ke bab berikutnya?');
        }
    }

    function previousPage() {
        if (currentPage > 1) {
            currentPage--;
            updatePageDisplay();
            showNotification(`Halaman ${currentPage} dari ${pagesPerChapter} (Bab ${currentChapter})`);
        } else {
            showNotification('Ini halaman pertama bab ini.');
        }
    }

    function nextChapter() {
        if (currentChapter < totalChapters) {
            currentChapter++;
            currentPage = 1;
            fetchAndUpdateChapter();
            showNotification(`Loading Bab ${currentChapter}...`);
        } else {
            showNotification('Ini bab terakhir dari buku ini. Terima kasih telah membaca!');
        }
    }

    function previousChapter() {
        if (currentChapter > 1) {
            currentChapter--;
            currentPage = 1;
            fetchAndUpdateChapter();
            showNotification(`Loading Bab ${currentChapter}...`);
        } else {
            showNotification('Ini bab pertama dari buku ini.');
        }
    }

    function fetchAndUpdateChapter() {
        fetch(`/api/buku/${bookId}/chapter/${currentChapter}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updatePageDisplay(data.content, data.title);
                    showNotification(`Bab ${currentChapter} dimuat`);
                } else {
                    showNotification('Gagal memuat chapter: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Gagal memuat chapter');
            });
    }

    function updatePageDisplay(newContent = null, newTitle = null) {
        // Update chapter header
        const chapterHeader = document.querySelector('.chapter-header');
        if (chapterHeader) {
            if (newTitle) {
                chapterHeader.textContent = newTitle;
            } else if (chapters[currentChapter]) {
                chapterHeader.textContent = `${chapters[currentChapter].title}`;
            } else {
                chapterHeader.textContent = `Halaman ${currentChapter}`;
            }
        }
        
        // Update page content
        const pageContent = document.querySelector('.page-content');
        if (pageContent) {
            // Prioritize newContent (from AJAX), otherwise use chapters object
            if (newContent) {
                pageContent.innerHTML = newContent;
            } else if (chapters[currentChapter] && chapters[currentChapter].content) {
                // Format content from chapters object
                const content = chapters[currentChapter].content;
                // Escape HTML and format into paragraphs
                const div = document.createElement('div');
                div.textContent = content;
                const escapedContent = div.innerHTML;
                
                const formatted = escapedContent.split('\n').map(line => {
                    return line.trim() ? `<p>${line}</p>` : '';
                }).join('');
                pageContent.innerHTML = formatted || '<p style="color: #999;">Konten kosong.</p>';
            } else {
                pageContent.innerHTML = '<p style="color: #999; text-align: center;">Konten tidak tersedia.</p>';
            }
        }
        
        // Update page info
        const pageNav = document.querySelector('.page-navigation');
        if (pageNav) {
            const totalPages = pagesPerChapter;
            const progress = Math.round(((currentChapter - 1) * pagesPerChapter + currentPage) / (totalChapters * pagesPerChapter) * 100);
            pageNav.innerHTML = `
                <div class="page-info">
                    <span>Bab ${currentChapter} - Halaman ${currentPage}-${currentPage + 1}</span>
                    <span class="page-indicator">Progress: ${progress}%</span>
                </div>
                <span style="color: #999;"><?php echo e($buku['judul'] ?? 'Judul Buku'); ?></span>
            `;
        }
        
        // Smooth scroll to top
        document.querySelector('.book-page').scrollIntoView({ behavior: 'smooth' });
    }

    function showNotification(message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
            color: white;
            padding: 16px 28px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
            z-index: 1000;
            font-weight: 600;
            animation: slideDown 0.3s ease;
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    function goToMenu() {
        if (confirm('Apakah Anda yakin ingin meninggalkan halaman baca?')) {
            window.location.href = '<?php echo e(route("index")); ?>';
        }
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideDown {
            from {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
        }
        @keyframes slideUp {
            from {
                transform: translateX(-50%) translateY(0);
                opacity: 1;
            }
            to {
                transform: translateX(-50%) translateY(-100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
</script>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/buku/baca.blade.php ENDPATH**/ ?>