@extends('layouts.petugas')

@section('title', 'Kelola User')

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
        border-bottom: 2px solid #f0f0f0;
    }

    .page-header h1 {
        font-size: 28px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .page-header h1 i {
        color: #2e8b57;
        font-size: 32px;
    }

    .search-box {
        flex: 1;
        max-width: 300px;
    }

    .search-box input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: #2e8b57;
        box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .users-table thead {
        background: #f5f5f5;
    }

    .users-table th {
        padding: 15px;
        text-align: left;
        font-weight: 700;
        color: #1a3a3a;
        border-bottom: 2px solid #e0e0e0;
    }

    .users-table td {
        padding: 15px;
        border-bottom: 1px solid #e0e0e0;
    }

    .users-table tbody tr:hover {
        background: #f9f9f9;
    }

    .user-role {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .role-user {
        background: rgba(52, 152, 219, 0.15);
        color: #3498db;
    }

    .role-admin {
        background: rgba(230, 126, 34, 0.15);
        color: #e67e22;
    }

    .role-petugas {
        background: rgba(46, 139, 87, 0.15);
        color: #2e8b57;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 600;
    }

    .btn-edit {
        background: rgba(52, 152, 219, 0.15);
        color: #3498db;
    }

    .btn-edit:hover {
        background: #3498db;
        color: white;
    }

    .btn-delete {
        background: rgba(231, 76, 60, 0.15);
        color: #e74c3c;
    }

    .btn-delete:hover {
        background: #e74c3c;
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-state-icon {
        font-size: 64px;
        color: #ddd;
        margin-bottom: 20px;
    }

    .empty-state-title {
        font-size: 20px;
        font-weight: 700;
        color: #999;
        margin-bottom: 10px;
    }

    .pagination {
        margin-top: 30px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .pagination a, .pagination span {
        padding: 10px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        text-decoration: none;
        color: #666;
        transition: all 0.3s ease;
    }

    .pagination a:hover {
        background: #2e8b57;
        color: white;
        border-color: #2e8b57;
    }

    .pagination .active {
        background: #2e8b57;
        color: white;
        border-color: #2e8b57;
    }
</style>

<div class="page-wrapper">
    <div class="page-header">
        <h1>
            <i class="fas fa-users"></i>
            Kelola User
        </h1>
        <div class="search-box">
            <form action="{{ route('petugas.users') }}" method="GET" style="display: flex;">
                <input type="text" name="search" placeholder="Cari user..." value="{{ request('search') }}">
            </form>
        </div>
    </div>

    @if($users && count($users) > 0)
        <table class="users-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $user->name ?? '-' }}</td>
                    <td>{{ $user->email ?? '-' }}</td>
                    <td>
                        <span class="user-role role-{{ $user->role ?? 'user' }}">
                            {{ $user->role ?? 'user' }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-action btn-edit" onclick="alert('Fitur edit sedang dikembangkan')">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-action btn-delete" onclick="alert('Fitur delete sedang dikembangkan')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($users->hasPages())
        <div class="pagination">
            {{ $users->links() }}
        </div>
        @endif
    @else
        <div class="empty-state">
            <div class="empty-state-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="empty-state-title">Tidak Ada User</div>
            <p>Tidak ada user yang ditemukan</p>
        </div>
    @endif
</div>

@endsection
