# Testing Peminjaman Buku - Checklist

## ✅ Fitur Yang Sudah Implementasi

### 1. Backend
- [x] UserController::peminjamanBuku() - List buku
- [x] UserController::storePeminjaman() - Store peminjaman
- [x] AdminController::approvePeminjaman() - Approve & generate kode
- [x] AdminController::rejectPeminjaman() - Reject peminjaman
- [x] Peminjaman Model methods:
  - [x] calculateDenda() - Hitung denda otomatis
  - [x] getDaysLeft() - Hitung sisa hari
  - [x] isOverdue() - Check terlambat atau tidak
- [x] Routes:
  - [x] GET /peminjaman-buku → user.peminjaman-buku
  - [x] POST /peminjaman/store → user.peminjaman-store
  - [x] GET /riwayat-peminjaman → user.riwayat-peminjaman

### 2. Frontend
- [x] Halaman Pinjam Buku (buku-list.blade.php):
  - [x] Grid books responsive
  - [x] Book cards dengan cover, judul, pengarang
  - [x] Tombol "Pinjam Buku"
  - [x] Modal pemilihan durasi (3/7/14 hari)
  - [x] Preview tanggal kembali
  - [x] Modal loading/processing
  - [x] Modal success hijau
  - [x] Display success details

- [x] Halaman Riwayat Peminjaman (user-history.blade.php):
  - [x] 5 Stat cards (Total, Menunggu, Dipinjam, Dikembalikan, Ditolak)
  - [x] Peminjaman cards dengan:
    - [x] Book cover thumbnail
    - [x] Book info
    - [x] Tanggal pinjam & kembali
    - [x] Status badge dengan warna berbeda
    - [x] Kode peminjaman badge (hijau, copyable)
    - [x] Countdown timer
    - [x] Denda info
  - [x] Empty state handling
  - [x] Pagination support

### 3. Design & UX
- [x] Design profesional sesuai konsep aplikasi
- [x] Color scheme: Green (#1E5A3F), Orange (#FF8C00)
- [x] Responsive design (mobile-friendly)
- [x] Icon-icon dari Font Awesome
- [x] Smooth animations & transitions
- [x] Loading states
- [x] Success notifications
- [x] Warning indicators

### 4. Business Logic
- [x] Durasi peminjaman: 3, 7, 14 hari
- [x] Max 3 buku aktif per user
- [x] Tidak bisa pinjam buku yang sama 2x
- [x] Denda: Rp 5.000 per hari keterlambatan
- [x] Status tracking: menunggu → dipinjam → dikembalikan
- [x] Kode peminjaman unik (PJ-xxxxx)
- [x] Countdown timer untuk pengembalian
- [x] Auto-calculate denda berdasarkan tanggal

---

## 📋 Test Scenarios

### Scenario 1: User Pinjam Buku (Happy Path)
```
1. User: Login
2. User: Buka /peminjaman-buku
3. User: Klik "Pinjam Buku" pada salah satu buku
4. Expected: Modal pilih durasi muncul
5. User: Pilih durasi 7 hari
6. Expected: Tanggal kembali berubah sesuai
7. User: Klik "Pinjam Sekarang"
8. Expected: 
   - Modal processing muncul (2 detik)
   - Modal success hijau muncul
   - Detail peminjaman ditampilkan
9. User: Klik "Lanjutkan"
10. Expected: 
    - Halaman reload ke /peminjaman-buku
    - Data peminjaman tersimpan di database status 'menunggu'
```

### Scenario 2: Admin Approve Peminjaman
```
1. Admin: Login
2. Admin: Buka /admin/peminjaman
3. Admin: Lihat peminjaman status 'menunggu'
4. Admin: Klik tombol Approve
5. Expected:
   - Status berubah ke 'dipinjam'
   - Kode peminjaman di-generate (PJ-xxxxx)
   - Notification success
```

### Scenario 3: User Lihat Status Peminjaman
```
1. User: Login
2. User: Buka /riwayat-peminjaman
3. Expected:
   - Stat cards menampilkan counter untuk setiap status
   - Peminjaman card ditampilkan dengan:
     * Status badge = "Dipinjam"
     * Kode peminjaman visible
     * Countdown timer: "Sisa 7 hari untuk dikembalikan"
4. User: Lihat tanggal kembali
5. Expected: Sesuai durasi yang dipilih
```

### Scenario 4: Denda Otomatis (Terlambat)
```
1. Setup: Update tanggal_kembali buku di DB ke hari kemarin
2. User: Buka /riwayat-peminjaman
3. Expected:
   - Countdown timer berubah: "Terlambat X hari"
   - Warning badge (red) muncul
   - Denda info: "Rp XX.000" (5000 * hari terlambat)
```

### Scenario 5: Multiple Books (Max 3)
```
1. User: Pinjam buku #1 → Success
2. User: Pinjam buku #2 → Success
3. User: Pinjam buku #3 → Success
4. User: Pinjam buku #4 → Expected Error: "Sudah mencapai batas maksimal"
```

### Scenario 6: Duplicate Borrow
```
1. User: Pinjam buku #1 → Success
2. User: Pinjam buku #1 lagi → Expected Error: "Sudah meminjam buku ini"
```

---

## 🐛 Debug Commands

### Check Peminjaman Data
```php
// Di tinker
php artisan tinker
$pinjam = Peminjaman::with('user', 'buku')->latest()->first();
dd($pinjam);
```

### Check Denda Calculation
```php
$pinjam = Peminjaman::find(1);
echo "Days left: " . $pinjam->getDaysLeft();
echo "Is overdue: " . ($pinjam->isOverdue() ? 'Yes' : 'No');
echo "Denda: Rp " . number_format($pinjam->calculateDenda(), 0);
```

### Check Routes
```
php artisan route:list | grep peminjaman
php artisan route:list | grep pinjam
```

---

## 🔗 Important Links

- Halaman Pinjam Buku: http://localhost/aplikasi-digital/public/peminjaman-buku
- Riwayat Peminjaman: http://localhost/aplikasi-digital/public/riwayat-peminjaman
- Admin Peminjaman: http://localhost/aplikasi-digital/public/admin/peminjaman

---

## 📝 Documentation Files

- `PEMINJAMAN_BUKU_DOCS.md` - Dokumentasi lengkap fitur
- `resources/views/peminjaman/buku-list.blade.php` - Halaman pinjam buku
- `resources/views/peminjaman/user-history.blade.php` - Halaman riwayat
- `app/Models/Peminjaman.php` - Model dengan methods denda
- `app/Http/Controllers/UserController.php` - User controller methods
- `app/Http/Controllers/AdminController.php` - Admin approve methods
- `routes/web.php` - All routes

---

## ✨ Status: READY FOR TESTING

Semua fitur peminjaman buku sudah 100% implementasi lengkap!
Siap untuk di-test oleh user.
