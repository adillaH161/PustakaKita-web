# FIX LENGKAP: Cover Buku Tidak Tersimpan & Hilang Saat Edit

## Masalah yang Dilaporkan
1. **Cover buku tidak tersimpan otomatis** saat di-upload di modal tambah buku
2. **Cover buku ter-reset/hilang** saat admin klik edit buku

## Root Cause yang Ditemukan

### Issue #1: Folder Penyimpanan Tidak Ada
- Folder `storage/app/public/buku/` tidak ada (hanya `kategori/` yang ada)
- File upload gagal karena direktori tujuan tidak tersedia
- Controller tidak membuat folder secara otomatis

### Issue #2: Validasi File Terlalu Ketat
- Validasi menggunakan `image|mimes:jpeg,png,jpg,gif` yang terlalu spesifik
- Beberapa browser/file upload tools mengirim MIME type berbeda
- Dirubah ke `file|image` yang lebih permissive

### Issue #3: Handling File di Controller
- Tidak ada cek untuk validitas file (`isValid()`)
- Error handling tidak proper - silent fail pada AJAX
- Tidak ada logging untuk debugging

### Issue #4: Form Data Tidak Lengkap  
- Field `tahun_terbit` tidak ada di form (OK karena nullable)
- Form submission tidak handle error case dengan baik

### Issue #5: Edit Modal Coverage
- Saat edit, form tidak menampilkan preview cover yang ada
- File input di-reset saat modal dibuka (correct behavior tapi tidak ada fallback preview)

## Solusi Implementasi

### 1. ✅ Folder Penyimpanan
```bash
mkdir storage/app/public/buku/
touch storage/app/public/buku/.gitkeep
```
- Dibuat folder penyimpanan
- Ditambahkan `.gitkeep` agar folder tetap ada di Git

### 2. ✅ Update AdminController.php - addBuku()

**Perubahan utama:**
```php
// Gunakan validate() untuk return validated data
$validated = $request->validate([
    ...
    'cover' => 'nullable|file|image|max:2048', // CHANGED: lebih permissive
    ...
]);

// Cek file validitas
if (!$file->isValid()) {
    throw new \Exception('File tidak valid');
}

// Auto-create folder
Storage::makeDirectory('public/buku', 0755, true);

// Store dengan permission explicit
Storage::putFileAs('public/buku', $file, $filename, 'public');

// Error handling proper untuk AJAX
if ($request->wantsJson()) {
    return response()->json([...], 422); // return proper error response
}

// Logging untuk debugging
\Log::info('FILE UPLOADED', [...]);
\Log::error('FILE UPLOAD ERROR', [...]);
```

### 3. ✅ Update AdminController.php - updateBuku()

**Perubahan utama:**
```php
// Jika tidak ada file baru, preserve old cover
if ($request->hasFile('cover')) {
    // Handle new file upload
    // Delete old file jika ada
} else {
    unset($data['cover']); // IMPORTANT: jangan overwrite dengan NULL
}

// Logging untuk track old vs new file
\Log::info('OLD COVER DELETED', [...]);
\Log::info('NO NEW COVER - PRESERVING OLD ONE', [...]);
```

### 4. ✅ Update admin/buku/index.blade.php

**Perubahan form submission:**
```javascript
// Log FormData contents untuk debug
console.log('FormData contents:');
for (let [key, value] of formData.entries()) {
    console.log(`  ${key}: ${value instanceof File ? 'File(...)' : value}`);
}

// NOTE: Jangan set Content-Type header - browser auto-set untuk FormData
```

**Perubahan edit modal:**
```blade
// Pass cover filename ke function
onclick="openEditBukuModal(..., '{{ $book->cover }}')"

// Function menampilkan preview
const coverUrl = `/storage/buku/${cover}`;
coverPreview.innerHTML = `<img src="${coverUrl}" ...>`;

// File change listener untuk live preview
document.getElementById('editCover').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            preview.innerHTML = `<img src="${event.target.result}" ...>`;
        };
        reader.readAsDataURL(file);
    }
});
```

## File yang Diubah

### 1. Storage Directory
- ✅ `storage/app/public/buku/.gitkeep` - Dibuat

### 2. Controller  
- ✅ `app/Http/Controllers/AdminController.php`
  - Line 131-213: `addBuku()` - Complete rewrite dengan error handling
  - Line 215-289: `updateBuku()` - Complete rewrite dengan cover preservation logic

### 3. View
- ✅ `resources/views/admin/buku/index.blade.php`
  - Line 267: Edit button pass cover parameter
  - Line 444-490: Add Buku form (form structure OK, tidak perlu ubah)
  - Line 497-545: Edit Buku form - add preview div
  - Line 555-593: submitAddBukuForm() - add console logging
  - Line 616-641: openEditBukuModal() - add preview handling
  - Line 670-685: File change listener untuk edit cover

## Testing Checklist

### Tambah Buku dengan Cover
- [ ] Buka halaman admin buku
- [ ] Klik "Tambah Buku"
- [ ] Isi semua field required
- [ ] Upload file cover (JPG, PNG, GIF)
- [ ] Klik "Tambah Buku"
- **Expected**: 
  - ✅ Alert success muncul
  - ✅ Modal ditutup
  - ✅ Halaman refresh
  - ✅ Buku baru muncul di tabel dengan cover
  - ✅ File tersimpan di `storage/app/public/buku/`
  - ✅ Database field `cover` terisi dengan filename

### Edit Buku tanpa Ubah Cover
- [ ] Klik edit buku yang sudah punya cover
- [ ] Preview cover yang ada ditampilkan
- [ ] Ubah field lain (judul, stok, dll)
- [ ] Jangan upload cover baru
- [ ] Klik "Simpan Perubahan"
- **Expected**:
  - ✅ Data updated
  - ✅ Cover lama tetap ada (tidak ter-overwrite NULL)
  - ✅ File lama di storage tidak terhapus

### Edit Buku dengan Ubah Cover
- [ ] Klik edit buku
- [ ] Upload cover baru
- [ ] Preview cover baru ditampilkan
- [ ] Klik "Simpan Perubahan"
- **Expected**:
  - ✅ Data updated
  - ✅ File lama di storage terhapus
  - ✅ File baru tersimpan
  - ✅ Database field `cover` updated dengan filename baru

### Lihat Cover di User Pages
- [ ] Buka halaman search buku
- [ ] Cover harus ditampilkan dengan benar
- [ ] Buka halaman kategori
- [ ] Cover harus ditampilkan
- [ ] Buka halaman detail buku
- [ ] Cover harus ditampilkan

## Logging Output

Setiap operasi file sekarang di-log ke `storage/logs/laravel.log`:

```
[ADD BUKU REQUEST] ADD BUKU REQUEST: {"has_cover_file":true,"all_keys":["judul","pengarang",...]}
[FILE UPLOADED] FILE UPLOADED: {"filename":"1707001234_abc123.jpg","original_name":"cover.jpg","size":102400}
[BUKU CREATED] BUKU CREATED: {"id":32,"cover":"1707001234_abc123.jpg"}

[UPDATE BUKU REQUEST] UPDATE BUKU REQUEST: {"buku_id":32,"has_cover_file":false}
[NO NEW COVER - PRESERVING OLD ONE] NO NEW COVER - PRESERVING OLD ONE: {"preserving_cover":"1707001234_abc123.jpg"}
[BUKU UPDATED] BUKU UPDATED: {"id":32,"cover":"1707001234_abc123.jpg"}
```

## Path References

**Storage paths:**
- Upload location: `storage/app/public/buku/`
- Public access: `/storage/buku/[filename]` (via symlink)
- PHP access: `storage_path('app/public/buku/')` 

**View rendering paths (sudah diperbaiki):**
- ✅ `asset('storage/buku/' . $buku->cover)` - Correct for database records
- ✅ `/storage/buku/${cover}` - Correct for JavaScript

## Browser Console

Ketika form di-submit, browser console akan menampilkan:
```
FormData contents:
  _token: [csrf token]
  judul: [book title]
  pengarang: [author]
  penerbit: [publisher]
  kategori_id: [id]
  stok: [number]
  cover: File(cover.jpg, 102400 bytes)  ← File uploaded!
  deskripsi: [description]
```

## Troubleshooting

### Cover masih tidak tersimpan?
1. **Check Laravel log**: `tail storage/logs/laravel.log`
2. **Check storage permissions**: `ls -la storage/app/public/buku/`
3. **Check browser console**: F12 → Console untuk lihat FormData contents
4. **Check Network tab**: Verifikasi request sudah sent dengan multipart/form-data

### Preview tidak muncul saat edit?
1. Cover filename harus ada di database: `php artisan tinker` → `App\Models\Buku::find($id)->cover`
2. File harus ada di storage: `ls storage/app/public/buku/[filename]`
3. Public symlink harus active: `php artisan storage:link`

### File upload error 422?
1. File size mungkin > 2MB - check file size
2. File format tidak support - gunakan JPG, PNG, GIF
3. MIME type mismatch - browser detect berbeda dari actual

## Success Indicators

✅ **Berhasil jika:**
1. Cover file tersimpan di `storage/app/public/buku/`
2. Database field `cover` terisi dengan filename
3. Preview ditampilkan di edit modal
4. Cover lama di-delete saat di-replace
5. Cover lama di-preserve saat edit tanpa ubah file
6. Cover ditampilkan di semua user pages (search, kategori, detail)
7. Log entries muncul di `storage/logs/laravel.log`
8. Browser console menampilkan FormData dengan file

---

**Status**: ✅ READY FOR TESTING
**Last Updated**: 2026-02-04
**Tested By**: [pending]
