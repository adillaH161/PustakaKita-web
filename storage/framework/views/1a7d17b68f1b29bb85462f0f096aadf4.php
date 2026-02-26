<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PustakaKita</title>
    <link rel="stylesheet" href="<?php echo e(asset('Css/page.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh; margin: 0; padding: 0;">

<div class="container" style="display: flex; flex: 1; flex-direction: row;">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
        </div>

        <ul class="menu">
            <li class="active"><i class="fa-solid fa-house"></i> <a href="<?php echo e(route('index')); ?>" style="color: inherit; text-decoration: none;">Beranda</a></li>
            <?php if(auth()->guard()->check()): ?>
            <li><i class="fa-solid fa-book"></i> <a href="<?php echo e(route('user.buku-saya')); ?>" style="color: inherit; text-decoration: none;">Buku Saya</a></li>
            <li><i class="fa-solid fa-heart"></i> <a href="<?php echo e(route('buku.favorit')); ?>" style="color: inherit; text-decoration: none;">Favorit</a></li>
            <li><i class="fa-solid fa-clock"></i> <a href="<?php echo e(route('user.riwayat-baca')); ?>" style="color: inherit; text-decoration: none;">Riwayat Baca</a></li>
            <li><i class="fa-solid fa-barcode"></i> <a href="<?php echo e(route('user.riwayat-peminjaman')); ?>" style="color: inherit; text-decoration: none;">Peminjaman Buku</a></li>
            <li><i class="fa-solid fa-gear"></i> <a href="<?php echo e(route('user.pengaturan')); ?>" style="color: inherit; text-decoration: none;">Pengaturan</a></li>
            <?php endif; ?>
            <?php if(auth()->guard()->check()): ?>
            <li style="padding: 0; margin-bottom: 12px;">
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="width: 100%; padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; border-radius: 10px; transition: all 0.3s ease; margin: 0;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font-family: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%; font-size: 14px; font-weight: 500; color: #666;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </li>
            <?php else: ?>
            <li><i class="fa-solid fa-right-from-bracket"></i> <a href="<?php echo e(route('login')); ?>" style="color: inherit; text-decoration: none;">Login</a></li>
            <li><i class="fa-solid fa-user-plus"></i> <a href="<?php echo e(route('register')); ?>" style="color: inherit; text-decoration: none;">Register</a></li>
            <?php endif; ?>
        </ul>
    </aside>

    <!-- MAIN -->
    <main class="main" style="flex: 1; display: flex; flex-direction: column;">

        <!-- TOP BAR -->
        <div class="topbar" style="position: relative;">
            <form method="GET" action="<?php echo e(route('search')); ?>" style="flex: 1; display: flex; align-items: center; gap: 8px;">
                <div class="search-box" style="flex: 1;">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" name="q" id="searchInput" placeholder="Cari buku, penulis, atau kategori..." style="width: 100%; border: none; outline: none; background: transparent;">
                </div>
                <button type="submit" style="background: #667eea; color: white; border: none; padding: 8px 16px; border-radius: 8px; cursor: pointer; transition: all 0.3s ease; font-size: 12px; font-weight: 600;">
                    <i class="fa-solid fa-search"></i> Cari
                </button>
            </form>

            <div class="top-icon" style="display: flex; align-items: center; gap: 24px;">
                <div style="position: relative; cursor: pointer;" onclick="toggleNotification()">
                    <i class="fa-regular fa-bell notification-icon" id="notifIcon" style="font-size: 22px; color: #666; transition: all 0.3s ease;"></i>
                    <span id="notif-count" style="position: absolute; top: -8px; right: -8px; background: #ef5350; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: bold; box-shadow: 0 0 8px rgba(239, 83, 80, 0.4); display: none;"></span>
                </div>

                <!-- Notification Panel -->
                <div id="notifPanel" style="position: absolute; top: 70px; right: 20px; background: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15); width: 320px; max-height: 400px; overflow-y: auto; z-index: 999; display: none;">
                    <div style="padding: 16px; border-bottom: 1px solid #eee;">
                        <h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #333;">Notifikasi</h4>
                    </div>
                    <div id="notif-content" style="padding: 12px;">
                        <div style="padding: 12px; text-align: center; color: #999; font-size: 13px;">
                            <i class="fa-solid fa-bell-slash"></i> Tidak ada notifikasi baru
                        </div>
                    </div>
                </div>

                <?php if(auth()->guard()->check()): ?>
                <div style="display: flex; align-items: center; gap: 12px; padding-left: 12px; border-left: 2px solid #f0f0f0;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 16px;">
                        <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                    </div>
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        <span style="font-size: 14px; font-weight: 600; color: #333;"><?php echo e(Auth::user()->name); ?></span>
                        <span style="font-size: 11px; color: #999;"><?php echo e(Auth::user()->email); ?></span>
                    </div>
                </div>
                <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" style="padding: 10px 20px; background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%); color: white; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 13px; transition: all 0.3s ease; box-shadow: 0 2px 10px rgba(46, 139, 87, 0.2);" onmouseover="this.style.boxShadow='0 4px 15px rgba(46, 139, 87, 0.3)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow='0 2px 10px rgba(46, 139, 87, 0.2)'; this.style.transform='translateY(0)';">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- CATEGORIES -->
        <section class="categories">
            <h2>Book Categories</h2>
            <div class="category-list">
                <?php
                    $kategoris = \App\Models\Kategori::all()->take(4);
                ?>
                <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('kategori.buku', $kategori->id)); ?>" class="category" style="text-decoration: none;">
                        <?php echo e($kategori->nama); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('kategori.list')); ?>" class="category-more" style="text-decoration: none; background: transparent; border: 3px solid #f2b36d; display: flex; align-items: center; justify-content: center; width: 90px; height: 90px; border-radius: 50%; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); font-size: 24px; color: #f2b36d; transition: all 0.3s ease;" onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 6px 18px rgba(0, 0, 0, 0.25)'; this.style.color='#e9a550'; this.style.borderColor='#e9a550';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 12px rgba(0, 0, 0, 0.15)'; this.style.color='#f2b36d'; this.style.borderColor='#f2b36d';">
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </section>


        <!-- FOR YOU -->
        <section class="for-you">
            <h2>For You</h2>

            <!-- BARIS 1 (4 buku) -->
            <div class="book-row" style="margin-top: 20px; margin-bottom: 20px;">
                <div class="book-card">
                    <img src="<?php echo e(asset('images/buku2.jpeg')); ?>">
                    <div class="book-info">
                        <h4>Lovers By The Sea</h4>
                        <p>Penulis: Adillazhi</p>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <div class="book-card-footer">
                            <i class="fa-solid fa-eye"></i>
                            <span>2.1K</span>
                        </div>
                        <a href="<?php echo e(route('buku.detail', 1)); ?>" class="btn-baca">Membaca</a>
                    </div>
                </div>

                <div class="book-card">
                    <img src="<?php echo e(asset('images/buku3.jpeg')); ?>">
                    <div class="book-info">
                        <h4>Last Trip</h4>
                        <p>Penulis: Anthony</p>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <div class="book-card-footer">
                            <i class="fa-solid fa-eye"></i>
                            <span>3.5K</span>
                        </div>
                        <a href="<?php echo e(route('buku.detail', 2)); ?>" class="btn-baca">Membaca</a>
                    </div>
                </div>

                <div class="book-card">
                    <img src="<?php echo e(asset('images/buku4.jpeg')); ?>">
                    <div class="book-info">
                        <h4>UTBK SNBT 2028</h4>
                        <p>Penulis: Hendra B</p>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
                        <div class="book-card-footer">
                            <i class="fa-solid fa-eye"></i>
                            <span>1.8K</span>
                        </div>
                        <a href="<?php echo e(route('buku.detail', 3)); ?>" class="btn-baca">Membaca</a>
                    </div>
                </div>

                <div class="book-card">
                    <img src="<?php echo e(asset('images/buku1.jpeg')); ?>">
                    <div class="book-info">
                        <h4>The Adventure</h4>
                        <p>Penulis: Sarah King</p>
                        <div class="rating">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>
                        </div>
                        <div class="book-card-footer">
                            <i class="fa-solid fa-eye"></i>
                            <span>5.2K</span>
                        </div>
                        <a href="<?php echo e(route('buku.detail', 4)); ?>" class="btn-baca">Membaca</a>
                    </div>
                </div>
            </div>

            <!-- BARIS 2 + 3 (3 buku + 3 buku) + TRENDING (RIGHT SIDE) -->
            <div style="display: flex; gap: 20px; margin-bottom: 20px; align-items: flex-start;">
                <div style="display: flex; flex-direction: column; gap: 20px;">
                    <!-- BARIS 2 (3 buku) -->
                    <div class="book-row">
                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku2.jpeg')); ?>">
                            <div class="book-info">
                                <h4>Lovers By The Sea</h4>
                                <p>Penulis: Adillazhi</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>4.8K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 1)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>

                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku1.jpeg')); ?>">
                            <div class="book-info">
                                <h4>Horror Stories</h4>
                                <p>Penulis: Mystery Writer</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-regular fa-star"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>2.3K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 5)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>

                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku3.jpeg')); ?>">
                            <div class="book-info">
                                <h4>UTBK SNBT 2028</h4>
                                <p>Penulis: Hendra B</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                    <i class="fa-regular fa-star"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>6.1K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 3)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>
                    </div>

                    <!-- BARIS 3 (3 buku) -->
                    <div class="book-row">
                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku1.jpeg')); ?>">
                            <div class="book-info">
                                <h4>Mystery Novel</h4>
                                <p>Penulis: Emma Watson</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>3.2K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 6)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>

                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku2.jpeg')); ?>">
                            <div class="book-info">
                                <h4>Love Story</h4>
                                <p>Penulis: Jane Austen</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>4.5K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 7)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>

                        <div class="book-card">
                            <img src="<?php echo e(asset('images/buku3.jpeg')); ?>">
                            <div class="book-info">
                                <h4>Fantasy Quest</h4>
                                <p>Penulis: J.R.R. Tolkien</p>
                                <div class="rating">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <div class="book-card-footer">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>5.8K</span>
                                </div>
                                <a href="<?php echo e(route('buku.detail', 8)); ?>" class="btn-baca">Membaca</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TRENDING SECTION (RIGHT SIDE) -->
                <aside class="trending" style="flex-shrink: 0; width: 280px; max-height: 500px; overflow-y: auto; align-self: flex-start;">
                    <h3>Trending Book 🔥</h3>

                    <div class="trending-list">
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku2.jpeg')); ?>">
                            <div>
                                <h5>Lovers By The Sea</h5>
                                <p>Adillazhi</p>
                                <span>★★★★½</span>
                            </div>
                        </div>
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku3.jpeg')); ?>">
                            <div>
                                <h5>The Dragon's Crown</h5>
                                <p>Christopher Nolan</p>
                                <span>★★★★</span>
                            </div>
                        </div>
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku4.jpeg')); ?>">
                            <div>
                                <h5>UTBK SNBT 2028</h5>
                                <p>Hendra B</p>
                                <span>★★★★½</span>
                            </div>
                        </div>
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku1.jpeg')); ?>">
                            <div>
                                <h5>Last Trip</h5>
                                <p>Anthony</p>
                                <span>★★★★★</span>
                            </div>
                        </div>
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku2.jpeg')); ?>">
                            <div>
                                <h5>Heart's Melody</h5>
                                <p>Lisa Palmer</p>
                                <span>★★★★</span>
                            </div>
                        </div>
                        <div class="trending-item">
                            <img src="<?php echo e(asset('images/buku3.jpeg')); ?>">
                            <div>
                                <h5>The Hidden Secret</h5>
                                <p>Agatha Chen</p>
                                <span>★★★★★</span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>

        </section>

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
                <p style="font-size: 11px; color: #999; margin-top: 5px;">Dibuat dengan <i class="fa-solid fa-heart" style="color: #e74c3c;"></i> untuk para pecinta buku</p>
            </div>
        </div>
    </footer>

    <script>
        // Get all books data
        const allBooks = document.querySelectorAll('.book-card');

        function toggleNotification() {
            const panel = document.getElementById('notifPanel');
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        }

        // Close notification panel when clicking outside
        document.addEventListener('click', function(event) {
            const notifPanel = document.getElementById('notifPanel');
            const notifIcon = document.querySelector('.notification-icon');
            
            if (!notifPanel.contains(event.target) && !notifIcon.contains(event.target)) {
                notifPanel.style.display = 'none';
            }
        });

        // Show sample notification on page load if user is authenticated
        <?php if(auth()->guard()->check()): ?>
        window.addEventListener('load', function() {
            // Show notification indicator
            document.getElementById('notif-count').style.display = 'flex';
            document.getElementById('notif-count').textContent = '1';
            document.querySelector('.notification-icon').classList.add('has-notif');
            
            // Add sample notification
            setTimeout(function() {
                const notifContent = document.getElementById('notif-content');
                notifContent.innerHTML = '<div style="padding: 12px; border-bottom: 1px solid #eee; display: flex; gap: 12px;"><div><i class="fa-solid fa-circle-check" style="color: #2e8b57; font-size: 18px;"></i></div><div style="flex: 1;"><p style="margin: 0; font-size: 13px; font-weight: 600; color: #333;">Selamat datang!</p><p style="margin: 4px 0 0; font-size: 12px; color: #666;">Jelajahi ribuan koleksi buku digital</p></div></div>';
            }, 500);
        });
        <?php endif; ?>
    </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/index.blade.php ENDPATH**/ ?>