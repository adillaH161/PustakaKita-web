explorer.exe /select,"C:\xampp\htdocs\aplikasi-digital\storage\app\public\buku"# Fitur Camera Upload untuk Cover Buku

## Deskripsi
Fitur baru yang memungkinkan petugas untuk mengupload cover buku langsung dari kamera device (smartphone, tablet, laptop) tanpa perlu memilih file dari folder penyimpanan.

## Lokasi Fitur
- **File**: `resources/views/petugas/upload-buku.blade.php`
- **Controller**: `app/Http/Controllers/PetugasController.php`
- **Route**: `POST /petugas/buku/{id}/upload-cover`

## Cara Penggunaan

### 1. Akses Halaman Upload Buku
- Login sebagai petugas
- Navigasi ke menu "Upload Buku" di sidebar
- Klik tombol "Ganti Cover" pada salah satu buku di bagian "Daftar Buku"

### 2. Membuka Modal Ganti Cover
Modal akan terbuka dengan dua tab pilihan:
- **Tab 1: Dari File** - Upload cover dari file penyimpanan (metode lama)
- **Tab 2: Dari Kamera** - Capture foto cover langsung dari kamera device (FITUR BARU)

### 3. Menggunakan Camera (TAB 2)
Langkah-langkah:

1. **Klik Tab "Dari Kamera"**
   - Tab akan berubah ke mode camera capture

2. **Klik Tombol "Buka Kamera"**
   - Browser akan meminta izin akses kamera
   - Berikan izin (Allow) jika diminta
   - Video stream dari kamera akan ditampilkan

3. **Ambil Foto**
   - Atur posisi cover buku di depan kamera
   - Klik tombol "Ambil Foto" untuk capture

4. **Preview & Verifikasi**
   - Foto hasil capture akan ditampilkan di bawah video
   - Periksa apakah foto sudah sesuai

5. **Pilih Aksi**
   - **Ambil Ulang**: Klik jika ingin mengambil foto lagi (video akan ditampilkan kembali)
   - **Gunakan Foto**: Klik jika foto sudah sesuai, tombol "Simpan Cover" akan muncul

6. **Simpan Cover**
   - Klik tombol "Simpan Cover" untuk upload ke server
   - Tunggu proses upload selesai
   - Halaman akan refresh dan cover buku akan diperbarui

## Fitur-Fitur Teknis

### Functions JavaScript
1. **startCamera()** - Membuka akses kamera menggunakan WebRTC API
2. **capturePhoto()** - Mengambil frame dari video stream dan menampilkan preview
3. **usePhoto()** - Mengkonfirmasi foto yang diambil untuk disimpan
4. **retakePhoto()** - Membatalkan foto dan kembali ke mode camera
5. **stopCamera()** - Menghentikan media stream kamera
6. **submitCameraPhoto()** - Mengirim blob foto ke server via AJAX
7. **switchCoverTab(event, tabName)** - Berpindah antar tab (File/Kamera)

### Teknologi
- **WebRTC API**: Akses hardware kamera device
- **Canvas API**: Capture frame dari video stream
- **Blob API**: Convert canvas ke binary image
- **FormData API**: Upload blob ke server
- **Fetch API**: AJAX communication dengan server

### Kompatibilitas Browser
- Chrome/Chromium: ✅ Full support
- Firefox: ✅ Full support
- Safari: ✅ Full support (iOS 14.7+)
- Edge: ✅ Full support
- IE 11: ❌ Tidak support (tidak ada WebRTC API)

### Browser Permissions
- Aplikasi akan meminta izin akses kamera
- User dapat memberikan/menolak izin di browser permission dialog
- Jika user menolak, alert akan ditampilkan dengan pesan "Tidak dapat mengakses kamera"

## Backend Processing

### Controller Method: uploadCover()
Location: `app/Http/Controllers/PetugasController.php`

```php
public function uploadCover(Request $request, $bukuId)
{
    // Validasi file
    $request->validate([
        'cover' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    // Get buku record
    $buku = Buku::findOrFail($bukuId);

    // Delete old cover if exists
    if ($buku->cover && Storage::exists('public/buku/' . $buku->cover)) {
        Storage::delete('public/buku/' . $buku->cover);
    }

    // Store new cover
    $file = $request->file('cover');
    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
    $file->storeAs('public/buku', $filename);

    // Update buku record
    $buku->update(['cover' => $filename]);

    return response()->json(['success' => true]);
}
```

### File Storage
- **Directory**: `storage/app/public/buku/`
- **Filename Format**: `{timestamp}_{uniqid}.{ext}`
- **Max Size**: 2MB
- **Accepted Format**: JPEG, PNG, GIF

## Troubleshooting

### Kamera Tidak Membuka
**Penyebab**: User menolak izin akses kamera atau browser tidak support WebRTC
**Solusi**: 
- Cek browser kompatibilitas
- Reset permission browser ke https://localhost/aplikasi-digital
- Gunakan browser Chrome/Firefox/Safari terbaru

### Foto Blur atau Gelap
**Penyebab**: Pencahayaan kurang atau fokus tidak terkunci
**Solusi**: 
- Pastikan cahaya cukup terang
- Tunggu beberapa detik agar auto-focus terkunci
- Gunakan fitur "Ambil Ulang" untuk retry

### Upload Gagal
**Penyebab**: File terlalu besar atau format tidak support
**Solusi**: 
- Canvas otomatis convert ke JPEG quality 95%
- Max size 2MB (biasanya tidak melebihi limit)
- Cek console browser untuk error detail

### Form Submit Tidak Bekerja
**Penyebab**: CSRF token tidak terkirim
**Solusi**: 
- Refresh halaman
- Pastikan sudah login sebagai petugas
- Cek meta tag csrf-token ada di halaman

## Perbandingan dengan File Upload

| Aspek | File Upload | Camera Upload |
|-------|-------------|---------------|
| **Kecepatan** | Lambat (cari file manual) | Cepat (langsung capture) |
| **Perangkat Mobile** | Akses folder gallery | Langsung buka kamera |
| **Editor** | Bisa pakai editor foto | Capture langsung tanpa editor |
| **Ukuran File** | Tergantung file asli | Standar JPEG quality 95% |
| **Fleksibilitas** | Tinggi (banyak pilihan file) | Rendah (hanya capture) |
| **Use Case** | File cover yang sudah ada | Cover baru/tidak ada file |

## Update Log
- **2026-02-04**: Fitur camera upload ditambahkan
  - Implementasi WebRTC camera access
  - Canvas capture functionality
  - Tab switching interface
  - Camera permission handling
  - AJAX image submission
