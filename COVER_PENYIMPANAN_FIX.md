# FIX: Cover Buku Tidak Tersimpan & Hilang Saat Edit

## Masalah
1. Cover buku tidak tersimpan saat di-upload di modal tambah buku
2. Cover buku hilang saat di-edit kembali

## Root Cause
- Folder `storage/app/public/buku/` tidak ada/belum dibuat
- File upload gagal karena direktori tujuan tidak tersedia
- Function edit modal tidak menampilkan preview cover yang ada

## Solusi Implementasi

### 1. Buat Folder Penyimpanan
```bash
mkdir storage/app/public/buku/
touch storage/app/public/buku/.gitkeep
```

### 2. Update Controller (AdminController.php)

#### Method addBuku()
- Tambah `Storage::makeDirectory('public/buku', 0755, true)` untuk auto-create folder
- Gunakan `Storage::putFileAs()` untuk store file secara lebih aman
- Tambah error handling dengan try-catch

#### Method updateBuku()
- Tambah `Storage::makeDirectory('public/buku', 0755, true)` 
- Tambah logic: jika tidak ada file baru, jangan update field cover (preserve old cover)
- Gunakan `Storage::putFileAs()` untuk konsistensi

### 3. Update View (admin/buku/index.blade.php)

#### Edit Button
```blade
onclick="openEditBukuModal({{ $book->id }}, '{{ addslashes($book->judul) }}', ..., '{{ $book->cover }}')"
```
Tambah parameter `$book->cover` untuk pass cover filename ke modal

#### openEditBukuModal() Function
- Terima parameter `cover` (filename)
- Tampilkan preview cover yang ada: `<img src="/storage/buku/${cover}">`
- Reset file input agar user bisa pilih cover baru

#### Preview Element
```blade
<div id="editCoverPreview" style="margin-top: 10px;"></div>
```
Element untuk menampilkan preview cover

#### File Change Listener
```javascript
document.getElementById('editCover').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('editCoverPreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.innerHTML = `<img src="${event.target.result}" ...>`;
        };
        reader.readAsDataURL(file);
    }
});
```
Preview otomatis saat user pilih file baru

## File yang Diubah
1. ✅ `storage/app/public/buku/` - Dibuat folder + .gitkeep
2. ✅ `app/Http/Controllers/AdminController.php` - Line 131-168 (addBuku) & 169-230 (updateBuku)
3. ✅ `resources/views/admin/buku/index.blade.php` - Edit button, openEditBukuModal(), preview div, listener

## Testing Checklist
- [ ] Tambah buku dengan cover → file tersimpan di storage/app/public/buku/
- [ ] Klik edit buku → preview cover yang ada ditampilkan
- [ ] Upload cover baru saat edit → file di-replace dengan benar
- [ ] Tidak upload cover saat edit → cover lama tetap tersimpan (tidak terhapus)
- [ ] Lihat halaman user → cover ditampilkan dengan path: `/storage/buku/[filename]`

## Path Storage
- Upload destination: `storage/app/public/buku/`
- Public access: `/storage/buku/[filename]` (via symlink)
- View rendering: `asset('storage/buku/' . $buku->cover)`
