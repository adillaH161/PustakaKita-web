# Fitur Peminjaman Buku - Dokumentasi Lengkap
**Tanggal: 3 Februari 2026**

## 📋 Ringkasan Fitur

Sistem peminjaman buku yang lengkap dengan:
- ✅ Pop-up pemilihan durasi peminjaman (3, 7, atau 14 hari)
- ✅ Modal processing saat proses peminjaman
- ✅ Modal success hijau setelah peminjaman berhasil diproses
- ✅ Halaman riwayat peminjaman dengan status terperinci
- ✅ Kode peminjaman otomatis saat admin approve
- ✅ Perhitungan denda otomatis (Rp 5.000/hari keterlambatan)
- ✅ Status buku: Menunggu, Dipinjam, Dikembalikan, Ditolak
- ✅ Countdown timer untuk pengembalian buku
- ✅ Design profesional sesuai konsep aplikasi

---

## 🎯 Alur Peminjaman

### 1. User Membuka Halaman Pinjam Buku
**URL:** `/peminjaman-buku`  
**Route Name:** `user.peminjaman-buku`

```
GET /peminjaman-buku → UserController@peminjamanBuku → resources/views/peminjaman/buku-list.blade.php
```

### 2. User Klik "Pinjam Buku"
- Modal pemilihan durasi muncul
- Opsi durasi: **3 hari**, **7 hari**, **14 hari**
- Menampilkan tanggal kembali otomatis
- Ada peringatan peraturan peminjaman

### 3. User Submit Form
Proses:
1. Modal loading (2 detik simulasi)
2. Form data dikirim ke server
3. Disimpan di database dengan status `menunggu`
4. Modal success hijau muncul
5. Halaman reload otomatis

```
POST /peminjaman/store
Request:
{
    "buku_id": 1,
    "durasi": 7
}

Response:
{
    "success": true,
    "message": "Permintaan peminjaman berhasil disimpan",
    "data": { ...peminjaman data }
}
```

### 4. Admin Approve Peminjaman
**URL:** `/admin/peminjaman`  
Admin dapat:
- Melihat daftar permintaan peminjaman
- Approve (mengubah status ke `dipinjam` + generate kode)
- Reject (mengubah status ke `ditolak`)

```
POST /admin/peminjaman/{id}/approve → AdminController@approvePeminjaman
- Generate kode peminjaman format: PJ-XXXXXX (unique)
- Update status ke 'dipinjam'
- Return kode ke response
```

### 5. User Lihat Status di Riwayat Peminjaman
**URL:** `/riwayat-peminjaman`  
**Route Name:** `user.riwayat-peminjaman`

Menampilkan:
- Cover buku
- Judul & pengarang
- Tanggal pinjam & kembali
- **Kode peminjaman** (jika sudah disetujui admin)
- **Status badge** dengan icon
- **Countdown timer** untuk pengembalian
- **Denda otomatis** jika terlambat

---

## 📊 Database Structure

### Table: `peminjaman`
```sql
- id (PK)
- user_id (FK to users)
- buku_id (FK to buku)
- tanggal_pinjam (datetime)
- tanggal_kembali (datetime)
- tanggal_kembali_aktual (datetime nullable)
- status (enum: menunggu|dipinjam|dikembalikan|ditolak)
- kode (string) - Unique peminjaman code
- denda (integer) - Rp value
- created_at
- updated_at
```

---

## 🔧 Controllers & Methods

### UserController
```php
// Halaman list buku
public function peminjamanBuku()
- Get all books dengan kategori
- Return view 'peminjaman.buku-list'

// Store peminjaman ke database
public function storePeminjaman(Request $request)
- Validate: buku_id (exists), durasi (3|7|14)
- Check: belum pernah pinjam buku yang sama (status dipinjam)
- Check: max 3 buku aktif
- Create Peminjaman record
- Status: 'menunggu'
- Return JSON response
```

### AdminController
```php
// Approve peminjaman
public function approvePeminjaman($id)
- Validate status = 'menunggu'
- Generate kode: 'PJ-' . uniqid()
- Update: status = 'dipinjam', kode = kode
- Return JSON dengan kode

// Reject peminjaman
public function rejectPeminjaman($id)
- Validate status = 'menunggu'
- Update: status = 'ditolak'
- Return JSON response
```

---

## 💰 Sistem Denda

**Keterlambatan = Rp 5.000 per hari**

### Perhitungan Otomatis
```php
// Model Peminjaman
public function calculateDenda()
{
    if ($this->status !== 'dipinjam' && $this->status !== 'dikembalikan') {
        return 0;
    }

    $returnDate = $this->tanggal_kembali_aktual ?? now();
    $daysLate = $returnDate->diffInDays($this->tanggal_kembali);

    if ($daysLate <= 0) return 0;
    
    return $daysLate * 5000; // Rp 5000 per hari
}
```

### Contoh:
- Tanggal kembali: 10 Februari
- Dikembalikan: 13 Februari
- Hari terlambat: 3 hari
- **Denda: Rp 15.000**

---

## 🎨 UI Components

### 1. Halaman Pinjam Buku (buku-list.blade.php)
- **Grid Books:** Responsive grid dengan book cards
- **Book Card:** Cover, judul, pengarang, kategori, tombol pinjam
- **Borrow Modal:** Form pemilihan durasi dengan preview return date
- **Processing Modal:** Loading spinner saat proses
- **Success Modal:** Notifikasi hijau dengan detail peminjaman

### 2. Halaman Riwayat Peminjaman (user-history.blade.php)
- **Stat Cards:** 5 kartu statistik (Total, Menunggu, Dipinjam, Dikembalikan, Ditolak)
- **Peminjaman Cards:** Grid list peminjaman dengan:
  - Book cover thumbnail
  - Book info (judul, pengarang, kategori)
  - Tanggal pinjam & kembali
  - Kode peminjaman badge (jika disetujui)
  - Status badge dengan warna berbeda
  - Countdown timer
  - Denda info (jika ada)
- **Empty State:** Jika belum ada peminjaman

### Status Badge Colors:
- 🟡 **Menunggu:** Yellow (#FFC107)
- 🟢 **Dipinjam:** Green (#1E5A3F)
- 🟢 **Dikembalikan:** Light Green (#10B981)
- 🔴 **Ditolak:** Red (#EF4444)

---

## 📱 Routes

### User Routes (Protected)
```php
// Halaman pinjam buku
GET /peminjaman-buku → user.peminjaman-buku

// Store peminjaman
POST /peminjaman/store → user.peminjaman-store

// Riwayat peminjaman
GET /riwayat-peminjaman → user.riwayat-peminjaman
```

### Admin Routes (Protected)
```php
// List peminjaman
GET /admin/peminjaman → admin.peminjaman

// Approve peminjaman
POST /admin/peminjaman/{id}/approve → admin.approvePeminjaman

// Reject peminjaman
POST /admin/peminjaman/{id}/reject → admin.rejectPeminjaman
```

---

## ✨ Fitur Tambahan

### 1. Copy Kode Peminjaman
```javascript
function copyToClipboard(text)
- Copy kode ke clipboard
- Show notification
- Fallback untuk browser lama
```

### 2. Filter Status (Future Enhancement)
```javascript
function filterStatus(status)
- Filter peminjaman berdasarkan status
- Update query parameter
- Reload halaman
```

### 3. Countdown Timer
- Update otomatis setiap kali halaman diload
- Warning jika sisa <= 3 hari
- Red indicator jika terlambat

### 4. Validasi Form
- Max 3 buku aktif
- Tidak bisa pinjam buku yang sama 2x
- Durasi harus valid (3/7/14)

---

## 🚀 Cara Test

### 1. User Pinjam Buku
1. Login sebagai user
2. Buka `/peminjaman-buku`
3. Klik tombol "Pinjam Buku"
4. Pilih durasi (default 7 hari)
5. Klik "Pinjam Sekarang"
6. Verifikasi modal processing & success muncul

### 2. Admin Approve
1. Login sebagai admin
2. Buka `/admin/peminjaman`
3. Klik tombol Approve pada peminjaman status "menunggu"
4. Verifikasi kode peminjaman ter-generate
5. Verifikasi status berubah ke "dipinjam"

### 3. Lihat di Riwayat Peminjaman
1. User kembali ke `/riwayat-peminjaman`
2. Verifikasi:
   - Status berubah ke "Dipinjam"
   - Kode peminjaman tampil
   - Countdown timer aktif
   - Stat cards ter-update

### 4. Test Denda
1. Update `tanggal_kembali` di database (mundur ke hari sebelumnya)
2. Reload halaman riwayat peminjaman
3. Verifikasi denda muncul dan ter-hitung benar

---

## 📝 Files Modified/Created

### Created Files:
- `resources/views/peminjaman/buku-list.blade.php` - Halaman pinjam buku
- `app/Models/Peminjaman.php` - Updated dengan method denda

### Modified Files:
- `app/Http/Controllers/UserController.php` - Tambah methods
- `resources/views/peminjaman/user-history.blade.php` - Update display denda
- `routes/web.php` - Tambah route peminjaman

### Existing Files (No Change):
- `app/Http/Controllers/AdminController.php` - Sudah ada methods
- `app/Models/Peminjaman.php` - Upgraded

---

## 🔐 Security Notes

✅ **Protected Routes:** Semua route user require authentication  
✅ **Authorization:** Admin hanya bisa approve/reject  
✅ **Validation:** Input durasi harus valid  
✅ **CSRF Protection:** Middleware VerifyCsrfToken aktif  
✅ **Database Relationships:** Foreign keys untuk user & buku  

---

## 📋 Checklist Implementasi

- [x] Halaman pinjam buku dengan grid layout
- [x] Modal pemilihan durasi (3/7/14 hari)
- [x] Modal loading saat proses
- [x] Modal success hijau
- [x] Store peminjaman ke database
- [x] Halaman riwayat peminjaman
- [x] Status badge dengan warna berbeda
- [x] Admin approve + generate kode
- [x] Display kode peminjaman
- [x] Countdown timer
- [x] Perhitungan denda otomatis
- [x] Design profesional & responsif
- [x] Icon-icon bagus (Font Awesome)
- [x] Copy kode functionality
- [x] Empty state handling

---

## 🎉 Status: COMPLETE

Semua fitur peminjaman buku sudah implementasi lengkap dengan design profesional!
