@extends('layouts.admin')

@section('title', 'Kelola Ulasan')

@section('content')
<style>
    .page-wrapper { background: white; border-radius: 12px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); padding: 30px; }
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #d4af37; }
    .page-title { font-size: 28px; font-weight: 700; color: #1a3a3a; display: flex; align-items: center; gap: 12px; }
    .page-title i { color: #d4af37; font-size: 32px; }
    .search-input { width: 100%; max-width: 400px; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; margin-bottom: 25px; font-size: 14px; }
    .table-wrapper { overflow-x: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); }
    table { width: 100%; border-collapse: collapse; font-size: 14px; }
    thead { background: linear-gradient(135deg, #1a3a3a 0%, #2a5a5a 100%); color: white; }
    th { padding: 16px; text-align: left; font-weight: 600; text-transform: uppercase; }
    td { padding: 16px; border-bottom: 1px solid #f0f0f0; }
    tbody tr:hover { background-color: #f8f9fa; }
    .stars { color: #ffc107; font-size: 14px; }
    .comment-preview { max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .btn-delete { padding: 8px 12px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; background-color: #f44336; color: white; cursor: pointer; display: flex; align-items: center; gap: 5px; }
    .btn-delete:hover { background-color: #da190b; }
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
            <i class="fas fa-comments"></i>
            Kelola Ulasan
        </h1>
    </div>

    <input type="text" class="search-input" placeholder="Cari ulasan...">

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews ?? [] as $index => $review)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $review->user->name ?? '-' }}</td>
                        <td>{{ $review->buku->judul ?? '-' }}</td>
                        <td>
                            <span class="stars">
                                @for($i = 0; $i < ($review->rating ?? 0); $i++)
                                    ★
                                @endfor
                                @for($i = ($review->rating ?? 0); $i < 5; $i++)
                                    ☆
                                @endfor
                            </span>
                        </td>
                        <td>
                            <div class="comment-preview" title="{{ $review->teks ?? 'Tidak ada komentar' }}">
                                {{ substr($review->teks ?? 'Tidak ada komentar', 0, 50) }}...
                            </div>
                        </td>
                        <td>{{ ($review->created_at ? $review->created_at->format('d M Y') : '-') }}</td>
                        <td>
                            <form action="{{ route('admin.deleteUlasan', $review->id) }}" method="POST" style="display: inline;" onsubmit="showConfirmModal('Yakin ingin menghapus?', this); return false;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete"><i class="fas fa-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada ulasan</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($reviews->hasPages())
    <div style="margin-top: 30px; display: flex; justify-content: center; gap: 10px;">
        {{ $reviews->links() }}
    </div>
    @endif
</div>
@endsection

