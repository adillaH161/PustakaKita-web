<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PustakaKita</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
            min-height: 100vh;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e5a3f 0%, #154d32 100%);
            color: white;
            padding: 30px 20px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2);
            animation: slideInLeft 0.5s ease-out;
        }

        @keyframes slideInLeft {
            from {
                transform: translateX(-100%);
            }
            to {
                transform: translateX(0);
            }
        }

        .admin-logo-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            transition: all 0.3s ease;
            animation: fadeInDown 0.6s ease-out 0.1s both;
        }

        .admin-logo-section:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-3px);
        }

        .admin-logo-section i {
            font-size: 40px;
            margin-right: 10px;
        }

        .admin-logo-section h3 {
            font-size: 18px;
            font-weight: 700;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-nav {
            list-style: none;
        }

        .admin-nav li {
            margin-bottom: 15px;
            animation: fadeInLeft 0.5s ease-out both;
        }

        .admin-nav li:nth-child(1) { animation-delay: 0.2s; }
        .admin-nav li:nth-child(2) { animation-delay: 0.3s; }
        .admin-nav li:nth-child(3) { animation-delay: 0.4s; }
        .admin-nav li:nth-child(4) { animation-delay: 0.5s; }
        .admin-nav li:nth-child(5) { animation-delay: 0.6s; }

        @keyframes fadeInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .admin-nav a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .admin-nav a i {
            margin-right: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.15);
            padding-left: 20px;
        }

        .admin-nav a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #4CAF50;
            padding-left: 12px;
        }

        .logout-section {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-section a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .logout-section a:hover {
            background: rgba(244, 67, 54, 0.3);
            padding-left: 20px;
        }

        /* MAIN CONTENT */
        .admin-main {
            margin-left: 280px;
            flex: 1;
            padding: 30px;
        }

        /* TOP BAR */
        .admin-topbar {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            animation: slideInDown 0.5s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .admin-user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            animation: fadeInRight 0.6s ease-out;
        }

        .user-details p {
            margin: 0;
            font-size: 14px;
            color: #666;
        }

        .user-details .user-name {
            font-weight: 600;
            color: #333;
        }

        @keyframes fadeInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* DASHBOARD CONTENT */
        .dashboard-content {
            animation: fadeIn 0.6s ease-out 0.2s both;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* STATS CARDS */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            animation: scaleIn 0.5s ease-out both;
            border-left: 5px solid #667eea;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; border-left-color: #667eea; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; border-left-color: #764ba2; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; border-left-color: #f093fb; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; border-left-color: #4CAF50; }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .stat-card-icon {
            font-size: 32px;
            margin-bottom: 15px;
            color: #667eea;
        }

        .stat-card-icon.users { color: #667eea; }
        .stat-card-icon.books { color: #764ba2; }
        .stat-card-icon.borrowings { color: #f093fb; }
        .stat-card-icon.returns { color: #4CAF50; }

        .stat-card-title {
            font-size: 14px;
            color: #999;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 700;
            color: #333;
        }

        .stat-card-subtitle {
            font-size: 12px;
            color: #999;
            margin-top: 10px;
        }

        /* RECENT SECTION */
        .recent-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.6s ease-out 0.5s both;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #667eea;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        table tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        table tbody td {
            padding: 15px;
            font-size: 14px;
            color: #666;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: #e8f5e9;
            color: #4CAF50;
        }

        .status-pending {
            background: #fff3e0;
            color: #ff9800;
        }

        .status-completed {
            background: #e3f2fd;
            color: #2196f3;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .admin-sidebar {
                width: 250px;
            }

            .admin-main {
                margin-left: 250px;
                padding: 20px;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }

        @media (max-width: 768px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .admin-sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 20px;
            }

            .admin-main {
                margin-left: 0;
                padding: 20px;
            }

            .admin-topbar {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .admin-user-info {
                justify-content: center;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .admin-nav {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            }

            .admin-nav li {
                flex: 1;
                min-width: 150px;
                margin-bottom: 0;
            }

            .logout-section {
                margin-top: 0;
                padding-top: 0;
                border-top: none;
            }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- SIDEBAR -->
        <aside class="admin-sidebar">
            <div class="admin-logo-section">
                <img src="{{ asset('images/logo.png') }}" alt="PustakaKita Logo" style="width: 80px; height: auto; margin-right: 10px;">
                <div>
                    <h3>PustakaKita</h3>
                    <p style="font-size: 11px; margin: 0; opacity: 0.8;">Admin Panel</p>
                </div>
            </div>

            <nav>
                <ul class="admin-nav">
                    <li><a href="/" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="/admin/users"><i class="fas fa-users"></i> Pengguna</a></li>
                    <li><a href="/admin/books"><i class="fas fa-book"></i> Buku</a></li>
                    <li><a href="/admin/borrowings"><i class="fas fa-hand-holding-heart"></i> Peminjaman</a></li>
                    <li><a href="/admin/reviews"><i class="fas fa-star"></i> Ulasan</a></li>
                </ul>
            </nav>

            <div class="logout-section">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer; color: white; text-decoration: none; display: flex; align-items: center; padding: 12px 15px; border-radius: 8px; transition: all 0.3s ease; font-weight: 500;">
                        <i class="fas fa-sign-out-alt" style="margin-right: 12px; font-size: 16px;"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <!-- TOP BAR -->
            <div class="admin-topbar">
                <h1 class="admin-title">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </h1>
                <div class="admin-user-info">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div class="user-details">
                        <p class="user-name">{{ Auth::user()->name }}</p>
                        <p>Administrator</p>
                    </div>
                </div>
            </div>

            <!-- DASHBOARD CONTENT -->
            <div class="dashboard-content">
                <!-- STATS CARDS -->
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-card-icon users"><i class="fas fa-users"></i></div>
                        <div class="stat-card-title">Total Pengguna</div>
                        <div class="stat-card-value">1,234</div>
                        <div class="stat-card-subtitle">+12% dari bulan lalu</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon books"><i class="fas fa-book"></i></div>
                        <div class="stat-card-title">Total Buku</div>
                        <div class="stat-card-value">567</div>
                        <div class="stat-card-subtitle">+5 buku baru</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon borrowings"><i class="fas fa-hand-holding-heart"></i></div>
                        <div class="stat-card-title">Peminjaman Aktif</div>
                        <div class="stat-card-value">89</div>
                        <div class="stat-card-subtitle">Membutuhkan perhatian</div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-card-icon returns"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-card-title">Pengembalian Bulan Ini</div>
                        <div class="stat-card-value">234</div>
                        <div class="stat-card-subtitle">100% tepat waktu</div>
                    </div>
                </div>

                <!-- RECENT BORROWINGS -->
                <div class="recent-section">
                    <h2 class="section-title">
                        <i class="fas fa-history"></i> Peminjaman Terbaru
                    </h2>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Peminjaman</th>
                                    <th>Nama Peminjam</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#2001</td>
                                    <td>Ahmad Rizky</td>
                                    <td>Laskar Pelangi</td>
                                    <td>2026-01-20</td>
                                    <td><span class="status-badge status-active">Aktif</span></td>
                                </tr>
                                <tr>
                                    <td>#2002</td>
                                    <td>Siti Nurhaliza</td>
                                    <td>Hujan</td>
                                    <td>2026-01-21</td>
                                    <td><span class="status-badge status-pending">Tertunda</span></td>
                                </tr>
                                <tr>
                                    <td>#2003</td>
                                    <td>Budi Santoso</td>
                                    <td>Filosofi Teras</td>
                                    <td>2026-01-19</td>
                                    <td><span class="status-badge status-completed">Dikembalikan</span></td>
                                </tr>
                                <tr>
                                    <td>#2004</td>
                                    <td>Rina Wijaya</td>
                                    <td>Sang Pemimpi</td>
                                    <td>2026-01-18</td>
                                    <td><span class="status-badge status-active">Aktif</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Add animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        document.querySelectorAll('.stat-card, .recent-section').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'all 0.5s ease-out';
            observer.observe(el);
        });

        // Add active menu item based on current page
        const currentPath = window.location.pathname;
        document.querySelectorAll('.admin-nav a').forEach(link => {
            link.classList.remove('active');
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    </script>
</body>
</html>

