@extends('layouts.user')

@section('title', 'Pinjam Buku')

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

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
        padding: 30px;
    }

    .book-card {
        background: white;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        cursor: pointer;
    }

    .book-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.15);
    }

    .book-cover {
        width: 100%;
        height: 180px;
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        color: white;
        font-weight: bold;
        overflow: hidden;
        object-fit: cover;
    }

    .book-info {
        padding: 12px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }

    .book-title {
        font-size: 14px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 6px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 11px;
        color: #888;
        margin-bottom: 8px;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-category {
        display: inline-block;
        padding: 4px 8px;
        background: linear-gradient(135deg, rgba(30, 90, 63, 0.1) 0%, rgba(30, 90, 63, 0.05) 100%);
        border-radius: 4px;
        font-size: 10px;
        color: #1e5a3f;
        font-weight: 700;
        margin-bottom: 8px;
        width: fit-content;
    }

    .borrow-btn {
        padding: 8px 12px;
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: 700;
        cursor: pointer;
        font-size: 11px;
        transition: all 0.3s;
        margin-top: auto;
        box-shadow: 0 4px 12px rgba(255, 140, 0, 0.2);
    }

    .borrow-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 140, 0, 0.3);
    }

    .borrow-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 8px;
        background: #ef4444;
        color: white;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 8px;
        width: fit-content;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background-color: white;
        margin: auto;
        padding: 0;
        width: 90%;
        max-width: 500px;
        border-radius: 16px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        animation: slideUp 0.4s ease;
    }

    @keyframes slideUp {
        from {
            transform: translate(-50%, -45%);
            opacity: 0;
        }
        to {
            transform: translate(-50%, -50%);
            opacity: 1;
        }
    }

    .modal-header {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        padding: 28px 24px;
        border-radius: 16px 16px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title {
        font-size: 22px;
        font-weight: 800;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 28px;
        cursor: pointer;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .modal-close:hover {
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 32px 24px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .duration-options {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 20px;
    }

    .duration-option {
        padding: 16px;
        border: 2px solid #e8e8e8;
        border-radius: 10px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: white;
    }

    .duration-option:hover {
        border-color: #ff8c00;
        background: linear-gradient(135deg, rgba(255, 140, 0, 0.05) 0%, rgba(255, 140, 0, 0.02) 100%);
    }

    .duration-option input[type="radio"] {
        display: none;
    }

    .duration-option input[type="radio"]:checked + .duration-label {
        color: white;
    }

    .duration-option input[type="radio"]:checked ~ .duration-box {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        border: none;
        color: white;
        box-shadow: 0 6px 16px rgba(255, 140, 0, 0.3);
    }

    .duration-box {
        padding: 12px;
        border-radius: 8px;
        font-weight: 700;
        font-size: 18px;
        margin: 8px 0;
        transition: all 0.3s;
        background: white;
        border: 2px solid #e8e8e8;
    }

    .duration-label {
        font-size: 12px;
        color: #888;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }

    .return-date-info {
        padding: 12px 14px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%);
        border-left: 4px solid #10b981;
        border-radius: 8px;
        font-size: 13px;
        color: #065f46;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .modal-footer {
        padding: 20px 24px;
        display: flex;
        gap: 12px;
        border-top: 1px solid #e8e8e8;
    }

    .btn {
        flex: 1;
        padding: 14px 20px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-cancel {
        background: #e8e8e8;
        color: #666;
    }

    .btn-cancel:hover {
        background: #ddd;
    }

    .btn-submit {
        background: linear-gradient(135deg, #ff8c00 0%, #ffb84d 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(255, 140, 0, 0.2);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(255, 140, 0, 0.3);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    /* Processing Modal */
    .modal-processing {
        background: white;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 40px;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        z-index: 2000;
    }

    .spinner {
        width: 60px;
        height: 60px;
        border: 4px solid #f3f3f3;
        border-top: 4px solid #ff8c00;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 20px;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .processing-text {
        font-size: 16px;
        color: #666;
        font-weight: 600;
    }

    /* Success Modal */
    .modal-success {
        background: white;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 0;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        z-index: 2000;
        min-width: 320px;
        overflow: hidden;
    }

    .success-header {
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
        padding: 40px 30px;
    }

    .success-icon {
        font-size: 80px;
        margin-bottom: 16px;
        animation: scaleUp 0.5s ease;
    }

    @keyframes scaleUp {
        from {
            transform: scale(0);
        }
        to {
            transform: scale(1);
        }
    }

    .success-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }

    .success-body {
        padding: 30px;
        background: white;
    }

    .success-message {
        font-size: 14px;
        color: #666;
        margin-bottom: 20px;
        line-height: 1.6;
    }

    .success-details {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(16, 185, 129, 0.02) 100%);
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        text-align: left;
    }

    .success-detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        color: #555;
    }

    .success-detail-item:last-child {
        margin-bottom: 0;
    }

    .detail-label {
        font-weight: 600;
        color: #1a1a1a;
    }

    .success-close-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #10b981 0%, #34d399 100%);
        color: white;
        border: none;
        border-radius: 0;
        font-weight: 700;
        cursor: pointer;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .success-close-btn:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
    }

    /* Receipt Styling */
    .receipt-container {
        background: linear-gradient(to right, #f8f8f8, #ffffff);
        border: 2px solid #e0e0e0;
        border-radius: 12px;
        margin: 20px 0;
        overflow: hidden;
        font-family: 'Courier New', monospace;
        font-size: 13px;
    }

    .receipt-header {
        background: linear-gradient(135deg, #1e5a3f 0%, #2d7a52 100%);
        color: white;
        padding: 16px;
        text-align: center;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 13px;
    }

    .receipt-header i {
        margin-right: 8px;
    }

    .receipt-content {
        padding: 20px;
    }

    .receipt-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
        color: #333;
    }

    .receipt-row:last-of-type {
        border-bottom: none;
    }

    .receipt-label {
        font-weight: 600;
        color: #555;
        min-width: 150px;
    }

    .receipt-value {
        text-align: right;
        color: #333;
        word-break: break-word;
        max-width: 200px;
    }

    .receipt-value.bold {
        font-weight: 700;
        color: #1e5a3f;
    }

    .receipt-value.code {
        background: #f0f0f0;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 700;
        color: #ff8c00;
        letter-spacing: 1px;
    }

    .receipt-value.highlight {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(16, 185, 129, 0.05));
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: 700;
        color: #10b981;
    }

    .receipt-value.status-badge {
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
    }

    .receipt-divider {
        border-top: 2px dashed #d0d0d0;
        margin: 12px 0;
    }

    .receipt-note {
        background: #fff9e6;
        padding: 12px;
        border-left: 4px solid #ffc107;
        border-radius: 4px;
        font-size: 11px;
        margin-top: 12px;
        color: #666;
    }

    .receipt-note strong {
        color: #333;
        display: block;
        margin-bottom: 6px;
    }

    .receipt-note ul {
        margin: 0;
        padding-left: 18px;
        color: #666;
    }

    .receipt-note li {
        margin-bottom: 4px;
    }

    .receipt-footer {
        background: #f5f5f5;
        padding: 10px;
        text-align: center;
        font-size: 11px;
        color: #999;
        border-top: 1px solid #eee;
    }

    .success-actions {
        padding: 20px 30px;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-secondary {
        padding: 12px 20px;
        background: #e8e8e8;
        color: #333;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        font-size: 13px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary:hover {
        background: #d0d0d0;
        transform: translateY(-2px);
    }

    .modal-error {
        background: white;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        padding: 0;
        border-radius: 16px;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        z-index: 2000;
        min-width: 320px;
        overflow: hidden;
    }

    .error-header {
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
        padding: 40px 30px;
    }

    .error-icon {
        font-size: 80px;
        margin-bottom: 16px;
        animation: scaleUp 0.5s ease;
    }

    .error-title {
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }

    .error-body {
        padding: 30px;
        background: white;
    }

    .error-message {
        font-size: 14px;
        color: #666;
        margin: 0;
        line-height: 1.6;
    }

    .error-close-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);
        color: white;
        border: none;
        border-radius: 0;
        font-weight: 700;
        cursor: pointer;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .error-close-btn:hover {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    }

    .empty-state {
        text-align: center;
        padding: 100px 40px;
        background: white;
        border-radius: 16px;
        margin: 40px 0;
    }

    .empty-icon {
        font-size: 100px;
        color: #e8e8e8;
        margin-bottom: 20px;
    }

    .empty-title {
        font-size: 28px;
        font-weight: 800;
        color: #999;
        margin-bottom: 15px;
    }

    .empty-text {
        color: #bbb;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        .page-container {
            padding: 20px 15px;
            width: 100vw;
        }

        .page-header {
            margin: -20px -15px 30px -15px;
            padding: 20px 15px;
        }

        .page-title {
            font-size: 24px;
        }

        .books-grid {
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px;
        }

        .modal-content {
            width: 95%;
            max-width: none;
        }

        .duration-options {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="page-container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-book"></i>
            Pinjam Buku Sekarang
        </h1>
    </div>

    @if($buku && $buku->count() > 0)
        <div class="books-grid">
            @foreach($buku as $b)
                <div class="book-card">
                    @if($b->cover)
                        <img src="{{ asset($b->cover) }}" alt="{{ $b->judul }}" class="book-cover" style="object-fit: cover; width: 100%; height: 240px;">
                    @else
                        <div class="book-cover">{{ substr($b->judul, 0, 1) }}</div>
                    @endif

                    <div class="book-info">
                        <div class="book-title">{{ $b->judul }}</div>
                        <div class="book-author">
                            <i class="fas fa-user"></i> {{ $b->pengarang ?? '-' }}
                        </div>

                        @if($b->kategori)
                            <div class="book-category">{{ $b->kategori->nama }}</div>
                        @endif

                        @php
                            $userAlreadyBorrowed = auth()->check() && $b->peminjaman()
                                ->where('user_id', auth()->id())
                                ->where('status', 'dipinjam')
                                ->exists();
                        @endphp

                        @if($userAlreadyBorrowed)
                            <span class="status-badge">Sedang Dipinjam</span>
                            <button class="borrow-btn" disabled>
                                <i class="fas fa-check"></i> Sudah Dipinjam
                            </button>
                        @else
                            <button class="borrow-btn" onclick="openBorrowModal({{ $b->id }}, '{{ $b->judul }}')">
                                <i class="fas fa-plus"></i> Pinjam Buku
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-inbox"></i>
            </div>
            <h2 class="empty-title">Belum Ada Buku Tersedia</h2>
            <p class="empty-text">Cek kembali nanti untuk pembaruan daftar buku</p>
        </div>
    @endif
</div>

<!-- Borrow Modal -->
<div id="borrowModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Pilih Durasi Peminjaman</h2>
            <button class="modal-close" onclick="closeBorrowModal()">&times;</button>
        </div>

        <div class="modal-body">
            <form id="borrowForm" onsubmit="submitBorrow(event)">
                <input type="hidden" id="bookId" name="buku_id">
                <input type="hidden" id="duration" name="durasi" value="12">
                <input type="hidden" id="durationType" name="durasi_tipe" value="jam">

                <div class="form-group">
                    <label class="form-label">Buku: <span id="bookTitle"></span></label>
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Durasi Peminjaman - Dalam HARI</label>
                    <div class="duration-options">
                        <label class="duration-option" onclick="selectDuration(3, 'hari')">
                            <input type="radio" name="durasi_hari" value="3">
                            <div class="duration-box">
                                <div class="duration-label">3 Hari</div>
                                3
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(7, 'hari')">
                            <input type="radio" name="durasi_hari" value="7">
                            <div class="duration-box">
                                <div class="duration-label">7 Hari</div>
                                7
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(14, 'hari')">
                            <input type="radio" name="durasi_hari" value="14">
                            <div class="duration-box">
                                <div class="duration-label">14 Hari</div>
                                14
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(24, 'hari')">
                            <input type="radio" name="durasi_hari" value="24">
                            <div class="duration-box">
                                <div class="duration-label">24 Hari</div>
                                24
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(30, 'hari')">
                            <input type="radio" name="durasi_hari" value="30">
                            <div class="duration-box">
                                <div class="duration-label">30 Hari</div>
                                30
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Pilih Durasi Peminjaman - Dalam JAM (Minimal 4 Jam)</label>
                    <div class="duration-options">
                        <label class="duration-option" onclick="selectDuration(4, 'jam')">
                            <input type="radio" name="durasi_jam" value="4">
                            <div class="duration-box">
                                <div class="duration-label">4 Jam</div>
                                4
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(8, 'jam')">
                            <input type="radio" name="durasi_jam" value="8">
                            <div class="duration-box">
                                <div class="duration-label">8 Jam</div>
                                8
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(12, 'jam')" style="position: relative;">
                            <input type="radio" name="durasi_jam" value="12" checked>
                            <div class="duration-box">
                                <div class="duration-label">12 Jam</div>
                                12
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(16, 'jam')">
                            <input type="radio" name="durasi_jam" value="16">
                            <div class="duration-box">
                                <div class="duration-label">16 Jam</div>
                                16
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(20, 'jam')">
                            <input type="radio" name="durasi_jam" value="20">
                            <div class="duration-box">
                                <div class="duration-label">20 Jam</div>
                                20
                            </div>
                        </label>

                        <label class="duration-option" onclick="selectDuration(24, 'jam')">
                            <input type="radio" name="durasi_jam" value="24">
                            <div class="duration-box">
                                <div class="duration-label">24 Jam</div>
                                24
                            </div>
                        </label>
                    </div>
                </div>

                <div class="return-date-info">
                    <i class="fas fa-calendar-check"></i>
                    <span id="returnDateInfo">Akan dikembalikan pada <strong id="returnDate"></strong></span>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-exclamation-triangle"></i> Peraturan Peminjaman
                    </label>
                    <ul style="font-size: 12px; color: #666; margin: 0; padding-left: 20px; line-height: 1.6;">
                        <li>Keterlambatan 1 hari dikenakan denda Rp 5.000</li>
                        <li>Buku yang rusak akan dikenakan biaya penggantian</li>
                        <li>Maksimal pinjam 3 buku sekaligus</li>
                        <li>Harus login untuk melakukan peminjaman</li>
                    </ul>
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button class="btn btn-cancel" onclick="closeBorrowModal()">Batal</button>
            <button class="btn btn-submit" onclick="showReceiptPreview()">Lihat Bukti Peminjaman</button>
        </div>
    </div>
</div>

<!-- Receipt Preview Modal (Before Confirmation) -->
<div id="receiptPreviewModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 600px;">
        <div class="modal-header">
            <h2 class="modal-title">Bukti Peminjaman Buku</h2>
            <button class="modal-close" onclick="closeReceiptPreview()">&times;</button>
        </div>

        <div class="modal-body" style="padding: 0;">
            <!-- Receipt/Bukti Peminjaman -->
            <div class="receipt-container" id="receiptPreviewContainer">
                <div class="receipt-header">
                    <i class="fas fa-receipt"></i> BUKTI PEMINJAMAN BUKU
                </div>
                
                <div class="receipt-content">
                    <div class="receipt-row">
                        <span class="receipt-label">Nama Peminjam:</span>
                        <span class="receipt-value" id="previewUserName">{{ auth()->user()->name }}</span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Email:</span>
                        <span class="receipt-value" id="previewEmail">{{ auth()->user()->email }}</span>
                    </div>
                    
                    <div class="receipt-divider"></div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Judul Buku:</span>
                        <span class="receipt-value bold" id="previewBookTitle"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Durasi Peminjaman:</span>
                        <span class="receipt-value" id="previewDuration"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Tanggal Peminjaman:</span>
                        <span class="receipt-value" id="previewBorrowDate"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Tanggal Pengembalian:</span>
                        <span class="receipt-value highlight" id="previewReturnDate"></span>
                    </div>
                    
                    <div class="receipt-divider"></div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">No. Referensi:</span>
                        <span class="receipt-value code" id="previewRefNumber"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Status:</span>
                        <span class="receipt-value status-badge" style="background: #fff3cd; color: #856404;">
                            ⏳ Menunggu Persetujuan Admin
                        </span>
                    </div>
                    
                    <div class="receipt-note">
                        <strong>⚠️ Peraturan Penting:</strong>
                        <ul>
                            <li>Keterlambatan 1 hari dikenakan denda Rp 5.000</li>
                            <li>Buku harus dikembalikan dalam kondisi baik</li>
                            <li>Maksimal pinjam 3 buku sekaligus</li>
                        </ul>
                    </div>
                </div>
                
                <div class="receipt-footer">
                    <small>Apakah data di atas sudah benar?</small>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-cancel" onclick="closeReceiptPreview()">Ubah</button>
            <button class="btn btn-submit" onclick="submitBorrow(event)">Konfirmasi & Kirim</button>
        </div>
    </div>
</div>

<!-- Processing Modal -->
<div id="processingModal" class="modal" style="display: none;">
    <div class="modal-processing">
        <div class="spinner"></div>
        <p class="processing-text">Memproses permintaan peminjaman...</p>
    </div>
</div>

<!-- Success Modal with Receipt -->
<div id="successModal" class="modal" style="display: none;">
    <div class="modal-success">
        <div class="success-header">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="success-title">Berhasil!</h2>
        </div>
        <div class="success-body">
            <p class="success-message">Permintaan peminjaman Anda telah berhasil diproses dan sedang menunggu persetujuan admin.</p>
            
            <!-- Receipt/Bukti Peminjaman -->
            <div class="receipt-container" id="receiptContainer">
                <div class="receipt-header">
                    <i class="fas fa-receipt"></i> BUKTI PEMINJAMAN BUKU
                </div>
                
                <div class="receipt-content">
                    <div class="receipt-row">
                        <span class="receipt-label">Nama Peminjam:</span>
                        <span class="receipt-value" id="receiptUserName">{{ auth()->user()->name }}</span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Email:</span>
                        <span class="receipt-value" id="receiptEmail">{{ auth()->user()->email }}</span>
                    </div>
                    
                    <div class="receipt-divider"></div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Judul Buku:</span>
                        <span class="receipt-value bold" id="receiptBookTitle"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Durasi Peminjaman:</span>
                        <span class="receipt-value" id="receiptDuration"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Tanggal Peminjaman:</span>
                        <span class="receipt-value" id="receiptBorrowDate"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Tanggal Pengembalian:</span>
                        <span class="receipt-value highlight" id="receiptReturnDate"></span>
                    </div>
                    
                    <div class="receipt-divider"></div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">No. Referensi:</span>
                        <span class="receipt-value code" id="receiptRefNumber"></span>
                    </div>
                    
                    <div class="receipt-row">
                        <span class="receipt-label">Status:</span>
                        <span class="receipt-value status-badge" style="background: #fff3cd; color: #856404;">
                            ⏳ Menunggu Persetujuan Admin
                        </span>
                    </div>
                    
                    <div class="receipt-note">
                        <strong>⚠️ Peraturan Penting:</strong>
                        <ul>
                            <li>Keterlambatan 1 hari dikenakan denda Rp 5.000</li>
                            <li>Buku harus dikembalikan dalam kondisi baik</li>
                            <li>Maksimal pinjam 3 buku sekaligus</li>
                        </ul>
                    </div>
                </div>
                
                <div class="receipt-footer">
                    <small>Bukti peminjaman ini disimpan otomatis di riwayat peminjaman Anda</small>
                </div>
            </div>
        </div>
        
        <div class="success-actions">
            <button class="btn btn-secondary" onclick="printReceipt()">
                <i class="fas fa-print"></i> Cetak Bukti
            </button>
            <button class="success-close-btn" onclick="closeSuccessModal()">
                <i class="fas fa-check"></i> Selesai
            </button>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div id="errorModal" class="modal" style="display: none;">
    <div class="modal-error">
        <div class="error-header">
            <div class="error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2 class="error-title">Terjadi Kesalahan</h2>
        </div>
        <div class="error-body">
            <p id="errorMessage" class="error-message">Gagal menyimpan peminjaman</p>
        </div>
        <button class="error-close-btn" onclick="closeErrorModal()">Coba Lagi</button>
    </div>
</div>

<script>
let currentBookId = null;
let currentBookTitle = null;
let selectedDuration = 12;
let selectedDurationType = 'jam'; // 'jam' atau 'hari'

function openBorrowModal(bookId, bookTitle) {
    currentBookId = bookId;
    currentBookTitle = bookTitle;
    document.getElementById('bookId').value = bookId;
    document.getElementById('bookTitle').textContent = bookTitle;
    
    selectDuration(12, 'jam'); // Default: 12 jam
    
    document.getElementById('borrowModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeBorrowModal() {
    document.getElementById('borrowModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function selectDuration(value, type) {
    // value = angka durasi, type = 'jam' atau 'hari'
    selectedDuration = value;
    selectedDurationType = type;
    
    // Uncheck semua radio buttons
    document.querySelectorAll('input[name="durasi_jam"], input[name="durasi_hari"]').forEach(input => {
        input.checked = false;
    });
    
    // Check yang dipilih
    if (type === 'jam') {
        document.querySelectorAll('input[name="durasi_jam"]').forEach(input => {
            if (input.value == value) input.checked = true;
        });
        document.getElementById('duration').value = value;
        document.getElementById('durationType').value = 'jam';
        
        // Hitung return date dari jam
        const today = new Date();
        const returnDate = new Date(today.getTime() + value * 60 * 60 * 1000);
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        const returnDateStr = returnDate.toLocaleDateString('id-ID', options);
        document.getElementById('returnDate').textContent = returnDateStr;
    } else if (type === 'hari') {
        document.querySelectorAll('input[name="durasi_hari"]').forEach(input => {
            if (input.value == value) input.checked = true;
        });
        document.getElementById('duration').value = value * 24; // Konversi hari ke jam
        document.getElementById('durationType').value = 'hari';
        
        // Hitung return date dari hari
        const today = new Date();
        const returnDate = new Date(today.getTime() + value * 24 * 60 * 60 * 1000);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        const returnDateStr = returnDate.toLocaleDateString('id-ID', options);
        document.getElementById('returnDate').textContent = returnDateStr;
    }
}

function showReceiptPreview() {
    // Generate reference number
    const refNumber = 'PB' + Date.now() + Math.random().toString(36).substr(2, 5).toUpperCase();
    
    let borrowDateStr, returnDateStr, durationDisplay;
    const today = new Date();
    
    if (selectedDurationType === 'jam') {
        // Calculate from hours
        const returnDate = new Date(today.getTime() + selectedDuration * 60 * 60 * 1000);
        const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
        borrowDateStr = today.toLocaleDateString('id-ID', options);
        returnDateStr = returnDate.toLocaleDateString('id-ID', options);
        durationDisplay = selectedDuration + ' Jam';
    } else {
        // Calculate from days
        const returnDate = new Date(today.getTime() + selectedDuration * 24 * 60 * 60 * 1000);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        borrowDateStr = today.toLocaleDateString('id-ID', options);
        returnDateStr = returnDate.toLocaleDateString('id-ID', options);
        durationDisplay = selectedDuration + ' Hari';
    }
    
    // Update receipt preview
    document.getElementById('previewBookTitle').textContent = currentBookTitle;
    document.getElementById('previewDuration').textContent = durationDisplay;
    document.getElementById('previewBorrowDate').textContent = borrowDateStr;
    document.getElementById('previewReturnDate').textContent = returnDateStr;
    document.getElementById('previewRefNumber').textContent = refNumber;
    
    // Hide duration modal, show receipt modal
    document.getElementById('borrowModal').style.display = 'none';
    document.getElementById('receiptPreviewModal').style.display = 'block';
}

function closeReceiptPreview() {
    // Show duration modal again
    document.getElementById('receiptPreviewModal').style.display = 'none';
    document.getElementById('borrowModal').style.display = 'block';
}

function submitBorrow(event) {
    if (event) event.preventDefault();
    
    // Show processing modal
    document.getElementById('receiptPreviewModal').style.display = 'none';
    document.getElementById('borrowModal').style.display = 'none';
    document.getElementById('processingModal').style.display = 'block';
    
    // Send actual form submission
    submitBorrowForm();
}

function submitBorrowForm() {
    const form = document.getElementById('borrowForm');
    const formData = new FormData(form);
    
    // Log form data
    console.log('Form Data:');
    for (let [key, value] of formData) {
        console.log(`${key}: ${value}`);
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    const url = '{{ route("user.peminjaman-store") }}';
    
    console.log('CSRF Token:', csrfToken);
    console.log('POST URL:', url);
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken ? csrfToken.getAttribute('content') : '',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => {
        console.log('Response Status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response Data:', data);
        document.getElementById('processingModal').style.display = 'none';
        
        if (data.success) {
            // Calculate dates based on duration type
            const today = new Date();
            let borrowDateStr, returnDateStr, durationDisplay;
            
            if (selectedDurationType === 'jam') {
                const returnDate = new Date(today.getTime() + selectedDuration * 60 * 60 * 1000);
                const options = { year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit' };
                borrowDateStr = today.toLocaleDateString('id-ID', options);
                returnDateStr = returnDate.toLocaleDateString('id-ID', options);
                durationDisplay = selectedDuration + ' Jam';
            } else {
                const returnDate = new Date(today.getTime() + selectedDuration * 24 * 60 * 60 * 1000);
                const options = { year: 'numeric', month: 'long', day: 'numeric' };
                borrowDateStr = today.toLocaleDateString('id-ID', options);
                returnDateStr = returnDate.toLocaleDateString('id-ID', options);
                durationDisplay = selectedDuration + ' Hari';
            }
            
            // Generate reference number
            const refNumber = 'PB' + Date.now() + Math.random().toString(36).substr(2, 5).toUpperCase();
            
            // Update receipt content
            document.getElementById('receiptBookTitle').textContent = currentBookTitle;
            document.getElementById('receiptDuration').textContent = durationDisplay;
            document.getElementById('receiptBorrowDate').textContent = borrowDateStr;
            document.getElementById('receiptReturnDate').textContent = returnDateStr;
            document.getElementById('receiptRefNumber').textContent = refNumber;
            
            // Also update old success details for compatibility
            document.getElementById('successBookTitle').textContent = currentBookTitle;
            document.getElementById('successDuration').textContent = durationDisplay;
            document.getElementById('successReturnDate').textContent = returnDateStr;
            
            document.getElementById('successModal').style.display = 'block';
        } else {
            // Show error modal
            document.getElementById('errorModal').style.display = 'block';
            document.getElementById('errorMessage').textContent = data.message || 'Gagal menyimpan peminjaman';
        }
    })
    .catch(error => {
        console.error('Fetch Error:', error);
        document.getElementById('processingModal').style.display = 'none';
        document.getElementById('errorModal').style.display = 'block';
        document.getElementById('errorMessage').textContent = 'Terjadi kesalahan: ' + error.message;
    });
}

function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
    document.getElementById('receiptPreviewModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    
    // Reload halaman untuk update status
    setTimeout(() => {
        location.reload();
    }, 500);
}

function closeErrorModal() {
    document.getElementById('errorModal').style.display = 'none';
    document.body.style.overflow = 'auto';
    // Re-open borrow modal untuk try again
    document.getElementById('borrowModal').style.display = 'block';
}

function printReceipt() {
    const receipt = document.getElementById('receiptContainer');
    const printWindow = window.open('', '', 'height=600,width=800');
    
    printWindow.document.write(`
        <html>
        <head>
            <title>Bukti Peminjaman Buku</title>
            <style>
                body {
                    font-family: 'Courier New', monospace;
                    padding: 20px;
                    background: white;
                }
                .receipt-container {
                    background: white;
                    border: 2px solid #333;
                    border-radius: 8px;
                    padding: 20px;
                    max-width: 600px;
                    margin: 0 auto;
                }
                .receipt-header {
                    background: #1e5a3f;
                    color: white;
                    padding: 16px;
                    text-align: center;
                    font-weight: bold;
                    margin-bottom: 20px;
                    border-radius: 4px;
                    font-size: 14px;
                }
                .receipt-row {
                    display: flex;
                    justify-content: space-between;
                    padding: 10px 0;
                    border-bottom: 1px solid #eee;
                }
                .receipt-label {
                    font-weight: bold;
                    min-width: 150px;
                }
                .receipt-divider {
                    border-top: 2px dashed #ccc;
                    margin: 12px 0;
                }
                .receipt-note {
                    background: #fffacd;
                    padding: 12px;
                    border-left: 4px solid #ffc107;
                    margin-top: 16px;
                    font-size: 12px;
                }
                .receipt-footer {
                    text-align: center;
                    margin-top: 20px;
                    font-size: 12px;
                    color: #999;
                }
            </style>
        </head>
        <body>
            ${receipt.innerHTML}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}

window.onclick = function(event) {
    const modal = document.getElementById('borrowModal');
    if (event.target === modal) {
        closeBorrowModal();
    }
}

// Initialize duration on page load
document.addEventListener('DOMContentLoaded', function() {
    selectDuration(7);
});
</script>
@endsection
