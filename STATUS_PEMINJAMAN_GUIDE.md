# 📚 Panduan Status Peminjaman & Pengembalian

## ✅ Status yang Tersedia

### 1. **Menunggu Approval** (⏳)
- **Warna Badge**: Kuning
- **Icon**: Hourglass Start
- **Deskripsi**: User telah mengajukan permintaan peminjaman buku, menunggu persetujuan dari admin
- **Kondisi**:
  - User baru saja klik "Pinjam Buku" dan submit permintaan
  - Admin belum melakukan approval atau rejection
- **Tindakan User**: Tunggu notifikasi approval dari admin
- **Tindakan Admin**: Review permintaan dan klik "Setuju" untuk approve atau "Tolak" untuk reject

### 2. **Sedang Dipinjam** (📖)
- **Warna Badge**: Biru
- **Icon**: Book Open
- **Deskripsi**: Buku sudah disetujui oleh admin dan sedang dipinjam oleh user
- **Kondisi**:
  - Admin telah approve permintaan peminjaman
  - User memiliki buku dan dalam masa peminjaman
  - Deadline pengembalian belum terlewat
- **Info Tambahan**:
  - ✅ Sisa waktu peminjaman ditampilkan
  - ⚠️ Jika sisa < 3 hari: Warna berubah jadi orange dengan teks "Segera dikembalikan"
  - 🔴 Jika sudah terlambat: Warna berubah jadi merah dengan pesan "Terlambat X hari"

### 3. **Sudah Dikembalikan** (✅)
- **Warna Badge**: Hijau
- **Icon**: Check Circle
- **Deskripsi**: Buku sudah dikembalikan oleh user ke perpustakaan
- **Kondisi**:
  - Admin telah proses pengembalian buku
  - Tanggal kembali aktual tercatat
  - Peminjaman selesai
- **Info Tambahan**:
  - Tanggal pengembalian aktual ditampilkan
  - Jika ada denda keterlambatan, akan ditampilkan

### 4. **Ditolak** (❌)
- **Warna Badge**: Merah
- **Icon**: Times Circle
- **Deskripsi**: Permintaan peminjaman buku ditolak oleh admin
- **Kondisi**:
  - Admin telah reject permintaan peminjaman
  - User tidak bisa meminjam buku ini melalui peminjaman ini
- **Tindakan User**: Bisa mengajukan permintaan baru dengan durasi berbeda

---

## 📊 Alur Status Peminjaman

```
┌─────────────────┐
│   Menunggu      │ (User submit request peminjaman)
│   Approval      │
└────────┬────────┘
         │
         ├─── ADMIN APPROVE ───> ┌──────────────────┐
         │                       │   Sedang Dipinjam │ (Dalam masa peminjaman)
         │                       └────────┬──────────┘
         │                                │
         │                                └─── DIKEMBALIKAN ───> ┌─────────────────┐
         │                                                       │ Sudah Dikembalikan│
         │                                                       └─────────────────┘
         │
         └─── ADMIN REJECT ───> ┌──────────────┐
                                │   Ditolak    │
                                └──────────────┘
```

---

## 🎯 Detail Status di Halaman User

### Informasi yang Ditampilkan

Setiap kartu peminjaman menampilkan:

1. **Judul Buku** - Nama buku yang dipinjam
2. **Tanggal Pinjam** - Kapan buku dipinjam
3. **Batas Kembali** - Deadline pengembalian buku
4. **Durasi** - Berapa hari peminjaman (7, 14, 21, atau 30 hari)
5. **Sisa Waktu** (Hanya jika sedang dipinjam):
   - Menunjukkan sisa hari untuk mengembalikan
   - Warna berubah orange jika < 3 hari
   - Warna berubah merah jika sudah terlambat
6. **Tanggal Dikembalikan** (Hanya jika sudah dikembalikan):
   - Tanggal aktual pengembalian buku
7. **Denda** (Jika ada):
   - Denda keterlambatan ditampilkan dengan icon money
8. **Catatan Admin** (Jika ada):
   - Pesan dari admin (misal: alasan rejection)
9. **Status Badge** - Badge dengan warna dan icon untuk status peminjaman

---

## 🔍 Filter Status di Halaman User

### Tombol Filter Tersedia:

1. **Semua** - Tampilkan semua peminjaman
2. **Menunggu** - Hanya peminjaman yang menunggu approval
3. **Dipinjam** - Hanya peminjaman yang sedang berlangsung
4. **Dikembalikan** - Hanya peminjaman yang sudah selesai
5. **Ditolak** - Hanya permintaan yang ditolak

### Cara Menggunakan Filter:
- Klik tombol filter yang diinginkan
- Halaman akan di-refresh dengan filter applied
- URL akan berubah dengan parameter `?status=namaStatus`
- Tombol filter yang aktif ditunjukkan dengan background gold (#d4af37)

---

## 📱 Fitur Countdown Timer

### Untuk Status "Sedang Dipinjam":

- **Lebih dari 3 hari**: Tampilan normal (hijau)
- **2-3 hari**: Tampilan warning (orange) - "⏰ Segera dikembalikan"
- **0-1 hari**: Tampilan danger (merah)
- **Terlambat**: Tampilan danger (merah) - "⚠️ Terlambat X hari"

---

## 💰 Sistem Denda

### Perhitungan Denda:
- Denda dihitung otomatis jika buku terlambat dikembalikan
- Denda ditampilkan di halaman user dengan currency format
- Admin bisa lihat total denda di halaman pengembalian

### Penempatan Denda:
- Ditampilkan di kartu peminjaman dengan icon uang
- Ditampilkan jika nilai denda > 0

---

## 🚀 Testing Status Peminjaman

### Langkah-Langkah Testing:

1. **Test Peminjaman Menunggu**:
   - Login sebagai user
   - Pilih buku dan klik "Pinjam Buku"
   - Pilih durasi (7, 14, 21, atau 30 hari)
   - Submit request
   - Buka menu "Peminjaman Buku" → Status harus "Menunggu Approval"

2. **Test Approval**:
   - Login sebagai admin
   - Buka "Approval Peminjaman"
   - Klik "Setuju" pada permintaan user
   - Login user lagi → Status berubah menjadi "Sedang Dipinjam"

3. **Test Countdown Timer**:
   - Tunggu sampai sisa waktu < 3 hari atau buat data dengan tgl_kembali lebih dekat
   - Buka "Peminjaman Buku" → Lihat perubahan warna dan icon sisa waktu

4. **Test Pengembalian**:
   - Login sebagai admin
   - Buka "Pengembalian Buku"
   - Input tanggal pengembalian aktual
   - Klik "Proses Pengembalian"
   - Login user → Status berubah menjadi "Sudah Dikembalikan" dengan tanggal kembali

5. **Test Filter**:
   - Login sebagai user
   - Buka "Peminjaman Buku"
   - Klik tombol filter "Menunggu", "Dipinjam", dsb
   - Verifikasi hanya peminjaman dengan status tersebut yang tampil

---

## 🔧 Database Schema

### Tabel `peminjaman`

```sql
CREATE TABLE peminjaman (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  buku_id INT NOT NULL,
  tanggal_pinjam DATETIME,
  tanggal_kembali DATETIME,
  tanggal_kembali_aktual DATETIME (nullable),
  status ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak'),
  denda DECIMAL(10,2) DEFAULT 0,
  catatan_admin TEXT (nullable),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Status Values:
- `menunggu` - Menunggu approval
- `dipinjam` - Sedang dipinjam
- `dikembalikan` - Sudah dikembalikan
- `ditolak` - Permintaan ditolak

---

## 📂 File-File Terkait

### Views:
- [resources/views/peminjaman/user-history.blade.php](resources/views/peminjaman/user-history.blade.php) - Halaman riwayat peminjaman user
- [resources/views/admin/peminjaman/index.blade.php](resources/views/admin/peminjaman/index.blade.php) - Halaman approval peminjaman admin
- [resources/views/admin/pengembalian/index.blade.php](resources/views/admin/pengembalian/index.blade.php) - Halaman pengembalian buku admin

### Controllers:
- [app/Http/Controllers/UserController.php](app/Http/Controllers/UserController.php) - `riwayatPeminjaman()` method
- [app/Http/Controllers/AdminController.php](app/Http/Controllers/AdminController.php) - Semua method peminjaman dan pengembalian

### Models:
- [app/Models/Peminjaman.php](app/Models/Peminjaman.php) - Model peminjaman dengan scopes dan methods

### Routes:
- `GET /riwayat-peminjaman` - Halaman riwayat peminjaman user (protected)
- `GET /admin/peminjaman` - Halaman approval peminjaman (admin only)
- `GET /admin/pengembalian` - Halaman pengembalian (admin only)

---

## 🎨 Styling & UX

### Color Scheme:
- **Gold/Accent**: #d4af37 (Primary)
- **Dark**: #1a3a3a (Text utama)
- **Warning**: #ff9800 (3 hari sebelum deadline)
- **Danger**: #dc3545 (Terlambat)
- **Success**: #4caf50 (Dikembalikan)

### Responsive Design:
- Mobile-first approach
- Grid layout yang responsive
- Status badge yang readable di semua ukuran

---

## ✨ Update Terbaru (28 Jan 2026)

### Fitur Baru:
1. ✅ Filter status peminjaman di halaman user
2. ✅ Countdown timer dengan warna dinamis
3. ✅ Info denda yang jelas
4. ✅ Catatan admin yang ditampilkan
5. ✅ Styling badge yang lebih menarik dengan gradient
6. ✅ Informasi durasi peminjaman
7. ✅ Tanggal pengembalian aktual ditampilkan

### Improvement:
- ✅ Halaman lebih informatif dan user-friendly
- ✅ Status lebih jelas dengan icon dan warna
- ✅ Filter membuat pencarian peminjaman lebih mudah
- ✅ Mobile responsive yang lebih baik

---

## 📞 Support & Troubleshooting

### Issue: Status tidak berubah setelah admin approve
- Pastikan user refresh halaman
- Check database apakah status sudah berubah di tabel peminjaman

### Issue: Countdown timer tidak akurat
- Pastikan timezone server sudah benar
- Check kolom `tanggal_kembali` di database

### Issue: Filter tidak berfungsi
- Check route `user.riwayat-peminjaman` sudah ada
- Pastikan parameter `status` dikirim dengan benar di URL

---

**Last Updated**: 28 January 2026
**Version**: 2.0
