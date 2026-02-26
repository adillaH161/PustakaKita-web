# 📊 PANDUAN LENGKAP DIAGRAM - SISTEM PEMINJAMAN BUKU DIGITAL

## 📑 DAFTAR ISI

1. [Use Case Diagram](#1-use-case-diagram)
2. [Data Flow Diagram (DFD)](#2-dfd-data-flow-diagram)
3. [Activity Diagram](#3-activity-diagram)
4. [Flowchart](#4-flowchart)
5. [Entity Relationship Diagram (ERD)](#5-erd-entity-relationship-diagram)
6. [Sequence Diagram](#6-sequence-diagram)
7. [State Diagram](#7-state-diagram)

---

## 1. USE CASE DIAGRAM

### Apa itu?
Use Case Diagram menunjukkan **apa saja yang bisa dilakukan** oleh setiap aktor (pengguna, admin, petugas) dalam sistem.

### Simbol-Simbol:
```
┌─────────────────────────────────────┐
│  👤 User (Aktor)                   │
├─────────────────────────────────────┤
│  Orang/Role yang berinteraksi       │
└─────────────────────────────────────┘

    ┌──────────────────┐
    │ 📚 Lihat Buku    │  ← Use Case (Fitur/Aksi)
    │ (Elips)          │
    └──────────────────┘

User ───→ Use Case  (Aktor melakukan Use Case)
    include
    extend
```

### Aktor dalam Sistem Kami:
| Aktor | Deskripsi |
|-------|-----------|
| **👤 User** | Pengguna biasa yang meminjam buku |
| **👨‍💼 Admin** | Administrator yang approve/mengelola |
| **👨‍💻 Petugas** | Staff yang proses pengembalian |

### Use Case User (6 Use Case):
1. **📚 Lihat Daftar Buku** - Browse katalog buku
2. **❤️ Tambah Favorit** - Simpan kategori favorit
3. **🔖 Pinjam Buku** - Request peminjaman
4. **📖 Lihat Riwayat Peminjaman** - Track peminjaman
5. **📋 Lihat Kode Peminjaman** - Lihat kode unik
6. **⏱️ Lihat Countdown Timer** - Monitor deadline

### Use Case Admin (9 Use Case):
1. **✅ Approve Peminjaman** - Setujui request
2. **❌ Reject Peminjaman** - Tolak request
3. **🔄 Proses Pengembalian** - Tangani pengembalian
4. **💰 Hitung Denda** - Kalkulasi otomatis
5. **📚 Kelola Buku** - CRUD buku
6. **👥 Kelola User** - CRUD user
7. **👔 Kelola Petugas** - CRUD petugas
8. **📂 Kelola Kategori** - CRUD kategori
9. **📊 Lihat Dashboard** - View statistik

### Use Case Petugas (3 Use Case):
1. **🔄 Proses Pengembalian** - Scan & verifikasi
2. **💰 Input Denda** - Catat denda
3. **📝 Lihat List Pengembalian** - Queue pengembalian

---

## 2. DFD (DATA FLOW DIAGRAM)

### Apa itu?
DFD menunjukkan **bagaimana data mengalir** dalam sistem, dari input → proses → output → storage.

### Level 0 (Context Diagram):
Gambaran **paling sederhana** - sistem sebagai kotak hitam

```
┌──────────────┐          ┌──────────────┐          ┌──────────────┐
│  User        │─ input ──→                          │              │
│  (External)  │         │   Sistem     │───output──→  Database    │
│              │←─output──┤  Peminjaman  │          │              │
└──────────────┘          │   (Black Box)│          └──────────────┘
                          │              │
                          └──────────────┘
```

### Level 1 (Proses Detail):
Breakdown menjadi **proses-proses spesifik**

| Kode | Proses | Deskripsi |
|------|--------|-----------|
| **P1.0** | Auth & Login | Validasi user |
| **P2.0** | Manajemen Peminjaman | CRUD peminjaman |
| **P3.0** | Manajemen Pengembalian | Proses return |
| **P4.0** | Generate Kode & Denda | Auto calculation |
| **P5.0** | Master Data | Kelola master data |

### Data Store (Penyimpanan):
```
    ║
    ║  User Peminjaman
    ║
[USERS] ←─ [BUKU]
    ↓
[PEMINJAMAN] ←─ [KATEGORI]
    ↓
[ULASAN]
```

### Aliran Data:
- **Solid Line** = Data aktual
- **Dashed Line** = Kontrol/metadata
- **Arrow** = Arah aliran

---

## 3. ACTIVITY DIAGRAM

### Apa itu?
Activity Diagram menunjukkan **urutan & logika aktivitas** yang dilakukan seorang aktor, mirip dengan flowchart.

### Simbol-Simbol Utama:

```
┌─────────────────────────────────────┐
│  [*]  ← Start (Mulai)               │
│                                     │
│  ├─ Activity/Action (Persegi)       │
│  ├─ Decision/Condition (Diamond)    │
│  ├─ End State (Lingkaran Tebal)     │
│  └─ Flow (Arrow)                    │
└─────────────────────────────────────┘

[*] ─→ Activity ─→ Decision ─→ Activity ─→ [*]
                      ├─ if True
                      └─ if False
```

### Para Activity User:

**Tahap 1: Browse & Pinjam**
```
Browse Buku
    ↓
Detail Buku
    ↓
Klik "Pinjam Buku"
    ↓
Modal Popup
    ↓
Pilih Durasi (3/7/14)
    ↓
Submit Request
    ↓
Status: ⏳ Menunggu
```

**Tahap 2: Approval**
```
Admin Review
    ↓
    ├─ Approve → Generate Kode → Status: 📖 Dipinjam
    └─ Reject  → Status: ❌ Ditolak
```

**Tahap 3: Baca & Kembali**
```
Baca Buku
    ↓
Countdown Timer
    ↓
Ajukan Pengembalian
    ↓
Status: ✅ Dikembalikan
    ↓
Cek Denda → Bayar (if any)
```

### Warna Status Activity:
| Warna | Status | Arti |
|-------|--------|------|
| 🟡 Yellow | Loading/Waiting | Menunggu proses |
| 🟢 Green | Success | Berhasil |
| 🔵 Blue | Info | Informasi |
| 🔴 Red | Error/Fine | Error atau denda |

---

## 4. FLOWCHART

### Apa itu?
Flowchart adalah **diagram alir** yang mirip Activity tapi lebih detail untuk logika & decision points.

### Simbol-Simbol Standar:

```
┌─────────────────────────────────────────┐
│  Start/End       →  [O]  atau  [(End)] │
│  Process         →  [Rectangle]        │
│  Decision        →  [Diamond]          │
│  Data/Output     →  [Parallelogram]    │
│  Flow/Arrow      →  ─→ atau ─┬─        │
│  Connector       →  ⊙ (nomor/label)    │
└─────────────────────────────────────────┘
```

### Flowchart User - Alur Detail:

```
START
  ↓
Browse Buku
  ↓
Pilih Buku? ──(Tidak)──→ Browse lagi
  ↓ (Ya)
Detail Buku
  ↓
Ingin Pinjam? ──(Tidak)──→ Browse lagi
  ↓ (Ya)
Modal Peminjaman
  ↓
Pilih Durasi
  ↓
Konfirmasi
  ↓
Submit Request
  ↓
Loading...
  ↓
Berhasil? ──(Gagal)──→ Browse lagi
  ↓ (Ya)
Status: Menunggu
  ↓
Tunggu Admin Approve
  ↓
Approved? ──(Reject)──→ Browse lagi
  ↓ (Ya)
Status: Dipinjam + Kode
  ↓
Baca Buku
  ↓
Selesai Baca
  ↓
Ajukan Kembali
  ↓
Status: Dikembalikan
  ↓
Ada Denda? ──(Ya)──→ Bayar Denda
  ↓ (Tidak)    ↓
END ←──────────┘
```

### Flowchart Admin - Alur Approval:

```
START (Admin Login)
  ↓
Dashboard
  ↓
Pilih Menu ──┬─ Peminjaman
             ├─ Pengembalian
             └─ Master Data
  ↓
Lihat Daftar
  ↓
Filter Status
  ↓
Pilih Request
  ↓
Review Detil
  ↓
Keputusan ──┬─ Approve → Generate Kode
            └─ Reject  → Alasan
  ↓
Update DB
  ↓
Notifikasi User
  ↓
Lanjut ke Request Berikutnya? ──(Ya)──→ Filter Status
  ↓ (Tidak)
END
```

### Flowchart Petugas - Proses Pengembalian:

```
START (Petugas Login)
  ↓
Dashboard
  ↓
View Queue Pengembalian
  ↓
Pilih Peminjaman
  ↓
Scan Barcode
  ↓
Cocok? ──(Tidak)──→ Scan Ulang
  ↓ (Ya)
Input Tanggal Kembali
  ↓
Hitung Hari
  ↓
Tepat Waktu? ──(Tidak)──→ Hitung Denda
  ↓ (Ya)    ↓
Catat Return ←──┘
  ↓
Update Stok
  ↓
Cetak Bukti
  ↓
Serahkan ke User
  ↓
Ada Queue Lagi? ──(Ya)──→ View Queue
  ↓ (Tidak)
END
```

---

## 5. ERD (ENTITY RELATIONSHIP DIAGRAM)

### Apa itu?
ERD menunjukkan **struktur database** dengan tabel-tabel dan relasi antar mereka.

### Simbol-Simbol ERD:

```
┌─────────────────────────────────┐
│  TABEL (Entity)                 │  Rectangle
├─────────────────────────────────┤
│  [PK] id (Primary Key)          │
│  name                           │
│  email (Unique/UNIQUE)          │
│  [FK] kategori_id (Foreign Key) │
└─────────────────────────────────┘

Relasi:
  1:1  ───────  (One to One)
  1:N  ───◦──   (One to Many)
  N:N  ─◦──◦─   (Many to Many)
  
  || : 1  (Satu)
  |o : 0 atau 1
  o| : nol, satu atau lebih
  || : lebih dari 1
```

### Tabel-Tabel dalam Database:

#### 1. **USERS**
```
[PK] id
name (VARCHAR)
email (VARCHAR, UNIQUE)
password
phone
role (user | admin | petugas)
email_verified_at
remember_token
timestamps
```
Relasi: 1 User → N Peminjaman

#### 2. **BUKU**
```
[PK] id
[FK] kategori_id
judul
pengarang
deskripsi
tahun_terbit
file_pdf
timestamps
```
Relasi: 1 Kategori → N Buku, 1 Buku → N Peminjaman

#### 3. **KATEGORI**
```
[PK] id
nama
deskripsi
foto
timestamps
```
Relasi: 1 Kategori → N Buku, 1 Kategori → N Kategori_Favorit

#### 4. **PEMINJAMAN** (CORE)
```
[PK] id
[FK] user_id
[FK] buku_id
tanggal_pinjam (DATE)
tanggal_kembali (DATE)
status (menunggu|dipinjam|dikembalikan|ditolak)
denda (DECIMAL 10,2)
kode (VARCHAR, unique)
timestamps
```
Status Flow: menunggu → dipinjam → dikembalikan

#### 5. **ULASAN**
```
[PK] id
[FK] buku_id
[FK] user_id
rating (1-5)
text (TEXT)
likes_count (INT)
[FK] parent_id (for replies)
timestamps
```

#### 6. **Supporting Tables**
```
KATEGORI_FAVORIT (user_id, kategori_id)
LIKE_ULASAN (ulasan_id, user_id)
SESSIONS (user session tracking)
RIWAYAT_BACAS (reading history)
```

### Relasi Diagram:
```
USERS ──1:N──→ PEMINJAMAN
  │            │      ↑
  ├────1:N─────┘      │
  ├─1:N──→ ULASAN     │
  ├─1:N──→ KATEGORI_FAVORIT
  ├─1:N──→ LIKE_ULASAN
  ├─1:N──→ RIWAYAT_BACAS
  └─1:N──→ SESSIONS
  
KATEGORI ──1:N──→ BUKU ──1:N──→ PEMINJAMAN
           ├─1:N──→ KATEGORI_FAVORIT
           ├─1:N──→ ULASAN
           └─1:N──→ RIWAYAT_BACAS
           
ULASAN ──1:N──→ LIKE_ULASAN
       └─1:N──→ ULASAN (self-join for replies)
```

---

## 6. SEQUENCE DIAGRAM

### Apa itu?
Sequence Diagram menunjukkan **interaksi antar komponen** dalam urutan waktu (vertikal = waktu).

### Simbol-Simbol:

```
PARTICIPANT          MESSAGE TYPES
┌──────────┐         Synchronous (auto-wait)
│ Actor 1  │  ────→  ──→ (Solid arrow)
├──────────┤         
│ Actor 2  │  Return (optional)
└──────────┘         ←── (Dashed arrow)

Alternative Path:
  ── alt [condition 1]
     │
  ── else [condition 2]
     │
  ── end
```

### Sequence Peminjaman Lengkap:

```
WAKTU (TIMELINE) ↓

USER          UI          API         DB         ADMIN
 │             │            │          │           │
 ├─Browse Buku→│            │          │           │
 │             │            │          │           │
 ├─Klik Pinjam→│            │          │           │
 │             ├─Modal──────→          │           │
 │             ←────Display─┤          │           │
 │             │            │          │           │
 ├─Pilih Durasi→            │          │           │
 │             ├─POST /peminjaman     │           │
 │             │────────────→          │           │
 │             │            ├─Create─→│           │
 │             │            │←─Success┤           │
 │             ├─Success────→          │           │
 │             │            │          │           │
 │             │            │          │  ← Notifikasi
 │             │            │          │           │
 │ (wait...)   │            │          │  [Review]│
 │             │            │          │           │
 │             │    [Admin Approve]    │           │
 │             │            ←─────────→├─Generate ─┤
 │             │            │ Kode    │           │
 │             │            ←─────OK──┤           │
 │             ←────Approved┤          │           │
 │             │            │          │           │
 ├─Cek Riwayat→│            │          │           │
 │             ├─GET ─────→ │          │           │
 │             │            ├─Query──→ │           │
 │             │            │←─Data ───┤           │
 │             ├────Tampilkan────→     │           │
 │             │    [Dipinjam✓]        │           │
```

### Key Sequence Points:
1. **User Pinjam** → UI Submit → API Store
2. **DB Create** → Admin Notifikasi
3. **Admin Approve** → Generate Kode
4. **User Refresh** → Lihat Status Approved
5. **User Baca** → Countdown Timer
6. **User Kembali** → Petugas Process
7. **Finance Calc** → Print Receipt

---

## 7. STATE DIAGRAM

### Apa itu?
State Diagram menunjukkan **status/kondisi** dan **transisi** antar status berdasarkan event.

### Status dalam Sistem:

```
          ┌─────────────────┐
          │   [*] START     │
          └────────┬────────┘
                   │
                   ↓
         ┌───────────────────┐
         │  ⏳ MENUNGGU      │ ← User pinjam buku
         │ Status: Pending   │
         └────┬─────────┬────┘
              │         │
      Approve │         │ Reject
              ↓         ↓
      ┌──────────────┐ ┌──────────────┐
      │ 📖 DIPINJAM  │ │ ❌ DITOLAK   │
      │ Sedang aktif │ │ Tidak jadi   │
      └──────┬───────┘ └──────┬───────┘
             │                │
             │ Dikembalikan   │ [Selesai]
             ↓                │
      ┌──────────────────┐   │
      │ ✅ DIKEMBALIKAN  │   │
      │ Tunggu verifikasi│   │
      └────┬───────┬─────┘   │
           │       │         │
      Ada  │       │ Tidak   │
      Denda│       │ Denda   │
           ↓       ↓         │
      ┌────────┐ ┌────────┐ │
      │ 💰DENDA│ │SELESAI │←┘
      │ Bayar  │ │✓Selesai│
      └───┬────┘ └────┬───┘
          │           │
          ↓           ↓
      ┌───────────────────┐
      │  [*] END FINAL    │
      └───────────────────┘
```

### Status Definitions:

| Status | Warna | Arti | Aksi |
|--------|-------|------|------|
| **Menunggu** | 🟡 | Menunggu admin approval | Wait |
| **Dipinjam** | 🟢 | Sedang dipinjam | Read, Countdown |
| **Dikembalikan** | 🟢 | Dikembalikan | Calculate Fine |
| **Ditolak** | 🔴 | Request ditolak | Start Over |
| **Denda** | 🔴 | Ada keterlambatan | Pay Fine |
| **Selesai** | ✅ | Selesai final | Complete |

### Event Triggers:
```
MENUNGGU → DIPINJAM
  Event: Admin.approve()
  Action: Generate Kode, Notify User
  
MENUNGGU → DITOLAK
  Event: Admin.reject()
  Action: Set Reason, Notify User
  
DIPINJAM → DIKEMBALIKAN
  Event: Petugas.processReturn()
  Action: Calculate Denda, Print Receipt
  
DIKEMBALIKAN → DENDA
  Event: Late
  Action: Apply Fine
  
DIKEMBALIKAN/DENDA → SELESAI
  Event: Denda.paid() or No Fine
  Action: Close Record
```

---

## 📌 TIPS MEMBACA DIAGRAM

### 1️⃣ Use Case Diagram
✅ Fokus pada **WHO** (aktor) dan **WHAT** (aktivitas)
❌ Jangan fokus pada detail teknis

### 2️⃣ DFD
✅ Ikuti flow data: Input → Process → Output → Store
✅ Pahami data store (database)
❌ Jangan keliru antara data store dengan process

### 3️⃣ Activity Diagram
✅ Baca dari atas ke bawah (sequential)
✅ Perhatikan decision points (diamond)
❌ Jangan terburu-buru, ikuti flow dengan hati-hati

### 4️⃣ Flowchart
✅ Mulai dari START hingga END
✅ Pahami setiap decision (Yes/No)
❌ Jangan abaikan alt path

### 5️⃣ ERD
✅ Pahami tabel dan relationship (1:N, N:N)
✅ Perhatikan Primary Key (PK) dan Foreign Key (FK)
❌ Jangan keliru dengan data types

### 6️⃣ Sequence Diagram
✅ Baca vertikal (waktu berjalan ke bawah)
✅ Ikuti message antar aktor
❌ Jangan keliru arah arrow (→ vs ←)

### 7️⃣ State Diagram
✅ Pahami initial dan final state
✅ Ikuti transition path
❌ Jangan abaikan circular dependency

---

## 🎯 RINGKASAN SEMUA DIAGRAM

```
┌─────────────────────────────────────────────────┐
│  DIAGRAM MANA UNTUK PERTANYAAN APA?             │
├─────────────────────────────────────────────────┤
│                                                 │
│  "Apa saja fitur sistemnya?"                   │
│  → USE CASE DIAGRAM                             │
│                                                 │
│  "Bagaimana data mengalir?"                    │
│  → DFD (Data Flow Diagram)                      │
│                                                 │
│  "Apa langkah-langkah detail user?"            │
│  → ACTIVITY DIAGRAM (User)                      │
│                                                 │
│  "Bagaimana logic/decision di sistem?"         │
│  → FLOWCHART                                    │
│                                                 │
│  "Bagaimana struktur database?"                │
│  → ERD (Entity Relationship Diagram)            │
│                                                 │
│  "Bagaimana komponen berinteraksi?"            │
│  → SEQUENCE DIAGRAM                             │
│                                                 │
│  "Bagaimana perubahan status?"                 │
│  → STATE DIAGRAM                                │
│                                                 │
└─────────────────────────────────────────────────┘
```

---

## 📂 FILE REFERENCE

| File | Format | Isi |
|------|--------|-----|
| `DIAGRAMS_LENGKAP.md` | Markdown | Semua diagram dalam Mermaid syntax |
| `diagrams_interactive.html` | HTML | Interactive viewer dengan filtering |
| `PANDUAN_DIAGRAM.md` | Markdown | File ini - Penjelasan detail |

---

## ✅ CHECKLIST IMPLEMENTASI

- ✅ Use Case Diagram (1 diagram)
- ✅ DFD Level 0 (1 diagram)
- ✅ DFD Level 1 (1 diagram)
- ✅ Activity Diagram User (1 diagram)
- ✅ Activity Diagram Admin (1 diagram)
- ✅ Activity Diagram Petugas (1 diagram)
- ✅ Flowchart User (1 diagram)
- ✅ Flowchart Admin (1 diagram)
- ✅ Flowchart Petugas (1 diagram)
- ✅ ERD (1 diagram)
- ✅ Sequence Diagram (1 diagram)
- ✅ State Diagram (1 diagram)

**Total: 14 Diagram Lengkap**

---

**Author:** AI Assistant  
**Created:** 24 February 2026  
**Version:** 1.0 - Complete Documentation  
**Status:** ✅ Ready for Review
