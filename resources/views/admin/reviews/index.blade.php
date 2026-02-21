<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ulasan - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            padding: 30px 15px;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .admin-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            color: white;
        }

        .admin-logo i {
            font-size: 32px;
        }

        .admin-logo h2 {
            font-size: 18px;
            font-weight: 700;
        }

        .admin-nav {
            list-style: none;
        }

        .admin-nav li {
            margin-bottom: 15px;
        }

        .admin-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 14px;
        }

        .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }

        .admin-nav a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-left: 4px solid #f2b36d;
        }

        .admin-nav i {
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        .admin-main {
            flex: 1;
            margin-left: 260px;
            padding: 30px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .admin-header h1 {
            font-size: 28px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-header h1 i {
            color: #2e8b57;
        }

        .review-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 15px;
        }

        .review-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .review-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2e8b57 0%, #1e5a3f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .review-user-info h3 {
            font-size: 14px;
            color: #333;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .review-user-info p {
            font-size: 12px;
            color: #999;
        }

        .review-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .stars {
            color: #ffc107;
        }

        .review-book {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            padding: 10px;
            background: #f9f9f9;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .review-book i {
            color: #2e8b57;
        }

        .review-text {
            color: #555;
            font-size: 13px;
            line-height: 1.6;
            margin: 12px 0;
        }

        .review-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 12px;
            border-top: 1px solid #f0f0f0;
        }

        .review-date {
            font-size: 12px;
            color: #999;
        }

        .btn-delete-review {
            padding: 6px 12px;
            background: #ef5350;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete-review:hover {
            background: #d32f2f;
        }

        .empty-state {
            text-align: center;
            padding: 60px 30px;
            color: #999;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            color: #666;
            transition: all 0.2s ease;
        }

        .pagination a:hover {
            background: #2e8b57;
            color: white;
            border-color: #2e8b57;
        }

        .pagination .active {
            background: #2e8b57;
            color: white;
            border-color: #2e8b57;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
    </style>
</head>
<body>
<div class="admin-container">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <i class="fa-solid fa-crown"></i>
            <h2>Admin</h2>
        </div>

        <ul class="admin-nav">
            <li><a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="{{ route('admin.users') }}"><i class="fa-solid fa-users"></i> Kelola User</a></li>
            <li><a href="{{ route('admin.reviews') }}" class="active"><i class="fa-solid fa-comments"></i> Review</a></li>
            <li style="margin-top: 30px; padding-top: 30px; border-top: 1px solid rgba(255, 255, 255, 0.1);">
                <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <button type="submit" style="width: 100%; background: none; border: none; color: rgba(255, 255, 255, 0.8); display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-radius: 8px; cursor: pointer; font-weight: 500; font-size: 14px; transition: all 0.3s ease;" onmouseover="this.style.color='white'; this.style.background='rgba(255, 255, 255, 0.1)'" onmouseout="this.style.color='rgba(255, 255, 255, 0.8)'; this.style.background='none'">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="admin-main">
        <!-- HEADER -->
        <div class="admin-header">
            <h1><i class="fa-solid fa-comments"></i> Kelola Review</h1>
        </div>

        <!-- ALERTS -->
        @if(session('success'))
            <div class="alert success">
                <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        <!-- REVIEWS -->
        @forelse($reviews as $review)
            <div class="review-section">
                <div class="review-header">
                    <div class="review-user">
                        <div class="review-avatar">
                            {{ strtoupper(substr($review->user->name, 0, 1)) }}
                        </div>
                        <div class="review-user-info">
                            <h3>{{ $review->user->name }}</h3>
                            <p>{{ $review->user->email }}</p>
                        </div>
                    </div>
                    <div class="review-rating">
                        <span class="stars">
                            @for($i = 0; $i < $review->rating; $i++)
                                ★
                            @endfor
                        </span>
                        <span>{{ $review->rating }}/5</span>
                    </div>
                </div>

                <div class="review-book">
                    <i class="fa-solid fa-book"></i>
                    <strong>{{ $review->buku->judul_buku }}</strong>
                </div>

                <div class="review-text">
                    {{ $review->isi_ulasan }}
                </div>

                <div class="review-footer">
                    <span class="review-date">
                        <i class="fa-solid fa-calendar"></i> {{ $review->created_at->format('d M Y, H:i') }}
                    </span>
                    <form action="{{ route('admin.reviews.delete', $review->id) }}" method="POST" style="display: inline;" onsubmit="showConfirmModal('Yakin ingin menghapus review ini?', this); return false;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-review">
                            <i class="fa-solid fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="review-section empty-state">
                <i class="fa-solid fa-inbox"></i>
                <h3>Tidak ada review</h3>
                <p>Belum ada review yang ditambahkan oleh user.</p>
            </div>
        @endforelse

        <!-- PAGINATION -->
        <div class="pagination">
            {{ $reviews->links() }}
        </div>
    </main>
</div>
</body>
</html>

