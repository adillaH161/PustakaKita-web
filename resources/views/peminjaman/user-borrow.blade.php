@extends('layouts.user')

@section('title', 'Pinjam Buku')

@section('content')
<style>
    .page-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    .page-header {
        margin-bottom: 40px;
    }

    .page-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .page-title i {
        color: #ff8c00;
    }

    .page-description {
        color: #888;
        font-size: 16px;
    }

    .filters-section {
        background: white;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .filters {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        align-items: center;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
        position: relative;
    }

    .search-box input {
        width: 100%;
        padding: 12px 20px 12px 40px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    .search-box input:focus {
        outline: none;
        border-color: #ff8c00;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #ccc;
    }

    .category-filters {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .filter-btn {
        background: white;
        border: 2px solid #ddd;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        white-space: nowrap;
    }

    .filter-btn:hover {
        border-color: #ff8c00;
        color: #ff8c00;
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .book-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s;
        border: 1px solid #f0f0f0;
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
        border-color: #ff8c00;
    }

    .book-cover {
        width: 100%;
        height: 240px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        overflow: hidden;
        position: relative;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-cover .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: white;
        font-weight: bold;
    }

    .book-info {
        padding: 15px;
    }

    .book-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 12px;
        color: #888;
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-category {
        display: inline-block;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(30, 90, 63, 0.05) 100%);
        color: #1e5a3f;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 4px;
        margin-bottom: 10px;
    }

    .book-actions {
        display: flex;
        gap: 8px;
        justify-content: space-between;
    }

    .btn-detail {
        flex: 1;
        padding: 8px;
        background: white;
        border: 2px solid #ff8c00;
        color: #ff8c00;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 12px;
        transition: all 0.3s;
        text-decoration: none;
        text-align: center;
    }

    .btn-detail:hover {
        background: #ff8c00;
        color: white;
    }

    .btn-like {
        width: 40px;
        height: 40px;
        border: 2px solid #ddd;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-like:hover {
        border-color: #ff8c00;
        color: #ff8c00;
    }

    .btn-like.liked {
        background: #ff8c00;
        color: white;
        border-color: #ff8c00;
    }

    .btn-borrow {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s;
        margin-top: 8px;
    }

    .btn-borrow:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 90, 63, 0.3);
    }

    /* MODAL STYLES */
    .modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        justify-content: center;
        align-items: center;
    }

    .modal-overlay.active {
        display: flex;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            transform: translateY(-50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        margin-bottom: 20px;
    }

    .modal-header h2 {
        font-size: 24px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 5px;
    }

    .modal-header p {
        color: #888;
        font-size: 14px;
    }

    .book-preview {
        background: #f5f5f5;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        border-left: 4px solid #ff8c00;
    }

    .book-preview h4 {
        font-weight: 600;
        color: #1a3a3a;
        margin-bottom: 8px;
    }

    .book-preview p {
        font-size: 13px;
        color: #666;
        margin: 4px 0;
    }

    .duration-section {
        margin-bottom: 25px;
    }

    .duration-section label {
        display: block;
        font-weight: 600;
        color: #1a3a3a;
        margin-bottom: 10px;
    }

    .duration-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .duration-btn {
        padding: 12px;
        border: 2px solid #ddd;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
        text-align: center;
    }

    .duration-btn:hover {
        border-color: #ff8c00;
        color: #ff8c00;
    }

    .duration-btn.active {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border-color: #ff8c00;
    }

    .modal-footer {
        display: flex;
        gap: 10px;
    }

    .btn-modal-submit,
    .btn-modal-cancel {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 14px;
    }

    .btn-modal-submit {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
    }

    .btn-modal-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 90, 63, 0.3);
    }

    .btn-modal-cancel {
        background: #f0f0f0;
        color: #666;
    }

    .btn-modal-cancel:hover {
        background: #e0e0e0;
    }

    .modal-loading {
        text-align: center;
        padding: 40px 20px;
    }

    .modal-loading .spinner {
        width: 50px;
        height: 50px;
        border: 4px solid #ddd;
        border-top-color: #ff8c00;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .modal-success {
        text-align: center;
        padding: 30px 20px;
    }

    .modal-success .success-icon {
        font-size: 64px;
        color: #10b981;
        margin-bottom: 20px;
        animation: scaleIn 0.5s ease;
    }

    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .modal-success h3 {
        font-size: 20px;
        font-weight: 700;
        color: #1a3a3a;
        margin-bottom: 10px;
    }

    .modal-success p {
        color: #666;
        margin-bottom: 20px;
    }

    .success-details {
        background: #f0f9ff;
        border-left: 4px solid #10b981;
        padding: 15px;
        border-radius: 6px;
        text-align: left;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .success-details p {
        margin: 8px 0;
        color: #333;
    }

    .success-details strong {
        color: #1a3a3a;
    }

    .btn-modal-close {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s;
    }

    .btn-modal-close:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(30, 90, 63, 0.3);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: white;
        border-radius: 12px;
    }

    .empty-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 20px;
        font-weight: 600;
        color: #888;
        margin-bottom: 10px;
    }

    .empty-text {
        color: #aaa;
    }

    .pagination {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin-top: 30px;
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

    @media (max-width: 768px) {
        .filters {
            flex-direction: column;
        }

        .search-box {
            width: 100%;
        }

        .category-filters {
            width: 100%;
        }

        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .book-cover {
            height: 180px;
        }

        .page-title {
            font-size: 24px;
        }
    }
</style>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-book"></i>
            Pinjam Buku
        </h1>
        <p class="page-description">Jelajahi koleksi buku dan pinjam buku favorit Anda</p>
    </div>

    <div class="filters-section">
        <div class="filters">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari judul atau pengarang...">
            </div>
            <div class="category-filters">
                <button class="filter-btn active" onclick="filterByCategory('semua')">
                    Semua
                </button>
                @foreach($kategoris as $kategori)
                    <button class="filter-btn" onclick="filterByCategory('{{ $kategori->id }}')">
                        {{ $kategori->nama }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    @if($bukus && $bukus->count() > 0)
        <div class="books-grid">
            @foreach($bukus as $buku)
                <div class="book-card" data-title="{{ strtolower($buku->judul) }}" data-author="{{ strtolower($buku->pengarang ?? '') }}" data-category="{{ $buku->kategori_id }}">
                    <div class="book-cover">
                        @if($buku->cover)
                            <img src="{{ asset($buku->cover) }}" alt="{{ $buku->judul }}">
                        @else
                            <div class="no-image">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>

                    <div class="book-info">
                        <h3 class="book-title">{{ $buku->judul }}</h3>
                        @if($buku->pengarang)
                            <p class="book-author">
                                <i class="fas fa-pen"></i> {{ $buku->pengarang }}
                            </p>
                        @endif

                        @if($buku->kategori)
                            <span class="book-category">{{ $buku->kategori->nama }}</span>
                        @endif

                        <div class="book-actions">
                            <a href="{{ route('buku.detail', $buku->id) }}" class="btn-detail">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                            <button class="btn-like {{ auth()->check() && auth()->user()->favorit()->where('buku_id', $buku->id)->exists() ? 'liked' : '' }}" 
                                    onclick="toggleLike(this, {{ $buku->id }})">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        
                        <button class="btn-borrow" onclick="openBorrowModal({{ $buku->id }}, '{{ $buku->judul }}', '{{ $buku->pengarang }}')">
                            <i class="fas fa-book-reader"></i> Pinjam
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        @if($bukus->hasPages())
            <div class="pagination">
                {{ $bukus->links() }}
            </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="empty-title">Tidak ada buku yang ditemukan</h2>
            <p class="empty-text">Coba ubah filter pencarian Anda</p>
        </div>
    @endif
</div>

<!-- BORROW MODAL -->
<div class="modal-overlay" id="borrowModal">
    <div class="modal-content">
        <!-- FORM STATE -->
        <div id="borrowForm" class="modal-state">
            <div class="modal-header">
                <h2><i class="fas fa-book-reader"></i> Pinjam Buku</h2>
                <p>Pilih durasi peminjaman buku</p>
            </div>

            <div class="book-preview">
                <h4 id="borrowBookTitle">-</h4>
                <p id="borrowBookAuthor">-</p>
            </div>

            <div class="duration-section">
                <label>Durasi Peminjaman</label>
                <div class="duration-options">
                    <button type="button" class="duration-btn" onclick="selectDuration(this, 3)">
                        <i class="fas fa-calendar-days"></i><br>
                        3 Hari
                    </button>
                    <button type="button" class="duration-btn" onclick="selectDuration(this, 7)">
                        <i class="fas fa-calendar-week"></i><br>
                        7 Hari
                    </button>
                    <button type="button" class="duration-btn active" onclick="selectDuration(this, 14)">
                        <i class="fas fa-calendar-alt"></i><br>
                        14 Hari
                    </button>
                </div>
            </div>

            <input type="hidden" id="selectedDuration" value="14">
            <input type="hidden" id="selectedBukuId" value="">

            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeBorrowModal()">
                    Batal
                </button>
                <button type="button" class="btn-modal-submit" onclick="submitBorrow()">
                    <i class="fas fa-check"></i> Kirim Permintaan
                </button>
            </div>
        </div>

        <!-- LOADING STATE -->
        <div id="borrowLoading" class="modal-state" style="display:none;">
            <div class="modal-loading">
                <div class="spinner"></div>
                <p style="color: #666; font-weight: 600;">Memproses permintaan Anda...</p>
            </div>
        </div>

        <!-- SUCCESS STATE -->
        <div id="borrowSuccess" class="modal-state" style="display:none;">
            <div class="modal-success">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Berhasil!</h3>
                <p>Permintaan pinjam buku Anda telah dikirim</p>
                
                <div class="success-details">
                    <p><strong>Judul Buku:</strong> <span id="successBookTitle">-</span></p>
                    <p><strong>Pengarang:</strong> <span id="successBookAuthor">-</span></p>
                    <p><strong>Durasi:</strong> <span id="successDuration">-</span> hari</p>
                    <p><strong>Status:</strong> <span style="color: #f59e0b;">Menunggu Persetujuan Admin</span></p>
                </div>

                <p style="font-size: 12px; color: #888; margin-bottom: 20px;">
                    Anda akan mendapatkan kode peminjaman ketika admin menyetujui permintaan Anda
                </p>

                <button type="button" class="btn-modal-close" onclick="closeBorrowModal()">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let selectedBukuId = null;
let selectedDuration = 14;

function openBorrowModal(bukuId, judul, pengarang) {
    if (!{{ auth()->check() ? 'true' : 'false' }}) {
        window.location.href = '{{ route('login') }}';
        return;
    }

    selectedBukuId = bukuId;
    selectedDuration = 14;
    
    document.getElementById('selectedBukuId').value = bukuId;
    document.getElementById('selectedDuration').value = 14;
    document.getElementById('borrowBookTitle').textContent = judul;
    document.getElementById('borrowBookAuthor').textContent = '👤 ' + pengarang;
    document.getElementById('successBookTitle').textContent = judul;
    document.getElementById('successBookAuthor').textContent = pengarang;
    
    // Reset modal states
    document.getElementById('borrowForm').style.display = 'block';
    document.getElementById('borrowLoading').style.display = 'none';
    document.getElementById('borrowSuccess').style.display = 'none';
    
    document.getElementById('borrowModal').classList.add('active');
}

function closeBorrowModal() {
    document.getElementById('borrowModal').classList.remove('active');
}

function selectDuration(btn, days) {
    // Remove active from all buttons
    document.querySelectorAll('.duration-btn').forEach(b => {
        b.classList.remove('active');
    });
    
    // Add active to clicked button
    btn.classList.add('active');
    
    // Update value
    selectedDuration = days;
    document.getElementById('selectedDuration').value = days;
}

function submitBorrow() {
    const bukuId = document.getElementById('selectedBukuId').value;
    const duration = document.getElementById('selectedDuration').value;
    
    if (!bukuId || !duration) {
        alert('Mohon pilih buku dan durasi terlebih dahulu');
        return;
    }
    
    // Show loading
    document.getElementById('borrowForm').style.display = 'none';
    document.getElementById('borrowLoading').style.display = 'block';
    
    // Send request
    fetch('{{ route("peminjaman.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            buku_id: parseInt(bukuId),
            durasi: parseInt(duration)
        })
    })
    .then(response => {
        return response.json().then(data => {
            return { status: response.status, data: data };
        });
    })
    .then(result => {
        if (result.status === 200 && result.data.success) {
            // Show success with book data
            document.getElementById('successBookTitle').textContent = result.data.data.buku_judul || '-';
            document.getElementById('successBookAuthor').textContent = result.data.data.buku_pengarang || '-';
            document.getElementById('successDuration').textContent = result.data.data.durasi || '-';
            document.getElementById('borrowLoading').style.display = 'none';
            document.getElementById('borrowSuccess').style.display = 'block';
        } else {
            const errorMsg = result.data.message || 'Terjadi kesalahan yang tidak diketahui';
            alert('Error: ' + errorMsg);
            document.getElementById('borrowLoading').style.display = 'none';
            document.getElementById('borrowForm').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan jaringan: ' + error.message);
        document.getElementById('borrowLoading').style.display = 'none';
        document.getElementById('borrowForm').style.display = 'block';
    });
}

// Close modal when clicking outside
document.getElementById('borrowModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeBorrowModal();
    }
});
</script>
@endsection
function filterByCategory(categoryId) {
    // Update active button
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('active');
    });
}

document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const books = document.querySelectorAll('.book-card');

    books.forEach(book => {
        const title = book.dataset.title;
        const author = book.dataset.author;

        if (title.includes(searchTerm) || author.includes(searchTerm)) {
            book.style.display = '';
        } else {
            book.style.display = 'none';
        }
    });
});
</script>
@endsection
