<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Baca Buku - PustakaKita</title>
    <link rel="stylesheet" href="{{ asset('Css/page.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .reader-container {
            display: flex;
            height: 100vh;
            background: #1a1a1a;
            flex: 1;
            flex-direction: column;
            width: 100%;
        }

        .reader-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .reader-header {
            background: #2a2a2a;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
            min-height: 60px;
        }

        .header-title {
            font-size: 18px;
            font-weight: 600;
        }

        .header-controls {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .header-btn {
            background: #3a3a3a;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .header-btn:hover {
            background: #4a4a4a;
        }

        .reader-content {
            flex: 1;
            overflow-y: auto;
            padding: 50px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .content-text {
            max-width: 800px;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            line-height: 2;
            font-size: 18px;
            color: #333;
        }

        .chapter-title {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 30px;
            color: #2e8b57;
            text-align: center;
        }

        .synopsis-section {
            display: none;
        }

        .synopsis-title {
            display: none;
        }

        .synopsis-content {
            display: none;
        }

        .synopsis-meta {
            display: none;
        }

        .meta-item {
            display: none;
        }

        .meta-label {
            display: none;
        }

        .meta-value {
            display: none;
        }

        .chapter-content {
            text-align: justify;
        }

        .chapter-content p {
            margin-bottom: 20px;
            text-indent: 2em;
        }

        .chapter-nav {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #666;
        }

        .reader-footer {
            background: #2a2a2a;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.3);
            min-height: 60px;
        }

        .progress-bar {
            flex: 1;
            margin: 0 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .progress {
            flex: 1;
            height: 4px;
            background: #3a3a3a;
            border-radius: 2px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: #2e8b57;
            width: 45%;
        }

        .progress-text {
            font-size: 12px;
            color: #999;
            min-width: 50px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            background: #2e8b57;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .nav-btn:hover {
            background: #1e5a3f;
            transform: translateY(-2px);
        }

        .nav-btn:disabled {
            background: #3a3a3a;
            cursor: not-allowed;
            opacity: 0.5;
        }

        .reading-settings {
            position: fixed;
            top: 80px;
            right: 20px;
            background: #2a2a2a;
            padding: 20px;
            border-radius: 8px;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            z-index: 100;
            display: none;
            min-width: 200px;
        }

        .reading-settings.active {
            display: block;
        }

        .settings-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #3a3a3a;
        }

        .settings-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .settings-label {
            font-size: 14px;
            font-weight: 600;
        }

        .settings-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .settings-control button {
            background: #3a3a3a;
            color: #fff;
            border: none;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.3s ease;
        }

        .settings-control button:hover {
            background: #4a4a4a;
        }

        /* Sidebar Adjustments */
        .sidebar {
            height: 100vh;
            overflow-y: auto;
            flex-shrink: 0;
        }
    </style>
</head>
<body style="display: flex; flex-direction: row; min-height: 100vh; margin: 0; padding: 0;">

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="PustakaKita">
    </div>

    <ul class="menu">
        <li><i class="fa-solid fa-house"></i> <a href="{{ route('index') }}" style="color: inherit; text-decoration: none;">Beranda</a></li>
        @auth
        <li><i class="fa-solid fa-book"></i> <a href="{{ route('user.buku-saya') }}" style="color: inherit; text-decoration: none;">Buku Saya</a></li>
        <li><i class="fa-solid fa-heart"></i> <a href="{{ route('buku.favorit') }}" style="color: inherit; text-decoration: none;">Favorit</a></li>
        <li><i class="fa-solid fa-clock"></i> <a href="{{ route('user.riwayat-baca') }}" style="color: inherit; text-decoration: none;">Riwayat Baca</a></li>
        <li><i class="fa-solid fa-barcode"></i> <a href="{{ route('user.riwayat-peminjaman') }}" style="color: inherit; text-decoration: none;">Peminjaman Buku</a></li>
        <li><i class="fa-solid fa-gear"></i> <a href="{{ route('user.pengaturan') }}" style="color: inherit; text-decoration: none;">Pengaturan</a></li>
        <li>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; padding: 0; font-family: inherit; text-decoration: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
            </form>
        </li>
        @else
        <li><i class="fa-solid fa-sign-in-alt"></i> <a href="{{ route('login') }}" style="color: inherit; text-decoration: none;">Login</a></li>
        <li><i class="fa-solid fa-user-plus"></i> <a href="{{ route('register') }}" style="color: inherit; text-decoration: none;">Daftar</a></li>
        @endauth
    </ul>
</aside>

<div class="reader-container">
    <div class="reader-main">
        <!-- BOOK INFO SECTION -->
        <div style="display: flex; gap: 20px; padding: 20px; background: #2a2a2a; color: #fff; border-bottom: 1px solid #3a3a3a; align-items: center;">
            <div style="flex-shrink: 0;">
                @if($buku['image'])
                    <img src="{{ $buku['image'] }}" alt="{{ $buku['judul'] }}" style="width: 80px; height: 120px; object-fit: cover; border-radius: 6px; box-shadow: 0 4px 8px rgba(0,0,0,0.3);">
                @else
                    <div style="width: 80px; height: 120px; background: #3a3a3a; border-radius: 6px; display: flex; align-items: center; justify-content: center;">
                        <i class="fa-solid fa-book" style="font-size: 40px; color: #666;"></i>
                    </div>
                @endif
            </div>
            <div style="flex: 1;">
                <h2 style="margin: 0 0 10px 0; font-size: 18px; font-weight: 700;">{{ $buku['judul'] }}</h2>
                <p style="margin: 0 0 8px 0; color: #ccc; font-size: 14px;">Oleh: {{ $buku['penulis'] }}</p>
                <p style="margin: 0; color: #999; font-size: 13px; line-height: 1.5;">{{ Str::limit($buku['sinopsis'] ?? $buku['deskripsi'], 150) }}</p>
            </div>
        </div>

        <!-- HEADER -->
        <div class="reader-header">
            <div class="header-title">
                <i class="fa-solid fa-book-open"></i> {{ $buku['judul'] }} - Bab 1
            </div>
            <div class="header-controls">
                <button class="header-btn" onclick="toggleSettings()">
                    <i class="fa-solid fa-sliders"></i> Pengaturan
                </button>
                <button class="header-btn" onclick="goHome()">
                    <i class="fa-solid fa-times"></i> Tutup
                </button>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="reader-content">
            <div class="content-text">
                <h2 style="text-align: center; margin-bottom: 30px; color: #2e8b57;">{{ $buku['judul'] ?? 'Membaca' }}</h2>
                
                <!-- CHAPTER CONTENT -->
                <div class="chapter-nav">
                    Bab 1: Bagian {{ $page }} dari {{ $totalPages }}
                </div>

                <div class="chapter-content">
                    @if(!empty($chapterContent))
                        <div style="margin-bottom: 40px; padding-bottom: 30px;">
                            <p style="line-height: 1.8; color: #333; font-size: 16px;">{{ $chapterContent }}</p>
                        </div>
                    @else
                        <p style="color: #999; text-align: center; padding: 40px;">Cerita untuk buku ini belum tersedia.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="reader-footer">
            <div class="nav-buttons">
                @if($page > 1)
                    <a href="{{ route('buku.read', ['id' => $id, 'page' => $page - 1]) }}" class="nav-btn">
                        <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                    </a>
                @else
                    <button class="nav-btn" disabled>
                        <i class="fa-solid fa-chevron-left"></i> Sebelumnya
                    </button>
                @endif
            </div>
            <div class="progress-bar">
                <div class="progress">
                    <div class="progress-fill" style="width: {{ $totalPages > 0 ? ($page / $totalPages * 100) : 45 }}%"></div>
                </div>
                <div class="progress-text">{{ $totalPages > 0 ? round(($page / $totalPages * 100)) : 45 }}% (Halaman {{ $page }}/{{ $totalPages }})</div>
            </div>
            <div class="nav-buttons">
                @if($page < $totalPages)
                    <a href="{{ route('buku.read', ['id' => $id, 'page' => $page + 1]) }}" class="nav-btn">
                        Selanjutnya <i class="fa-solid fa-chevron-right"></i>
                    </a>
                @elseif($totalPages > 0)
                    <button class="nav-btn" disabled>
                        <i class="fa-solid fa-check-circle"></i> Selesai
                    </button>
                @else
                    <button class="nav-btn" disabled>
                        <i class="fa-solid fa-chevron-right"></i> Selanjutnya
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- SETTINGS -->
    <div class="reading-settings" id="settingsPanel">
        <div class="settings-item">
            <span class="settings-label">Ukuran Font</span>
            <div class="settings-control">
                <button onclick="changeFont(-2)">−</button>
                <button onclick="changeFont(2)">+</button>
            </div>
        </div>
        <div class="settings-item">
            <span class="settings-label">Spasi Baris</span>
            <div class="settings-control">
                <button onclick="changeLineHeight(-0.2)">−</button>
                <button onclick="changeLineHeight(0.2)">+</button>
            </div>
        </div>
        <div class="settings-item">
            <span class="settings-label">Mode Baca</span>
            <div class="settings-control">
                <button onclick="toggleDarkMode()" style="width: auto; padding: 5px 10px;">
                    <i class="fa-solid fa-moon"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentFontSize = 18;
    let currentLineHeight = 2;

    // Record reading activity on page load
    document.addEventListener('DOMContentLoaded', function() {
        recordReading();
        // Record every 30 seconds
        setInterval(recordReading, 30000);
    });

    function recordReading() {
        const bukuId = {{ $id }};
        const page = {{ $page }};
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        
        // Early return if no token
        if (!token) {
            console.error('❌ CSRF token not found');
            return;
        }
        
        // Construct API URL - handle subfolder installations
        // Current: http://localhost/aplikasi-digital/public/buku/1/baca
        // API should be: http://localhost/aplikasi-digital/public/api/buku/1/record-reading
        const currentPath = window.location.pathname;
        let basePath = currentPath.split('/buku/')[0]; // Remove /buku/{id}/baca part
        const apiUrl = window.location.origin + basePath + '/api/buku/' + bukuId + '/record-reading';
        
        console.log('📤 Recording reading:', { bukuId, page, apiUrl });
        
        fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
            },
            body: JSON.stringify({ page: page })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                console.log(`✓ Riwayat baca tercatat: Halaman ${page}`);
            } else {
                console.warn(`⚠ ${data.message}`);
            }
        })
        .catch(error => {
            console.error(`❌ ${error.message}`);
        });
    }

    function toggleSettings() {
        const panel = document.getElementById('settingsPanel');
        panel.classList.toggle('active');
    }

    function changeFont(value) {
        currentFontSize += value;
        const content = document.querySelector('.content-text');
        content.style.fontSize = currentFontSize + 'px';
    }

    function changeLineHeight(value) {
        currentLineHeight += value;
        const content = document.querySelector('.content-text');
        content.style.lineHeight = currentLineHeight;
    }

    function toggleDarkMode() {
        const content = document.querySelector('.content-text');
        const reader = document.querySelector('.reader-container');
        
        if (content.style.background === 'rgb(26, 26, 26)') {
            content.style.background = '#fff';
            content.style.color = '#333';
            reader.style.background = '#1a1a1a';
        } else {
            content.style.background = '#1a1a1a';
            content.style.color = '#e0e0e0';
            reader.style.background = '#000';
        }
    }

    function nextChapter() {
        alert('Melanjutkan ke bab berikutnya...');
    }

    function goHome() {
        window.location.href = '{{ route("index") }}';
    }

    // Close settings when clicking outside
    document.addEventListener('click', function(e) {
        const settings = document.getElementById('settingsPanel');
        const btn = event.target.closest('.header-btn');
        if (!settings.contains(e.target) && !btn) {
            settings.classList.remove('active');
        }
    });
</script>
</div>

</body>
</html>

