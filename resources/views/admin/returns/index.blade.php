<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengembalian - Admin Panel</title>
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
        .table-container { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08); overflow: hidden; }
        .table-header { display: flex; justify-content: space-between; align-items: center; padding: 25px; border-bottom: 2px solid #f0f0f0; }
        .table-header h3 { font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 10px; color: #333; }
        .table-header h3 i { color: #2e8b57; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f9f9f9; padding: 15px 20px; text-align: left; font-size: 12px; font-weight: 700; color: #666; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 2px solid #eee; }
        td { padding: 16px 20px; border-bottom: 1px solid #f5f5f5; font-size: 13px; color: #555; }
        tr:hover { background: #fafafa; }
        .badge { display: inline-block; padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; background: rgba(76, 175, 80, 0.1); color: #4caf50; }
        .btn-approve { padding: 8px 14px; background: #42a5f5; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: 600; transition: all 0.3s ease; }
        .btn-approve:hover { background: #2196f3; }
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 15px; }
        .empty-state p { color: #999; font-size: 14px; }
        @media (max-width: 768px) { .admin-sidebar { width: 100%; height: auto; position: relative; } .admin-main { margin-left: 0; } }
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
            <li class="admin-nav-item"><a href="{{ route('admin.returns') }}" class="admin-nav-link active"><i class="fa-solid fa-arrow-left-to-bracket"></i> Pengembalian</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-star"></i> Konten</li>
            <li class="admin-nav-item"><a href="{{ route('admin.reviews') }}" class="admin-nav-link"><i class="fa-solid fa-comments"></i> Data Ulasan</a></li>
            <li class="admin-nav-label"><i class="fa-solid fa-chart-bar"></i> Laporan</li>
            <li class="admin-nav-item"><a href="{{ route('admin.reports') }}" class="admin-nav-link"><i class="fa-solid fa-file-chart-line"></i> Laporan</a></li>
        </ul>
    </aside>
    <main class="admin-main">
        <div class="page-header">
            <h1><i class="fa-solid fa-arrow-left-to-bracket"></i> Data Pengembalian</h1>
            <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="btn-logout"><i class="fa-solid fa-sign-out-alt"></i> Logout</button></form>
        </div>
        <div class="table-container">
            <div class="table-header">
                <h3><i class="fa-solid fa-list"></i> Pengembalian Buku ({{ count($returns) }})</h3>
            </div>
            @if($returns && count($returns) > 0)
                <table>
                    <thead><tr><th>No</th><th>User</th><th>Buku</th><th>Tgl Kembali</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @foreach($returns as $index => $r)
                            <tr><td>{{ $index + 1 }}</td><td>{{ $r->user->name ?? '-' }}</td><td>{{ $r->buku->judul ?? '-' }}</td><td>{{ $r->tgl_kembali->format('d M Y') }}</td><td><span class="badge">{{ ucfirst($r->status) }}</span></td><td><form action="{{ route('admin.approveReturn', $r->id) }}" method="POST" style="display:inline;">@csrf<button type="submit" class="btn-approve"><i class="fa-solid fa-check"></i> Terima</button></form></td></tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state"><i class="fa-solid fa-inbox"></i><p>Tidak ada pengembalian</p></div>
            @endif
        </div>
    </main>
</div>
</body>
</html>

