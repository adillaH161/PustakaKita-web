# 🚀 QUICK START - FITUR PEMINJAMAN BUKU

## 📱 USER: Cara Pinjam Buku (3 Langkah)

### ✅ LANGKAH 1: Buka Halaman Detail Buku
Masuk ke detail buku, contoh:
```
http://localhost/aplikasi-digital/public/buku/1
```

### ✅ LANGKAH 2: Klik "Pinjam Buku"
- Cari tombol hijau dengan icon 🤝
- Letaknya di samping tombol "Mulai Membaca"
- **KLIK!**

### ✅ LANGKAH 3: Pilih Durasi & Pinjam
```
1. Pop-up modal muncul
2. Pilih durasi:
   - 7 hari ✓ (recommended)
   - 14 hari
   - 21 hari
   - 30 hari
3. Klik tombol "Pinjam Buku" (hijau)
4. ✅ SELESAI!
```

**Notifikasi:** "Permintaan peminjaman buku berhasil! Tunggu persetujuan admin."

---

## 👨‍💼 ADMIN: Track & Approve Peminjaman (3 Langkah)

### ✅ LANGKAH 1: Buka Halaman Peminjaman
```
http://localhost/aplikasi-digital/public/admin/peminjaman
```

### ✅ LANGKAH 2: Lihat Permintaan Peminjaman
```
Tabel menampilkan:
- User yang pinjam
- Buku apa
- Tanggal pinjam & kembali
- Status (Menunggu, Dipinjam, dll)
```

### ✅ LANGKAH 3: Approve atau Reject
```
Untuk setiap permintaan:
1. Klik "Setuju" → Status jadi "Sedang Dipinjam" ✅
2. Atau klik "Tolak" → Status jadi "Ditolak" ❌
3. Selesai!
```

---

## 📊 DATA YANG DISIMPAN

Ketika user pinjam buku, sistem otomatis simpan:
```
✅ Siapa yang pinjam (User ID)
✅ Buku apa yang dipinjam (Book ID)
✅ Tanggal mulai pinjam
✅ Tanggal harus kembali (otomatis hitung dari durasi)
✅ Status peminjaman (Menunggu → Dipinjam → Dikembalikan)
✅ Denda jika terlambat (otomatis hitung)
```

**Semuanya tersimpan di database admin!** 🗄️

---

## 💡 CONTOH PROSES

| Step | User | Admin | Database |
|------|------|-------|----------|
| 1 | Klik "Pinjam Buku" | - | - |
| 2 | Pilih durasi 14 hari | - | - |
| 3 | Submit form | - | Record created: Status = "Menunggu" |
| 4 | Tunggu... | Lihat di /admin/peminjaman | - |
| 5 | - | Klik "Setuju" | Status = "Sedang Dipinjam" |
| 6 | Notifikasi approved | - | Selesai! |

---

## ⚠️ PENTING!

✅ **User bisa pinjam buku = HARUS LOGIN DULU**
✅ **Durasi maksimal = 30 hari**
✅ **Buku baru bisa dipinjam = SETELAH ADMIN APPROVE**
✅ **Admin bisa lihat semua peminjaman = DI /admin/peminjaman**

---

## 🎯 TESTING CEPAT

```
1. Login sebagai user (user1@example.com)
2. Buka /buku/1
3. Klik "Pinjam Buku" → Modal pop-up
4. Pilih "14 hari"
5. Klik "Pinjam Buku"
6. Logout dari user

7. Login sebagai admin (admin@pustaka.com)
8. Buka /admin/peminjaman
9. Lihat peminjaman user tadi
10. Klik "Setuju"
11. ✅ DONE!
```

---

**FITUR PEMINJAMAN DENGAN DURASI SUDAH BERJALAN! 🎉**
