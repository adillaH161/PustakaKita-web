# Quick Reference - Peminjaman Buku Feature

## 🚀 Quick Start

```bash
# 1. Database harus up-to-date
php artisan migrate

# 2. Test routes
php artisan route:list | grep peminjaman

# 3. Open pages
GET /peminjaman-buku (Halaman pinjam)
GET /riwayat-peminjaman (Halaman riwayat)
GET /admin/peminjaman (Admin dashboard peminjaman)
```

## 📂 File Structure

```
resources/views/peminjaman/
├── buku-list.blade.php ................. Halaman pinjam buku
└── user-history.blade.php ............. Halaman riwayat peminjaman

app/Http/Controllers/
├── UserController.php ................. peminjamanBuku(), storePeminjaman()
├── AdminController.php ................ approvePeminjaman(), rejectPeminjaman()
└── (existing files)

app/Models/
└── Peminjaman.php ..................... calculateDenda(), getDaysLeft(), isOverdue()

routes/
└── web.php ............................ peminjaman routes

database/
└── migrations/
    └── *create_peminjaman_table.php ... (existing)
```

## 🔄 Request/Response Flow

### 1. Halaman Pinjam Buku
```
GET /peminjaman-buku
↓
UserController::peminjamanBuku()
↓
$buku = Buku::with('kategori')->get()
↓
view('peminjaman.buku-list', compact('buku'))
```

### 2. Submit Peminjaman
```
POST /peminjaman/store
Body: { buku_id: 1, durasi: 7 }
↓
UserController::storePeminjaman()
↓
Validasi, Create Peminjaman record
↓
response()->json(['success' => true])
```

### 3. Admin Approve
```
POST /admin/peminjaman/{id}/approve
↓
AdminController::approvePeminjaman()
↓
Generate kode: 'PJ-' . uniqid()
Update status: 'dipinjam'
↓
response()->json(['success' => true, 'kode' => 'PJ-XXXXX'])
```

### 4. Halaman Riwayat
```
GET /riwayat-peminjaman
↓
UserController::riwayatPeminjaman()
↓
$peminjaman = Peminjaman::where('user_id', Auth::id())->paginate(10)
$menungguCount = Peminjaman::where(...)->count()
$dipinjamCount = Peminjaman::where(...)->count()
... (dsb)
↓
view('peminjaman.user-history', compact(...))
```

## 💾 Database Schema

```sql
CREATE TABLE peminjaman (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    buku_id BIGINT UNSIGNED NOT NULL,
    tanggal_pinjam DATETIME NOT NULL,
    tanggal_kembali DATETIME NOT NULL,
    tanggal_kembali_aktual DATETIME NULL,
    status ENUM('menunggu', 'dipinjam', 'dikembalikan', 'ditolak') DEFAULT 'menunggu',
    kode VARCHAR(50) UNIQUE NULL,
    denda INTEGER DEFAULT 0,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE,
    INDEX (user_id),
    INDEX (buku_id),
    INDEX (status),
    UNIQUE (kode)
);
```

## 🔧 Key Methods

### Peminjaman Model

```php
// Hitung denda berdasarkan keterlambatan
$denda = $peminjaman->calculateDenda(); // Returns int (Rp)

// Hitung sisa hari (negative jika terlambat)
$daysLeft = $peminjaman->getDaysLeft(); // Returns int

// Cek apakah terlambat
$isLate = $peminjaman->isOverdue(); // Returns bool

// Relationships
$peminjaman->user; // User model
$peminjaman->buku; // Buku model
```

### UserController

```php
// List semua buku dengan kategori
public function peminjamanBuku()

// Store peminjaman baru
public function storePeminjaman(Request $request)
// Validates: buku_id (exists), durasi (3|7|14)
// Checks: no duplicate active borrows, max 3 books
// Returns: JSON response

// Get riwayat peminjaman user
public function riwayatPeminjaman()
// Returns: view dengan pagination, stat counts
```

### AdminController

```php
// Approve peminjaman + generate kode
public function approvePeminjaman($id)
// Updates: status='dipinjam', kode='PJ-XXXXX'
// Returns: JSON with kode

// Reject peminjaman
public function rejectPeminjaman($id)
// Updates: status='ditolak'
// Returns: JSON success
```

## 📊 Status Values

```
'menunggu'     - Menunggu persetujuan admin
'dipinjam'     - Sudah disetujui, sedang dipinjam
'dikembalikan'  - Sudah dikembalikan (selesai)
'ditolak'       - Permintaan ditolak admin
```

## 🎨 Colors & Icons

```javascript
// Status Colors
menunggu     → #FFC107 (Yellow)
dipinjam     → #1E5A3F (Dark Green)
dikembalikan → #10B981 (Light Green)
ditolak      → #EF4444 (Red)

// Icons (Font Awesome)
Menunggu      → fa-hourglass-half
Dipinjam      → fa-book-open
Dikembalikan  → fa-check-circle
Ditolak       → fa-times-circle
Denda         → fa-exclamation-triangle
Copy          → fa-copy
Countdown     → fa-clock
Calendar      → fa-calendar-check
```

## 🚨 Validation Rules

```php
// storePeminjaman validation
$request->validate([
    'buku_id' => 'required|exists:buku,id',
    'durasi'  => 'required|integer|in:3,7,14'
]);

// Additional checks
- User sudah pinjam buku yang sama (status dipinjam) → Error
- User sudah pinjam 3 buku (status dipinjam) → Error
- Admin hanya bisa approve buku dengan status 'menunggu'
```

## 🧪 Testing Commands

```php
// Check all borrowings
Peminjaman::with('user', 'buku')->get();

// Check user's active borrowings
Peminjaman::where('user_id', 1)->where('status', 'dipinjam')->get();

// Check overdue
Peminjaman::where('status', 'dipinjam')
    ->whereDate('tanggal_kembali', '<', now())
    ->get();

// Calculate denda for specific borrowing
$p = Peminjaman::find(1);
$p->calculateDenda(); // Returns Rp amount

// Generate test data
Peminjaman::create([
    'user_id' => 1,
    'buku_id' => 1,
    'tanggal_pinjam' => now(),
    'tanggal_kembali' => now()->addDays(7),
    'status' => 'menunggu'
]);
```

## 🔐 Security Checklist

- [x] Routes protected with `auth` middleware
- [x] CSRF token validation on forms
- [x] Input validation on server side
- [x] Authorization checks (only admin can approve)
- [x] Foreign key constraints in DB
- [x] Database relationships properly defined
- [x] User can only see own borrowings

## 📱 Responsive Breakpoints

```css
Mobile: max-width 768px
- Single column book grid
- Simplified card layout
- Stack footer buttons vertically

Tablet: 768px - 1024px
- 2 column grid
- Normal card layout

Desktop: 1024px+
- 4-5 column grid
- Full featured layout
```

## 🚀 Performance Tips

```php
// Always eager load relationships
Peminjaman::with('user', 'buku')->get();

// Use pagination for lists
Peminjaman::paginate(10);

// Index on frequently queried columns
- user_id
- buku_id
- status
- kode (unique)

// Cache if needed (future enhancement)
Cache::remember('peminjaman.user.' . auth()->id(), ...);
```

## 🐛 Common Issues & Solutions

**Issue: Modal tidak muncul**
- Check: Browser console for JS errors
- Check: CSS visibility & z-index
- Check: Modal HTML structure intact

**Issue: Denda tidak muncul**
- Check: tanggal_kembali <= hari ini
- Check: Peminjaman model methods imported
- Check: View calling calculateDenda() correctly

**Issue: Kode peminjaman tidak ter-generate**
- Check: Admin approve dengan status 'menunggu'
- Check: Database kode column exists
- Check: No duplicate kode (unique constraint)

**Issue: Durasi tidak menyimpan**
- Check: durasi value valid (3, 7, 14)
- Check: Form submission successful (check response)
- Check: Database tanggal_pinjam & tanggal_kembali saved

## 📞 Support Info

All documentation available in:
- `PEMINJAMAN_BUKU_DOCS.md` - Full technical docs
- `TESTING_PEMINJAMAN.md` - Test scenarios
- `RINGKASAN_PEMINJAMAN.txt` - Feature summary
- Code comments in source files

---

**Version:** 1.0  
**Last Updated:** 3 Februari 2026  
**Status:** ✅ Complete & Production Ready
