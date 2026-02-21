@extends('layouts.petugas')

@section('title', 'Pengembalian Buku')

@section('content')
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    .search-input { width: 100%; max-width: 400px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; margin-bottom: 25px; font-size: 14px; }
    .search-input:focus { outline: none; border-color: #d4af37; box-shadow: 0 0 10px rgba(212, 175, 55, 0.1); }
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8f9fa; }
    .badge { display: inline-block; padding: 8px 12px; border-radius: 6px; font-weight: 600; font-size: 12px; }
    .badge-pending { background-color: #fff3cd; color: #856404; }
    .badge-returned { background-color: #d4edda; color: #155724; }
    .badge-late { background-color: #f8d7da; color: #721c24; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 20px; }

    /* Detail Modal Styles */
    .btn-detail {
        background: linear-gradient(135deg, #2196F3 0%, #1967b8 100%);
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-detail:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(33, 150, 243, 0.3);
    }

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
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 600px;
        max-height: 85vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        padding: 24px;
        border-bottom: 2px solid #f0f0f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #2196F3 0%, #1967b8 100%);
        color: white;
        border-radius: 12px 12px 0 0;
    }

    .modal-title {
        font-size: 20px;
        font-weight: 700;
        margin: 0;
    }

    .modal-close {
        background: none;
        border: none;
        color: white;
        font-size: 24px;
        cursor: pointer;
        padding: 0;
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 4px;
        transition: background 0.3s ease;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .modal-body {
        padding: 24px;
    }

    .detail-section {
        margin-bottom: 28px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        border-left: 4px solid #2196F3;
    }

    .detail-section h3 {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        color: #1a3a3a;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #e0e0e0;
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-weight: 600;
        color: #666;
        font-size: 13px;
    }

    .detail-value {
        color: #1a3a3a;
        font-weight: 500;
        font-size: 13px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 12px;
    }

    .status-menunggu { background-color: #fff3cd; color: #856404; }
    .status-dipinjam { background-color: #fff3cd; color: #856404; }
    .status-dikembalikan { background-color: #d4edda; color: #155724; }
    .status-ditolak { background-color: #f8d7da; color: #721c24; }

    .kode-badge {
        display: inline-block;
        background: linear-gradient(135deg, #d4af37 0%, #b8941d 100%);
        color: white;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 14px;
    }

    .modal-footer {
        padding: 20px 24px;
        border-top: 2px solid #f0f0f0;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        background: #f8f9fa;
        border-radius: 0 0 12px 12px;
    }

    .btn-cancel, .btn-print {
        padding: 12px 24px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel {
        background-color: #e0e0e0;
        color: #333;
        flex: 1;
    }

    .btn-cancel:hover {
        background-color: #d0d0d0;
    }

    .btn-print {
        background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%);
        color: white;
        flex: 1;
    }

    .btn-print:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(76, 175, 80, 0.3);
    }

    @media print {
        body * {
            visibility: hidden;
        }
        #detailModal * {
            visibility: visible;
        }
        #detailModal {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            background: white !important;
        }
        .modal-footer {
            display: none;
        }
    }
</style>

<div class="page-wrapper">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-undo"></i>
            Pengembalian Buku
        </h1>
    </div>

    <input type="text" class="search-input" placeholder="Cari pengembalian...">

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
                @forelse($pengembalian ?? [] as $index => $return)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $return->user->name ?? '-' }}</td>
                        <td>{{ $return->buku->judul ?? '-' }}</td>
                        <td>{{ ($return->tanggal_pinjam ? $return->tanggal_pinjam->format('d M Y') : '-') }}</td>
                        <td>
                            @if(($return->status ?? 'dipinjam') === 'dipinjam')
                                <span class="badge badge-pending"><i class="fas fa-clock"></i> Menunggu Pengembalian</span>
                            @elseif(($return->status ?? 'dipinjam') === 'dikembalikan')
                                @php
                                    $dueDate = $return->tanggal_kembali ? \Carbon\Carbon::parse($return->tanggal_kembali) : null;
                                    $returnDate = $return->tanggal_kembali_aktual ? \Carbon\Carbon::parse($return->tanggal_kembali_aktual) : null;
                                    $isLate = $dueDate && $returnDate && $returnDate->isAfter($dueDate);
                                @endphp
                                @if($isLate)
                                    <span class="badge badge-late"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT</span>
                                @else
                                    <span class="badge badge-returned"><i class="fas fa-check-circle"></i> TEPAT WAKTU</span>
                                @endif
                            @else
                                <span class="badge badge-pending"><i class="fas fa-hourglass"></i> {{ ucfirst($return->status) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada pengembalian</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pengembalian && $pengembalian->hasPages())
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $pengembalian->links() }}
        </div>
    @endif
</div>

<script>
    document.querySelector('.search-input').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const table = document.querySelector('table tbody');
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
</script>

@endsection
