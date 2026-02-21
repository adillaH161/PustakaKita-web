<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas Panel') - Perpustakaan Digital</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }

        .petugas-container {
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .petugas-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1a3a3a 0%, #2a5a5a 100%);
            color: white;
            padding: 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(26, 58, 58, 0.25);
            z-index: 1000;
        }

        .sidebar-header {
            padding: 30px 20px;
            background: rgba(255, 255, 255, 0.1);
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .sidebar-logo {
            font-size: 28px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .sidebar-logo i {
            font-size: 32px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .menu-item {
            margin: 5px 0;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 25px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-left: 4px solid transparent;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border-left-color: #fff;
            padding-left: 30px;
            box-shadow: inset 0 0 10px rgba(255, 255, 255, 0.1);
        }

        .menu-link i {
            font-size: 18px;
            width: 22px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .menu-link:hover i {
            transform: translateX(3px);
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            padding: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.2);
        }

        .logout-btn {
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 14px 25px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            font-family: 'Poppins', sans-serif;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.8);
            border-color: #ef4444;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        /* ===== MAIN CONTENT ===== */
        .petugas-content {
            flex: 1;
            margin-left: 280px;
            padding: 40px;
        }

        @media (max-width: 768px) {
            .petugas-sidebar {
                width: 200px;
            }

            .petugas-content {
                margin-left: 200px;
                padding: 20px;
            }

            .sidebar-logo {
                font-size: 20px;
            }

            .menu-link {
                padding: 12px 15px;
            }
        }

        @media (max-width: 480px) {
            .petugas-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .petugas-content {
                margin-left: 0;
                padding: 15px;
            }

            .sidebar-footer {
                position: relative;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="petugas-container">
        <!-- Sidebar -->
        <aside class="petugas-sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <i class="fas fa-user-tie"></i>
                    PETUGAS
                </div>
                <div class="sidebar-subtitle">Library Staff</div>
            </div>

            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="{{ route('petugas.dashboard') }}" class="menu-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('petugas.peminjaman') }}" class="menu-link {{ request()->routeIs('petugas.peminjaman') ? 'active' : '' }}">
                        <i class="fas fa-book"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('petugas.pengembalian') }}" class="menu-link {{ request()->routeIs('petugas.pengembalian') ? 'active' : '' }}">
                        <i class="fas fa-undo"></i>
                        <span>Pengembalian</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('petugas.users') }}" class="menu-link {{ request()->routeIs('petugas.users') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Kelola User</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('petugas.upload-buku') }}" class="menu-link {{ request()->routeIs('petugas.upload-buku') ? 'active' : '' }}">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Upload Buku</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="petugas-content">
            @yield('content')
        </main>
    </div>
</body>
</html>
