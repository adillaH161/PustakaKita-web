<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); color: #333; }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar { width: 280px; background: linear-gradient(180deg, #1e5a3f 0%, #154d32 100%); color: white; padding: 30px 20px; position: fixed; height: 100vh; overflow-y: auto; box-shadow: 4px 0 15px rgba(0, 0, 0, 0.2); }
        .admin-logo-section { display: flex; align-items: center; justify-content: center; margin-bottom: 40px; padding: 20px; background: rgba(255, 255, 255, 0.1); border-radius: 12px; }
        .admin-logo-section img { width: 100px; height: auto; }
        .admin-nav { list-style: none; }
        .admin-nav-label { font-size: 11px; text-transform: uppercase; color: rgba(255, 255, 255, 0.5); padding: 15px 10px 8px; font-weight: 700; letter-spacing: 1px; margin-top: 20px; }
        .admin-nav-item { margin-bottom: 8px; }
        .admin-nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 14px; color: rgba(255, 255, 255, 0.7); text-decoration: none; border-radius: 8px; transition: all 0.3s ease; font-size: 13px; font-weight: 500; }
        .admin-nav-link:hover { background: rgba(255, 255, 255, 0.15); color: white; transform: translateX(4px); }
        .admin-nav-link.active { background: rgba(242, 179, 109, 0.3); color: #f2b36d; border-left: 3px solid #f2b36d; padding-left: 11px; }
        .admin-nav-link i { width: 20px; text-align: center; font-size: 15px; }
        .admin-main { margin-left: 280px; flex: 1; padding: 30px; overflow-y: auto; }
        .page-header { display: flex; justify-content: space-between; align-items: center; background: white; padding: 25px 30px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); }
        .page-header h1 { font-size: 28px; display: flex; align-items: center; gap: 12px; }
        .page-header h1 i { color: #2e8b57; }
        .btn-logout { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: linear-gradient(135deg, #ef5350 0%, #d32f2f 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease; text-decoration: none; font-size: 13px; }
        .btn-logout:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(239, 83, 80, 0.3); }
        .reports-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 25px; }
        .report-card { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); border-left: 5px solid #2e8b57; }
        .report-card h3 { font-size: 16px; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .report-card h3 i { color: #2e8b57; font-size: 20px; }
        .report-card p { font-size: 32px; font-weight: 700; color: #2e8b57; margin-bottom: 10px; }
        .report-card small { font-size: 12px; color: #999; }
        .report-table { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); padding: 30px; margin-top: 30px; }
        .report-table h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; color: #333; }
        .report-table h3 i { color: #2e8b57; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f9f9f9; padding: 15px 20px; text-align: left; font-size: 12px; font-weight: 700; color: #666; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #eee; }
        td { padding: 16px 20px; border-bottom: 1px solid #f5f5f5; font-size: 13px; color: #555; }
        tr:hover { background: #fafafa; }
        @media (max-width: 768px) { .admin-sidebar { width: 100%; height: auto; position: relative; } .admin-main { margin-left: 0; } .reports-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="admin-logo-section">
            <img src="{{ asset('images/logo.png') }}" alt="PustakaKita">
        </div>
        <ul class="admin-nav">
            <li class="admin-nav-label"><i class="fa-solid fa-home"></i> Main</li>
            <li class="admin-nav-item"><a href="{{ route('admin.dashboard') }}" class="admin-nav-link"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-database"></i> Data</li>
            <li class="admin-nav-item"><a href="{{ route('admin.users') }}" class="admin-nav-link"><i class="fa-solid fa-users"></i> Data User</a></li>
            <li class="admin-nav-item"><a href="{{ route('admin.books') }}" class="admin-nav-link"><i class="fa-solid fa-book"></i> Data Buku</a></li>
            <li class="admin-nav-item"><a href="{{ route('admin.staff') }}" class="admin-nav-link"><i class="fa-solid fa-users-gear"></i> Data Petugas</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-exchange"></i> Transaksi</li>
            <li class="admin-nav-item"><a href="{{ route('admin.borrowings') }}" class="admin-nav-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Peminjaman</a></li>
            <li class="admin-nav-item"><a href="{{ route('admin.returns') }}" class="admin-nav-link"><i class="fa-solid fa-arrow-left-to-bracket"></i> Pengembalian</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-star"></i> Konten</li>
            <li class="admin-nav-item"><a href="{{ route('admin.reviews') }}" class="admin-nav-link"><i class="fa-solid fa-comments"></i> Data Ulasan</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-chart-bar"></i> Laporan</li>
            <li class="admin-nav-item"><a href="{{ route('admin.reports') }}" class="admin-nav-link active"><i class="fa-solid fa-file-chart-line"></i> Laporan</a></li>
        </ul>
    </aside>
    <main class="admin-main">
        <div class="page-header">
            <h1><i class="fa-solid fa-file-chart-line"></i> Laporan & Statistik</h1>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn-logout"><i class="fa-solid fa-sign-out-alt"></i> Logout</button></form>
        </div>
        <div class="reports-grid">
            <div class="report-card">
                <h3><i class="fa-solid fa-users"></i> Total User</h3>
                <p>{{ $stats['total_users'] ?? 0 }}</p>
                <small>Jumlah pengguna terdaftar</small>
            </div>
            <div class="report-card">
                <h3><i class="fa-solid fa-book"></i> Total Buku</h3>
                <p>{{ $stats['total_books'] ?? 0 }}</p>
                <small>Jumlah koleksi buku</small>
            </div>
            <div class="report-card">
                <h3><i class="fa-solid fa-arrow-right-from-bracket"></i> Peminjaman</h3>
                <p>{{ $stats['active_borrowings'] ?? 0 }}</p>
                <small>Peminjaman sedang aktif</small>
            </div>
            <div class="report-card">
                <h3><i class="fa-solid fa-star"></i> Ulasan</h3>
                <p>{{ $stats['total_reviews'] ?? 0 }}</p>
                <small>Total ulasan pengguna</small>
            </div>
        </div>
        <div class="report-table">
            <h3><i class="fa-solid fa-chart-bar"></i> Statistik Peminjaman Bulan Ini</h3>
            @if(isset($monthly_stats) && count($monthly_stats) > 0)
                <table>
                    <thead><tr><th>Minggu</th><th>Peminjaman</th><th>Pengembalian</th><th>Total</th></tr></thead>
                    <tbody>
                        @foreach($monthly_stats as $week => $data)
                            <tr><td>Minggu {{ $week }}</td><td>{{ $data['borrowed'] ?? 0 }}</td><td>{{ $data['returned'] ?? 0 }}</td><td><strong>{{ ($data['borrowed'] ?? 0) + ($data['returned'] ?? 0) }}</strong></td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="text-align: center; padding: 30px; color: #999;">Tidak ada data statistik tersedia</p>
            @endif
        </div>
    </main>
</div>
</body>
</html>

