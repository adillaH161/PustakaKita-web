@extends('layouts.user')

@section('content')
<div class="kategori-list-container">
    <div class="kategori-list-header">
        <h1>Kategori Buku</h1>
        <p>Jelajahi koleksi buku kami berdasarkan kategori</p>
    </div>

    @if($kategoris && $kategoris->count() > 0)
        <div class="kategori-grid">
            @foreach($kategoris as $kategori)
                <div class="kategori-card">
                    <div class="kategori-card-header">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <div class="kategori-card-content">
                        <h3>{{ $kategori->nama }}</h3>
                        <p>{{ $kategori->deskripsi ?? 'Koleksi buku ' . strtolower($kategori->nama) }}</p>
                        
                        @php
                            $bukuCount = $kategori->buku_count ?? 0;
                        @endphp
                        
                        <div class="kategori-meta">
                            <span class="book-count">
                                <i class="fa-solid fa-book-open"></i> {{ $bukuCount }} buku
                            </span>
                        </div>
                    </div>
                    <div class="kategori-card-footer">
                        <a href="{{ route('kategori.buku', $kategori->id) }}" class="btn-lihat-kategori">
                            Lihat Kategori <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination-container">
            {{ $kategoris->links('pagination::bootstrap-4') }}
        </div>
    @else
        <div class="empty-state">
            <i class="fa-solid fa-inbox"></i>
            <h3>Tidak ada kategori</h3>
            <p>Belum ada kategori yang tersedia.</p>
            <a href="{{ route('index') }}" class="btn-back">Kembali ke Beranda</a>
        </div>
    @endif
</div>

<style>
    .kategori-list-container {
        width: 100%;
        padding: 30px;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .kategori-list-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .kategori-list-header h1 {
        font-size: 2.5em;
        color: #1a3a3a;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .kategori-list-header p {
        font-size: 1.1em;
        color: #666;
    }

    .kategori-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .kategori-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .kategori-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.15);
    }

    .kategori-card-header {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        padding: 30px;
        text-align: center;
    }

    .kategori-card-header i {
        font-size: 3em;
    }

    .kategori-card-content {
        padding: 20px;
        flex-grow: 1;
    }

    .kategori-card-content h3 {
        font-size: 1.3em;
        color: #1a3a3a;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .kategori-card-content p {
        color: #666;
        font-size: 0.95em;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .kategori-meta {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .book-count {
        background: #f0f0f0;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        color: #666;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .kategori-card-footer {
        padding: 0 20px 20px 20px;
        border-top: 1px solid #eee;
        padding-top: 15px;
    }

    .btn-lihat-kategori {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        justify-content: center;
        padding: 10px 15px;
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .btn-lihat-kategori:hover {
        background: linear-gradient(135deg, #1a3a3a 0%, #0a1a1a 100%);
        transform: translateX(2px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
    }

    .empty-state i {
        font-size: 4em;
        color: #ddd;
        margin-bottom: 20px;
        display: block;
    }

    .empty-state h3 {
        font-size: 1.5em;
        color: #1a3a3a;
        margin-bottom: 10px;
    }

    .empty-state p {
        color: #666;
        margin-bottom: 30px;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 25px;
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        text-decoration: none;
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: linear-gradient(135deg, #1a3a3a 0%, #0a1a1a 100%);
    }

    .pagination-container {
        display: flex;
        justify-content: center;
        margin-top: 40px;
        margin-bottom: 20px;
    }

    .pagination-container .pagination {
        gap: 5px;
    }

    .pagination-container .pagination .page-link {
        color: #2a5a5a;
        border: 1px solid #ddd;
        padding: 8px 12px;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .pagination-container .pagination .page-link:hover {
        background: #f0f0f0;
        color: #1a3a3a;
    }

    .pagination-container .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        border-color: #2a5a5a;
        color: white;
    }

    @media (max-width: 768px) {
        .kategori-list-container {
            padding: 20px;
        }

        .kategori-list-header h1 {
            font-size: 2em;
        }

        .kategori-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
    }

    @media (max-width: 480px) {
        .kategori-list-container {
            padding: 15px;
        }

        .kategori-list-header h1 {
            font-size: 1.5em;
        }

        .kategori-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection
