<?php
// Simple test form for file upload - NOT in a modal
// This helps us test if the form submission works without modal complexity
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload Form - Simple</title>
    <style>
        body { font-family: Arial; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin: 20px 0; }
        label { display: block; font-weight: bold; margin: 5px 0; }
        input, select, textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <h1>Test Form Upload - Simple Version</h1>
    <p>This form tests file upload without modal complexity</p>
    
    <form method="POST" action="{{ route('admin.addBuku') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label>Judul Buku *</label>
            <input type="text" name="judul" placeholder="Masukkan judul" required value="{{ old('judul') }}">
        </div>
        
        <div class="form-group">
            <label>Pengarang *</label>
            <input type="text" name="pengarang" placeholder="Masukkan pengarang" required value="{{ old('pengarang') }}">
        </div>
        
        <div class="form-group">
            <label>Penerbit *</label>
            <input type="text" name="penerbit" placeholder="Masukkan penerbit" required value="{{ old('penerbit') }}">
        </div>
        
        <div class="form-group">
            <label>Kategori *</label>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @php
                    $kategoris = \App\Models\Kategori::all();
                @endphp
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label>Stok *</label>
            <input type="number" name="stok" placeholder="Masukkan stok" required min="0" value="{{ old('stok') }}">
        </div>
        
        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="deskripsi" placeholder="Masukkan deskripsi (optional)" rows="3">{{ old('deskripsi') }}</textarea>
        </div>
        
        <div class="form-group">
            <label>Cover Buku (JPG, PNG - max 2MB)</label>
            <input type="file" name="cover" accept="image/*">
        </div>
        
        <div class="form-group">
            <label>File Cerita (TXT, DOCX - max 10MB)</label>
            <input type="file" name="story_file" accept=".txt,.docx,.pdf">
        </div>
        
        <button type="submit">Tambah Buku</button>
        <a href="{{ route('admin.buku') }}"><button type="button">Batal</button></a>
    </form>
    
    @if ($errors->any())
        <div class="error" style="margin-top: 20px;">
            <h3>❌ Validation Errors:</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    @if (session('error'))
        <div class="error" style="margin-top: 20px;">
            <h3>❌ Error:</h3>
            <p>{{ session('error') }}</p>
        </div>
    @endif
    
    @if (session('success'))
        <div class="success" style="margin-top: 20px;">
            <h3>✅ Success:</h3>
            <p>{{ session('success') }}</p>
        </div>
    @endif
</body>
</html>
