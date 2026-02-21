@extends('layouts.admin')

@section('title', 'Approval Peminjaman')

@section('content')
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    .search-box { margin-bottom: 25px; }
    .search-input { width: 100%; max-width: 400px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; }
    .search-input:focus { outline: none; border-color: #d4af37; }
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8f9fa; }
    .badge { display: inline-block; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
    .badge-pending { background-color: #fff3cd; color: #856404; }
    .badge-approved { background-color: #d4edda; color: #155724; }
    .badge-rejected { background-color: #f8d7da; color: #721c24; }
    .action-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
    .btn-approve, .btn-reject, .btn-detail { padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px; }
    .btn-approve { background-color: #4caf50; color: white; }
    .btn-approve:hover { background-color: #45a049; }
    .btn-reject { background-color: #f44336; color: white; }
    .btn-reject:hover { background-color: #da190b; }
    .btn-detail { background-color: #2196f3; color: white; }
    .btn-detail:hover { background-color: #0b7dda; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 20px; }
</style>

<div class="page-wrapper">
    @if(session('success'))
        <div style="background-color: #d4edda; color: #155724; padding: 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 12px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-hands-helping"></i>
            Approval Peminjaman
        </h1>
    </div>

    <div class="search-box">
        <input type="text" class="search-input" placeholder="Cari peminjaman...">
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Durasi & Tanggal</th>
                    <th>Status</th>
                    <th>Kode Peminjaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman ?? [] as $index => $pinjam)
                    <tr data-pinjam-id="{{ $pinjam->id }}" 
                        data-user-name="{{ $pinjam->user->name ?? '-' }}" 
                        data-user-email="{{ $pinjam->user->email ?? '-' }}" 
                        data-buku-judul="{{ $pinjam->buku->judul ?? '-' }}" 
                        data-buku-pengarang="{{ $pinjam->buku->pengarang ?? '-' }}" 
                        data-tgl-pinjam="{{ $pinjam->tanggal_pinjam ? \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') : '-' }}" 
                        data-tgl-kembali="{{ $pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') : '-' }}" 
                        data-kode="{{ $pinjam->kode_peminjaman ?? '-' }}" 
                        data-status="{{ ucfirst($pinjam->status) }}">
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pinjam->user->name ?? '-' }}</td>
                        <td>{{ $pinjam->buku->judul ?? '-' }}</td>
                        <td>
                            <div>
                                📅 <strong>{{ ($pinjam->tanggal_pinjam ? \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d M Y') : '-') }}</strong>
                            </div>
                            <small style="color: #999;">Kembali: {{ ($pinjam->tanggal_kembali ? \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d M Y') : '-') }}</small>
                        </td>
                        <td>
                            @if(($pinjam->status ?? 'menunggu') === 'menunggu')
                                <span class="badge badge-pending"><i class="fas fa-clock"></i> Menunggu</span>
                            @elseif(($pinjam->status ?? 'menunggu') === 'dipinjam')
                                <span class="badge badge-approved"><i class="fas fa-check"></i> Sedang Dipinjam</span>
                            @elseif(($pinjam->status ?? 'menunggu') === 'dikembalikan')
                                <span class="badge badge-approved"><i class="fas fa-undo"></i> Dikembalikan</span>
                            @else
                                <span class="badge badge-rejected"><i class="fas fa-times"></i> Ditolak</span>
                            @endif
                        </td>
                        <td>
                            @if($pinjam->kode_peminjaman && ($pinjam->status === 'dipinjam' || $pinjam->status === 'dikembalikan'))
                                <code style="background: #f0f0f0; padding: 6px 10px; border-radius: 4px; font-weight: 600; color: #1a3a3a; font-size: 12px;">{{ $pinjam->kode_peminjaman }}</code>
                            @else
                                <span style="color: #999; font-size: 13px;">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                @if(($pinjam->status ?? 'menunggu') === 'menunggu')
                                    <form action="{{ route('admin.approvePeminjaman', $pinjam->id) }}" method="POST" style="display: inline;" onsubmit="showConfirmModal('Setujui peminjaman ini? Sistem akan menghasilkan kode peminjaman otomatis.', this); return false;">
                                        @csrf
                                        <button type="submit" class="btn-approve"><i class="fas fa-check"></i> Setuju</button>
                                    </form>
                                    <form action="{{ route('admin.rejectPeminjaman', $pinjam->id) }}" method="POST" style="display: inline;" onsubmit="showConfirmModal('Tolak peminjaman ini?', this); return false;">
                                        @csrf
                                        <button type="submit" class="btn-reject"><i class="fas fa-times"></i> Tolak</button>
                                    </form>
                                @else
                                    <button class="btn-detail" onclick="showPeminjamanDetail({{ $pinjam->id }})"><i class="fas fa-eye"></i> Lihat Detail</button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada peminjaman</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadeIn 0.3s ease;
    }

    .modal.show {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .modal-content {
        background-color: white;
        margin: 5% auto;
        padding: 30px;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from { transform: translateY(-50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .close-modal {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .close-modal:hover {
        color: #d4af37;
    }

    .modal h2 {
        color: #1a3a3a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 24px;
    }

    .detail-item {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        color: #999;
        font-size: 12px;
        text-transform: uppercase;
        margin-bottom: 5px;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .detail-value {
        color: #1a3a3a;
        font-size: 16px;
        font-weight: 500;
    }

    .detail-value.status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .detail-value.status-menunggu {
        background-color: #fff3cd;
        color: #856404;
    }

    .detail-value.status-dipinjam {
        background-color: #d4edda;
        color: #155724;
    }

    .detail-value.status-ditolak {
        background-color: #f8d7da;
        color: #721c24;
    }

    .detail-value.status-dikembalikan {
        background-color: #d4edda;
        color: #155724;
    }

    .kode-badge {
        background-color: #f0f0f0;
        padding: 8px 12px;
        border-radius: 6px;
        font-family: 'Courier New', monospace;
        font-weight: 600;
        color: #1a3a3a;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-cancel {
        background-color: #f0f0f0;
        color: #333;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #e0e0e0;
        transform: translateY(-2px);
    }

    .btn-print {
        background: linear-gradient(135deg, #4caf50 0%, #2e7d32 100%);
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(76, 175, 80, 0.4);
    }

    @media print {
        .modal-footer {
            display: none;
        }

        body * {
            visibility: hidden;
        }

        .modal-content, .modal-content * {
            visibility: visible;
        }

        .modal-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            margin: 0;
            box-shadow: none;
        }

        .close-modal {
            display: none;
        }
    }
</style>

<!-- Detail Modal -->
<div id="detailModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeDetailModal()">&times;</span>
        <h2>
            <i class="fas fa-info-circle" style="color: #d4af37;"></i>
            Detail Peminjaman Buku
        </h2>

        <div style="background-color: #f9f9f9; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div class="detail-item">
                <div class="detail-label">Nama Peminjam</div>
                <div class="detail-value" id="detailUser">-</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Email Peminjam</div>
                <div class="detail-value" id="detailEmail">-</div>
            </div>
        </div>

        <div style="background-color: #f9f9f9; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div class="detail-item">
                <div class="detail-label">Judul Buku</div>
                <div class="detail-value" id="detailBuku">-</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Pengarang</div>
                <div class="detail-value" id="detailPengarang">-</div>
            </div>
        </div>

        <div style="background-color: #f9f9f9; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div class="detail-item">
                <div class="detail-label">Tanggal Peminjaman</div>
                <div class="detail-value" id="detailTanggalPinjam">-</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Tanggal Pengembalian</div>
                <div class="detail-value" id="detailTanggalKembali">-</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status</div>
                <div class="detail-value status-badge" id="detailStatus">-</div>
            </div>
        </div>

        <div style="background-color: #f9f9f9; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
            <div class="detail-item">
                <div class="detail-label">Kode Peminjaman</div>
                <div class="detail-value" id="detailKode" style="font-family: 'Courier New', monospace; letter-spacing: 1px;">-</div>
            </div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-cancel" onclick="closeDetailModal()">Tutup</button>
            <button type="button" class="btn-print" onclick="printDetail()"><i class="fas fa-print"></i> Cetak</button>
        </div>
    </div>
</div>

<script>
    function showPeminjamanDetail(id) {
        // Find row dengan ID tertentu
        const row = document.querySelector(`tr[data-pinjam-id="${id}"]`);
        if (!row) return;
        
        // Extract data dari data attributes
        const userData = row.getAttribute('data-user-name');
        const userEmail = row.getAttribute('data-user-email');
        const bukuJudul = row.getAttribute('data-buku-judul');
        const bukuPengarang = row.getAttribute('data-buku-pengarang');
        const tglPinjam = row.getAttribute('data-tgl-pinjam');
        const tglKembali = row.getAttribute('data-tgl-kembali');
        const kode = row.getAttribute('data-kode');
        const status = row.getAttribute('data-status');
        
        openDetailModal(id, userData, userEmail, bukuJudul, bukuPengarang, tglPinjam, tglKembali, kode, status);
    }

    function openDetailModal(id, user, email, buku, pengarang, tglPinjam, tglKembali, kode, status) {
        document.getElementById('detailUser').innerText = user || '-';
        document.getElementById('detailEmail').innerText = email || '-';
        document.getElementById('detailBuku').innerText = buku || '-';
        document.getElementById('detailPengarang').innerText = pengarang || '-';
        document.getElementById('detailTanggalPinjam').innerText = tglPinjam || '-';
        document.getElementById('detailTanggalKembali').innerText = tglKembali || '-';
        
        const statusEl = document.getElementById('detailStatus');
        statusEl.innerText = status || 'Tidak Diketahui';
        statusEl.className = 'detail-value status-badge status-' + (status ? status.toLowerCase() : 'unknown');
        
        const kodeEl = document.getElementById('detailKode');
        if (kode && kode !== '-') {
            kodeEl.innerHTML = '<span class="kode-badge">' + kode + '</span>';
        } else {
            kodeEl.innerText = '-';
        }
        
        const modal = document.getElementById('detailModal');
        if (modal) {
            modal.classList.add('show');
            modal.style.display = 'flex';
        }
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
        }
    }

    function printDetail() {
        window.print();
    }

    window.onclick = function(event) {
        const detailModal = document.getElementById('detailModal');
        if (detailModal && event.target === detailModal) {
            detailModal.style.display = 'none';
        }
    }

    // Search function
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.querySelector('table tbody');
            if (!table) return;
            
            const rows = table.getElementsByTagName('tr');
            for (let row of rows) {
                const cells = row.getElementsByTagName('td');
                let found = false;

                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(searchTerm)) {
                        found = true;
                        break;
                    }
                }

                row.style.display = found ? '' : 'none';
            }
        });
    }
</script>
@endsection

