@extends('layouts.user')

@section('content')
<div class="kategori-container">
    <div class="kategori-header">
        <div class="kategori-header-icon">
            <i class="fa-solid fa-book"></i>
        </div>
        <div class="kategori-header-content">
            <h1>{{ $kategori->nama }}</h1>
            <p>{{ $kategori->deskripsi ?? 'Koleksi buku ' . strtolower($kategori->nama) }}</p>
        </div>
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
                        <div class="book-rating">
                            @php
                                $rating = $buku->average_rating;
                                $fullStars = floor($rating);
                                $hasHalfStar = ($rating - $fullStars) >= 0.5;
                            @endphp
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $fullStars)
                                    <i class="fas fa-star" style="color: #ffc107;"></i>
                                @elseif($i == $fullStars + 1 && $hasHalfStar)
                                    <i class="fas fa-star-half-alt" style="color: #ffc107;"></i>
                                @else
                                    <i class="fas fa-star" style="color: #ddd;"></i>
                                @endif
                            @endfor
                            <span class="rating-text">{{ number_format($rating, 1) }}</span>
                        </div>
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
                        <div class="book-actions">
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
            <p>Kategori {{ $kategori->nama }} belum memiliki buku.</p>
            <a href="{{ route('index') }}" class="btn-back">Kembali ke Beranda</a>
        </div>
    @endif
</div>

<style>
    .kategori-container {
        width: 100%;
        padding: 30px;
    }

    .kategori-header {
        padding: 30px;
        background: linear-gradient(135deg, #2a5a5a 0%, #1a3a3a 100%);
        color: white;
        margin-bottom: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .kategori-header-icon {
        font-size: 48px;
        color: #d4af37;
    }

    .kategori-header-content h1 {
        margin: 0;
        font-size: 32px;
        font-weight: 700;
    }

    .kategori-header-content p {
        margin: 5px 0 0 0;
        font-size: 14px;
        color: #c9c9c9;
    }

    .books-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)) !important;
        gap: 40px 30px !important;
        margin-bottom: 40px !important;
        padding: 50px !important;
    }

    .book-card {
        background: white !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08) !important;
        transition: all 0.3s ease !important;
        border-left: 6px solid #d4af37 !important;
        display: flex !important;
        flex-direction: column !important;
        margin: 0 !important;
        width: 100% !important;
        min-height: 350px !important;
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
        margin: 0 0 10px 0;
        line-height: 1.4;
    }

    .book-rating {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 12px;
        font-size: 12px;
    }

    .book-rating i {
        font-size: 12px;
    }

    .rating-text {
        color: #666;
        font-weight: 600;
        font-size: 13px;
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

    .book-actions {
        display: flex;
        gap: 10px;
        margin-top: auto;
        width: 100%;
    }

    .btn-baca {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%);
        color: white;
        text-decoration: none;
        padding: 10px 16px;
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

    .pagination .disabled span {
        opacity: 0.5;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 15px;
        }

        .kategori-header {
            padding: 20px;
            flex-direction: column;
            text-align: center;
        }

        .kategori-header-content h1 {
            font-size: 24px;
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

    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes bounce {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.2);
        }
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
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

    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    @keyframes spin {
        from {
            transform: rotate(0deg);
        }
        to {
            transform: rotate(360deg);
        }
    }

    @keyframes bounce {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
</style>

<!-- PINJAM MODAL -->
<div id="pinjamModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 12px; padding: 30px; max-width: 400px; width: 90%; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15); animation: slideUp 0.3s ease-out;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="margin: 0; font-size: 20px; color: #333;">📚 Pinjam Buku</h2>
            <button onclick="closePinjamModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
        </div>

        <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Durasi Peminjaman:</label>
            <select id="durasiPinjam" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; cursor: pointer;">
                <option value="7">7 hari</option>
                <option value="14">14 hari</option>
                <option value="21">21 hari</option>
                <option value="30">30 hari</option>
            </select>
            <small style="color: #999; margin-top: 8px; display: block;">Pilih berapa hari Anda ingin meminjam buku ini</small>
        </div>

        <div style="background: #f0f8ff; border-left: 4px solid #2196F3; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; color: #555;">
            <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 8px;"></i>
            <strong>Catatan:</strong> Buku harus dikembalikan sesuai tanggal jatuh tempo. Denda keterlambatan akan dikenakan jika terlambat.
        </div>

        <div style="display: flex; gap: 10px;">
            <button onclick="closePinjamModal()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'">
                Batal
            </button>
            <button onclick="submitPinjam()" style="flex: 1; padding: 12px; border: none; border-radius: 8px; background: #2e8b57; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#237d42'" onmouseout="this.style.background='#2e8b57'">
                Pinjam Buku
            </button>
        </div>
    </div>
</div>

<script>
    let selectedBookId = null;

    function pinjamBuku(bookId) {
        selectedBookId = bookId;
        document.getElementById('pinjamModal').style.display = 'flex';
    }

    function closePinjamModal() {
        const modal = document.getElementById('pinjamModal');
        const modalContent = document.querySelector('#pinjamModal > div');
        
        // Restore original modal content
        const originalForm = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 style="margin: 0; font-size: 20px; color: #333;">📚 Pinjam Buku</h2>
                <button onclick="closePinjamModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">&times;</button>
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-weight: 600; margin-bottom: 8px; color: #333;">Durasi Peminjaman:</label>
                <select id="durasiPinjam" style="width: 100%; padding: 10px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; font-family: inherit; cursor: pointer;">
                    <option value="7">7 hari</option>
                    <option value="14">14 hari</option>
                    <option value="21">21 hari</option>
                    <option value="30">30 hari</option>
                </select>
                <small style="color: #999; margin-top: 8px; display: block;">Pilih berapa hari Anda ingin meminjam buku ini</small>
            </div>

            <div style="background: #f0f8ff; border-left: 4px solid #2196F3; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-size: 13px; color: #555;">
                <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 8px;"></i>
                <strong>Catatan:</strong> Buku harus dikembalikan sesuai tanggal jatuh tempo. Denda keterlambatan akan dikenakan jika terlambat.
            </div>

            <div style="display: flex; gap: 10px;">
                <button onclick="closePinjamModal()" style="flex: 1; padding: 12px; border: 2px solid #ddd; border-radius: 8px; background: white; color: #333; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='white'">
                    Batal
                </button>
                <button onclick="submitPinjam()" style="flex: 1; padding: 12px; border: none; border-radius: 8px; background: #2e8b57; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;" onmouseover="this.style.background='#237d42'" onmouseout="this.style.background='#2e8b57'">
                    Pinjam Buku
                </button>
            </div>
        `;
        
        modalContent.innerHTML = originalForm;
        modal.style.display = 'none';
        if (document.getElementById('durasiPinjam')) {
            document.getElementById('durasiPinjam').value = '7';
        }
    }

    function submitPinjam() {
        const durasi = parseInt(document.getElementById('durasiPinjam').value);
        if (!durasi || durasi < 1) {
            alert('Durasi harus minimal 1 hari');
            return;
        }

        // Show processing modal
        const modalContent = document.querySelector('#pinjamModal > div');
        modalContent.innerHTML = `
            <div style="text-align: center; padding: 60px 30px; animation: slideUp 0.3s ease-out;">
                <div style="font-size: 80px; color: #ff8c00; margin-bottom: 20px; animation: spin 2s linear infinite;">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <h2 style="margin: 0; font-size: 26px; color: #333; margin-bottom: 10px; font-weight: 700;">Memproses Permintaan</h2>
                <p style="color: #666; margin: 0; line-height: 1.6; font-size: 15px;">Mohon tunggu sebentar...</p>
            </div>
        `;

        const baseUrl = document.querySelector('meta[name="base-url"]')?.content || '';
        const url = baseUrl + `/buku/${selectedBookId}/pinjam`;

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ durasi: durasi })
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (response.status === 401) {
                window.location.href = '{{ route("login") }}';
                return null;
            }
            // Get response text first to check if it's valid JSON
            return response.text().then(text => {
                console.log('Response text:', text);
                try {
                    return JSON.parse(text);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    console.error('Response was HTML:', text.substring(0, 200));
                    return { 
                        success: false, 
                        message: 'Terjadi kesalahan pada server. Silakan coba lagi.' 
                    };
                }
            });
        })
        .then(data => {
            if (!data) return;
            console.log('Response data:', data);
            
            if (data && data.success === true) {
                // Calculate return date
                const today = new Date();
                const returnDate = new Date(today);
                returnDate.setDate(returnDate.getDate() + durasi);
                const returnDateStr = returnDate.toLocaleDateString('id-ID', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric' 
                });

                // Show success modal
                modalContent.innerHTML = `
                    <div style="text-align: center; padding: 40px 30px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); border-radius: 16px; border: 3px solid #4caf50; animation: slideUp 0.3s ease-out;">
                        <div style="font-size: 80px; color: #2e7d32; margin-bottom: 20px; animation: bounce 0.6s ease-in-out;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h2 style="margin: 0; font-size: 28px; color: #1b5e20; margin-bottom: 15px; font-weight: 700;">✓ BERHASIL!</h2>
                        <p style="color: #2e7d32; margin: 0 0 25px 0; line-height: 1.6; font-size: 16px; font-weight: 500;">Permintaan peminjaman Anda telah dikirim</p>
                        
                        <div style="color: #1b5e20; font-size: 14px; margin: 20px 0; padding: 20px; background: rgba(255, 255, 255, 0.9); border-radius: 10px; border-left: 5px solid #4caf50; line-height: 1.8; text-align: left;">
                            <div style="margin-bottom: 12px;">
                                <strong style="display: block; margin-bottom: 4px;">📚 Buku:</strong>
                                <span>${data.buku_judul || 'Buku'}</span>
                            </div>
                            <div style="margin-bottom: 12px;">
                                <strong style="display: block; margin-bottom: 4px;">📅 Durasi Peminjaman:</strong>
                                <span>${durasi} Hari</span>
                            </div>
                            <div>
                                <strong style="display: block; margin-bottom: 4px;">🔄 Tanggal Kembali:</strong>
                                <span>${returnDateStr}</span>
                            </div>
                        </div>

                        <p style="font-size: 13px; color: #555; margin: 20px 0 0 0; padding-top: 15px; border-top: 1px solid rgba(30, 90, 63, 0.2);">
                            <i class="fas fa-info-circle" style="color: #2196F3; margin-right: 6px;"></i>
                            Silakan tunggu konfirmasi dari admin. Buku akan siap diambil.
                        </p>

                        <button onclick="closePinjamModal()" style="margin-top: 25px; padding: 14px 50px; border: none; border-radius: 8px; background: linear-gradient(135deg, #4caf50 0%, #45a049 100%); color: white; font-weight: 700; cursor: pointer; transition: all 0.3s; font-size: 16px;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            ✓ Tutup
                        </button>
                    </div>
                `;
            } else {
                // Show error modal
                const errorMsg = (data && data.message) ? data.message : 'Terjadi kesalahan saat memproses peminjaman';
                console.error('Error response:', errorMsg);
                
                modalContent.innerHTML = `
                    <div style="text-align: center; padding: 40px 30px; background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%); border-radius: 16px; border: 3px solid #ef5350; animation: slideUp 0.3s ease-out;">
                        <div style="font-size: 80px; color: #c62828; margin-bottom: 20px; animation: bounce 0.6s ease-in-out;">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h2 style="margin: 0; font-size: 28px; color: #b71c1c; margin-bottom: 15px; font-weight: 700;">✗ Gagal!</h2>
                        <p style="color: #c62828; margin: 0 0 20px 0; line-height: 1.6; font-size: 15px; font-weight: 500;">${errorMsg}</p>
                        
                        <p style="font-size: 13px; color: #666; margin: 15px 0; padding: 12px; background: rgba(255, 255, 255, 0.8); border-radius: 6px;">
                            Silakan cek riwayat peminjaman Anda atau hubungi admin jika masalah berlanjut.
                        </p>

                        <button onclick="closePinjamModal()" style="margin-top: 20px; padding: 12px 40px; border: none; border-radius: 8px; background: linear-gradient(135deg, #ef5350 0%, #e53935 100%); color: white; font-weight: 700; cursor: pointer; transition: all 0.3s; font-size: 15px;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            Tutup
                        </button>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Fetch Error:', error);
            modalContent.innerHTML = `
                <div style="text-align: center; padding: 40px 30px; background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%); border-radius: 16px; border: 3px solid #ef5350; animation: slideUp 0.3s ease-out;">
                    <div style="font-size: 80px; color: #c62828; margin-bottom: 20px;">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h2 style="margin: 0; font-size: 28px; color: #b71c1c; margin-bottom: 15px; font-weight: 700;">✗ Terjadi Kesalahan!</h2>
                    <p style="color: #c62828; margin: 0 0 20px 0; line-height: 1.6; font-size: 15px;">Gagal terhubung ke server. Pastikan Anda terhubung internet.</p>
                    
                    <p style="font-size: 12px; color: #666; margin: 10px 0; padding: 10px; background: rgba(255, 255, 255, 0.8); border-radius: 6px; border-left: 3px solid #ff9800;">
                        Error: ${error.message}
                    </p>

                    <button onclick="closePinjamModal()" style="margin-top: 20px; padding: 12px 40px; border: none; border-radius: 8px; background: linear-gradient(135deg, #ef5350 0%, #e53935 100%); color: white; font-weight: 700; cursor: pointer; transition: all 0.3s; font-size: 15px;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                        Tutup
                    </button>
                </div>
            `;
        });
    }
</script>
@endsection
