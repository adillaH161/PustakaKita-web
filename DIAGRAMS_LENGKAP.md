# 📊 Diagrams Lengkap Sistem Peminjaman Buku Digital

---

## 1️⃣ USE CASE DIAGRAM

```mermaid
graph TB
    System["Sistem Peminjaman Buku Digital"]
    
    User["👤 User"]
    Admin["👨‍💼 Admin"]
    Petugas["👨‍💻 Petugas"]
    
    UC1["📚 Lihat Daftar Buku"]
    UC2["❤️ Tambah Favorit"]
    UC3["🔖 Pinjam Buku"]
    UC4["📖 Lihat Riwayat Peminjaman"]
    UC5["📋 Lihat Kode Peminjaman"]
    UC6["⏱️ Lihat Countdown Timer"]
    
    UCA1["✅ Approve Peminjaman"]
    UCA2["❌ Reject Peminjaman"]
    UCA3["🔄 Proses Pengembalian"]
    UCA4["💰 Hitung Denda"]
    UCA5["📚 Kelola Buku"]
    UCA6["👥 Kelola User"]
    UCA7["👔 Kelola Petugas"]
    UCA8["📂 Kelola Kategori"]
    UCA9["📊 Lihat Dashboard"]
    
    UCP1["🔄 Proses Pengembalian"]
    UCP2["💰 Input Denda"]
    UCP3["📝 Lihat List Pengembalian"]
    
    User -->|perform| UC1
    User -->|perform| UC2
    User -->|perform| UC3
    User -->|perform| UC4
    User -->|perform| UC5
    User -->|perform| UC6
    
    Admin -->|perform| UCA1
    Admin -->|perform| UCA2
    Admin -->|perform| UCA3
    Admin -->|perform| UCA4
    Admin -->|perform| UCA5
    Admin -->|perform| UCA6
    Admin -->|perform| UCA7
    Admin -->|perform| UCA8
    Admin -->|perform| UCA9
    
    Petugas -->|perform| UCP1
    Petugas -->|perform| UCP2
    Petugas -->|perform| UCP3
    Petugas -->|delegated from| Admin
    
    style System fill:#e1f5ff
    style User fill:#c8e6c9
    style Admin fill:#fff9c4
    style Petugas fill:#f8bbd0
```

---

## 2️⃣ DFD (DATA FLOW DIAGRAM) - Level 0

```mermaid
graph LR
    User["👤 User"]
    Admin["👨‍💼 Admin"]
    Petugas["👨‍💻 Petugas"]
    System["🖥️ Sistem Peminjaman Buku<br/><br/>Level 0"]
    DB["💾 Database"]
    
    User -->|1. Request Peminjaman| System
    Admin -->|2. Manage Peminjaman| System
    Petugas -->|3. Proses Pengembalian| System
    System -->|Laporan Data| Admin
    System -->|Riwayat Peminjaman| User
    System -->|Status Pengembalian| Petugas
    System -->|Read/Write| DB
    DB -->|Query Response| System
    
    style System fill:#fff3cd
    style DB fill:#f8d7da
    style User fill:#d4edda
    style Admin fill:#fff3cd
    style Petugas fill:#d1ecf1
```

---

## 3️⃣ DFD (DATA FLOW DIAGRAM) - Level 1

```mermaid
graph TB
    subgraph Users["User Interface"]
        UI1["📱 User UI"]
        UI2["🖥️ Admin UI"]
        UI3["🖥️ Petugas UI"]
    end
    
    subgraph Processes["Data Processing"]
        P1["⚙️ P1.0 Auth & Login"]
        P2["⚙️ P2.0 Manajemen Peminjaman"]
        P3["⚙️ P3.0 Manajemen Pengembalian"]
        P4["⚙️ P4.0 Generate Kode & Denda"]
        P5["⚙️ P5.0 Manajemen Master Data"]
    end
    
    subgraph Storage["Data Storage"]
        D1[(Users)]
        D2[(Buku)]
        D3[(Kategori)]
        D4[(Peminjaman)]
        D5[(Ulasan)]
    end
    
    UI1 -->|credentials| P1
    UI1 -->|pinjam request| P2
    UI1 -->|view history| P2
    
    UI2 -->|credentials| P1
    UI2 -->|approve/reject| P2
    UI2 -->|manage| P5
    UI2 -->|proses kembali| P3
    
    UI3 -->|credentials| P1
    UI3 -->|input return| P3
    UI3 -->|view queue| P3
    
    P1 -->|validate| D1
    P2 -->|read/write| D1
    P2 -->|read/write| D4
    P2 -->|read| D2
    
    P3 -->|read/write| D4
    P3 -->|write| D1
    
    P4 -->|generate| D4
    P4 -->|read| D4
    
    P5 -->|CRUD| D1
    P5 -->|CRUD| D2
    P5 -->|CRUD| D3
    
    style Processes fill:#fff3cd
    style Storage fill:#f8d7da
    style Users fill:#d4edda
```

---

## 4️⃣ ACTIVITY DIAGRAM - USER (Peminjaman Buku)

```mermaid
stateDiagram-v2
    [*] --> BukaBrowser: Klik Aplikasi
    
    BukaBrowser --> Login: Akses ke /
    Login --> Dashboard: Login? Tidak
    Login --> Dashboard: Login Berhasil
    
    Dashboard --> LihatBuku: Klik Menu Buku
    LihatBuku --> DetailBuku: Klik Detail Buku
    DetailBuku --> TentukanDurasi: Klik "Pinjam Buku"
    
    TentukanDurasi --> SelectDuration: Pilih Durasi
    SelectDuration --> Konfirmasi: 3/7/14 Hari?
    
    Konfirmasi --> Submit: Klik Kirim Permintaan
    Submit --> Loading: Tunggu...
    
    Loading --> Success: Berhasil!
    Success --> Riwayat: User Lihat Riwayat
    
    Riwayat --> StatusMenunggu: Status: ⏳ Menunggu
    StatusMenunggu --> Notifikasi: Admin Approve?
    Notifikasi --> StatusDipinjam: Status: 📖 Dipinjam
    
    StatusDipinjam --> CountdownTimer: Lihat Countdown
    CountdownTimer --> Baca: Baca/Download Buku
    
    Baca --> Pengembalian: Selesai Baca
    Pengembalian --> Kembali: Kembalikan Buku?
    Kembali --> JadwalKembali: Atur Tanggal Kembali
    
    JadwalKembali --> Proses: Proses Pengembalian (Petugas)
    Proses --> DikembalikanStatus: Status: ✅ Dikembalikan
    
    DikembalikanStatus --> Denda: Ada Denda?
    Denda --> TanpaDenda: Tidak Ada Denda
    Denda --> AdaDenda: Ada Denda
    
    TanpaDenda --> Selesai: Selesai ✓
    AdaDenda --> BayarDenda: User Bayar Denda
    BayarDenda --> Selesai
    
    Selesai --> [*]
    
    style Submit fill:#90EE90
    style Success fill:#90EE90
    style Loading fill:#FFD700
    style Notifikasi fill:#FFD700
    style StatusMenunggu fill:#FFD700
    style StatusDipinjam fill:#90EE90
    style Kembali fill:#FFD700
    style Denda fill:#FF6B6B
```

---

## 5️⃣ ACTIVITY DIAGRAM - ADMIN (Approval & Pengembalian)

```mermaid
stateDiagram-v2
    [*] --> Login: Admin Login
    Login --> Dashboard: Login Berhasil
    
    Dashboard --> ViewPeminjaman: Klik Menu Peminjaman
    
    ViewPeminjaman --> ListPeminjaman: Lihat Daftar Peminjaman
    ListPeminjaman --> Filter: Filter Status
    
    Filter --> Menunggu: Status = Menunggu
    Filter --> Dipinjam: Status = Dipinjam
    Filter --> SudahKembali: Status = Sudah Dikembali
    
    Menunggu --> DetailApprove: Klik Detail
    DetailApprove --> ReviewUser: Review User Info
    ReviewUser --> ReviewBuku: Review Buku Info
    
    ReviewBuku --> Keputusan: Setuju?
    Keputusan --> Approve: Ya, Approve
    Keputusan --> Reject: Tidak, Reject
    
    Approve --> GenerateKode: Generate Kode (PJ-XXXXX)
    GenerateKode --> UpdateDB: Update Status = Dipinjam
    UpdateDB --> Success1: ✅ Approved
    
    Reject --> RejectReason: Berikan Alasan
    RejectReason --> UpdateReject: Update Status = Ditolak
    UpdateReject --> Success1
    
    Success1 --> Dipinjam
    
    Dipinjam --> DetailReturn: Klik Detail
    DetailReturn --> ProcessReturn: Klik "Proses Pengembalian"
    
    ProcessReturn --> InputDate: Input Tanggal Kembali
    InputDate --> CalculateFine: Hitung Otomatis Denda
    
    CalculateFine --> OnTime: Tepat Waktu?
    OnTime --> NoFine: Tidak Ada Denda
    OnTime --> YesFine: Ada Denda
    
    NoFine --> UpdateReturn: Update Status = Dikembalikan
    YesFine --> InputFine: Catat Denda
    InputFine --> UpdateReturn
    
    UpdateReturn --> Success2: ✅ Dikembalikan
    Success2 --> SudahKembali
    
    SudahKembali --> ViewHistory: Lihat Riwayat
    ViewHistory --> [*]
    
    style Approve fill:#90EE90
    style Success1 fill:#90EE90
    style UpdateReturn fill:#90EE90
    style Success2 fill:#90EE90
    style Reject fill:#FF6B6B
    style YesFine fill:#FFA500
```

---

## 6️⃣ ACTIVITY DIAGRAM - PETUGAS (Proses Pengembalian)

```mermaid
stateDiagram-v2
    [*] --> Login: Petugas Login
    Login --> Dashboard: Login Berhasil
    
    Dashboard --> ViewQueue: Klik Menu Pengembalian
    
    ViewQueue --> ListReturnQueue: Lihat Queue Pengembalian
    ListReturnQueue --> Filter: Filter Status
    
    Filter --> MenunghuFisik: Buku Menunggu Pengambilan
    Filter --> UpdatedReturn: Lihat Update Pengembalian
    
    MenunghuFisik --> ScanBarcode: Scan Barcode/QR Code
    ScanBarcode --> ValidateBook: Validasi Buku?
    
    ValidateBook --> BookFound: Buku Terverifikasi
    ValidateBook --> BookNotFound: Buku Tidak Cocok
    
    BookNotFound --> RescanBarcode: Scan Ulang
    RescanBarcode --> ScanBarcode
    
    BookFound --> InputReturnDate: Input Tanggal Kembali
    InputReturnDate --> CalculateDays: Sistem Hitung Hari
    
    CalculateDays --> CheckDeadline: Tepat Waktu?
    
    CheckDeadline --> OnTime: Ya, Tepat Waktu
    CheckDeadline --> Late: Tidak, Terlambat
    
    OnTime --> RecordReturn: Catat Pengembalian
    Late --> CalculateFine: Hitung Denda (per hari)
    
    CalculateFine --> OptionalFine: Input Fine?
    OptionalFine --> RecordReturn
    
    RecordReturn --> UpdateInventory: Update Stok Buku
    UpdateInventory --> PrintReceipt: Cetak Bukti
    
    PrintReceipt --> GiveReceipt: Serahkan ke User
    GiveReceipt --> NextQueue: Ada Queue Berikutnya?
    
    NextQueue --> ListReturnQueue
    NextQueue --> FinishShift: Selesai Shift
    
    FinishShift --> [*]
    
    style RecordReturn fill:#90EE90
    style UpdateInventory fill:#90EE90
    style PrintReceipt fill:#90EE90
    style GiveReceipt fill:#90EE90
    style Late fill:#FF6B6B
    style CalculateFine fill:#FFA500
```

---

## 7️⃣ FLOWCHART - USER (Peminjaman Buku)

```mermaid
flowchart TD
    Start([👤 User]) --> Browse["📚 Browse Buku"]
    Browse --> Select{"Pilih Buku"}
    
    Select -->|Ya| Detail["📖 Lihat Detail Buku"]
    Select -->|Tidak| Browse
    
    Detail --> Question{"Ingin Pinjam?"}
    Question -->|Tidak| Browse
    Question -->|Ya| Modal["📋 Modal Peminjaman Muncul"]
    
    Modal --> SelectDays["⏱️ Pilih Durasi<br/>(3/7/14 hari)"]
    SelectDays --> Confirm["✓ Konfirmasi"]
    
    Confirm --> Submit["📤 Kirim Request"]
    Submit --> Loading["⏳ Loading..."]
    
    Loading --> Success{"Berhasil?"}
    Success -->|Error| Browse
    Success -->|Ya| Success_Msg["✅ Berhasil!"]
    
    Success_Msg --> History["📋 Lihat Riwayat<br/>Status: Menunggu"]
    
    History --> Wait["⏳ Tunggu Admin<br/>Approve"]
    Wait --> Notif{"Admin<br/>Approve?"}
    
    Notif -->|Reject| Rejected["❌ Ditolak"]
    Notif -->|Approve| Approved["✅ Dipinjam"]
    
    Approved --> Timer["⏱️ Countdown Timer"]
    Timer --> Read["📖 Baca Buku"]
    
    Read --> Finish["✓ Selesai Baca"]
    Finish --> Return["📤 Ajukan Pengembalian"]
    
    Return --> ReturnDate["📅 Input Tanggal Kembali"]
    ReturnDate --> ReturnSubmit["📬 Kirim Pengembalian"]
    
    ReturnSubmit --> Wait2["⏳ Tunggu Petugas<br/>Proses"]
    
    Wait2 --> Complete["✅ Status: Dikembalikan"]
    Complete --> CheckFine{"Ada Denda?"}
    
    CheckFine -->|Ya| Fine["💰 Bayar Denda"]
    CheckFine -->|Tidak| End(["✓ Selesai"])
    
    Fine --> Payment["💳 Pembayaran"]
    Payment --> End
    
    Rejected --> Browse
    
    style Start fill:#90EE90
    style End fill:#90EE90
    style Success_Msg fill:#90EE90
    style Approved fill:#87CEEB
    style Complete fill:#90EE90
    style Fine fill:#FF6B6B
    style Rejected fill:#FF6B6B
    style Loading fill:#FFD700
    style Wait fill:#FFD700
    style Wait2 fill:#FFD700
```

---

## 8️⃣ FLOWCHART - ADMIN (Approval & Pengembalian)

```mermaid
flowchart TD
    Start([👨‍💼 Admin]) --> Dashboard["📊 Dashboard"]
    Dashboard --> Menu{"Menu Pilihan"}
    
    Menu -->|Peminjaman| Pinjam["📚 Kelola Peminjaman"]
    Menu -->|Pengembalian| Return["🔄 Kelola Pengembalian"]
    Menu -->|Master| Master["⚙️ Master Data"]
    
    Pinjam --> ViewList["📋 Lihat Daftar Peminjaman"]
    ViewList --> Filter{"Filter Status"}
    
    Filter -->|Menunggu| Waiting["Peminjaman Menunggu"]
    Filter -->|Dipinjam| Borrowed["Peminjaman Aktif"]
    
    Waiting --> SelectRequest["Pilih Request"]
    SelectRequest --> ViewDetail["👁️ Lihat Detail User & Buku"]
    
    ViewDetail --> Review{"Review<br/>Request"}
    Review -->|Tidak| Reject["❌ Reject"]
    Review -->|Ya| Approve["✅ Approve"]
    
    Approve --> GenerateCode["🔑 Generate Kode<br/>(PJ-XXXXX)"]
    GenerateCode --> UpdateStatus1["✏️ Update Status<br/>= Dipinjam"]
    UpdateStatus1 --> Notify1["📧 Notifikasi User"]
    Notify1 --> Waiting
    
    Reject --> RejectReason["📝 Alasan Penolakan"]
    RejectReason --> UpdateStatus2["✏️ Update Status<br/>= Ditolak"]
    UpdateStatus2 --> Notify2["📧 Notifikasi User"]
    Notify2 --> Waiting
    
    Borrowed --> SelectReturn["Pilih Buku Dikembalikan"]
    SelectReturn --> ConfirmReturn["🔄 Proses Pengembalian"]
    
    ConfirmReturn --> InputDate["📅 Input Tanggal Kembali"]
    InputDate --> CalcFine["🧮 Hitung Denda Otomatis"]
    
    CalcFine --> CheckFine{"Terlambat?"}
    CheckFine -->|Tidak| NoFine["Tidak Ada Denda"]
    CheckFine -->|Ya| YesFine["💰 Ada Denda"]
    
    NoFine --> FinalUpdate["✏️ Update Status<br/>= Dikembalikan"]
    YesFine --> RecordFine["📝 Catat Denda"]
    RecordFine --> FinalUpdate
    
    FinalUpdate --> Notify3["📧 Notifikasi User"]
    Notify3 --> Borrowed
    
    Master --> ManageUsers["👥 Kelola Users"]
    ManageUsers --> ManageBooks["📚 Kelola Buku"]
    ManageBooks --> ManageStaff["👔 Kelola Petugas"]
    ManageStaff --> Dashboard
    
    style Start fill:#FFD700
    style Approve fill:#90EE90
    style Reject fill:#FF6B6B
    style FinalUpdate fill:#90EE90
    style YesFine fill:#FFA500
    style GenerateCode fill:#87CEEB
```

---

## 9️⃣ FLOWCHART - PETUGAS (Proses Pengembalian)

```mermaid
flowchart TD
    Start([👨‍💻 Petugas]) --> Dashboard["📊 Dashboard"]
    Dashboard --> ViewQueue["📋 Lihat Queue Pengembalian"]
    
    ViewQueue --> QueueList["📑 Daftar Buku Kembali"]
    QueueList --> Select["Pilih Peminjaman"]
    
    Select --> ScanBarcode["📱 Scan Barcode/QR"]
    ScanBarcode --> Validate{"Barcode<br/>Cocok?"}
    
    Validate -->|Tidak| RescanBarcode["❌ Tidak Cocok<br/>Scan Ulang"]
    RescanBarcode --> ScanBarcode
    
    Validate -->|Ya| BookInfo["✓ Buku Terverifikasi"]
    BookInfo --> InputReturnDate["📅 Input Tanggal Kembali"]
    
    InputReturnDate --> CalcDays["🧮 Hitung Hari Peminjaman"]
    CalcDays --> CheckDeadline{"Tepat<br/>Waktu?"}
    
    CheckDeadline -->|Ya| OnTime["✓ Tepat Waktu<br/>Tidak Ada Denda"]
    CheckDeadline -->|Tidak| Late["⚠️ Terlambat"]
    
    Late --> CalcFine["🧮 Hitung Denda<br/>Rp 50.000/hari"]
    CalcFine --> InputFine["💰 Input Jumlah Denda"]
    
    OnTime --> RecordData["💾 Catat Pengembalian"]
    InputFine --> RecordData
    
    RecordData --> UpdateInventory["📦 Update Stok Buku"]
    UpdateInventory --> PrintReceipt["🖨️ Cetak Bukti"]
    
    PrintReceipt --> GiveReceipt["✋ Serahkan ke User"]
    GiveReceipt --> MarkDone["✅ Tandai Selesai"]
    
    MarkDone --> NextQueue{"Ada Queue<br/>Berikutnya?"}
    
    NextQueue -->|Ya| QueueList
    NextQueue -->|Tidak| EndShift["🏁 Akhir Shift"]
    
    EndShift --> GenerateReport["📊 Generate Laporan<br/>Pengembalian"]
    GenerateReport --> SubmitReport["📤 Kirim ke Admin"]
    SubmitReport --> End(["✓ Selesai"])
    
    style Start fill:#F8BBD0
    style OnTime fill:#90EE90
    style Late fill:#FF6B6B
    style BookInfo fill:#87CEEB
    style MarkDone fill:#90EE90
    style End fill:#90EE90
    style PrintReceipt fill:#90EE90
```

---

## 🔟 ERD (ENTITY RELATIONSHIP DIAGRAM)

```mermaid
erDiagram
    USERS ||--o{ PEMINJAMAN : has
    USERS ||--o{ ULASAN : writes
    USERS ||--o{ KATEGORI_FAVORIT : marks
    USERS ||--o{ LIKE_ULASAN : gives
    USERS ||--o{ RIWAYAT_BACAS : has
    USERS ||--o{ SESSIONS : creates
    
    BUKU ||--o{ PEMINJAMAN : borrowed_through
    BUKU ||--o{ ULASAN : reviews
    BUKU ||--o{ RIWAYAT_BACAS : read_on
    
    KATEGORI ||--o{ BUKU : contains
    KATEGORI ||--o{ KATEGORI_FAVORIT : assigned_to
    
    ULASAN ||--o{ LIKE_ULASAN : receives
    ULASAN ||--o{ ULASAN : replies_to
    
    USERS {
        int id PK
        string name
        string email UK
        string password
        string phone
        enum role "user, admin, petugas"
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }
    
    BUKU {
        int id PK
        int kategori_id FK
        string judul
        string pengarang
        text deskripsi
        int tahun_terbit
        string file_pdf
        timestamp created_at
        timestamp updated_at
    }
    
    KATEGORI {
        int id PK
        string nama
        text deskripsi
        string foto
        timestamp created_at
        timestamp updated_at
    }
    
    PEMINJAMAN {
        int id PK
        int user_id FK
        int buku_id FK
        date tanggal_pinjam
        date tanggal_kembali
        enum status "menunggu, dipinjam, dikembalikan, ditolak"
        decimal denda "10,2"
        string kode
        timestamp created_at
        timestamp updated_at
    }
    
    ULASAN {
        int id PK
        int buku_id FK
        int user_id FK
        int rating "1-5"
        text text
        int likes_count
        int parent_id FK
        timestamp created_at
        timestamp updated_at
    }
    
    KATEGORI_FAVORIT {
        int id PK
        int user_id FK
        int kategori_id FK
        timestamp created_at
    }
    
    LIKE_ULASAN {
        int id PK
        int ulasan_id FK
        int user_id FK
        timestamp created_at
    }
    
    SESSIONS {
        string id PK
        int user_id FK
        string ip_address
        text user_agent
        longtext payload
        int last_activity
    }
    
    RIWAYAT_BACAS {
        int id PK
        int user_id FK
        int buku_id FK
        int page
        timestamp created_at
        timestamp updated_at
    }
```

---

## 📋 SEQUENCE DIAGRAM - Alur Peminjaman Lengkap

```mermaid
sequenceDiagram
    participant U as 👤 User
    participant UI as 🖥️ UI
    participant API as 🔌 API
    participant DB as 💾 Database
    participant Admin as 👨‍💼 Admin
    participant Petugas as 👨‍💻 Petugas
    
    U->>UI: 1. Browse Buku & Klik Pinjam
    UI->>UI: 2. Modal Popup Muncul
    U->>UI: 3. Pilih Durasi
    UI->>API: 4. POST /peminjaman/store
    
    API->>DB: 5. Create Peminjaman<br/>Status: Menunggu
    DB-->>API: 6. Record Created (ID: 25)
    API-->>UI: 7. Success Response
    UI-->>U: 8. Show Confirmation
    
    U->>UI: 9. Lihat Riwayat Peminjaman
    UI-->>U: 10. Status: ⏳ Menunggu
    
    Admin->>UI: 11. Login & Buka Panel
    UI->>API: 12. GET /admin/peminjaman
    API->>DB: 13. Fetch All Peminjaman
    DB-->>API: 14. Return Data
    API-->>UI: 15. Display List
    Admin->>UI: 16. Review & Klik Approve
    
    UI->>API: 17. POST /admin/peminjaman/25/approve
    API->>DB: 18. Generate Kode PJ-XXXXX
    DB->>DB: 19. Update Status: Dipinjam
    DB-->>API: 20. Success
    API-->>UI: 21. Return Kode
    UI-->>Admin: 22. Show Success
    
    UI-->>U: 23. Notifikasi: Approved ✅
    U->>UI: 24. Refresh Riwayat
    UI-->>U: 25. Status: 📖 Dipinjam<br/>Kode: PJ-XXXXX
    
    U->>U: 26. Baca Buku
    U->>UI: 27. Input Pengembalian
    UI->>API: 28. POST /pengembalian
    API->>DB: 29. Create Return Request
    DB-->>API: 30. Created
    API-->>UI: 31. Success
    
    Petugas->>UI: 32. Login & Buka Queue
    UI->>API: 33. GET /pengembalian/queue
    API-->>UI: 34. Display Queue
    
    Petugas->>UI: 35. Scan Barcode & Process
    UI->>API: 36. POST /pengembalian/process
    API->>DB: 37. Calculate Fine
    DB->>DB: 38. Update Status: Dikembalikan
    DB-->>API: 39. Return Fine Amount
    API-->>UI: 40. Print Receipt
    Petugas->>Petugas: 41. Print & Give to User
    
    UI-->>U: 42. Status: ✅ Dikembalikan<br/>Fine: Rp 0 / Rp 50.000

```

---

## 📊 STATE DIAGRAM - Status Peminjaman

```mermaid
stateDiagram-v2
    [*] --> Menunggu: User Pinjam Buku
    
    Menunggu --> Dipinjam: Admin Approve
    Menunggu --> Ditolak: Admin Reject
    
    Dipinjam --> Dikembalikan: Petugas Proses<br/>Pengembalian
    
    Dikembalikan --> Selesai: Tidak Ada Denda
    Dikembalikan --> Denda: Ada Denda
    
    Denda --> Selesai: User Bayar
    
    Ditolak --> [*]: Selesai
    Selesai --> [*]: Selesai
    
    Menunggu -->|Notifikasi| Admin
    Dipinjam -->|Timer Countdown| User
    Dikembalikan -->|Bukti Print| User
    
    style Menunggu fill:#FFD700
    style Dipinjam fill:#87CEEB
    style Dikembalikan fill:#90EE90
    style Denda fill:#FF6B6B
    style Ditolak fill:#FF6B6B
    style Selesai fill:#90EE90
```

---

## ✅ TABEL SUMMARY - Aktor & Permissions

| Aktor | Use Case | Role | Status |
|-------|----------|------|--------|
| **USER** | Lihat Daftar Buku | Browsing | ✅ |
| | Tambah Favorit | Personalisasi | ✅ |
| | Pinjam Buku | Core Feature | ✅ |
| | Lihat Riwayat | Tracking | ✅ |
| | Lihat Kode Peminjaman | Identification | ✅ |
| | Lihat Countdown | Awareness | ✅ |
| **ADMIN** | Approve Peminjaman | Approval | ✅ |
| | Reject Peminjaman | Control | ✅ |
| | Proses Pengembalian | Management | ✅ |
| | Hitung Denda | Calculation | ✅ |
| | Kelola Buku | Master Data | ✅ |
| | Kelola User | Master Data | ✅ |
| | Kelola Petugas | Delegation | ✅ |
| | Kelola Kategori | Master Data | ✅ |
| | Lihat Dashboard | Analytics | ✅ |
| **PETUGAS** | Proses Pengembalian | Execution | ✅ |
| | Input Denda | Recording | ✅ |
| | Lihat Queue Pengembalian | Monitoring | ✅ |

---

## 🎯 KEY FLOWS SUMMARY

| Proses | Step Count | Aktor Utama | Status |
|--------|-----------|-------------|--------|
| Peminjaman Buku | 8 langkah | User → Admin | ✅ Complete |
| Persetujuan Admin | 5 langkah | Admin | ✅ Complete |
| Pengembalian Buku | 9 langkah | Petugas → User | ✅ Complete |
| Perhitungan Denda | 3 langkah | System → Petugas | ✅ Complete |
| Master Data Management | 4 langkah | Admin | ✅ Complete |

---

**Created:** 24 February 2026  
**Version:** 1.0 - Complete  
**Status:** ✅ All Diagrams Ready
