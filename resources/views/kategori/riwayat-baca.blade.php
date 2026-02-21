@extends('layouts.user')

@section('title', 'Riwayat Baca')

@section('content')
<style>
    .page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 30px;
    }

    .riwayat-header {
        margin-bottom: 40px;
        padding: 30px;
        border-bottom: 3px solid #d4af37;
        background: linear-gradient(135deg, rgba(42, 90, 90, 0.05) 0%, rgba(212, 175, 55, 0.05) 100%);
        border-radius: 12px;
        margin: -30px -30px 40px -30px;
    }

    .riwayat-header h1 {
        font-size: 32px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .riwayat-header h1 i {
        color: #d4af37;
        font-size: 36px;
    }

    .riwayat-subtitle {
        font-size: 14px;
        color: #999;
    }

    .riwayat-list {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .riwayat-item {
        background: white;
        border-radius: 12px;
        padding: 25px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        display: flex;
        gap: 25px;
        align-items: flex-start;
    }

    .riwayat-item:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
    }

    .riwayat-cover {
        position: relative;
        overflow: hidden;
        height: 200px;
        width: 140px;
        flex-shrink: 0;
        background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
        border-radius: 8px;
    }

    .riwayat-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .riwayat-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #4CAF50;
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .riwayat-info {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .riwayat-title {
        font-size: 20px;
        font-weight: 700;
        color: #1a1a1a;
    }

    .riwayat-author {
        font-size: 13px;
        color: #666;
    }

    .riwayat-date {
        font-size: 13px;
        color: #999;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .riwayat-date i {
        color: #d4af37;
    }

    .riwayat-actions {
        display: flex;
        gap: 12px;
        margin-top: 12px;
        flex-wrap: wrap;
    }

    .riwayat-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 20px;
        border: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-baca {
        background: #4CAF50;
        color: white;
    }

    .btn-baca:hover {
        background: #45a049;
        transform: translateY(-2px);
    }

    .btn-hapus {
        background: #f44336;
        color: white;
    }

    .btn-hapus:hover {
        background: #da190b;
        transform: translateY(-2px);
    }

    .kategori-badge {
        display: inline-flex;
        align-items: center;
        background: #4CAF50;
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        width: fit-content;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state-title {
        font-size: 20px;
        font-weight: 700;
        color: #999;
        margin-bottom: 10px;
    }

    .empty-state-text {
        font-size: 14px;
        color: #bbb;
        margin-bottom: 30px;
    }

    .empty-state-btn {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 30px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .empty-state-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(42, 90, 90, 0.3);
    }

    @media (max-width: 768px) {
        .riwayat-list {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        }

        .riwayat-header h1 {
            font-size: 24px;
        }
    }
</style>

<div class="page-container">
    <!-- HEADER -->
    <div class="riwayat-header">
        <h1>
            <i class="fas fa-clock"></i>
            Riwayat Baca
        </h1>
        <p class="riwayat-subtitle">Koleksi buku yang telah Anda baca</p>
    </div>

    @if($riwayatBaca && count($riwayatBaca) > 0)
        <div class="riwayat-list">
            @foreach($riwayatBaca as $buku)
            <div class="riwayat-item">
                <div class="riwayat-cover">
                    <img src="{{ asset($buku['image']) }}" alt="{{ $buku['judul'] }}">
                    <span class="riwayat-badge">Selesai</span>
                </div>
                <div class="riwayat-info">
                    <div class="riwayat-title">{{ $buku['judul'] }}</div>
                    <div class="riwayat-author">{{ $buku['penulis'] }}</div>
                    <div class="riwayat-date">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $buku['tanggal_baca'] }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fa-regular fa-bookmark"></i>
            </div>
            <div class="empty-state-title">Belum Ada Riwayat Baca</div>
            <p class="empty-state-text">Mulai membaca buku dan riwayat Anda akan tersimpan di sini</p>
            <a href="{{ route('index') }}" class="empty-state-btn">
                <i class="fa-solid fa-book-open"></i> Jelajahi Buku
            </a>
        </div>
    @endif
</div>
@endsection
