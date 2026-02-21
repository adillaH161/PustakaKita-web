# 📚 FITUR PEMINJAMAN BUKU - SETUP LENGKAP ✅

## 🎉 Fitur Baru Berhasil Ditambahkan!

### ✨ Yang Baru

#### 1. **POP-UP MODAL PEMINJAMAN**
- Ketika user klik tombol "Pinjam Buku" di halaman detail buku
- Muncul pop-up modal yang cantik dan user-friendly
- User bisa pilih durasi peminjaman (7, 14, 21, atau 30 hari)

#### 2. **PILIHAN DURASI PEMINJAMAN**
- 🟢 7 hari (default)
- 🟡 14 hari
- 🟠 21 hari  
- 🔴 30 hari (max)

#### 3. **AUTO-CALCULATE TANGGAL KEMBALI**
- Sistem otomatis menghitung tanggal kembali buku
- Contoh: Pinjam 14 Januari, durasi 7 hari = Kembali 21 Januari
- Tanggal disimpan di database untuk tracking admin

---

## 📊 Data DISIMPAN di DATABASE

Setiap peminjaman menyimpan:
- ✅ User ID (siapa yang pinjam)
- ✅ Book ID (buku apa)
- ✅ Tanggal Pinjam (kapan dipinjam)
- ✅ Tanggal Kembali (deadline kembali)
- ✅ Status (menunggu, dipinjam, dikembalikan, ditolak)
- ✅ Denda (otomatis hitung jika terlambat)

---

## 👥 UNTUK USER - Cara Pinjam Buku

### STEP 1: Buka Halaman Detail Buku
```
Contoh: http://localhost/aplikasi-digital/public/buku/1
```

### STEP 2: Klik Tombol "Pinjam Buku"
- Ada di sebelah tombol "Mulai Membaca"
- Button berwarna hijau dengan icon 🤝

### STEP 3: Pop-up Modal Muncul
- Pilih durasi peminjaman dari dropdown
- Ada 4 pilihan: 7, 14, 21, atau 30 hari

### STEP 4: Klik "Pinjam Buku"
- Permintaan dikirim ke admin
- Pop-up menutup otomatis
- Ada notifikasi: "Permintaan peminjaman buku berhasil! Tunggu persetujuan admin."

### STEP 5: Tunggu Persetujuan Admin
- Status: "Menunggu" (admin belum approve)
- Admin akan review & approve/reject
- Setelah disetujui, user bisa mulai baca

---

## 👨‍💼 UNTUK ADMIN - Track Peminjaman

### Akses Halaman Peminjaman
```
http://localhost/aplikasi-digital/public/admin/peminjaman
```

### FITUR ADMIN

#### 1. **LIHAT SEMUA PERMINTAAN PEMINJAMAN**
- Tabel menampilkan semua user yang pinjam buku
- Info: User, Buku, Tanggal Pinjam, Tanggal Kembali, Status

#### 2. **STATUS PEMINJAMAN**
- 🟡 **Menunggu** = User baru apply, belum disetujui
- 🟢 **Sedang Dipinjam** = Sudah disetujui, user sedang punya bukunya
- 🟢 **Dikembalikan** = User sudah kembalikan buku
- 🔴 **Ditolak** = Admin tolak permintaan

#### 3. **APPROVE PEMINJAMAN**
- Admin klik tombol "Setuju" untuk approve
- Status otomatis jadi "Sedang Dipinjam"
- User bisa mulai membaca

#### 4. **REJECT PEMINJAMAN**
- Admin klik tombol "Tolak" untuk tolak
- Status menjadi "Ditolak"
- User harus apply ulang jika mau pinjam

#### 5. **LIHAT DETAIL**
- Klik tombol "Detail" untuk lihat info lengkap
- Terlihat nama user, judul buku, durasi, tanggal pinjam/kembali

---

## 📅 CONTOH WORKFLOW

### Scenario: User Pinjam Buku Selama 14 Hari

**1. User (15 Jan):**
```
- Buka halaman detail buku "Harry Potter"
- Klik "Pinjam Buku"
- Pilih durasi "14 hari"
- Klik "Pinjam Buku"
- Sistem catat:
  * Tanggal Pinjam: 15 Januari 2026
  * Tanggal Kembali: 29 Januari 2026
  * Status: Menunggu
```

**2. Admin (hari yang sama):**
```
- Buka /admin/peminjaman
- Lihat request baru dari user "Ahmad"
- Klik "Setuju"
- Status berubah menjadi "Sedang Dipinjam"
- User dapat notifikasi peminjaman disetujui
```

**3. User bisa baca buku**
```
- Mulai membaca di aplikasi
- Status: "Sedang Dipinjam"
- Deadline: 29 Januari 2026
```

**4. Kembalian (29 Jan sebelum deadline):**
```
- User sudah selesai baca
- Kembalikan buku (di halaman peminjaman user)
- Status: "Dikembalikan"
```

---

## 🗄️ DATABASE STRUKTUR

Table `peminjaman`:
```
- id (Primary Key)
- user_id (Foreign Key → users)
- buku_id (Foreign Key → buku)
- tanggal_pinjam (date)
- tanggal_kembali (date)
- denda (integer, default 0)
- status (string: menunggu, dipinjam, dikembalikan, ditolak)
- created_at, updated_at (timestamps)
```

---

## 📝 API ENDPOINTS

### User Peminjaman
```
POST /buku/{id}/pinjam
Headers:
  - Content-Type: application/json
  - X-CSRF-TOKEN: [token]
Body:
  {
    "durasi": 7  // atau 14, 21, 30
  }

Response:
  {
    "success": true,
    "message": "Permintaan peminjaman buku berhasil!",
    "tanggal_pinjam": "15 Jan 2026",
    "tanggal_kembali": "22 Jan 2026",
    "durasi": 7
  }
```

### Admin Routes
```
GET  /admin/peminjaman
POST /admin/peminjaman/{id}/approve
POST /admin/peminjaman/{id}/reject
```

---

## ✅ FITUR YANG SUDAH IMPLEMENTED

- ✅ Modal pop-up peminjaman dengan durasi
- ✅ Validasi durasi (1-90 hari)
- ✅ Auto-calculate tanggal kembali
- ✅ Simpan ke database dengan status
- ✅ Admin approve/reject peminjaman
- ✅ Tampilkan durasi & tanggal di admin panel
- ✅ Form validation
- ✅ Error handling
- ✅ Success notifications

---

## 🚀 TESTING

### Untuk Test:

**1. User Pinjam Buku:**
```
1. Login sebagai user (email: user1@example.com, password: user123)
2. Buka /buku/1 (halaman detail buku)
3. Klik tombol "Pinjam Buku"
4. Pilih durasi "14 hari"
5. Klik "Pinjam Buku"
6. Lihat notifikasi sukses
```

**2. Admin Approve:**
```
1. Login sebagai admin (admin@pustaka.com, admin123)
2. Buka /admin/peminjaman
3. Lihat peminjaman baru dari user
4. Klik "Setuju"
5. Status berubah ke "Sedang Dipinjam"
```

---

## 💡 NEXT FEATURES (Optional)

Bisa di-add di masa depan:
- 📍 Tracking lokasi pengembalian buku
- 📧 Notification email ke user saat approved
- ⏰ Reminder otomatis sebelum deadline
- 💰 Auto-calculate denda keterlambatan
- 📊 Reports peminjaman per periode
- 🔔 SMS notification (jika integrated)

---

**Fitur peminjaman buku dengan pop-up durasi SUDAH COMPLETE! 🎉**
