@extends('layouts.petugas')

@section('title', 'Dashboard Petugas')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        --secondary-gradient: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        --success-color: #10b981;
        --warning-color: #f59e0b;
        --danger-color: #ef4444;
        --info-color: #0891b2;
        --dark-green: #1a3a3a;
        --gold: #d4af37;
    }

    * {
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-header {
        background: var(--primary-gradient);
        border-radius: 16px;
        padding: 40px;
        margin-bottom: 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 10px 40px rgba(26, 58, 58, 0.25);
        animation: slideDown 0.6s ease-out;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .dashboard-header::before {
        content: '';
        position: absolute;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -100px;
        right: -100px;
    }

    .dashboard-header::after {
        content: '';
        position: absolute;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        bottom: -50px;
        left: -50px;
    }

    .header-left {
        position: relative;
        z-index: 2;
        flex: 1;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header-left h1 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 12px;
        letter-spacing: -1px;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
    }

    .header-left p {
        font-size: 16px;
        font-weight: 400;
        opacity: 0.95;
        line-height: 1.6;
        letter-spacing: 0.3px;
    }

    .header-right {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .user-info {
        text-align: right;
        background: rgba(255, 255, 255, 0.15);
        padding: 16px 24px;
        border-radius: 12px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .user-info p {
        font-size: 13px;
        opacity: 0.9;
        margin: 0;
    }

    .user-info strong {
        display: block;
        margin-top: 8px;
        font-size: 16px;
        font-weight: 700;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #f0f0f0;
        border-left: 5px solid #d4af37;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #d4af37, #e8c547);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    }

    .stat-card:hover::before {
        transform: scaleX(1);
    }

    .stat-card.pending::before {
        background: linear-gradient(90deg, #f59e0b, #f97316);
    }

    .stat-card.returned::before {
        background: linear-gradient(90deg, #10b981, #059669);
    }

    .stat-card.rejected::before {
        background: linear-gradient(90deg, #ef4444, #dc2626);
    }

    .stat-icon {
        display: inline-flex;
        width: 50px;
        height: 50px;
        border-radius: 12px;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
        box-shadow: 0 4px 16px rgba(26, 58, 58, 0.3);
        transition: all 0.3s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 8px 24px rgba(26, 58, 58, 0.4);
    }

    .stat-card.pending .stat-icon {
        background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%);
        box-shadow: 0 4px 16px rgba(245, 158, 11, 0.3);
    }

    .stat-card.returned .stat-icon {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
    }

    .stat-card.rejected .stat-icon {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 4px 16px rgba(239, 68, 68, 0.3);
    }

    .stat-number {
        font-size: 48px;
        font-weight: 900;
        color: #1a3a3a;
        margin-bottom: 8px;
        line-height: 1;
    }

    .stat-card.pending .stat-number {
        color: #f59e0b;
    }

    .stat-card.returned .stat-number {
        color: #10b981;
    }

    .stat-card.rejected .stat-number {
        color: #ef4444;
    }

    .stat-label {
        font-size: 13px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
    }

    .section {
        background: white;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
        border: 2px solid #f9fafb;
        transition: all 0.3s ease;
    }

    .section:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .section-title {
        font-size: 22px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        gap: 14px;
        letter-spacing: -0.3px;
        border-bottom: 2px solid #d4af37;
        padding-bottom: 16px;
    }

    .section-title i {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        border-radius: 10px;
        font-size: 18px;
        box-shadow: 0 4px 16px rgba(212, 175, 55, 0.3);
        transition: all 0.3s ease;
    }

    .section-title:hover i {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(212, 175, 55, 0.4);
    }

    .table-wrapper {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    thead {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
    }

    th {
        padding: 18px 16px;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 12px;
    }

    td {
        padding: 16px;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr {
        transition: all 0.2s ease;
    }

    tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    .badge-pending {
        background: linear-gradient(135deg, rgba(245, 158, 11, 0.15), rgba(249, 115, 22, 0.15));
        color: #d97706;
        border: 1px solid #fbbf24;
    }

    .badge-approved {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(5, 150, 105, 0.15));
        color: #059669;
        border: 1px solid #6ee7b7;
    }

    .badge-rejected {
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(220, 38, 38, 0.15));
        color: #dc2626;
        border: 1px solid #fca5a5;
    }

    .btn-action {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-detail {
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(26, 58, 58, 0.4);
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(26, 58, 58, 0.6);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #9ca3af;
    }

    .empty-state i {
        font-size: 72px;
        color: #e5e7eb;
        margin-bottom: 20px;
        display: block;
        opacity: 0.5;
    }

    .empty-state p {
        font-size: 16px;
        font-weight: 500;
    }

    .footer-info {
        text-align: center;
        padding: 24px 20px;
        color: #9ca3af;
        font-size: 12px;
        background: #f9fafb;
        border-radius: 12px;
        margin-top: 30px;
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            align-items: flex-start;
            padding: 30px;
        }

        .header-left h1 {
            font-size: 28px;
        }

        .header-right {
            width: 100%;
            margin-top: 20px;
            justify-content: space-between;
        }

        .user-info {
            text-align: right;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="dashboard-header">
    <div class="header-left">
        <h1><i class="fas fa-book" style="margin-right: 12px; font-size: 38px;"></i>Selamat Datang di Dashboard Petugas</h1>
        <p>Halo, {{ Auth::user()->name }} — Kelola peminjaman dan pengembalian buku dengan mudah</p>
    </div>
    <div class="header-right">
        <div class="user-info">
            <p>{{ Auth::user()->email }}</p>
            <strong>{{ ucfirst(Auth::user()->role) }}</strong>
        </div>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card pending">
        <div class="stat-icon"><i class="fas fa-hourglass-half"></i></div>
        <div class="stat-number">{{ $totalPending }}</div>
        <div class="stat-label">Menunggu Persetujuan</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-book-open"></i></div>
        <div class="stat-number">{{ $totalBorrowings }}</div>
        <div class="stat-label">Total Peminjaman</div>
    </div>
    <div class="stat-card returned">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-number">{{ $totalReturned }}</div>
        <div class="stat-label">Buku Dikembalikan</div>
    </div>
    <div class="stat-card rejected">
        <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
        <div class="stat-number">{{ $totalRejected }}</div>
        <div class="stat-label">Peminjaman Ditolak</div>
    </div>
</div>

<div class="section">
    <h2 class="section-title">
        <i class="fas fa-history"></i>
        Peminjaman Terbaru
    </h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tgl Peminjaman</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBorrowings as $idx => $borrow)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $borrow->user->name ?? '-' }}</td>
                        <td>{{ $borrow->buku->judul ?? '-' }}</td>
                        <td>{{ $borrow->created_at->format('d M Y') }}</td>
                        <td>
                            @if($borrow->status === 'menunggu')
                                <span class="badge badge-pending">Menunggu</span>
                            @elseif($borrow->status === 'dipinjam')
                                <span class="badge badge-approved">Dipinjam</span>
                            @elseif($borrow->status === 'ditolak')
                                <span class="badge badge-rejected">Ditolak</span>
                            @else
                                <span class="badge">{{ ucfirst($borrow->status) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada peminjaman terbaru</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="footer-info">
    <i class="fas fa-shield-alt" style="margin-right: 8px;"></i>
    Dashboard Petugas Perpustakaan | Last Updated: {{ now()->format('d M Y H:i') }}
</div>

@endsection
