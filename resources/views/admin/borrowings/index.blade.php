@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<style>
    .page-wrapper {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        animation: fadeIn 0.4s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #d4af37;
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title i {
        color: #d4af37;
        font-size: 32px;
    }

    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
    }

    .stat-item {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8eef5 100%);
        padding: 15px 20px;
        border-radius: 8px;
        border-left: 4px solid #d4af37;
    }

    .stat-label {
        font-size: 12px;
        color: #666;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }

    .stat-value {
        font-size: 24px;
        font-weight: 700;
        color: #1a3a3a;
    }

    .search-box {
        margin-bottom: 25px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 10px rgba(212, 175, 55, 0.1);
    }

    .filter-select {
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: white;
        cursor: pointer;
    }

    .filter-select:focus {
        outline: none;
        border-color: #d4af37;
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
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
        padding: 16px;
        text-align: left;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    td {
        padding: 14px 16px;
        border-bottom: 1px solid #f0f0f0;
    }

    tbody tr:hover {
        background: #f8f9fa;
    }

    .badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .badge-active {
        background: #e8f5e9;
        color: #4CAF50;
    }

    .badge-pending {
        background: #fff3e0;
        color: #ff9800;
    }

    .badge-returned {
        background: #e3f2fd;
        color: #2196f3;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-small {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-approve {
        background: #e8f5e9;
        color: #4CAF50;
    }

    .btn-approve:hover {
        background: #4CAF50;
        color: white;
    }

    .btn-reject {
        background: #ffebee;
        color: #ef5350;
    }

    .btn-reject:hover {
        background: #ef5350;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
        opacity: 0.5;
    }

    @media (max-width: 768px) {
        .page-wrapper {
            padding: 15px;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .page-title {
            font-size: 20px;
        }

        .stats-bar {
            grid-template-columns: repeat(2, 1fr);
        }

        table {
            font-size: 12px;
        }

        th, td {
            padding: 10px;
        }
    }
</style>

<div class="page-wrapper">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-hand-holding-heart"></i> Kelola Peminjaman
        </h1>
    </div>

    <!-- STATISTICS BAR -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-label">Total Peminjaman</div>
            <div class="stat-value">{{ isset($borrowings) ? count($borrowings) : 0 }}</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Peminjaman Aktif</div>
            <div class="stat-value">
                @if(isset($borrowings))
                    {{ $borrowings->where('status', 'active')->count() }}
                @else
                    0
                @endif
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Menunggu Persetujuan</div>
            <div class="stat-value">
                @if(isset($borrowings))
                    {{ $borrowings->where('status', 'pending')->count() }}
                @else
                    0
                @endif
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Sudah Dikembalikan</div>
            <div class="stat-value">
                @if(isset($borrowings))
                    {{ $borrowings->where('status', 'returned')->count() }}
                @else
                    0
                @endif
            </div>
        </div>
    </div>

    <!-- SEARCH & FILTER -->
    <div class="search-box">
        <input type="text" class="search-input" placeholder="Cari berdasarkan nama pengguna atau judul buku..." id="searchInput">
        <select class="filter-select" id="statusFilter">
            <option value="">Semua Status</option>
            <option value="active">Aktif</option>
            <option value="pending">Tertunda</option>
            <option value="returned">Dikembalikan</option>
        </select>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table id="borrowingsTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($borrowings) && $borrowings->count() > 0)
                    @foreach($borrowings as $index => $borrowing)
                        <tr class="borrowing-row" data-status="{{ $borrowing->status ?? 'pending' }}">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $borrowing->user->name ?? '-' }}</td>
                            <td>{{ $borrowing->book->title ?? '-' }}</td>
                            <td>
                                @if($borrowing->borrowing_date)
                                    {{ \Carbon\Carbon::parse($borrowing->borrowing_date)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($borrowing->due_date)
                                    {{ \Carbon\Carbon::parse($borrowing->due_date)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($borrowing->status === 'active')
                                    <span class="badge badge-active">Aktif</span>
                                @elseif($borrowing->status === 'pending')
                                    <span class="badge badge-pending">Tertunda</span>
                                @else
                                    <span class="badge badge-returned">Dikembalikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($borrowing->status === 'pending')
                                        <button class="btn-small btn-approve" onclick="approveBorrowing({{ $borrowing->id }})">
                                            <i class="fas fa-check"></i> Setuju
                                        </button>
                                        <button class="btn-small btn-reject" onclick="rejectBorrowing({{ $borrowing->id }})">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    @else
                                        <button class="btn-small btn-approve" onclick="viewDetails({{ $borrowing->id }})" style="background: #e3f2fd; color: #2196f3;">
                                            <i class="fas fa-eye"></i> Lihat
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Belum ada data peminjaman</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<script>
    // Set active menu
    document.querySelectorAll('.sidebar-menu a').forEach(link => {
        if (link.getAttribute('href') === '/admin/borrowings') {
            link.classList.add('active');
        }
    });

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('statusFilter').addEventListener('change', filterTable);

    function filterTable() {
        const searchInput = document.getElementById('searchInput').value.toLowerCase();
        const statusFilter = document.getElementById('statusFilter').value;
        const rows = document.querySelectorAll('.borrowing-row');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const status = row.getAttribute('data-status');

            const matchesSearch = text.includes(searchInput);
            const matchesStatus = !statusFilter || status === statusFilter;

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }

    function approveBorrowing(id) {
        if (confirm('Setujui peminjaman ini?')) {
            alert('Peminjaman #' + id + ' disetujui');
            // Add API call here
        }
    }

    function rejectBorrowing(id) {
        if (confirm('Tolak peminjaman ini?')) {
            alert('Peminjaman #' + id + ' ditolak');
            // Add API call here
        }
    }

    function viewDetails(id) {
        alert('Lihat detail peminjaman #' + id);
        // Add modal or navigation here
    }
</script>
@endsection

