@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .page-container {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        padding: 30px;
        max-width: 500px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 3px solid #2a5a5a;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #1a3a3a;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .page-title i {
        color: #d4af37;
        font-size: 28px;
    }

    .breadcrumb {
        list-style: none;
        display: flex;
        gap: 10px;
        font-size: 13px;
    }

    .breadcrumb-item {
        color: #666;
    }

    .breadcrumb-item a {
        color: #d4af37;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: #b8860b;
    }

    .breadcrumb-item.active {
        color: #1a3a3a;
        font-weight: 600;
    }

    .form-group {
        margin-bottom: 24px;
    }

    label {
        color: #1a3a3a;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
    }

    label i {
        color: #d4af37;
    }

    input[type="text"] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-family: inherit;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    input[type="text"]:focus {
        outline: none;
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
    }

    input[type="text"].error {
        border-color: #dc3545;
        background-color: #fff5f5;
    }

    input[type="text"].error:focus {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .error-message {
        color: #dc3545;
        font-size: 12px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .info-box {
        padding: 16px;
        background-color: #e7f3ff;
        border-left: 5px solid #0dcaf0;
        border-radius: 6px;
        color: #0d5c8c;
        font-size: 13px;
        margin: 24px 0;
    }

    .info-box i {
        margin-right: 8px;
        color: #0dcaf0;
    }

    .form-buttons {
        display: flex;
        gap: 12px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e0e0e0;
    }

    button[type="submit"],
    .btn-cancel {
        flex: 1;
        padding: 12px 24px;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 14px;
    }

    button[type="submit"] {
        background: linear-gradient(135deg, #d4af37 0%, #e8c547 100%);
        color: #1a3a3a;
    }

    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }

    button[type="submit"]:active {
        transform: translateY(0);
    }

    .btn-cancel {
        background-color: #f5f5f5;
        color: #333;
        border: 1px solid #ddd;
    }

    .btn-cancel:hover {
        background-color: #e8e8e8;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="page-container">
    <!-- Header -->
    <div class="page-header">
        <h2 class="page-title">
            <i class="fas fa-edit"></i>Edit Kategori
        </h2>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.kategori') }}">Kategori</a>
                </li>
                <li class="breadcrumb-item active">Edit: {{ $kategori->nama }}</li>
            </ol>
        </nav>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.kategori.update', $kategori->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Nama Kategori -->
        <div class="form-group">
            <label for="nama">
                <i class="fas fa-tag"></i>Nama Kategori
            </label>
            <input type="text" 
                   id="nama" 
                   name="nama" 
                   placeholder="Masukkan nama kategori"
                   value="{{ old('nama', $kategori->nama) }}"
                   class="@error('nama') error @enderror"
                   required>
            @error('nama')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Info Kategori -->
        <div class="info-box">
            <i class="fas fa-info-circle"></i>
            <strong>Total Buku:</strong> {{ $kategori->buku_count ?? $kategori->buku()->count() }} buku
        </div>

        <!-- Buttons -->
        <div class="form-buttons">
            <button type="submit">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="{{ route('admin.kategori') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>

@endsection
