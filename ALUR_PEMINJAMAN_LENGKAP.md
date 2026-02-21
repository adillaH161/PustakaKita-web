# 🔄 Alur Lengkap Peminjaman & Pengembalian Buku

## 📊 Flow Diagram

```
USER SIDE                          ADMIN SIDE                       DATABASE
═════════════════════════════════════════════════════════════════════════════════════

1. USER PINJAM BUKU
┌─────────────────┐
│ Lihat Buku      │
│ Detail (id: 1)  │
└────────┬────────┘
         │
         ▼
┌─────────────────────────┐
│ Klik "Pinjam Buku"      │
│ - Pilih durasi (7,14,   │
│   21, atau 30 hari)     │
└────────┬────────────────┘
         │
         ▼
┌────────────────────────────┐     POST /buku/1/pinjam    ┌────────────────────────┐
│ Kirim Request              │────────────────────────────>│ BukuController::pinjam │
│ durasi: 14 (days)          │                            │ - Create Peminjaman    │
└────────────────────────────┘                            │ - Set status: menunggu │
                                                          │ - Set tanggal_pinjam   │
                             INSERT INTO peminjaman       │ - Set tanggal_kembali  │
                             user_id=9, buku_id=1,        └────────┬───────────────┘
                             status='menunggu',                   │
                             denda=0                             ▼
                                                          ┌────────────────────────┐
2. MENUNGGU APPROVAL                                     │  peminjaman TABLE      │
┌─────────────────────────────────┐                     │ ┌──────────────────────┐
│ Buka Peminjaman Buku            │                     │ │ id: 25               │
│ Status: "Menunggu Approval" (⏳) │                     │ │ user_id: 9           │
└─────────────────────────────────┘                     │ │ buku_id: 1           │
                                                        │ │ tanggal_pinjam:      │
                                                        │ │   2026-01-28         │
                                                        │ │ tanggal_kembali:     │
                                                        │ │   2026-02-11         │
                                                        │ │ status: menunggu     │
                                                        │ │ denda: 0             │
                                                        │ └──────────────────────┘
                                                        └────────────────────────┘

                                                        ADMIN DAPAT NOTIFIKASI
                                                        ┌───────────────────────┐
                                                        │ Approval Peminjaman   │
                                                        │ - Ada 2 peminjaman    │
                                                        │   baru menunggu       │
                                                        └───────────┬───────────┘
                                                                    │
                                                                    ▼
                                                        ┌───────────────────────┐
3. ADMIN APPROVE                                        │ Review Permintaan      │
                                                        │ - Lihat User: Budi     │
                                                        │ - Lihat Buku: Laravel  │
                                                        │ - Durasi: 14 hari      │
                                                        │ - Klik "Setuju"        │
                                                        └───────────┬───────────┘
                                                                    │
                                                                    ▼
                                                        POST /admin/peminjaman/25/approve
                                                        ┌───────────────────────────────┐
                                                        │ AdminController::approvePeminjaman
                                                        │ - Find Peminjaman (id: 25)     │
                                                        │ - Update status: dipinjam      │
                                                        └───────────┬───────────────────┘
                                                                    │
                                                   UPDATE peminjaman
                                                   SET status='dipinjam'
                                                   WHERE id=25
                                                                    │
                                                                    ▼
                                                        ┌───────────────────────┐
                                                        │  peminjaman TABLE     │
                                                        │ ┌─────────────────────┐
                                                        │ │ id: 25              │
                                                        │ │ status: dipinjam ✓  │
                                                        │ │ updated_at: now()   │
                                                        │ └─────────────────────┘
                                                        └───────────────────────┘

4. USER BACA BUKU                                       
┌────────────────────────────────┐
│ Buka Peminjaman Buku           │
│ Status: "Sedang Dipinjam" (📖) │
│ Sisa: 14 hari                  │
│ Deadline: 11 Feb 2026          │
└────────────────────────────────┘

(Status berubah otomatis setelah
 admin approve, user bisa langsung
 lihat buku di "Buku Saya")

                                                        5. ADMIN PROSES PENGEMBALIAN
                                                        ┌─────────────────────────┐
                                                        │ User Kembali Buku       │
                                                        │ Tanggal: 10 Feb (tepat) │
                                                        └────────────┬────────────┘
                                                                     │
                                                                     ▼
                                                        ┌──────────────────────┐
                                                        │ Buka "Pengembalian"   │
                                                        │ - Lihat Peminjaman    │
                                                        │   sedang dipinjam     │
                                                        │ - Input tanggal       │
                                                        │   kembali: 10 Feb     │
                                                        │ - Klik "Proses"       │
                                                        └────────────┬─────────┘
                                                                     │
                                                                     ▼
                                                        POST /admin/pengembalian/25/approve
                                                        ┌──────────────────────────┐
                                                        │ AdminController::         │
                                                        │ approvePengembalian       │
                                                        │ - Find Peminjaman (25)   │
                                                        │ - Set tanggal_kembali_aktual
                                                        │ - Update status: dikembalikan
                                                        │ - Calculate denda (if any)
                                                        └────────────┬─────────────┘
                                                                     │
                                                   UPDATE peminjaman
                                                   SET status='dikembalikan',
                                                   tanggal_kembali_aktual='2026-02-10',
                                                   denda=0
                                                   WHERE id=25
                                                                     │
                                                                     ▼
                                                        ┌──────────────────────┐
                                                        │  peminjaman TABLE     │
                                                        │ ┌────────────────────┐
                                                        │ │ id: 25             │
                                                        │ │ status: dikembalikan│
                                                        │ │ tanggal_kembali_   │
                                                        │ │ aktual: 2026-02-10 │
                                                        │ │ denda: 0           │
                                                        │ └────────────────────┘
                                                        └──────────────────────┘

6. USER LIHAT HISTORY
┌─────────────────────────────────┐
│ Buka Peminjaman Buku            │
│ Status: "Sudah Dikembalikan"(✅)│
│ Dikembalikan: 10 Feb 2026       │
│ Tidak ada denda                 │
└─────────────────────────────────┘
```

---

## 📱 User Interface Flow

### Halaman 1: Riwayat Peminjaman User
```
┌──────────────────────────────────────────┐
│ 📚 Riwayat Peminjaman                    │
├──────────────────────────────────────────┤
│ Filter: [Semua] [Menunggu] [Dipinjam]   │
│         [Dikembalikan] [Ditolak]         │
├──────────────────────────────────────────┤
│ ┌──────────────────────────────────────┐ │
│ │ [IMG] Laravel Complete Guide         │ │
│ │                                      │ │
│ │ 📅 Tanggal Pinjam: 28 Jan 2026     │ │
│ │ 📅 Batas Kembali: 11 Feb 2026      │ │
│ │ ⏳ Durasi: 14 hari                  │ │
│ │ ⏰ Sisa Waktu: 14 hari ✓            │ │
│ │                                      │ │
│ │           [Sedang Dipinjam] 📖      │ │
│ └──────────────────────────────────────┘ │
│                                          │
│ ┌──────────────────────────────────────┐ │
│ │ [IMG] Python 101                     │ │
│ │                                      │ │
│ │ 📅 Tanggal Pinjam: 15 Jan 2026     │ │
│ │ 📅 Batas Kembali: 22 Jan 2026      │ │
│ │ ⏳ Durasi: 7 hari                   │ │
│ │ ✅ Dikembalikan: 20 Jan 2026       │ │
│ │                                      │ │
│ │       [Sudah Dikembalikan] ✅       │ │
│ └──────────────────────────────────────┘ │
│                                          │
│ ┌──────────────────────────────────────┐ │
│ │ [IMG] JavaScript Advanced            │ │
│ │                                      │ │
│ │ 📅 Tanggal Pinjam: 25 Jan 2026     │ │
│ │ ⏳ Durasi: 14 hari (Requested)     │ │
│ │ 📝 Catatan: Buku sedang diperbaiki │ │
│ │                                      │ │
│ │          [Ditolak] ❌               │ │
│ └──────────────────────────────────────┘ │
└──────────────────────────────────────────┘
```

---

## 🎯 Status Details

### Status 1: Menunggu Approval ⏳

**User View:**
```
┌─────────────────────────┐
│ ⏳ Menunggu Approval    │
├─────────────────────────┤
│ Keterangan:             │
│ Permintaan Anda sudah   │
│ diterima dan menunggu   │
│ persetujuan admin.      │
│                         │
│ Durasi: 14 hari         │
│ Jangan khawatir, Anda   │
│ akan notifikasi ketika  │
│ diapprove               │
└─────────────────────────┘
```

**Admin View:**
```
┌──────────────────────────────────┐
│ Approval Peminjaman              │
├──────────────────────────────────┤
│ User: Budi Santoso               │
│ Buku: Laravel Complete Guide     │
│ Durasi: 14 hari                  │
│ Tanggal Pinjam: 28 Jan 2026      │
│ Deadline: 11 Feb 2026            │
│                                  │
│ [Setuju]  [Tolak]               │
└──────────────────────────────────┘
```

---

### Status 2: Sedang Dipinjam 📖

**User View:**
```
┌──────────────────────────────────┐
│ 📖 Sedang Dipinjam              │
├──────────────────────────────────┤
│ Buku sedang ada di tangan user   │
│                                  │
│ Tanggal Pinjam: 28 Jan 2026      │
│ Batas Kembali: 11 Feb 2026       │
│ Durasi: 14 hari                  │
│ Sisa Waktu: 14 hari ✓            │
│                                  │
│ (Jika < 3 hari: Warna orange)   │
│ (Jika terlambat: Warna merah)   │
│                                  │
│ Buku dapat dibaca di "Buku Saya" │
└──────────────────────────────────┘
```

**Countdown States:**
- **14+ hari**: "Sisa 14 hari" (Hijau)
- **4-3 hari**: "Sisa 3 hari" (Hijau)
- **2-0 hari**: "⏰ Sisa 2 hari (Segera dikembalikan)" (Orange)
- **Negatif**: "⚠️ Terlambat 2 hari" (Merah)

---

### Status 3: Sudah Dikembalikan ✅

**User View:**
```
┌──────────────────────────────────┐
│ ✅ Sudah Dikembalikan           │
├──────────────────────────────────┤
│ Terima kasih telah mengembalikan │
│ buku tepat waktu!                │
│                                  │
│ Tanggal Pinjam: 28 Jan 2026      │
│ Batas Kembali: 11 Feb 2026       │
│ Durasi: 14 hari                  │
│ Dikembalikan: 10 Feb 2026        │
│                                  │
│ 💰 Denda: Tidak ada              │
│                                  │
│ Riwayat peminjaman sudah selesai │
└──────────────────────────────────┘
```

---

### Status 4: Ditolak ❌

**User View:**
```
┌──────────────────────────────────┐
│ ❌ Ditolak                       │
├──────────────────────────────────┤
│ Maaf, permintaan Anda ditolak    │
│                                  │
│ Alasan:                          │
│ "Buku sedang diperbaiki jilid"   │
│                                  │
│ Anda bisa mengajukan permintaan  │
│ lagi dengan durasi berbeda       │
└──────────────────────────────────┘
```

---

## 🔄 State Transitions

### Valid Transitions:
```
menunggu → dipinjam       ✅ (Admin approve)
menunggu → ditolak        ✅ (Admin reject)
dipinjam → dikembalikan   ✅ (Admin proses return)

Invalid Transitions:
ditolak → *               ❌ (Terminal state)
dikembalikan → *          ❌ (Terminal state)
```

---

## 💾 Database Records

### Insert Record (User pinjam buku):
```sql
INSERT INTO peminjaman 
  (user_id, buku_id, tanggal_pinjam, tanggal_kembali, status, denda, created_at, updated_at)
VALUES 
  (9, 1, '2026-01-28 14:30:00', '2026-02-11 14:30:00', 'menunggu', 0, NOW(), NOW());
```

### Update Record (Admin approve):
```sql
UPDATE peminjaman 
SET status = 'dipinjam', updated_at = NOW()
WHERE id = 25 AND status = 'menunggu';
```

### Update Record (Admin proses return):
```sql
UPDATE peminjaman 
SET status = 'dikembalikan', 
    tanggal_kembali_aktual = '2026-02-10 09:15:00',
    denda = 0,
    updated_at = NOW()
WHERE id = 25 AND status = 'dipinjam';
```

### Update Record (Denda jika terlambat):
```sql
UPDATE peminjaman 
SET denda = 50000  -- Rp 50.000 per hari terlambat
WHERE id = 25 AND DATEDIFF(tanggal_kembali_aktual, tanggal_kembali) > 0;
```

---

## 🎯 Key Features Implemented

### ✅ User Features:
1. View riwayat peminjaman dengan filter
2. Lihat status real-time setiap peminjaman
3. Countdown timer untuk deadline
4. Notifikasi visual untuk buku yang akan jatuh tempo
5. Lihat denda jika ada keterlambatan
6. Baca catatan dari admin
7. Export/Print riwayat (future)

### ✅ Admin Features:
1. Dashboard peminjaman pending
2. Approve/Reject permintaan
3. Proses pengembalian buku
4. Input tanggal kembali aktual
5. Hitung otomatis denda keterlambatan
6. Add catatan untuk user
7. Track semua peminjaman

### ✅ System Features:
1. Auto calculate denda keterlambatan
2. Countdown timer calculations
3. Status validation
4. Proper eager loading (with relations)
5. Pagination support
6. Responsive design
7. Filter by status

---

## 🧪 Test Cases

### TC1: Happy Path (Pinjam → Approve → Kembalikan)
1. User login
2. User pinjam buku 14 hari → Status: menunggu
3. Admin login
4. Admin approve → Status: dipinjam
5. User refresh → Status: dipinjam dengan countdown
6. Admin proses return pada hari ke-10 → Status: dikembalikan, denda: 0
7. User refresh → Status: dikembalikan dengan tanggal kembali

### TC2: Late Return (Terlambat)
1. User pinjam buku 7 hari → Status: menunggu
2. Admin approve → Status: dipinjam
3. Tunggu hingga hari ke-8 (terlambat 1 hari)
4. Countdown timer menunjukkan "Terlambat 1 hari" (merah)
5. Admin proses return pada hari ke-8 → Denda: 50.000
6. User lihat denda ditampilkan

### TC3: Rejected Request
1. User pinjam buku → Status: menunggu
2. Admin reject → Status: ditolak
3. User refresh → Status: ditolak dengan catatan
4. User bisa ajukan request baru

### TC4: Filter Functionality
1. User punya 5 peminjaman dengan status berbeda
2. Klik filter "Menunggu" → Hanya tampilkan menunggu
3. Klik filter "Dipinjam" → Hanya tampilkan dipinjam
4. Klik filter "Dikembalikan" → Hanya tampilkan dikembalikan
5. Klik filter "Semua" → Tampilkan semua

---

## 📞 Troubleshooting

### Q: Status tidak berubah setelah approve
A: 
- Pastikan user refresh halaman
- Check database: `SELECT * FROM peminjaman WHERE id=25`
- Verify status field value di database

### Q: Countdown tidak akurat
A:
- Check timezone: `php -r "echo date_default_timezone_get();"`
- Verify Laravel config/app.php timezone
- Check MySQL timezone settings

### Q: Filter tidak berfungsi
A:
- Check URL parameter: `/riwayat-peminjaman?status=dipinjam`
- Verify route exists: `php artisan route:list`
- Check controller logic menangani parameter

### Q: Denda tidak terhitung
A:
- Check formula di AdminController::approvePengembalian
- Verify tanggal_kembali vs tanggal_kembali_aktual
- Check denda calculation per hari

---

**Status**: ✅ COMPLETE & TESTED  
**Last Updated**: 28 January 2026  
**Version**: 1.0
