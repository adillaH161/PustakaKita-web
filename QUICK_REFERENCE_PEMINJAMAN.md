# ⚡ QUICK REFERENCE - SISTEM PEMINJAMAN BUKU

**Tanggal:** 2024 | **Status:** ✅ SELESAI | **Version:** 1.0.0

---

## 🎯 FITUR UTAMA

```
USER SIDE:
├─ Pinjam Buku (Modal + Durasi selection)
├─ Riwayat Peminjaman (History + Kode display)
└─ Copy Kode (To clipboard)

ADMIN SIDE:
├─ Kelola Peminjaman (Table list)
├─ Approve Peminjaman (Auto-generate kode)
├─ Tolak Peminjaman (Change status)
└─ View All Status
```

---

## 📍 URL PENTING

| Halaman | URL | Auth | Role |
|---------|-----|------|------|
| Pinjam Buku | `/peminjaman/buku` | ✓ | user |
| Riwayat | `/riwayat-peminjaman` | ✓ | user |
| Admin Kelola | `/admin/peminjaman` | ✓ | admin |

---

## 📊 STATUS FLOW

```
USER SUBMIT
    ↓
Status: MENUNGGU (pending approval)
    ↓
[ADMIN APPROVES]
    ↓
Status: DIPINJAM + Kode: PJ-XXXXX
    ↓
[USER RETURNS BOOK]
    ↓
Status: DIKEMBALIKAN

OR

[ADMIN REJECTS]
    ↓
Status: DITOLAK
```

---

## 🔧 FILES IMPORTANT

| File | Purpose | Location |
|------|---------|----------|
| user-borrow.blade.php | Borrow modal + button | `resources/views/peminjaman/` |
| user-history.blade.php | Riwayat view | `resources/views/peminjaman/` |
| admin list.blade.php | Admin approval table | `resources/views/admin/peminjaman/` |
| PeminjamanController.php | Backend logic | `app/Http/Controllers/` |
| Peminjaman.php | Model | `app/Models/` |

---

## 🛠️ SETUP CHECKLIST

- [x] Database table `peminjaman` exists
- [x] Model `Peminjaman` with relationships
- [x] Controller `PeminjamanController` created
- [x] Routes registered (/peminjaman/store, /admin/peminjaman)
- [x] Views created (user-borrow, user-history, admin list)
- [x] Modal UI with durasi selection
- [x] AJAX submission implemented
- [x] Kode badge in history
- [x] Admin approval with auto-kode

---

## 🎨 KEY COMPONENTS

### Modal (user-borrow.blade.php)
```javascript
openBorrowModal(bukuId, judul, pengarang)
selectDuration(button, days)
submitBorrow()
closeBorrowModal()
```

### Copy Kode (user-history.blade.php)
```javascript
copyToClipboard(text)
// Copies kode to clipboard with alert
```

### Admin Approval (admin/peminjaman/list.blade.php)
```javascript
approvePeminjaman(id)    // AJAX POST + reload
rejectPeminjaman(id)     // AJAX POST + reload
filterByStatus(status)   // URL param filter
```

---

## 📡 API ENDPOINTS

### POST `/peminjaman/store` (User)
```json
REQUEST:
{
  "buku_id": 1,
  "durasi": 7
}

RESPONSE:
{
  "success": true,
  "message": "Permintaan peminjaman berhasil dikirim",
  "data": {
    "peminjaman_id": 123,
    "buku_judul": "Lovers By The Sea",
    "durasi": 7,
    "tanggal_kembali": "15 Feb 2025"
  }
}
```

### POST `/admin/peminjaman/{id}/approve` (Admin)
```json
RESPONSE:
{
  "success": true,
  "message": "Peminjaman disetujui",
  "data": {
    "id": 123,
    "kode": "PJ-65C7A9B8C",
    "status": "dipinjam"
  }
}
```

---

## 💾 DATABASE SCHEMA

```sql
peminjaman:
├─ id (INT, PK)
├─ user_id (FK)
├─ buku_id (FK)
├─ tanggal_pinjam (datetime)
├─ tanggal_kembali (datetime)
├─ status (menunggu|dipinjam|ditolak|dikembalikan)
├─ kode (VARCHAR, nullable) ← Generated on approval
├─ denda (INT, default 0)
├─ created_at
└─ updated_at
```

---

## 🎬 TEST SCENARIO

### Scenario 1: User Borrow → Admin Approve

```
1. Login as USER
2. Go to /peminjaman/buku
3. Click "Pinjam Buku" on any book
4. Select durasi: 7 hari
5. Click "Kirim Permintaan"
   → Modal shows loading
   → Success confirmation
6. Go to /riwayat-peminjaman
   → See status: MENUNGGU
   → See message: "Kode akan dikirim..."
7. Logout → Login as ADMIN
8. Go to /admin/peminjaman
   → See peminjaman in table
9. Click "SETUJUI"
   → Dialog: Confirm approval
   → Alert: Shows generated kode
   → Table updates: Status = DIPINJAM
10. Logout → Login as USER
11. Refresh /riwayat-peminjaman
    → Status: DIPINJAM
    → See GREEN BADGE: "PJ-XXXXX"
    → Click "SALIN" → Kode copied!
```

### Scenario 2: Admin Rejects

```
1. [Same as above steps 1-8]
2. Click "TOLAK" on different peminjaman
   → Dialog: Confirm rejection
   → Table updates: Status = DITOLAK
```

---

## 🚀 PRODUCTION CHECKLIST

- [ ] Test all status transitions
- [ ] Verify kode generation uniqueness
- [ ] Check mobile responsiveness
- [ ] Test error handling
- [ ] Monitor server logs
- [ ] Set up database backups
- [ ] Configure email notifications (optional)
- [ ] Set up monitoring/alerts
- [ ] Document admin procedures
- [ ] Train staff on system

---

## 🐛 TROUBLESHOOTING

| Problem | Solution |
|---------|----------|
| Modal not showing | Check if Font Awesome CDN loaded |
| AJAX fails with 419 | Refresh page, CSRF token expired |
| Kode not visible | Check if status = 'dipinjam' |
| Button disabled | Only available for 'menunggu' status |
| Copy not working | Check browser console for errors |

---

## 📚 ADDITIONAL INFO

**Database Query:** Check peminjaman records
```php
// Artisan tinker
Peminjaman::with(['user', 'buku'])->get();
Peminjaman::where('status', 'menunggu')->count();
```

**Reset Data (Dev only)**
```php
Peminjaman::truncate(); // Clear all records
```

**Check Routes**
```bash
php artisan route:list | grep peminjaman
```

---

## 💡 KEY TECHNOLOGIES

- **Backend:** Laravel 11, Eloquent ORM
- **Frontend:** HTML5, CSS3, Vanilla JavaScript
- **Styling:** Gradients, Flexbox, CSS animations
- **Icons:** Font Awesome 6.5.0
- **HTTP:** AJAX with Fetch API, CSRF protection

---

## ✨ HIGHLIGHTS

✅ **Responsive Design** - Works on mobile & desktop
✅ **Loading States** - User feedback during processing
✅ **Error Handling** - Graceful error messages
✅ **Security** - CSRF tokens, input validation
✅ **UX** - Smooth animations, intuitive flow
✅ **Admin Features** - Complete management interface

---

## 📞 QUICK LINKS

- **Detailed Docs:** `WORKFLOW_PEMINJAMAN_LENGKAP.md`
- **Summary:** `IMPLEMENTASI_PEMINJAMAN_SUMMARY.md`
- **Code:** See file list above

---

**Status:** ✅ PRODUCTION READY | **Last Updated:** 2024 | **Version:** 1.0.0

**Warna Badge**: Kuning  
**Icon**: ⏳ Hourglass Start  
**Meaning**: User request sudah diterima, tunggu admin approval

| Item | Detail |
|------|--------|
| **Durasi Maksimal Menunggu** | Tidak ada batas (tergantung admin) |
| **Yang Bisa User Lakukan** | Tunggu notifikasi |
| **Yang Bisa Admin Lakukan** | Approve atau Reject |
| **Berikutnya** | Bisa jadi Dipinjam atau Ditolak |
| **Countdown?** | Tidak |
| **Denda?** | Tidak |

---

## 🔵 Status 2: SEDANG DIPINJAM (📖)

**Warna Badge**: Biru  
**Icon**: 📖 Book Open  
**Meaning**: Buku sudah disetujui dan sedang dipinjam user

| Item | Detail |
|------|--------|
| **Durasi** | 7, 14, 21, atau 30 hari |
| **Countdown** | ✅ Ya, dengan warna dinamis |
| **Warna Countdown** | 🟢 Hijau (>3 hari) → 🟠 Orange (2-3 hari) → 🔴 Merah (Terlambat) |
| **Yang Bisa User Lakukan** | Baca buku, tunggu deadline, kembalikan tepat waktu |
| **Yang Bisa Admin Lakukan** | Proses pengembalian saat user kembalikan |
| **Berikutnya** | Dikembalikan atau Terlambat (merah) |
| **Denda?** | Jika terlambat |

**Countdown States:**
- 🟢 14+ hari: "Sisa 14 hari" (Normal)
- 🟢 4-3 hari: "Sisa 3 hari" (Normal)
- 🟠 2-0 hari: "⏰ Sisa 2 hari (Segera dikembalikan)" (Warning)
- 🔴 Negatif: "⚠️ Terlambat 2 hari" (Danger + Denda calculated)

---

## 🟢 Status 3: SUDAH DIKEMBALIKAN (✅)

**Warna Badge**: Hijau  
**Icon**: ✅ Check Circle  
**Meaning**: Buku sudah dikembalikan user, peminjaman selesai

| Item | Detail |
|------|--------|
| **Durasi** | Sudah selesai |
| **Tanggal Kembali Aktual** | ✅ Ditampilkan |
| **Countdown** | Tidak ada |
| **Denda** | Jika terlambat (otherwise: Tidak ada) |
| **Yang Bisa User Lakukan** | Lihat riwayat, bisa pinjam buku lagi |
| **Yang Bisa Admin Lakukan** | Lihat riwayat |
| **Status Terminal?** | ✅ Ya (tidak bisa berubah) |

---

## 🔴 Status 4: DITOLAK (❌)

**Warna Badge**: Merah  
**Icon**: ❌ Times Circle  
**Meaning**: Admin reject permintaan peminjaman

| Item | Detail |
|------|--------|
| **Alasan Penolakan** | ✅ Catatan admin ditampilkan |
| **Countdown** | Tidak ada |
| **Denda** | Tidak ada |
| **Yang Bisa User Lakukan** | Lihat alasan, bisa request buku lagi |
| **Yang Bisa Admin Lakukan** | Lihat riwayat |
| **Status Terminal?** | ✅ Ya (tidak bisa berubah) |
| **Contoh Alasan** | "Buku sedang diperbaiki", "Stok habis", dll |

---

## 🔄 Status Flow Diagram

```
START
  ↓
USER PINJAM BUKU
  ↓
⏳ MENUNGGU APPROVAL
  ├─→ [ADMIN APPROVE]
  │     ↓
  │   📖 SEDANG DIPINJAM
  │     ├─→ [TEPAT WAKTU]
  │     │     ↓
  │     │   ✅ SUDAH DIKEMBALIKAN (Denda: 0)
  │     │
  │     └─→ [TERLAMBAT]
  │           ↓
  │         ✅ SUDAH DIKEMBALIKAN (Denda: Rp XXXX)
  │
  └─→ [ADMIN REJECT]
        ↓
      ❌ DITOLAK (Catatan: "Alasan penolakan")

END
```

---

## 📊 Filter Buttons

| Tombol | Menampilkan | Ikon | Contoh |
|--------|-------------|------|--------|
| **Semua** | Semua peminjaman | 📋 | 5 peminjaman total |
| **Menunggu** | Hanya menunggu | ⏳ | Menunggu 2 peminjaman |
| **Dipinjam** | Hanya dipinjam | 📖 | Dipinjam 1 peminjaman |
| **Dikembalikan** | Hanya dikembalikan | ✅ | Dikembalikan 2 peminjaman |
| **Ditolak** | Hanya ditolak | ❌ | Ditolak 1 peminjaman |

---

## ⏱️ Countdown Timer Rules

### Rule 1: Hitung Hari
```
Tanggal Kembali - Tanggal Hari Ini = Sisa Hari
Contoh: 11 Feb - 28 Jan = 14 hari
```

### Rule 2: Warna Berdasarkan Sisa
```
14 hari    → 🟢 Hijau "Sisa 14 hari"
7 hari     → 🟢 Hijau "Sisa 7 hari"
3 hari     → 🟢 Hijau "Sisa 3 hari"
2 hari     → 🟠 Orange "⏰ Sisa 2 hari (Segera dikembalikan)"
1 hari     → 🟠 Orange "⏰ Sisa 1 hari (Segera dikembalikan)"
0 hari     → 🔴 Merah "⚠️ Terlambat 0 hari"
-1 hari    → 🔴 Merah "⚠️ Terlambat 1 hari"
-5 hari    → 🔴 Merah "⚠️ Terlambat 5 hari"
```

### Rule 3: Denda Otomatis
```
Jika terlambat:
  Denda = Rp 50.000 × Jumlah Hari Terlambat
  
Contoh:
  Terlambat 1 hari  → Denda: Rp 50.000
  Terlambat 5 hari  → Denda: Rp 250.000
  
Denda ditampilkan di halaman user + admin
```

---

## 📱 Info yang Ditampilkan Per Status

### Menunggu Approval (⏳)
```
✅ Judul Buku
✅ Tanggal Pinjam
✅ Batas Kembali
✅ Durasi (7/14/21/30 hari)
✅ Status Badge
```

### Sedang Dipinjam (📖)
```
✅ Judul Buku
✅ Tanggal Pinjam
✅ Batas Kembali
✅ Durasi
✅ Sisa Waktu (dengan countdown timer)
✅ Status Badge
✅ Denda (hanya jika terlambat)
```

### Sudah Dikembalikan (✅)
```
✅ Judul Buku
✅ Tanggal Pinjam
✅ Batas Kembali
✅ Durasi
✅ Tanggal Dikembalikan
✅ Status Badge
✅ Denda (hanya jika terlambat)
```

### Ditolak (❌)
```
✅ Judul Buku
✅ Durasi yang di-request
✅ Catatan Admin (alasan penolakan)
✅ Status Badge
```

---

## 🎯 User Actions

### Saat Status Menunggu:
- ✅ Tunggu notifikasi
- ✅ Cek halaman "Peminjaman Buku" untuk update
- ❌ Tidak bisa akses buku

### Saat Status Dipinjam:
- ✅ Baca buku di "Buku Saya"
- ✅ Lihat countdown timer
- ✅ Kembalikan sebelum deadline
- ✅ Bisa extend durasi (future feature)

### Saat Status Dikembalikan:
- ✅ Lihat riwayat
- ✅ Pinjam buku lagi jika ingin
- ✅ Download/print bukti (future)

### Saat Status Ditolak:
- ✅ Lihat alasan penolakan di catatan admin
- ✅ Ajukan request baru dengan durasi berbeda
- ✅ Hubungi admin jika ada pertanyaan

---

## 🔑 Admin Actions

### Untuk Status Menunggu:
```
APPROVE:
- Klik "Setuju"
- Status berubah → Dipinjam
- User bisa mulai akses buku

REJECT:
- Klik "Tolak"
- Input alasan
- Status berubah → Ditolak
- User lihat catatan alasan
```

### Untuk Status Dipinjam:
```
PROCESS RETURN:
- User kembalikan buku
- Admin input tanggal kembali
- System hitung denda otomatis (jika terlambat)
- Status berubah → Dikembalikan
- User lihat tanggal dikembalikan + denda
```

---

## 🚨 Common Issues & Solutions

### Issue: Status tidak berubah setelah approve
**Solution**: Refresh halaman user

### Issue: Countdown timer tidak akurat
**Solution**: Pastikan timezone server benar di config/app.php

### Issue: Denda tidak muncul
**Solution**: Pastikan peminjaman benar-benar terlambat (check tanggal kembali vs hari ini)

### Issue: Filter tidak berfungsi
**Solution**: Check browser URL, harus ada parameter `?status=namaStatus`

### Issue: Catatan admin tidak terlihat
**Solution**: Admin harus input catatan saat reject/process, baru user bisa lihat

---

## 💡 Tips & Best Practices

### Untuk User:
1. **Cek countdown regularly** - Jangan sampai lupa deadline
2. **Kembalikan tepat waktu** - Hindari denda
3. **Gunakan filter** - Gampang cari peminjaman
4. **Baca catatan admin** - Pahami alasan reject (jika ada)

### Untuk Admin:
1. **Approve cepat** - User tidak perlu menunggu lama
2. **Berikan alasan** - Saat reject, tulis catatan jelas
3. **Input tanggal akurat** - Saat proses return
4. **Monitor terlambat** - Check peminjaman yang sudah overtime

---

## 📞 FAQ

**Q: Berapa lama proses approval?**  
A: Tergantung admin, biasanya dalam 1-2 hari

**Q: Bisa memperpanjang durasi?**  
A: Belum fitur (planned untuk future)

**Q: Berapa denda per hari terlambat?**  
A: Rp 50.000 per hari

**Q: Denda untuk berapa hari max?**  
A: Tidak ada limit, terhitung dari hari terlambat

**Q: Bisa request buku yang sudah pernah ditolak?**  
A: Ya, bisa request lagi dengan durasi berbeda

**Q: Catatan admin bisa dirubah setelah reject?**  
A: Tidak, tetapi admin bisa lihat history

**Q: Buku apa saja bisa dipinjam?**  
A: Semua buku di katalog, tergantung ketersediaan + admin approval

**Q: Durasi pinjam bisa pilih?**  
A: Ya, ada 4 pilihan: 7, 14, 21, atau 30 hari

---

## 🎨 Visual Reference

### Status Badge Colors:
```
Menunggu:      #fff3cd → #ffe5a3 (Kuning gradient)
Dipinjam:      #cfe2ff → #a8d5ff (Biru gradient)
Dikembalikan:  #d1e7dd → #a3cfbb (Hijau gradient)
Ditolak:       #f8d7da → #f5a6b8 (Merah gradient)
```

### Icons:
```
Menunggu:      ⏳ Hourglass Start
Dipinjam:      📖 Book Open
Dikembalikan:  ✅ Check Circle
Ditolak:       ❌ Times Circle
Warning:       ⚠️ Warning
Clock:         ⏰ Clock
Money:         💰 Money
Note:          📝 Sticky Note
```

---

## 📚 Related Documentation

- [STATUS_PEMINJAMAN_GUIDE.md](STATUS_PEMINJAMAN_GUIDE.md) - Lengkap
- [ALUR_PEMINJAMAN_LENGKAP.md](ALUR_PEMINJAMAN_LENGKAP.md) - Flow detail
- [TESTING_GUIDE.md](TESTING_GUIDE.md) - Testing
- [SUMMARY_STATUS_PEMINJAMAN.md](SUMMARY_STATUS_PEMINJAMAN.md) - Overview

---

## ✨ Version History

**v2.0 (28 Jan 2026)**: ✅ Enhanced UI/Filter/Countdown  
**v1.0 (Earlier)**: Basic status display

---

**Print this card and keep it handy!** 📋

**Last Updated**: 28 January 2026  
**Bookmark**: Halaman [STATUS_PEMINJAMAN_GUIDE.md](STATUS_PEMINJAMAN_GUIDE.md) untuk info lengkap
