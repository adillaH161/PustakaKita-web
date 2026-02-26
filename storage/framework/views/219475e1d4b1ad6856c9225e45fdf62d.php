<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="app-url" content="<?php echo e(config('app.url')); ?>">
    <meta name="base-url" content="<?php echo e(request()->getBaseUrl()); ?>">
    <title><?php echo e($buku['judul']); ?> - PustakaKita</title>
    <link rel="stylesheet" href="<?php echo e(asset('Css/page.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background: #f6f7f6;
        }

        .detail-container {
            display: flex;
            min-height: 100vh;
        }

        .detail-main {
            flex: 1;
            padding: 40px;
        }

        .buku-header {
            display: flex;
            gap: 40px;
            margin-bottom: 40px;
        }

        .buku-cover {
            flex-shrink: 0;
        }

        .buku-cover img {
            width: 250px;
            height: 350px;
            border-radius: 12px;
            object-fit: cover;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        .buku-info {
            flex: 1;
        }

        .buku-info h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .buku-penulis {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
        }

        .buku-rating {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .buku-rating .stars {
            display: flex;
            gap: 3px;
        }

        .buku-rating .stars i {
            color: #F4B400;
            font-size: 16px;
        }

        .buku-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 2px solid #eee;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 700;
            color: #2e8b57;
        }

        .stat-label {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
            border: none;
            padding: 14px 32px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            box-shadow: 0 4px 15px rgba(46, 139, 87, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(46, 139, 87, 0.4);
        }

        .btn-primary:active {
            transform: translateY(-1px);
        }

        .btn-primary i {
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .btn-like {
            background: linear-gradient(135deg, #ffffff 0%, #f9f9f9 100%);
            border: 2px solid #f2b36d;
            color: #f2b36d;
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            box-shadow: 0 2px 10px rgba(242, 179, 109, 0.15);
        }

        .btn-like:hover {
            background: linear-gradient(135deg, #f2b36d 0%, #e9a550 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(242, 179, 109, 0.35);
        }

        .btn-like:active {
            transform: translateY(0);
        }

        .btn-like.liked {
            background: linear-gradient(135deg, #f2b36d 0%, #e9a550 100%);
            color: #ffffff;
            border-color: #e9a550;
        }

        .btn-like i {
            font-size: 16px;
            display: flex;
            align-items: center;
        }

        .sinopsis {
            margin-bottom: 50px;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #2e8b57;
            background: #fafafa;
            max-width: 600px;
        }

        .sinopsis h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
        }

        .sinopsis-content {
            max-height: 180px;
            overflow: hidden;
            transition: max-height 0.3s ease-out;
        }

        .sinopsis-content.expanded {
            max-height: none;
            overflow: visible;
        }

        .sinopsis p {
            font-size: 14px;
            line-height: 1.7;
            color: #555;
            text-align: justify;
            margin: 0;
        }

        .sinopsis-toggle {
            display: inline-block;
            background: none;
            border: none;
            color: #2e8b57;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            padding: 8px 0;
            margin-top: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sinopsis-toggle:hover {
            color: #1e5a3f;
            text-decoration: underline;
        }

        /* ULASAN SECTION */
        .ulasan-section {
            margin-top: 50px;
        }

        .ulasan-section h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-ulasan {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
            resize: vertical;
            min-height: 100px;
        }

        .rating-input {
            display: flex;
            gap: 10px;
        }

        .rating-input i {
            font-size: 24px;
            color: #ddd;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .rating-input i:hover,
        .rating-input i.active {
            color: #F4B400;
            transform: scale(1.2);
        }

        .form-group button {
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            color: #ffffff;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-group button:hover {
            opacity: 0.9;
        }

        .ulasan-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .ulasan-item {
            background: #ffffff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .ulasan-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
        }

        .ulasan-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .ulasan-meta {
            flex: 1;
        }

        .ulasan-nama {
            font-weight: 700;
            font-size: 13px;
        }

        .ulasan-tanggal {
            font-size: 11px;
            color: #999;
            margin-top: 2px;
        }

        .ulasan-rating {
            display: flex;
            gap: 2px;
        }

        .ulasan-rating i {
            color: #F4B400;
            font-size: 12px;
        }

        .ulasan-teks {
            font-size: 13px;
            line-height: 1.6;
            color: #555;
            margin-bottom: 12px;
        }

        .ulasan-actions {
            display: flex;
            gap: 15px;
        }

        .btn-helpful {
            background: #f0f0f0;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-helpful:hover {
            background: #e0e0e0;
        }

        .btn-helpful.liked {
            background: #2e8b57;
            color: #ffffff;
        }

        .btn-unlike {
            background: #f0f0f0;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-unlike:hover {
            background: #e0e0e0;
        }

        .btn-reply {
            background: #f0f0f0;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 11px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-reply:hover {
            background: #e0e0e0;
        }

        .reply-form {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .replies-list {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .btn-unlike.liked {
            background: #2e8b57;
            color: #ffffff;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 30px;
            color: #2e8b57;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            gap: 12px;
        }
    </style>
</head>
<body>
<div class="detail-container">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">
            <img src="<?php echo e(asset('images/logo.png')); ?>" alt="PustakaKita">
        </div>

        <ul class="menu">
            <li><a href="<?php echo e(route('index')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-house"></i> Beranda</a></li>
            <?php if(auth()->guard()->check()): ?>
            <li><a href="<?php echo e(route('user.buku-saya')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-book"></i> Buku Saya</a></li>
            <li><a href="<?php echo e(route('buku.favorit')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-heart"></i> Favorit</a></li>
            <li><a href="<?php echo e(route('user.riwayat-baca')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-clock"></i> Riwayat Baca</a></li>
            <li><a href="<?php echo e(route('user.pengaturan')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-gear"></i> Pengaturan</a></li>
            <li style="padding: 0; margin-bottom: 12px;">
                <form action="<?php echo e(route('logout')); ?>" method="POST" style="width: 100%; padding: 14px 16px; display: flex; align-items: center; gap: 10px; cursor: pointer; border-radius: 10px; transition: all 0.3s ease; margin: 0;" onmouseover="this.style.background='#f0f0f0'" onmouseout="this.style.background='transparent'">
                    <?php echo csrf_field(); ?>
                    <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font-family: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%; font-size: 14px; font-weight: 500; color: #666;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
                </form>
            </li>
            <?php else: ?>
            <li><a href="<?php echo e(route('login')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-sign-in-alt"></i> Login</a></li>
            <li><a href="<?php echo e(route('register')); ?>" style="color: inherit; text-decoration: none; display: flex; align-items: center; gap: 10px; width: 100%;"><i class="fa-solid fa-user-plus"></i> Daftar</a></li>
            <?php endif; ?>
        </ul>
    </aside>

    <!-- DETAIL CONTENT -->
    <div class="detail-main">
        <a href="<?php echo e(route('index')); ?>" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        <!-- HEADER BUKU -->
        <div class="buku-header">
            <div class="buku-cover">
                <img src="<?php echo e(asset($buku['image'])); ?>" alt="<?php echo e($buku['judul']); ?>">
            </div>

            <div class="buku-info">
                <h1><?php echo e($buku['judul']); ?></h1>
                <p class="buku-penulis">Oleh <strong><?php echo e($buku['penulis']); ?></strong></p>

                <div class="buku-rating">
                    <div class="stars">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $buku['rating']): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php elseif($i - $buku['rating'] < 1): ?>
                                <i class="fa-solid fa-star-half-stroke"></i>
                            <?php else: ?>
                                <i class="fa-regular fa-star"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <span><?php echo e($buku['rating']); ?>/5 - <?php echo e($totalUlasan ?? 0); ?> ulasan</span>
                </div>

                <div class="buku-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo e(number_format($buku['views'])); ?></div>
                        <div class="stat-label">Pembaca</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo e($buku['kategori']); ?></div>
                        <div class="stat-label">Kategori</div>
                    </div>
                </div>

                <div class="btn-group">
                    <a href="<?php echo e(route('buku.read', $buku['id'])); ?>" class="btn-primary" style="text-decoration: none;">
                        <i class="fa-solid fa-book-open"></i> Mulai Membaca
                    </a>
                    <?php if(auth()->guard()->check()): ?>
                    <button class="btn-primary" onclick="pinjamBuku(<?php echo e($buku['id']); ?>)">
                        <i class="fa-solid fa-handshake"></i> <span id="pinjam-text">Pinjam Buku</span>
                    </button>
                    <?php endif; ?>
                    <button class="btn-like" id="btn-like-<?php echo e($buku['id']); ?>" onclick="toggleLike(<?php echo e($buku['id']); ?>)">
                        <i class="fa-regular fa-heart" id="like-icon-<?php echo e($buku['id']); ?>"></i> <span id="like-text-<?php echo e($buku['id']); ?>">Tambah ke Favorit</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- SINOPSIS -->
        <div class="sinopsis">
            <h3>Sinopsis</h3>
            <div class="sinopsis-content" id="sinopsisContent">
                <p><?php echo e($buku['sinopsis']); ?></p>
            </div>
            <button class="sinopsis-toggle" id="sinopsisToggle" onclick="toggleSinopsis()" style="display: none;">
                <span id="toggleText">Selengkapnya</span> <i class="fa-solid fa-chevron-down" style="margin-left: 5px; font-size: 11px;"></i>
            </button>
        </div>

        <!-- ULASAN SECTION -->
        <div class="ulasan-section">
            <h3><i class="fa-solid fa-comments"></i> Ulasan Pembaca</h3>

            <?php if(session('success')): ?>
                <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH ULASAN -->
            <?php if(auth()->guard()->check()): ?>
            <div class="form-ulasan">
                <h4 style="margin-bottom: 15px;">Tulis Ulasan Anda</h4>
                <div id="ulasan-success-msg" style="display: none; background: #d4edda; color: #155724; padding: 12px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #28a745;">
                    Ulasan berhasil ditambahkan!
                </div>
                <form onsubmit="submitUlasan(event, <?php echo e($buku['id']); ?>)" style="margin-top: 15px;">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label>Rating</label>
                        <div class="rating-input">
                            <i class="fa-solid fa-star" onclick="setRating(1)"></i>
                            <i class="fa-solid fa-star" onclick="setRating(2)"></i>
                            <i class="fa-solid fa-star" onclick="setRating(3)"></i>
                            <i class="fa-solid fa-star" onclick="setRating(4)"></i>
                            <i class="fa-solid fa-star" onclick="setRating(5)"></i>
                        </div>
                        <input type="hidden" name="rating" id="rating-value" value="0">
                        <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: red; font-size: 12px;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label for="ulasan-teks">Ulasan Anda</label>
                        <textarea id="ulasan-teks" name="teks" placeholder="Bagikan pengalaman Anda membaca buku ini..."><?php echo e(old('teks')); ?></textarea>
                        <?php $__errorArgs = ['teks'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span style="color: red; font-size: 12px;"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <button type="submit">
                            <i class="fa-solid fa-paper-plane"></i> Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <div style="background: #e7f3ff; color: #0066cc; padding: 15px; border-radius: 8px; margin-bottom: 20px; border-left: 4px solid #0066cc;">
                <i class="fa-solid fa-info-circle"></i> 
                <a href="<?php echo e(route('login')); ?>" style="color: #0066cc; text-decoration: underline; font-weight: 600;">Login</a> 
                untuk menambahkan ulasan
            </div>
            <?php endif; ?>

            <!-- DAFTAR ULASAN -->
            <div class="ulasan-list">
                <?php $__empty_1 = true; $__currentLoopData = $ulasan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="ulasan-item">
                        <div class="ulasan-header">
                            <img src="<?php echo e($u['avatar']); ?>" alt="<?php echo e($u['nama']); ?>" class="ulasan-avatar">
                            <div class="ulasan-meta">
                                <div class="ulasan-nama"><?php echo e($u['nama']); ?></div>
                                <div class="ulasan-tanggal"><?php echo e($u['tanggal']); ?></div>
                            </div>
                        </div>

                        <div class="ulasan-rating">
                            <?php for($i = 0; $i < $u['rating']; $i++): ?>
                                <i class="fa-solid fa-star"></i>
                            <?php endfor; ?>
                            <?php for($i = $u['rating']; $i < 5; $i++): ?>
                                <i class="fa-regular fa-star"></i>
                            <?php endfor; ?>
                        </div>

                        <p class="ulasan-teks"><?php echo e($u['teks']); ?></p>

                        <div class="ulasan-actions">
                            <button class="btn-helpful <?php echo e($u['is_liked'] ? 'liked' : ''); ?>" 
                                    onclick="toggleLikeUlasan(<?php echo e($u['id']); ?>, this)"
                                    data-ulasan-id="<?php echo e($u['id']); ?>">
                                <i class="fa-solid fa-thumbs-up"></i>
                                <span id="like-count-<?php echo e($u['id']); ?>"><?php echo e($u['likes']); ?></span>
                            </button>
                            <button class="btn-reply" onclick="toggleReplyForm(<?php echo e($u['id']); ?>)">
                                <i class="fa-solid fa-reply"></i> Balas
                            </button>
                            <?php if(auth()->guard()->check()): ?>
                            <?php if(Auth::id() == $u['user_id']): ?>
                            <button class="btn-edit" onclick="toggleEditForm(<?php echo e($u['id']); ?>)" style="background: #ff9800; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 14px; margin-left: auto;">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                            <?php endif; ?>
                            <?php if(Auth::user()?->role === 'admin'): ?>
                            <button class="btn-delete" onclick="deleteUlasan(<?php echo e($u['id']); ?>)" style="background: #f44336; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 14px;">
                                <i class="fa-solid fa-trash"></i> Hapus
                            </button>
                            <?php endif; ?>
                            <?php endif; ?>
                        </div>

                        <!-- EDIT FORM -->
                        <div id="edit-form-<?php echo e($u['id']); ?>" class="edit-form" style="display: none; margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                            <form onsubmit="submitEditUlasan(event, <?php echo e($u['id']); ?>)">
                                <?php echo csrf_field(); ?>
                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Rating</label>
                                    <div class="rating-edit-container" style="display: flex; gap: 5px;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="fa-solid fa-star rating-edit-star" data-value="<?php echo e($i); ?>" style="font-size: 24px; cursor: pointer; color: #ccc;" onclick="setEditRating(<?php echo e($u['id']); ?>, <?php echo e($i); ?>)" data-ulasan="<?php echo e($u['id']); ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <input type="hidden" id="edit-rating-<?php echo e($u['id']); ?>" value="<?php echo e($u['rating']); ?>">
                                </div>
                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Ulasan</label>
                                    <textarea id="edit-teks-<?php echo e($u['id']); ?>" name="teks" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: none;" rows="3" required><?php echo e($u['teks']); ?></textarea>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" class="btn-submit-edit" style="padding: 10px 20px; background: #1a3a3a; color: white; border: none; border-radius: 6px; cursor: pointer;">Simpan</button>
                                    <button type="button" class="btn-cancel-edit" onclick="toggleEditForm(<?php echo e($u['id']); ?>)" style="padding: 10px 20px; background: #ccc; color: #333; border: none; border-radius: 6px; cursor: pointer;">Batal</button>
                                </div>
                            </form>
                        </div>

                        <!-- REPLY FORM -->
                        <div id="reply-form-<?php echo e($u['id']); ?>" class="reply-form" style="display: none; margin-top: 15px;">
                            <?php if(auth()->guard()->check()): ?>
                            <form onsubmit="sendReply(event, <?php echo e($u['id']); ?>)">
                                <?php echo csrf_field(); ?>
                                <div style="display: flex; gap: 10px; align-items: flex-end;">
                                    <textarea name="teks" placeholder="Tulis balasan..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: none;" rows="2" required></textarea>
                                    <button type="submit" class="btn-submit-reply" style="padding: 10px 20px; background: #1a3a3a; color: white; border: none; border-radius: 6px; cursor: pointer;">Kirim</button>
                                </div>
                            </form>
                            <?php else: ?>
                            <div style="background: #e7f3ff; color: #0066cc; padding: 10px; border-radius: 6px; font-size: 14px;">
                                <a href="<?php echo e(route('login')); ?>" style="color: #0066cc; text-decoration: underline;">Login</a> untuk membalas
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- DAFTAR REPLY -->
                        <?php if(!empty($u['replies'])): ?>
                        <div id="replies-<?php echo e($u['id']); ?>" class="replies-list" style="margin-top: 15px; padding-left: 40px; border-left: 2px solid #ddd;">
                            <?php $__currentLoopData = $u['replies']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="reply-item" style="margin-bottom: 15px; padding: 10px; background: #f9f9f9; border-radius: 6px;">
                                <div class="ulasan-header">
                                    <img src="<?php echo e($reply['avatar']); ?>" alt="<?php echo e($reply['nama']); ?>" class="ulasan-avatar" style="width: 32px; height: 32px;">
                                    <div class="ulasan-meta">
                                        <div class="ulasan-nama" style="font-size: 14px;"><?php echo e($reply['nama']); ?></div>
                                        <div class="ulasan-tanggal" style="font-size: 12px;"><?php echo e($reply['tanggal']); ?></div>
                                    </div>
                                </div>
                                <p class="ulasan-teks" style="margin: 10px 0; font-size: 14px;"><?php echo e($reply['teks']); ?></p>
                                <div class="ulasan-actions">
                                    <button class="btn-helpful <?php echo e($reply['is_liked'] ? 'liked' : ''); ?>" 
                                            onclick="toggleLikeUlasan(<?php echo e($reply['id']); ?>, this)"
                                            data-ulasan-id="<?php echo e($reply['id']); ?>">
                                        <i class="fa-solid fa-thumbs-up"></i>
                                        <span id="like-count-<?php echo e($reply['id']); ?>"><?php echo e($reply['likes']); ?></span>
                                    </button>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p style="text-align: center; color: #999; padding: 30px;">Belum ada ulasan. Jadilah yang pertama!</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    let currentRating = 0;

    function setRating(rating) {
        currentRating = parseInt(rating);
        document.getElementById('rating-value').value = parseInt(rating);
        
        const stars = document.querySelectorAll('.rating-input i');
        stars.forEach((star, index) => {
            if (index < parseInt(rating)) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }

    function toggleHelpful(button) {
        button.classList.toggle('liked');
    }

    function toggleLikeUlasan(ulasanId, button) {
        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const formData = new FormData();
        formData.append('_token', csrfToken);
        
        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const apiUrl = baseUrl + `/ulasan/${ulasanId}/like`;
        
        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '<?php echo e(route("login")); ?>';
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                button.classList.toggle('liked');
                document.getElementById('like-count-' + ulasanId).textContent = data.likes;
            }
        })
        .catch(error => console.error('Error:', error));
    }

    function toggleReplyForm(ulasanId) {
        const form = document.getElementById('reply-form-' + ulasanId);
        if (form) {
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }
    }

    function sendReply(event, ulasanId) {
        event.preventDefault();
        const textarea = event.target.querySelector('textarea');
        const teks = textarea.value.trim();

        if (!teks) {
            alert('Balasan tidak boleh kosong');
            return;
        }

        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('teks', teks);

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const apiUrl = baseUrl + `/ulasan/${ulasanId}/reply`;

        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data && data.success) {
                // Create reply HTML
                let repliesContainer = document.getElementById('replies-' + ulasanId);
                if (!repliesContainer) {
                    const ulasanItem = event.target.closest('.ulasan-item');
                    repliesContainer = document.createElement('div');
                    repliesContainer.id = 'replies-' + ulasanId;
                    repliesContainer.className = 'replies-list';
                    repliesContainer.style.marginTop = '15px';
                    repliesContainer.style.paddingLeft = '40px';
                    repliesContainer.style.borderLeft = '2px solid #ddd';
                    ulasanItem.appendChild(repliesContainer);
                }

                const replyHtml = `
                    <div class="reply-item" style="margin-bottom: 15px; padding: 10px; background: #f9f9f9; border-radius: 6px;">
                        <div class="ulasan-header">
                            <img src="${data.reply.avatar}" alt="${data.reply.nama}" class="ulasan-avatar" style="width: 32px; height: 32px;">
                            <div class="ulasan-meta">
                                <div class="ulasan-nama" style="font-size: 14px;">${data.reply.nama}</div>
                                <div class="ulasan-tanggal" style="font-size: 12px;">baru saja</div>
                            </div>
                        </div>
                        <p class="ulasan-teks" style="margin: 10px 0; font-size: 14px;">${data.reply.teks}</p>
                        <div class="ulasan-actions">
                            <button class="btn-helpful" onclick="toggleLikeUlasan(${data.reply.id}, this)" data-ulasan-id="${data.reply.id}">
                                <i class="fa-solid fa-thumbs-up"></i>
                                <span id="like-count-${data.reply.id}">0</span>
                            </button>
                        </div>
                    </div>
                `;

                repliesContainer.insertAdjacentHTML('beforeend', replyHtml);
                textarea.value = '';
                document.getElementById('reply-form-' + ulasanId).style.display = 'none';
                } else {
                    alert(data?.message || 'Gagal mengirim balasan');
                }
            } catch (e) {
                console.error('Parse error:', e, 'Response:', text);
                alert('Terjadi kesalahan: ' + text);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat mengirim balasan');
        });
    }

</script>

<script>
    function toggleEditForm(ulasanId) {
        const editForm = document.getElementById('edit-form-' + ulasanId);
        if (editForm) {
            editForm.style.display = editForm.style.display === 'none' ? 'block' : 'none';
            if (editForm.style.display === 'block') {
                // Update star rating display
                const rating = document.getElementById('edit-rating-' + ulasanId)?.value || 0;
                updateEditStarDisplay(ulasanId, rating);
            }
        }
    }

    function setEditRating(ulasanId, value) {
        document.getElementById('edit-rating-' + ulasanId).value = value;
        updateEditStarDisplay(ulasanId, value);
    }

    function updateEditStarDisplay(ulasanId, rating) {
        const stars = document.querySelectorAll('#edit-form-' + ulasanId + ' .rating-edit-star');
        stars.forEach((star, index) => {
            if (index < rating) {
                star.style.color = '#ff9800';
            } else {
                star.style.color = '#ccc';
            }
        });
    }

    function submitEditUlasan(event, ulasanId) {
        event.preventDefault();

        const rating = parseInt(document.getElementById('edit-rating-' + ulasanId)?.value);
        const teks = document.getElementById('edit-teks-' + ulasanId)?.value.trim();

        if (!rating || rating === 0) {
            alert('Pilih rating terlebih dahulu');
            return;
        }

        if (!teks) {
            alert('Ulasan tidak boleh kosong');
            return;
        }

        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('rating', rating);
        formData.append('teks', teks);

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const apiUrl = baseUrl + `/ulasan/${ulasanId}/edit`;

        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                if (data && data.success) {
                    // Update ulasan text
                    const ulasanItem = document.getElementById('edit-form-' + ulasanId).closest('.ulasan-item');
                    const texElement = ulasanItem.querySelector('.ulasan-teks');
                    const ratingElement = ulasanItem.querySelector('.ulasan-rating');
                    const tanggalElement = ulasanItem.querySelector('.ulasan-tanggal');

                    if (texElement) texElement.textContent = data.ulasan.teks;
                    if (tanggalElement) tanggalElement.textContent = data.ulasan.tanggal;

                    // Update rating stars
                    if (ratingElement) {
                        let starsHtml = '';
                        const ratingValue = parseInt(data.ulasan.rating);
                        for (let i = 0; i < ratingValue; i++) {
                            starsHtml += '<i class="fa-solid fa-star"></i>';
                        }
                        for (let i = ratingValue; i < 5; i++) {
                            starsHtml += '<i class="fa-regular fa-star"></i>';
                        }
                        ratingElement.innerHTML = starsHtml;
                    }

                    // Hide edit form
                    toggleEditForm(ulasanId);

                    // Show success message
                    alert('Ulasan berhasil diperbarui!');
                } else {
                    alert(data?.message || 'Gagal memperbarui ulasan');
                }
            } catch (e) {
                console.error('Parse error:', e, 'Response:', text);
                alert('Terjadi kesalahan: ' + text);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memperbarui ulasan');
        });
    }

    function deleteUlasan(ulasanId) {
        if (!confirm('Yakin ingin menghapus ulasan ini?')) {
            return;
        }

        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        const formData = new FormData();
        formData.append('_token', csrfToken);

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const apiUrl = baseUrl + `/ulasan/${ulasanId}/delete`;

        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data && data.success) {
                // Remove ulasan from DOM - find the closest ulasan-item by looking up from any child
                const editForm = document.getElementById('edit-form-' + ulasanId);
                if (editForm) {
                    const ulasanItem = editForm.closest('.ulasan-item');
                    if (ulasanItem) {
                        ulasanItem.remove();
                    }
                }
                alert('Ulasan berhasil dihapus!');
            } else {
                alert(data?.message || 'Gagal menghapus ulasan');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus ulasan');
        });
    }

    function toggleLike(bookId) {
        const btn = document.getElementById(`btn-like-${bookId}`);
        const icon = document.getElementById(`like-icon-${bookId}`);
        const text = document.getElementById(`like-text-${bookId}`);
        
        const isLiked = btn.classList.contains('liked');
        
        fetch('/buku/toggle-like', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                buku_id: bookId,
                action: isLiked ? 'unlike' : 'like'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (!isLiked) {
                    btn.classList.add('liked');
                    icon.classList.remove('fa-regular');
                    icon.classList.add('fa-solid');
                    icon.style.color = '#ef5350';
                    text.textContent = 'Sudah di Favorit';
                    showNotification('Berhasil ditambahkan ke favorit!', 'success');
                } else {
                    btn.classList.remove('liked');
                    icon.classList.add('fa-regular');
                    icon.classList.remove('fa-solid');
                    icon.style.color = '';
                    text.textContent = 'Tambah ke Favorit';
                    showNotification('Berhasil dihapus dari favorit!', 'success');
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan!', 'error');
        });
    }

    function toggleHelpful(btn) {
        btn.classList.toggle('liked');
        const countSpan = btn.querySelector('span');
        let count = parseInt(countSpan.textContent);
        if (btn.classList.contains('liked')) {
            count++;
        } else {
            count--;
        }
        countSpan.textContent = count;
    }

    // Initialize favorite button state on page load
    window.addEventListener('DOMContentLoaded', function() {
        const bookId = <?php echo e($buku['id'] ?? 0); ?>;
        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        
        // Check if book is in favorites
        fetch(baseUrl + '/api/get-favorites', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data && data.data.favorites) {
                const favorites = data.data.favorites;
                if (favorites.includes(bookId)) {
                    // Book is already favorited
                    const btn = document.getElementById(`btn-like-${bookId}`);
                    const icon = document.getElementById(`like-icon-${bookId}`);
                    const text = document.getElementById(`like-text-${bookId}`);
                    
                    if (btn) {
                        btn.classList.add('liked');
                        icon.classList.remove('fa-regular');
                        icon.classList.add('fa-solid');
                        icon.style.color = '#ef5350';
                        text.textContent = 'Sudah di Favorit';
                    }
                }
            }
        })
        .catch(error => {
            console.error('Error loading favorites:', error);
        });
    });

    function showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <div class="notification-content">
                <i class="fas fa-check-circle notification-icon"></i>
                <span class="notification-message">${message}</span>
            </div>
        `;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }

    let selectedBookId = null;

    function pinjamBuku(bookId) {
        selectedBookId = bookId;
        document.getElementById('pinjamModal').style.display = 'flex';
    }

    function closePinjamModal() {
        document.getElementById('pinjamModal').style.display = 'none';
        document.getElementById('durasiPinjam').value = '7';
    }

    function submitPinjam() {
        const durasi = parseInt(document.getElementById('durasiPinjam').value);
        if (!durasi || durasi < 1) {
            showNotification('Durasi harus minimal 1 hari', 'error');
            return;
        }

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const url = baseUrl + `/buku/${selectedBookId}/pinjam`;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ durasi: durasi })
        })
        .then(response => {
            if (response.status === 401) {
                window.location.href = '<?php echo e(route("login")); ?>';
                return;
            }
            return response.json();
        })
        .then(data => {
            if (data && data.success) {
                showNotification(data.message, 'success');
                document.getElementById('pinjam-text').textContent = 'Sudah Dipinjam';
                closePinjamModal();
                
                // Tampilkan pop-up bukti peminjaman
                if (data.bukti_peminjaman) {
                    showBuktiPeminjaman(data.bukti_peminjaman);
                }
            } else if (data && !data.success) {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan!', 'error');
        });
    }

    function showBuktiPeminjaman(data) {
        // Hitung tanggal kembali
        const tanggalPinjam = new Date(data.tanggal_pinjam);
        const tanggalKembali = new Date(tanggalPinjam);
        tanggalKembali.setDate(tanggalKembali.getDate() + data.durasi);
        
        const formatTanggal = (date) => {
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            return date.toLocaleDateString('id-ID', options);
        };

        document.getElementById('buktiPeminjamanContainer').innerHTML = `
            <div style="background: white; border-radius: 12px; padding: 30px; max-width: 500px; width: 90%; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); animation: slideUp 0.3s ease-out;">
                <button onclick="closeBuktiPeminjaman()" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
                
                <div style="text-align: center; margin-bottom: 25px;">
                    <div style="
                        width: 80px;
                        height: 80px;
                        background: linear-gradient(135deg, #2e8b57 0%, #1a5a3f 100%);
                        border-radius: 50%;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        margin: 0 auto 15px;
                        animation: scaleIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
                        box-shadow: 0 4px 20px rgba(46, 139, 87, 0.3);
                    ">
                        <i class="fas fa-check" style="color: white; font-size: 40px; animation: checkmark 0.6s ease-out 0.3s both;"></i>
                    </div>
                    <h2 style="margin: 0; font-size: 22px; color: #2e8b57; font-weight: 700;">Peminjaman Berhasil!</h2>
                </div>

                <div style="background: #f5f5f5; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
                    <h3 style="margin: 0 0 15px 0; font-size: 14px; color: #999; text-transform: uppercase; letter-spacing: 1px;">📚 Bukti Peminjaman</h3>
                    
                    <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                        <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Nomor Peminjaman</div>
                        <div style="font-size: 16px; font-weight: 700; color: #1a3a3a;">${data.no_peminjaman}</div>
                    </div>

                    <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                        <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Judul Buku</div>
                        <div style="font-size: 15px; font-weight: 600; color: #1a3a3a;">${data.judul_buku}</div>
                    </div>

                    <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                        <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Penulis</div>
                        <div style="font-size: 14px; color: #555;">${data.penulis}</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #e0e0e0;">
                        <div>
                            <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Tanggal Pinjam</div>
                            <div style="font-size: 13px; font-weight: 600; color: #1a3a3a;">${formatTanggal(tanggalPinjam)}</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Tanggal Kembali</div>
                            <div style="font-size: 13px; font-weight: 600; color: #2e8b57;">${formatTanggal(tanggalKembali)}</div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Durasi</div>
                            <div style="font-size: 14px; font-weight: 600; color: #1a3a3a;">${data.durasi} hari</div>
                        </div>
                        <div>
                            <div style="font-size: 12px; color: #999; margin-bottom: 4px;">Status</div>
                            <div style="font-size: 14px; font-weight: 600; color: #2e8b57; background: rgba(46, 139, 87, 0.1); padding: 4px 8px; border-radius: 4px; display: inline-block;">Aktif</div>
                        </div>
                    </div>
                </div>

                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; color: #856404;">
                    <i class="fas fa-exclamation-triangle" style="color: #ffc107; margin-right: 8px;"></i>
                    <strong>Perhatian:</strong> Kembalikan buku sebelum tanggal jatuh tempo untuk menghindari denda keterlambatan.
                </div>

                <div style="display: flex; gap: 10px;">
                    <button onclick="closeBuktiPeminjaman()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'">
                        Tutup
                    </button>
                    <button onclick="printBuktiPeminjaman()" style="flex: 1; padding: 12px; border: none; border-radius: 8px; background: #2e8b57; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#237d42'" onmouseout="this.style.background='#2e8b57'">
                        <i class="fas fa-print" style="margin-right: 6px;"></i> Cetak
                    </button>
                </div>
            </div>
        `;
        document.getElementById('buktiPeminjamanModal').style.display = 'flex';
    }

    function closeBuktiPeminjaman() {
        document.getElementById('buktiPeminjamanModal').style.display = 'none';
    }

    function printBuktiPeminjaman() {
        window.print();
    }

    function submitUlasan(event, bukuId) {
        event.preventDefault();
        
        const rating = parseInt(document.getElementById('rating-value').value);
        const teks = document.getElementById('ulasan-teks').value.trim();
        
        console.log('Rating value from input:', document.getElementById('rating-value').value);
        console.log('Rating parsed:', rating, 'Type:', typeof rating);
        
        if (!rating || rating === 0) {
            alert('Pilih rating terlebih dahulu');
            return;
        }
        
        if (!teks) {
            alert('Ulasan tidak boleh kosong');
            return;
        }

        const csrfToken = document.querySelector('input[name="_token"]')?.value;
        if (!csrfToken) {
            alert('CSRF token tidak ditemukan');
            return;
        }

        const formData = new FormData();
        formData.append('_token', csrfToken);
        formData.append('rating', rating);
        formData.append('teks', teks);

        console.log('Form data being sent - Rating:', rating, 'Text:', teks);

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const apiUrl = baseUrl + `/buku/${bukuId}/ulasan`;
        
        fetch(apiUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(text => {
            try {
                const data = JSON.parse(text);
                console.log('Server response:', data);
                if (data && data.success) {
                    console.log('Rating to display:', data.ulasan.rating, 'type:', typeof data.ulasan.rating);
                // Reset form
                document.getElementById('rating-value').value = '0';
                document.getElementById('ulasan-teks').value = '';
                document.querySelectorAll('.rating-input i').forEach(star => {
                    star.classList.remove('active');
                });

                // Show success message
                const successMsg = document.getElementById('ulasan-success-msg');
                successMsg.style.display = 'block';
                setTimeout(() => {
                    successMsg.style.display = 'none';
                }, 3000);

                // Add ulasan ke list
                const ulasanList = document.querySelector('.ulasan-list');
                const newUlasanHtml = `
                    <div class="ulasan-item">
                        <div class="ulasan-header">
                            <img src="${data.ulasan.avatar}" alt="${data.ulasan.nama}" class="ulasan-avatar">
                            <div class="ulasan-meta">
                                <div class="ulasan-nama">${data.ulasan.nama}</div>
                                <div class="ulasan-tanggal">baru saja</div>
                            </div>
                        </div>

                        <div class="ulasan-rating">
                            ${(() => {
                                const ratingRaw = data.ulasan.rating;
                                const rating = parseInt(ratingRaw) || 0;
                                console.log('Display new ulasan - rating raw:', ratingRaw, 'parsed:', rating, 'type:', typeof rating);
                                let stars = '';
                                for (let i = 0; i < rating; i++) {
                                    stars += '<i class="fa-solid fa-star"></i>';
                                }
                                for (let i = rating; i < 5; i++) {
                                    stars += '<i class="fa-regular fa-star"></i>';
                                }
                                console.log('Generated stars HTML:', stars);
                                return stars;
                            })()}
                        </div>

                        <p class="ulasan-teks">${data.ulasan.teks}</p>

                        <div class="ulasan-actions">
                            <button class="btn-helpful" onclick="toggleLikeUlasan(${data.ulasan.id}, this)" data-ulasan-id="${data.ulasan.id}">
                                <i class="fa-solid fa-thumbs-up"></i>
                                <span id="like-count-${data.ulasan.id}">${data.ulasan.likes}</span>
                            </button>
                            <button class="btn-reply" onclick="toggleReplyForm(${data.ulasan.id})">
                                <i class="fa-solid fa-reply"></i> Balas
                            </button>
                            <button class="btn-edit" onclick="toggleEditForm(${data.ulasan.id})" style="background: #ff9800; color: white; border: none; padding: 8px 15px; border-radius: 6px; cursor: pointer; font-size: 14px; margin-left: auto;">
                                <i class="fa-solid fa-pen"></i> Edit
                            </button>
                        </div>

                        <div id="edit-form-${data.ulasan.id}" class="edit-form" style="display: none; margin-top: 15px; padding: 15px; background: #f5f5f5; border-radius: 8px;">
                            <form onsubmit="submitEditUlasan(event, ${data.ulasan.id})">
                                <input type="hidden" name="_token" value="${document.querySelector('input[name=\"_token\"]').value}">
                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Rating</label>
                                    <div class="rating-edit-container" style="display: flex; gap: 5px;">
                                        ${Array(5).fill(0).map((_, i) => `<i class="fa-solid fa-star rating-edit-star" data-value="${i+1}" style="font-size: 24px; cursor: pointer; color: #ccc;" onclick="setEditRating(${data.ulasan.id}, ${i+1})"></i>`).join('')}
                                    </div>
                                    <input type="hidden" id="edit-rating-${data.ulasan.id}" value="${data.ulasan.rating}">
                                </div>
                                <div style="margin-bottom: 10px;">
                                    <label style="display: block; font-weight: bold; margin-bottom: 5px;">Ulasan</label>
                                    <textarea id="edit-teks-${data.ulasan.id}" name="teks" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: none;" rows="3" required>${data.ulasan.teks}</textarea>
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" class="btn-submit-edit" style="padding: 10px 20px; background: #1a3a3a; color: white; border: none; border-radius: 6px; cursor: pointer;">Simpan</button>
                                    <button type="button" class="btn-cancel-edit" onclick="toggleEditForm(${data.ulasan.id})" style="padding: 10px 20px; background: #ccc; color: #333; border: none; border-radius: 6px; cursor: pointer;">Batal</button>
                                </div>
                            </form>
                        </div>

                        <div id="reply-form-${data.ulasan.id}" class="reply-form" style="display: none; margin-top: 15px;">
                            <form onsubmit="sendReply(event, ${data.ulasan.id})">
                                <input type="hidden" name="_token" value="${document.querySelector('input[name=\"_token\"]').value}">
                                <div style="display: flex; gap: 10px; align-items: flex-end;">
                                    <textarea name="teks" placeholder="Tulis balasan..." style="flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 6px; resize: none;" rows="2" required></textarea>
                                    <button type="submit" class="btn-submit-reply" style="padding: 10px 20px; background: #1a3a3a; color: white; border: none; border-radius: 6px; cursor: pointer;">Kirim</button>
                                </div>
                            </form>
                        </div>
                    </div>
                `;
                
                if (ulasanList) {
                    ulasanList.insertAdjacentHTML('afterbegin', newUlasanHtml);
                    
                    // Ganti "Belum ada ulasan" message jika ada
                    const emptyMsg = ulasanList.querySelector('p');
                    if (emptyMsg && emptyMsg.textContent.includes('Belum ada ulasan')) {
                        emptyMsg.remove();
                    }
                }
                } else if (data && data.message) {
                    alert(data.message);
                } else {
                    console.error('Invalid response:', data);
                    alert('Terjadi kesalahan saat menambahkan ulasan');
                }
            } catch (e) {
                console.error('Parse error:', e, 'Response:', text);
                alert('Terjadi kesalahan: ' + text);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menambahkan ulasan');
        });
    }

</script>

<!-- Modal Peminjaman Buku -->
<div id="pinjamModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); animation: slideUp 0.3s ease-out;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 20px; color: #333;">📚 Pinjam Buku</h2>
            <button onclick="closePinjamModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Durasi Peminjaman:</label>
            <select id="durasiPinjam" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; cursor: pointer;">
                <option value="7">7 hari</option>
                <option value="14">14 hari</option>
                <option value="21">21 hari</option>
                <option value="30">30 hari</option>
            </select>
            <small style="color: #999; margin-top: 8px; display: block;">Pilih berapa hari Anda ingin meminjam buku ini</small>
        </div>

        <div style="background: #f0f8ff; border-left: 4px solid #2196F3; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; color: #555;">
            <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 8px;"></i>
            <strong>Catatan:</strong> Buku harus dikembalikan sesuai tanggal jatuh tempo. Denda keterlambatan akan dikenakan jika terlambat.
        </div>

        <div style="display: flex; gap: 10px;">
            <button onclick="closePinjamModal()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'">
                Batal
            </button>
            <button onclick="submitPinjam()" style="flex: 1; padding: 12px; border: none; border-radius: 8px; background: #2e8b57; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#237d42'" onmouseout="this.style.background='#2e8b57'">
                Pinjam Buku
            </button>
        </div>
    </div>
</div>

<!-- Modal Bukti Peminjaman -->
<div id="buktiPeminjamanModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 10000; justify-content: center; align-items: center; padding: 20px;">
    <div id="buktiPeminjamanContainer"></div>
</div>

<style>
    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    @keyframes checkmark {
        from {
            transform: scale(0) rotate(-45deg);
            opacity: 0;
        }
        to {
            transform: scale(1) rotate(0deg);
            opacity: 1;
        }
    }
</style>

</body>
</html>

<?php /**PATH C:\xampp\htdocs\aplikasi-digital\resources\views/buku/detail.blade.php ENDPATH**/ ?>