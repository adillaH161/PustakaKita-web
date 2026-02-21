# 📚 Alur Peminjaman Buku Lengkap

## Deskripsi Sistem
Sistem peminjaman buku yang lengkap dengan fitur modal dialog, durasi pemilihan, persetujuan admin, dan kode peminjaman otomatis.

---

## 🎯 Alur Lengkap

### 1️⃣ USER SIDE - Peminjaman Buku

**File:** `resources/views/peminjaman/user-borrow.blade.php`

```
User buka halaman "Pinjam Buku" (Library)
        ↓
User melihat daftar buku dengan button "Pinjam Buku"
        ↓
User klik "Pinjam Buku" pada salah satu buku
        ↓
MODAL POPUP muncul:
  - Menampilkan detail buku (judul, pengarang)
  - 3 pilihan durasi: 3 hari, 7 hari, 14 hari (default: 14 hari)
  - Loading state (spinner) saat menunggu response
        ↓
User memilih durasi (klik tombol durasi)
        ↓
User klik tombol "Kirim Permintaan"
        ↓
AJAX POST ke `/peminjaman/store`:
  - Body: { buku_id, durasi }
  - Header: X-CSRF-TOKEN
        ↓
SUCCESS STATE tampil:
  - Pesan: "Permintaan pinjam buku mu berhasil dikirim"
  - Detail: Judul, Pengarang, Durasi, Tanggal Kembali
  - Info: "Kode akan dikirim setelah admin menyetujui"
        ↓
Modal menutup otomatis
        ↓
Peminjaman tersimpan dengan status: MENUNGGU
```

### 2️⃣ BACKEND - Penyimpanan Data

**File:** `app/Http/Controllers/PeminjamanController.php`
**Route:** `POST /peminjaman/store`

```php
store(Request $request):
  1. Validasi: buku_id (exists:buku,id), durasi (3|7|14)
  2. Calculate dates:
     - tanggal_pinjam = now()
     - tanggal_kembali = now() + durasi days
  3. Create Peminjaman:
     - user_id = Auth::id()
     - buku_id = request.buku_id
     - tanggal_pinjam = calculated date
     - tanggal_kembali = calculated date
     - status = 'menunggu'
     - denda = 0
     - kode = null (akan di-generate saat approval)
  4. Return JSON:
     {
       "success": true,
       "message": "Permintaan peminjaman berhasil dikirim",
       "data": {
         "peminjaman_id": id,
         "buku_judul": judul,
         "buku_pengarang": pengarang,
         "durasi": durasi hari,
         "tanggal_pinjam": formatted date,
         "tanggal_kembali": formatted date
       }
     }
```

### 3️⃣ USER SIDE - Riwayat Peminjaman

**File:** `resources/views/peminjaman/user-history.blade.php`

```
User buka halaman "Riwayat Peminjaman"
        ↓
Stat Cards menampilkan:
  - Semua peminjaman
  - Menunggu Persetujuan
  - Sedang Dipinjam
  - Sudah Dikembalikan
  - Ditolak
        ↓
Peminjaman card menampilkan:
  - Cover buku (atau icon)
  - Judul buku
  - Pengarang
  - Status badge (Menunggu/Dipinjam/Dikembalikan/Ditolak)
  - Tanggal pinjam & kembali
  - Countdown timer (jika dipinjam)
  - Denda (jika ada)
        ↓
Jika status = MENUNGGU:
  - Info: "Kode akan dikirim setelah admin menyetujui"
        ↓
Jika status = DIPINJAM & ada kode:
  - GREEN BADGE dengan KODE PEMINJAMAN
  - Tombol SALIN untuk copy kode
```

### 4️⃣ ADMIN SIDE - Approval Peminjaman

**File:** `resources/views/admin/peminjaman/list.blade.php`
**Route:** `/admin/peminjaman`

```
Admin buka halaman "Manajemen Peminjaman"
        ↓
Stat Cards:
  - Menunggu Persetujuan (count)
  - Sedang Dipinjam (count)
  - Ditolak (count)
        ↓
Tabel Peminjaman:
  - Kolom: Peminjam, Buku, Tgl Pinjam, Tgl Kembali, Status, Kode, Aksi
        ↓
Untuk setiap peminjaman status MENUNGGU:
  - Button "SETUJUI" (hijau)
  - Button "TOLAK" (merah)
        ↓
Admin klik "SETUJUI"
        ↓
AJAX POST ke `/admin/peminjaman/{id}/approve`:
  - Generate kode otomatis: PJ-{UNIQID}
  - Update status ke 'dipinjam'
  - Update kode field dengan nilai generated kode
        ↓
Konfirmasi berhasil + tampilkan kode generated
        ↓
Tabel di-refresh
        ↓
Peminjaman sekarang status DIPINJAM dengan kode
```

### 5️⃣ USER SIDE - Melihat Kode

**File:** `resources/views/peminjaman/user-history.blade.php`

```
User buka halaman "Riwayat Peminjaman" lagi
        ↓
Card peminjaman yang disetujui sekarang menampilkan:
  - Status badge: DIPINJAM (hijau)
  - Kode badge dengan warna hijau tua:
    "Kode Peminjaman: PJ-XXXXXXX"
  - Tombol SALIN untuk copy kode
        ↓
User bisa salin kode untuk keperluan apapun
```

---

## 🗄️ Database Schema

### Table: `peminjaman`

| Field | Type | Keterangan |
|-------|------|-----------|
| id | int | Primary key |
| user_id | int | FK ke users |
| buku_id | int | FK ke buku |
| tanggal_pinjam | datetime | Tanggal peminjaman dimulai |
| tanggal_kembali | datetime | Deadline pengembalian |
| status | varchar | menunggu/dipinjam/dikembalikan/ditolak |
| denda | int | Denda keterlambatan (Rp) |
| kode | varchar | Kode unik peminjaman (generated saat approval) |
| created_at | datetime | Dibuat pada |
| updated_at | datetime | Diupdate pada |

### Status Flow

```
MENUNGGU (default saat user request)
    ↓
    ├─→ DIPINJAM (saat admin approve + generate kode)
    │      ↓
    │      └─→ DIKEMBALIKAN (saat user mengembalikan buku)
    │
    └─→ DITOLAK (saat admin reject)
```

---

## 📁 File-File yang Diubah/Dibuat

### BUAT BARU
1. ✅ `resources/views/admin/peminjaman/list.blade.php` - Admin approval page
2. ✅ `app/Http/Controllers/PeminjamanController.php` - Peminjaman controller

### DIUBAH
1. ✅ `resources/views/peminjaman/user-borrow.blade.php` - Add borrow modal
2. ✅ `resources/views/peminjaman/user-history.blade.php` - Add kode display
3. ✅ `app/Models/Peminjaman.php` - Add 'kode' to fillable
4. ✅ `app/Http/Controllers/AdminController.php` - Add approval methods
5. ✅ `routes/web.php` - Add routes & import

---

## 🔗 Routes

### User Routes (auth middleware)
```php
POST /peminjaman/store          → PeminjamanController@store
GET  /peminjaman                → user history page
```

### Admin Routes (admin middleware)
```php
GET  /admin/peminjaman          → AdminController@peminjamanList
POST /admin/peminjaman/{id}/approve  → AdminController@approvePeminjaman
POST /admin/peminjaman/{id}/reject   → AdminController@rejectPeminjaman
```

---

## 🎨 UI Components

### Modal Popup (user-borrow.blade.php)
- `.modal-overlay` - Dark overlay background
- `.modal-content` - Modal card container
- Form state - Durasi selection
- Loading state - Spinner animation
- Success state - Confirmation message

### Badges
- Status badge (4 colors) - Menunggu/Dipinjam/Dikembalikan/Ditolak
- Kode badge (hijau tua) - Kode peminjaman
- Info badge (kuning) - Pending info

### Colors
- Primary: #1e5a3f (Hijau tua)
- Secondary: #ff8c00 (Oren)
- Success: #10b981 (Hijau)
- Danger: #ef4444 (Merah)

---

## 📋 Checklist Implementasi

- [x] User bisa lihat daftar buku di "Pinjam Buku"
- [x] User bisa klik "Pinjam Buku" → Modal popup
- [x] User bisa pilih durasi (3/7/14 hari)
- [x] User bisa submit permintaan → AJAX POST
- [x] Loading state saat submit
- [x] Success state dengan konfirmasi
- [x] Peminjaman tersimpan dengan status MENUNGGU
- [x] User bisa lihat di "Riwayat Peminjaman"
- [x] Admin bisa lihat daftar peminjaman pending
- [x] Admin bisa approve peminjaman
- [x] Kode auto-generated saat approval
- [x] User bisa lihat kode di riwayat
- [x] User bisa copy kode

---

## 🧪 Testing Checklist

```
[ ] USER: Buka halaman "Pinjam Buku" → Lihat daftar buku
[ ] USER: Klik "Pinjam Buku" pada salah satu buku → Modal muncul
[ ] USER: Pilih durasi (3/7/14 hari) → Visual feedback
[ ] USER: Klik "Kirim Permintaan" → Loading spinner
[ ] USER: Tunggu response → Success state muncul
[ ] USER: Buka "Riwayat Peminjaman" → Lihat peminjaman dengan status MENUNGGU
[ ] USER: Lihat info "Kode akan dikirim setelah admin menyetujui"
[ ] ADMIN: Buka "/admin/peminjaman" → Lihat daftar
[ ] ADMIN: Lihat stat cards (menunggu, dipinjam, ditolak)
[ ] ADMIN: Klik "SETUJUI" pada peminjaman → Confirm dialog
[ ] ADMIN: Lihat success message + kode yang digenerate
[ ] ADMIN: Refresh page → Peminjaman pindah ke DIPINJAM dengan kode
[ ] USER: Refresh "Riwayat Peminjaman" → Lihat badge KODE dengan warna hijau
[ ] USER: Klik tombol SALIN pada kode → Kode tersalin ke clipboard
[ ] ADMIN: Klik "TOLAK" pada peminjaman lain → Confirm dialog
[ ] ADMIN: Lihat success message → Refresh → Status jadi DITOLAK
```

---

## 📝 Notes & Validasi

### Validasi Backend
- ✅ buku_id harus ada di table buku
- ✅ durasi hanya boleh 3, 7, atau 14
- ✅ User harus authenticated
- ✅ CSRF token required

### Error Handling
- ✅ Buku tidak ditemukan
- ✅ User tidak authenticated
- ✅ CSRF token invalid
- ✅ Peminjaman tidak ditemukan (approval)

### Future Enhancements
- [ ] Email notification ke user saat approved
- [ ] SMS notification (optional)
- [ ] Automatic fine calculation saat overdue
- [ ] QR code pada kode peminjaman
- [ ] Integration dengan sistem pengembalian
- [ ] Approval dengan deadline (auto-reject jika tidak disetujui dalam X hari)

---

## 🚀 Cara Testing di Localhost

```bash
# 1. Pastikan database sudah migration
php artisan migrate

# 2. Buat user test (jika belum ada)
php artisan tinker
>>> User::create(['name' => 'Test User', 'email' => 'test@test.com', 'password' => bcrypt('123456'), 'role' => 'user'])

# 3. Buat admin test
>>> User::create(['name' => 'Admin Test', 'email' => 'admin@test.com', 'password' => bcrypt('123456'), 'role' => 'admin'])

# 4. Buat beberapa buku test
>>> Buku::create(['judul' => 'Test Book', 'pengarang' => 'Author', 'penerbit' => 'Publisher', 'kategori_id' => 1, 'tahun_terbit' => 2024])

# 5. Start server
php artisan serve

# 6. Login sebagai user → Coba peminjaman buku
# 7. Login sebagai admin → Approve peminjaman → Generate kode
# 8. Login kembali sebagai user → Lihat kode di riwayat

# 9. (Optional) Jalankan tests
php artisan test
```

---

**Created:** 2024
**Status:** ✅ PRODUCTION READY
**Version:** 1.0.0
