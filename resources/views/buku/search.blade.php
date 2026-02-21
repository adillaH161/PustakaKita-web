@extends('layouts.user')

@section('content')
<div class="search-container">
    <div class="search-header">
        <div class="search-header-content">
            <h1>
                <i class="fa-solid fa-magnifying-glass"></i>
                @if($query)
                    Hasil Pencarian: "{{ $query }}"
                @else
                    Jelajahi Buku
                @endif
            </h1>
            <p>
                @if($query)
                    Ditemukan <strong>{{ $books->total() }}</strong> buku
                @else
                    Cari buku favorit Anda
                @endif
            </p>
        </div>
        
        <form method="GET" action="{{ route('search') }}" class="search-form">
            <input type="text" name="q" value="{{ $query }}" placeholder="Cari buku atau pengarang..." class="search-input">
            <button type="submit" class="search-btn">
                <i class="fa-solid fa-search"></i> Cari
            </button>
        </form>
    </div>

    @if($books->count() > 0)
        <div class="books-grid">
            @foreach($books as $buku)
                <div class="book-card">
                    <div class="book-cover">
                        @if($buku->cover)
                            <img src="{{ asset('storage/buku/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="book-cover-image">
                        @else
                            <div class="book-placeholder">
                                <i class="fa-solid fa-book"></i>
                            </div>
                        @endif
                    </div>
                    <div class="book-info">
                        <h3 class="book-title">{{ $buku->judul }}</h3>
                        <p class="book-detail">
                            <strong>Pengarang:</strong> {{ $buku->pengarang ?? '-' }}
                        </p>
                        <p class="book-detail">
                            <strong>Penerbit:</strong> {{ $buku->penerbit ?? '-' }}
                        </p>
                        <p class="book-detail">
                            <strong>Tahun:</strong> {{ $buku->tahun_terbit ?? '-' }}
                        </p>
                        <p class="book-stock">
                            <strong>Stok:</strong> 
                            <span class="stock-badge {{ $buku->stok > 0 ? 'available' : 'unavailable' }}">
                                {{ $buku->stok > 0 ? $buku->stok . ' tersedia' : 'Tidak tersedia' }}
                            </span>
                        </p>
                        <p class="book-category">
                            <strong>Kategori:</strong> 
                            <span class="category-badge">{{ $buku->kategori->nama ?? 'Uncategorized' }}</span>
                        </p>
                        <div class="book-actions">
                            @if($buku->stok > 0)
                                @auth
                                    <button type="button" class="btn-pinjam" onclick="openDurasiModal({{ $buku->id }}, '{{ $buku->judul }}')">
                                        <i class="fa-solid fa-bookmark"></i> Pinjam
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="btn-pinjam">
                                        <i class="fa-solid fa-bookmark"></i> Pinjam
                                    </a>
                                @endauth
                            @else
                                <button class="btn-pinjam disabled">
                                    <i class="fa-solid fa-ban"></i> Tidak Tersedia
                                </button>
                            @endif

                            <a href="{{ route('buku.detail', $buku->id) }}" class="btn-baca">
                                <i class="fa-solid fa-book-open"></i> Baca
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($books->hasPages())
            <div class="pagination-wrapper">
                {{ $books->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <i class="fa-solid fa-inbox"></i>
            <h3>Tidak ada buku</h3>
            @if($query)
                <p>Tidak ada buku yang cocok dengan "<strong>{{ $query }}</strong>". Coba dengan kata kunci lain.</p>
            @else
                <p>Belum ada buku tersedia saat ini.</p>
            @endif
            <a href="{{ route('index') }}" class="btn-back">Kembali ke Beranda</a>
        </div>
    @endif
</div>

<style>
    .search-container {
        width: 100%;
        padding: 30px;
    }

    .search-header {
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        padding: 40px 30px;
        border-radius: 12px;
        margin-bottom: 40px;
    }

    .search-header-content h1 {
        margin: 0 0 15px 0;
        font-size: 32px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .search-header-content h1 i {
        color: #d4af37;
        font-size: 36px;
    }

    .search-header-content p {
        margin: 0 0 20px 0;
        font-size: 14px;
        color: #c9c9c9;
    }

    .search-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 200px;
        padding: 12px 16px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        background: white;
    }

    .search-btn {
        padding: 12px 28px;
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }

    .book-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border-left: 4px solid #d4af37;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        transform: translateY(-5px);
    }

    .book-cover {
        width: 100%;
        height: 140px;
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 2px solid #e0e0e0;
    }

    .book-placeholder {
        font-size: 32px;
        color: #d4af37;
    }

    .book-cover-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .book-info {
        padding: 18px;
        flex: 1;
        display: flex;
        flex-direction: column;
        text-align: center;
        justify-content: center;
        align-items: center;
    }

    .book-title {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a1a;
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .book-detail {
        font-size: 13px;
        color: #666;
        margin: 6px 0;
        line-height: 1.5;
    }

    .book-stock {
        font-size: 13px;
        color: #666;
        margin: 10px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .book-category {
        font-size: 13px;
        color: #666;
        margin: 6px 0;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .stock-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .stock-badge.available {
        background: rgba(200, 230, 201, 0.85);
        color: #2e7d32;
    }

    .stock-badge.unavailable {
        background: rgba(255, 205, 210, 0.85);
        color: #c62828;
    }

    .category-badge {
        padding: 4px 12px;
        border-radius: 20px;
        background: #e3f2fd;
        color: #1976d2;
        font-size: 11px;
        font-weight: 600;
        display: inline-block;
        white-space: nowrap;
    }

    .btn-pinjam {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        background: linear-gradient(135deg, #f57c00 0%, #ff9800 100%);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        flex: 1;
        white-space: nowrap;
    }

    .btn-pinjam:hover:not(.disabled) {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #e65100 0%, #f57c00 100%);
        box-shadow: 0 6px 16px rgba(245, 124, 0, 0.5);
    }

    .btn-pinjam.disabled {
        background: linear-gradient(135deg, #bdbdbd 0%, #ccc 100%);
        cursor: not-allowed;
        opacity: 0.6;
    }

    .btn-pinjam:hover:not(.disabled) {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 152, 0, 0.3);
    }

    .btn-pinjam.disabled {
        background: #ccc;
        cursor: not-allowed;
        opacity: 0.6;
    }

    .book-actions {
        display: flex;
        gap: 10px;
        margin-top: auto;
        width: 100%;
    }

    .book-actions form {
        flex: 1;
    }

    .btn-baca {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-baca:hover {
        transform: translateY(-2px);
        background: linear-gradient(135deg, #0d1f1f 0%, #1a3a3a 100%);
        box-shadow: 0 6px 16px rgba(26, 58, 58, 0.5);
    }

    .btn-baca:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(42, 90, 90, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }

    .empty-state i {
        font-size: 64px;
        color: #ddd;
        display: block;
        margin-bottom: 20px;
    }

    .empty-state h3 {
        font-size: 20px;
        font-weight: 700;
        color: #999;
        margin: 0 0 10px 0;
    }

    .empty-state p {
        font-size: 14px;
        color: #bbb;
        margin: 0 0 30px 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2a5a5a;
        text-decoration: none;
        font-weight: 600;
        padding: 10px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: #f5f7fa;
        gap: 12px;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    .pagination {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pagination a,
    .pagination span {
        padding: 10px 14px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        text-decoration: none;
        color: #1a1a1a;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        border-color: #2a5a5a;
        background: #f5f7fa;
    }

    .pagination .active span {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
        border-color: #d4af37;
    }

    @media (max-width: 768px) {
        .search-header {
            padding: 20px;
        }

        .search-header-content h1 {
            font-size: 24px;
        }

        .search-form {
            flex-direction: column;
        }

        .search-input,
        .search-btn {
            width: 100%;
        }

        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 15px;
        }
    }

    /* DURASI MODAL */
    .durasi-modal {
        display: none;
        position: fixed;
        z-index: 2000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    @keyframes slideDown {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .durasi-modal-content {
        background-color: white;
        margin: 10% auto;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 400px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideDown 0.3s ease;
    }

    .durasi-modal h2 {
        color: #2a5a5a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 22px;
    }

    .durasi-form-group {
        margin-bottom: 20px;
    }

    .durasi-form-group label {
        display: block;
        color: #2a5a5a;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .durasi-form-group input {
        width: 100%;
        padding: 12px;
        border: 2px solid #e0e0e0;
        border-radius: 6px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .durasi-form-group input:focus {
        outline: none;
        border-color: #ff9800;
        box-shadow: 0 0 10px rgba(255, 152, 0, 0.2);
    }

    .durasi-info {
        background: #f5f7fa;
        padding: 12px;
        border-radius: 6px;
        font-size: 12px;
        color: #666;
        margin-bottom: 20px;
    }

    .durasi-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-durasi-cancel {
        background-color: #f0f0f0;
        color: #333;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-durasi-cancel:hover {
        background-color: #e0e0e0;
    }

    .btn-durasi-submit {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-durasi-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(255, 152, 0, 0.3);
    }
</style>

<!-- DURASI MODAL -->
<div id="durasiModal" class="durasi-modal">
    <div class="durasi-modal-content">
        <h2>
            <i class="fas fa-calendar"></i>
            Pilih Durasi Peminjaman
        </h2>
        <form id="durasiForm" method="POST">
            @csrf
            <div class="durasi-form-group">
                <label for="durasiInput">Durasi Peminjaman (Hari)</label>
                <input type="number" id="durasiInput" name="durasi" min="1" max="90" value="7" required>
            </div>
            <div class="durasi-info">
                <i class="fas fa-info-circle"></i>
                Durasi peminjaman minimal 1 hari dan maksimal 90 hari. Buku harus dikembalikan sesuai tanggal yang ditentukan.
            </div>
            <div class="durasi-modal-footer">
                <button type="button" class="btn-durasi-cancel" onclick="closeDurasiModal()">Batal</button>
                <button type="submit" class="btn-durasi-submit">Pinjam Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentBukuId = null;

    function openDurasiModal(bukuId, judulBuku) {
        currentBukuId = bukuId;
        document.getElementById('durasiForm').action = `/buku/${bukuId}/pinjam`;
        document.getElementById('durasiModal').style.display = 'block';
    }

    function closeDurasiModal() {
        document.getElementById('durasiModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const durasiModal = document.getElementById('durasiModal');
        if (event.target === durasiModal) {
            durasiModal.style.display = 'none';
        }
    }

    document.getElementById('durasiForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const durasi = document.getElementById('durasiInput').value;
        
        if (!durasi || durasi < 1 || durasi > 90) {
            alert('Durasi harus antara 1-90 hari');
            return;
        }

        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ Buku berhasil dipinjam! Durasi: ' + durasi + ' hari');
                closeDurasiModal();
                window.location.href = '{{ route("user.riwayat-peminjaman") }}';
            } else {
                alert('❌ ' + (data.message || 'Gagal meminjam buku'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat memproses peminjaman');
        });
    });
</script>
@endsection
