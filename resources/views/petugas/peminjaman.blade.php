@extends('layouts.petugas')

@section('title', 'Peminjaman')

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
    .badge-approved { background-color: #d4edda; color: #155724; }
    .badge-rejected { background-color: #f8d7da; color: #721c24; }
    .empty-state { text-align: center; padding: 60px 20px; color: #999; }
    .empty-state i { font-size: 64px; color: #ddd; margin-bottom: 20px; }
</style>

<div class="page-wrapper">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-book"></i>
            Daftar Peminjaman
        </h1>
    </div>

    <input type="text" class="search-input" placeholder="Cari peminjaman...">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman ?? [] as $index => $pinjam)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pinjam->user->name ?? '-' }}</td>
                        <td>{{ $pinjam->buku->judul ?? '-' }}</td>
                        <td>{{ ($pinjam->created_at ? $pinjam->created_at->format('d M Y') : '-') }}</td>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada data peminjaman</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($peminjaman && $peminjaman->hasPages())
        <div style="margin-top: 20px; display: flex; justify-content: center;">
            {{ $peminjaman->links() }}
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
