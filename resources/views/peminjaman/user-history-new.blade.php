@extends('layouts.user')

@section('title', 'Riwayat Peminjaman Buku')

@section('content')
<style>
    .page-container {
        width: calc(100vw - 280px);
        margin: 0;
        padding: 40px 80px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.02) 0%, rgba(255, 140, 0, 0.02) 100%);
        min-height: 100vh;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 50px;
        margin: -40px -80px 50px -80px;
        padding: 40px 80px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        border-radius: 0;
        box-shadow: 0 8px 24px rgba(30, 90, 63, 0.15);
    }

    .page-title {
        font-size: 36px;
        font-weight: 800;
        color: white;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .page-title i {
        color: #ffd700;
        font-size: 42px;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .stat-cards {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 18px;
        margin-bottom: 50px;
    }

    .stat-card {
        background: white;
        padding: 28px 20px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        transition: all 0.3s;
        border: 2px solid #f5f5f5;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
    }

    .stat-card.first {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        border: none;
        box-shadow: 0 8px 24px rgba(30, 90, 63, 0.3);
    }

    .stat-card.first:hover {
        box-shadow: 0 12px 32px rgba(30, 90, 63, 0.4);
    }

    .stat-card.first .stat-icon {
        color: white;
        background: rgba(255, 255, 255, 0.25);
    }

    .stat-card.first .stat-content h3,
    .stat-card.first .stat-content p {
        color: white;
    }

    .stat-card.active {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        border: 3px solid #ffc107 !important;
        box-shadow: 0 8px 24px rgba(30, 90, 63, 0.4), 0 0 20px rgba(255, 193, 7, 0.25);
    }

    .stat-card.active .stat-icon {
        color: white;
        background: rgba(255, 255, 255, 0.25);
    }

    .stat-card.active .stat-content h3,
    .stat-card.active .stat-content p {
        color: white;
    }

    /* Status Card Colors */
    .stat-card.status-menunggu {
        border-color: #ff8c00;
    }

    .stat-card.status-menunggu .stat-icon {
        color: #ff8c00;
        background: rgba(255, 140, 0, 0.12);
    }

    .stat-card.status-dipinjam {
        border-color: #1e5a3f;
    }

    .stat-card.status-dipinjam .stat-icon {
        color: #1e5a3f;
        background: rgba(30, 90, 63, 0.12);
    }

    .stat-card.status-dikembalikan {
        border-color: #3b82f6;
    }

    .stat-card.status-dikembalikan .stat-icon {
        color: #3b82f6;
        background: rgba(59, 130, 246, 0.12);
    }

    .stat-card.status-ditolak {
        border-color: #ef4444;
    }

    .stat-card.status-ditolak .stat-icon {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.12);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.12) 0%, rgba(30, 90, 63, 0.06) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #1e5a3f;
        flex-shrink: 0;
        margin-bottom: 12px;
        transition: all 0.3s;
    }

    .stat-content h3 {
        font-size: 32px;
        font-weight: 800;
        color: #1a3a3a;
        margin: 0;
        transition: color 0.3s;
    }

    .stat-content p {
        font-size: 12px;
        color: #888;
        margin: 8px 0 0;
        font-weight: 600;
        transition: color 0.3s;
    }

    .peminjaman-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-bottom: 30px;
    }

    .peminjaman-card {
        background: white;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 2px solid #f8f8f8;
        overflow: hidden;
        display: flex;
        gap: 32px;
        align-items: flex-start;
    }

    .peminjaman-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        border-color: #e8e8e8;
    }

    .peminjaman-card-cover {
        flex-shrink: 0;
        width: 140px;
    }

    .book-cover-thumb {
        width: 140px;
        height: 180px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        border-radius: 10px;
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 52px;
        font-weight: bold;
        flex-shrink: 0;
        box-shadow: 0 8px 16px rgba(30, 90, 63, 0.2);
    }

    .peminjaman-card-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        min-width: 0;
    }

    .book-title {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 12px;
        display: block;
        line-height: 1.4;
        word-wrap: break-word;
    }

    .book-author {
        font-size: 14px;
        color: #888;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }

    .peminjaman-card-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px 32px;
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid #f0f0f0;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
    }

    .detail-label {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #999;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .detail-value {
        font-size: 15px;
        color: #1a3a3a;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-value i {
        color: #1e5a3f;
        width: 18px;
        text-align: center;
    }

    .peminjaman-card-right {
        flex-shrink: 0;
        width: 200px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        align-items: flex-end;
    }

    .status-badge {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-badge.badge-menunggu {
        background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%);
        color: #333;
        border: none;
        box-shadow: 0 4px 12px rgba(255, 193, 7, 0.25);
    }

    .status-badge.badge-dipinjam {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(30, 90, 63, 0.25);
    }

    .status-badge.badge-dikembalikan {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
    }

    .status-badge.badge-ditolak {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25);
    }

    .countdown {
        font-size: 13px;
        font-weight: 700;
        color: #ff8c00;
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 12px;
        background: linear-gradient(135deg, rgba(255, 140, 0, 0.08) 0%, rgba(255, 140, 0, 0.04) 100%);
        border-radius: 8px;
        border-left: 4px solid #ff8c00;
        width: 100%;
        white-space: nowrap;
    }

    .countdown.warning {
        color: #ef4444;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.08) 0%, rgba(239, 68, 68, 0.04) 100%);
        border-left-color: #ef4444;
    }

    .countdown i {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    .fine-info {
        padding: 10px 12px;
        background: linear-gradient(135deg, rgba(239, 68, 68, 0.12) 0%, rgba(239, 68, 68, 0.06) 100%);
        border-left: 4px solid #ef4444;
        border-radius: 8px;
        font-size: 13px;
        color: #991b1b;
        font-weight: 700;
        margin-top: 8px;
    }

    .kode-badge {
        display: inline-block;
        padding: 12px 16px;
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        margin-top: 12px;
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        letter-spacing: 1.5px;
        font-family: 'Courier New', monospace;
    }

    .kode-label {
        display: block;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
        opacity: 0.95;
        font-weight: 700;
    }

    .kode-copy-btn {
        padding: 6px 10px;
        background: rgba(255, 255, 255, 0.25);
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        color: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 10px;
        margin-left: 8px;
        transition: all 0.2s;
        font-family: inherit;
        font-weight: 600;
    }

    .kode-copy-btn:hover {
        background: rgba(255, 255, 255, 0.35);
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-1px);
    }

    .empty-state {
        text-align: center;
        padding: 150px 40px;
        background: white;
        border-radius: 16px;
        margin: 40px 0;
        min-height: 600px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .empty-icon {
        font-size: 140px;
        color: #e8e8e8;
        margin-bottom: 40px;
        display: block;
    }

    .empty-title {
        font-size: 36px;
        font-weight: 800;
        color: #999;
        margin-bottom: 20px;
    }

    .empty-text {
        color: #bbb;
        margin-bottom: 50px;
        font-size: 16px;
        line-height: 1.8;
    }

    .cta-button {
        display: inline-block;
        padding: 16px 50px;
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 16px;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(255, 140, 0, 0.3);
    }

    .cta-button:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(255, 140, 0, 0.4);
    }

    .pagination {
        display: flex;
        gap: 8px;
        margin-top: 30px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .pagination a,
    .pagination span {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        color: #666;
        text-decoration: none;
        transition: all 0.3s;
    }

    .pagination a:hover {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    .pagination .active span {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    .hidden {
        display: none !important;
    }

    @media (max-width: 1024px) {
        .peminjaman-card-details {
            grid-template-columns: 1fr;
            gap: 12px 16px;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .stat-cards {
            grid-template-columns: repeat(2, 1fr);
        }

        .page-title {
            font-size: 24px;
        }

        .peminjaman-card {
            flex-direction: column;
            gap: 16px;
        }

        .book-cover-thumb {
            width: 80px;
            height: 110px;
            font-size: 32px;
        }

        .peminjaman-card-right {
            width: 100%;
            align-items: flex-start;
        }

        .status-badge {
            padding: 8px 14px;
            font-size: 12px;
        }

        .peminjaman-card-details {
            grid-template-columns: 1fr 1fr;
        }
    }

</style>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-history"></i>
            Riwayat Peminjaman Buku
        </h1>
    </div>

    @if($peminjaman && $peminjaman->count() > 0)
        <!-- Stat Cards - Clickable Filters -->
        <div class="stat-cards">
            <div class="stat-card first" onclick="filterStatus('semua')">
                <div class="stat-icon">
                    <i class="fas fa-list"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ ($menungguCount ?? 0) + ($dipinjamCount ?? 0) + ($dikembalikanCount ?? 0) + ($ditolakCount ?? 0) }}</h3>
                    <p>SEMUA</p>
                </div>
            </div>

            <div class="stat-card" onclick="filterStatus('menunggu')">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $menungguCount ?? 0 }}</h3>
                    <p>Menunggu</p>
                </div>
            </div>

            <div class="stat-card status-dipinjam" onclick="filterStatus('dipinjam')">
                <div class="stat-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $dipinjamCount ?? 0 }}</h3>
                    <p>Dipinjam</p>
                </div>
            </div>

            <div class="stat-card status-dikembalikan" onclick="filterStatus('dikembalikan')">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $dikembalikanCount ?? 0 }}</h3>
                    <p>Dikembalikan</p>
                </div>
            </div>

            <div class="stat-card status-ditolak" onclick="filterStatus('ditolak')">
                <div class="stat-icon">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-content">
                    <h3>{{ $ditolakCount ?? 0 }}</h3>
                    <p>Ditolak</p>
                </div>
            </div>
        </div>

        <!-- Peminjaman Cards -->
        <div class="peminjaman-container">
            @foreach($peminjaman as $pinjam)
                <div class="peminjaman-card" data-status="{{ $pinjam->status }}">
                    <!-- Book Cover -->
                    <div class="peminjaman-card-cover">
                        @if($pinjam->buku && $pinjam->buku->cover)
                            <img src="{{ asset('storage/buku/' . $pinjam->buku->cover) }}" alt="{{ $pinjam->buku->judul }}" class="book-cover-thumb" style="height: 180px; object-fit: cover;">
                        @else
                            <div class="book-cover-thumb">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Book Info & Details -->
                    <div class="peminjaman-card-content">
                        <h3 class="book-title">{{ $pinjam->buku->judul ?? 'Buku Tidak Ditemukan' }}</h3>
                        
                        <div class="book-author">
                            <i class="fas fa-user"></i> {{ $pinjam->buku->pengarang ?? '-' }}
                        </div>

                        <!-- Details Grid -->
                        <div class="peminjaman-card-details">
                            @if($pinjam->buku && $pinjam->buku->kategori)
                                <div class="detail-item">
                                    <span class="detail-label">Kategori</span>
                                    <span class="detail-value">
                                        <i class="fas fa-tag"></i> {{ $pinjam->buku->kategori->nama ?? '-' }}
                                    </span>
                                </div>
                            @endif

                            <div class="detail-item">
                                <span class="detail-label">Tgl Peminjaman</span>
                                <span class="detail-value">
                                    <i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') }}
                                </span>
                            </div>

                            <div class="detail-item">
                                <span class="detail-label">Tgl Kembali</span>
                                <span class="detail-value">
                                    <i class="fas fa-calendar-check"></i> {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') }}
                                </span>
                            </div>

                            @if($pinjam->status === 'dipinjam')
                                @php
                                    $daysLeft = $pinjam->getDaysLeft();
                                @endphp
                                <div class="detail-item" style="grid-column: 1 / -1;">
                                    <span class="detail-label">⏱️ Status Pengembalian</span>
                                    <span class="detail-value" style="font-size: 16px; padding: 10px 12px; border-radius: 8px; display: inline-flex; width: fit-content;">
                                        @if($daysLeft <= 0)
                                            <i class="fas fa-exclamation-circle" style="color: #ef4444;"></i> 
                                            <span style="color: #ef4444; margin-left: 8px; font-weight: 800;">🔴 TERLAMBAT {{ abs($daysLeft) }} HARI</span>
                                        @elseif($daysLeft <= 3)
                                            <i class="fas fa-clock" style="color: #ff8c00;"></i>
                                            <span style="color: #ff8c00; margin-left: 8px; font-weight: 800;">⚠️ SISA {{ $daysLeft }} HARI (SEGERA KEMBALIKAN!)</span>
                                        @else
                                            <i class="fas fa-check" style="color: #10b981;"></i> 
                                            <span style="color: #10b981; margin-left: 8px; font-weight: 800;">✓ SISA {{ $daysLeft }} HARI</span>
                                        @endif
                                    </span>
                                </div>
                            @endif

                            @php
                                $denda = 0;
                                if ($pinjam->status === 'dipinjam' && $pinjam->isOverdue()) {
                                    $denda = $pinjam->calculateDenda();
                                } elseif ($pinjam->denda) {
                                    $denda = $pinjam->denda;
                                }
                            @endphp
                            @if($denda > 0)
                                <div class="detail-item">
                                    <span class="detail-label">Denda</span>
                                    <span class="detail-value" style="color: #ef4444; font-weight: 700;">
                                        <i class="fas fa-exclamation-triangle"></i> Rp {{ number_format($denda, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Kode Peminjaman Badge -->
                        @if($pinjam->status === 'dipinjam' && $pinjam->kode_peminjaman)
                            <div class="kode-badge">
                                <span class="kode-label">Kode Peminjaman:</span>
                                {{ $pinjam->kode_peminjaman }}
                                <button class="kode-copy-btn" onclick="copyToClipboard('{{ $pinjam->kode_peminjaman }}')">
                                    <i class="fas fa-copy"></i> Salin
                                </button>
                            </div>
                        @elseif($pinjam->status === 'menunggu')
                            <div style="margin-top: 12px; padding: 10px; background: rgba(255, 193, 7, 0.1); border-radius: 6px; font-size: 12px; color: #b45309;">
                                <i class="fas fa-info-circle"></i> Kode akan dikirim setelah admin menyetujui
                            </div>
                        @endif
                    </div>

                    <!-- Status Badge (Right Column) -->
                    <div class="peminjaman-card-right">
                        <span class="status-badge badge-{{ $pinjam->status }}">
                            @if($pinjam->status === 'menunggu')
                                <i class="fas fa-hourglass-half"></i> Menunggu
                            @elseif($pinjam->status === 'dipinjam')
                                <i class="fas fa-book-open"></i> Dipinjam
                            @elseif($pinjam->status === 'dikembalikan')
                                <i class="fas fa-check-circle"></i> Dikembalikan
                            @else
                                <i class="fas fa-times-circle"></i> Ditolak
                            @endif
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($peminjaman->hasPages())
            <div class="pagination">
                {{ $peminjaman->links() }}
            </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="empty-title">Belum Ada Riwayat Peminjaman</h2>
            <p class="empty-text">Mulai pinjam buku sekarang dan riwayatnya akan tampil di sini</p>
            <a href="{{ route('user.peminjaman-buku') }}" class="cta-button">
                <i class="fas fa-book"></i> Pinjam Buku Sekarang
            </a>
        </div>
    @endif
</div>

<script>
let currentFilter = 'semua';

function filterStatus(status) {
    currentFilter = status;
    
    // Update stat card active state
    document.querySelectorAll('.stat-card').forEach((card, index) => {
        card.classList.remove('active');
        
        // Determine which card corresponds to which status
        let cardStatus = 'semua';
        if (index === 1) cardStatus = 'menunggu';
        else if (index === 2) cardStatus = 'dipinjam';
        else if (index === 3) cardStatus = 'dikembalikan';
        else if (index === 4) cardStatus = 'ditolak';
        
        if (cardStatus === status) {
            card.classList.add('active');
        }
    });

    // Filter cards with smooth animation
    const cards = document.querySelectorAll('.peminjaman-card');
    cards.forEach(card => {
        const cardStatus = card.getAttribute('data-status');
        
        if (status === 'semua' || cardStatus === status) {
            card.classList.remove('hidden');
            card.style.animation = 'fadeIn 0.3s ease';
        } else {
            card.classList.add('hidden');
        }
    });

    // Add fadeIn animation if not exists
    if (!document.querySelector('style[data-fadeIn]')) {
        const style = document.createElement('style');
        style.setAttribute('data-fadeIn', '');
        style.textContent = `
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        `;
        document.head.appendChild(style);
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        alert('Kode Peminjaman berhasil disalin: ' + text);
    }).catch(() => {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = text;
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        alert('Kode Peminjaman berhasil disalin: ' + text);
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Set SEMUA as active by default
    const firstCard = document.querySelector('.stat-card.first');
    if (firstCard) {
        firstCard.classList.add('active');
    }
});
</script>

@endsection
