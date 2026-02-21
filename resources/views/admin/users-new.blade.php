<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna - Admin Dashboard</title>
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
            from { transform: translateX(-100%); }
            to { transform: translateX(0); }
        }

        .admin-logo-section {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            animation: fadeInDown 0.6s ease-out 0.1s both;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-logo-section i {
            font-size: 40px;
            margin-right: 10px;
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
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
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

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.15);
            padding-left: 20px;
        }

        .admin-nav a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 4px solid #4CAF50;
            padding-left: 12px;
        }

        .admin-nav a i {
            margin-right: 12px;
            font-size: 16px;
        }

        /* MAIN CONTENT */
        .admin-main {
            margin-left: 280px;
            flex: 1;
            padding: 30px;
        }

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
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .admin-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
        }

        .content-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.6s ease-out 0.2s both;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            animation: fadeInUp 0.5s ease-out both;
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: #667eea;
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        /* TABLE */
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
            animation: fadeInUp 0.5s ease-out both;
        }

        table tbody tr:nth-child(1) { animation-delay: 0.1s; }
        table tbody tr:nth-child(2) { animation-delay: 0.2s; }
        table tbody tr:nth-child(3) { animation-delay: 0.3s; }
        table tbody tr:nth-child(4) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        table tbody tr:hover {
            background: #f8f9fa;
        }

        table tbody td {
            padding: 15px;
            font-size: 14px;
            color: #666;
        }

        .user-badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .user-admin {
            background: #fce4ec;
            color: #c2185b;
        }

        .user-regular {
            background: #e3f2fd;
            color: #1976d2;
        }

        .user-status-active {
            background: #e8f5e9;
            color: #4CAF50;
        }

        .user-status-inactive {
            background: #ffebee;
            color: #d32f2f;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px 10px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-edit {
            color: #2196f3;
            background: rgba(33, 150, 243, 0.1);
        }

        .btn-edit:hover {
            background: rgba(33, 150, 243, 0.2);
            transform: scale(1.1);
        }

        .btn-delete {
            color: #f44336;
            background: rgba(244, 67, 54, 0.1);
        }

        .btn-delete:hover {
            background: rgba(244, 67, 54, 0.2);
            transform: scale(1.1);
        }

        @media (max-width: 1024px) {
            .admin-sidebar { width: 250px; }
            .admin-main { margin-left: 250px; }
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .admin-sidebar { position: static; width: 100%; height: auto; }
            .admin-main { margin-left: 0; padding: 20px; }
            .section-header { flex-direction: column; gap: 15px; }
            .admin-nav { display: flex; flex-wrap: wrap; gap: 10px; }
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
                    <li><a href="/admin"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="/admin/users" class="active"><i class="fas fa-users"></i> Pengguna</a></li>
                    <li><a href="/admin/books"><i class="fas fa-book"></i> Buku</a></li>
                    <li><a href="/admin/borrowings"><i class="fas fa-hand-holding-heart"></i> Peminjaman</a></li>
                    <li><a href="/admin/reviews"><i class="fas fa-star"></i> Ulasan</a></li>
                </ul>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            <!-- TOP BAR -->
            <div class="admin-topbar">
                <h1 class="admin-title">
                    <i class="fas fa-users"></i> Manajemen Pengguna
                </h1>
            </div>

            <!-- CONTENT -->
            <div class="content-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="fas fa-list"></i> Daftar Pengguna Terdaftar
                    </h2>
                    <button class="btn-add">
                        <i class="fas fa-plus"></i> Tambah Pengguna
                    </button>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Bergabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>001</td>
                                <td>Ahmad Rizky Pratama</td>
                                <td>ahmad@example.com</td>
                                <td><span class="user-badge user-admin">Admin</span></td>
                                <td><span class="user-badge user-status-active">Aktif</span></td>
                                <td>2025-12-15</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>002</td>
                                <td>Siti Nurhaliza Wijaya</td>
                                <td>siti@example.com</td>
                                <td><span class="user-badge user-regular">Pengguna</span></td>
                                <td><span class="user-badge user-status-active">Aktif</span></td>
                                <td>2025-11-20</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>003</td>
                                <td>Budi Santoso</td>
                                <td>budi@example.com</td>
                                <td><span class="user-badge user-regular">Pengguna</span></td>
                                <td><span class="user-badge user-status-inactive">Tidak Aktif</span></td>
                                <td>2025-10-05</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>004</td>
                                <td>Rina Wijaya Kusuma</td>
                                <td>rina@example.com</td>
                                <td><span class="user-badge user-regular">Pengguna</span></td>
                                <td><span class="user-badge user-status-active">Aktif</span></td>
                                <td>2025-09-12</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action btn-edit" title="Edit"><i class="fas fa-edit"></i></button>
                                        <button class="btn-action btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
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

