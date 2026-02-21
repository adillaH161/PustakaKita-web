# 🚀 CARA MENJALANKAN ADMIN PANEL

## ⚡ QUICK START (3 LANGKAH)

### Step 1: Buka Terminal/PowerShell
```powershell
cd c:\xampp\htdocs\aplikasi-digital
```

### Step 2: Jalankan Laravel Development Server
```bash
php artisan serve
```

Output akan terlihat seperti:
```
   INFO  Server running on [http://127.0.0.1:8000]
```

### Step 3: Buka Browser dan Ke URL
```
http://localhost:8000/admin-login
```

✅ **SELESAI! Halaman login admin sudah muncul!**

---

## 📝 DETAIL LANGKAH-LANGKAH

### Prasyarat
Pastikan sudah:
- ✅ PHP 8.0+ terinstall
- ✅ MySQL/MariaDB berjalan (XAMPP running)
- ✅ Composer terinstall
- ✅ File .env sudah ada dan benar

---

### LANGKAH 1: BUKA TERMINAL

#### Opsi A: Command Prompt/PowerShell
```powershell
# Buka Command Prompt atau PowerShell
# Atau tekan: Windows Key + R, ketik: powershell, Enter

cd c:\xampp\htdocs\aplikasi-digital
```

#### Opsi B: Dari VS Code
```
Ctrl + ` (backtick)
# atau
Terminal → New Terminal
```

---

### LANGKAH 2: JALANKAN PHP SERVER

```bash
php artisan serve
```

**Output yang akan terlihat:**
```
   INFO  Server running on [http://127.0.0.1:8000]

   Press Ctrl+C to quit
```

🎯 **Jangan ditutup terminal ini! Biarkan terus running**

---

### LANGKAH 3: BUKA BROWSER

**Pilih salah satu:**

#### Opsi 1: URL Admin Login
```
http://localhost:8000/admin-login
```
✨ Halaman login dengan animasi akan muncul!

#### Opsi 2: User Login Dulu (Redirect ke Admin)
```
http://localhost:8000/login
```
- Login dengan admin account
- Otomatis redirect ke `/admin` dashboard

#### Opsi 3: Langsung ke Dashboard
```
http://localhost:8000/admin
```
- Jika sudah login, akan masuk
- Jika belum, redirect ke login

---

## 🔑 LOGIN CREDENTIALS

Setelah halaman login muncul, masukkan:

```
📧 Email:    admin@pustakakita.com
🔑 Password: password123
```

Kemudian klik tombol **"MASUK"**

✅ Dashboard admin akan muncul dengan animasi indah!

---

## 📊 URL-URL YANG BISA DIAKSES

| URL | Tujuan |
|-----|--------|
| `http://localhost:8000/admin-login` | Admin Login Page |
| `http://localhost:8000/admin` | Admin Dashboard |
| `http://localhost:8000/admin/users` | Manajemen Pengguna |
| `http://localhost:8000/admin/books` | Manajemen Buku |
| `http://localhost:8000/admin/borrowings` | Manajemen Peminjaman |
| `http://localhost:8000/admin/reviews` | Manajemen Ulasan |
| `http://localhost:8000/login` | User Login |
| `http://localhost:8000/` | Landing Page |

---

## ⚠️ JIKA ADA MASALAH

### ❌ Port 8000 sudah digunakan?

Gunakan port lain:
```bash
php artisan serve --port=8001
```

Akses dengan:
```
http://localhost:8001/admin-login
```

---

### ❌ Error "SQLSTATE[HY000]: General error"

**Solusi:**
```bash
# Pastikan database connected
php artisan migrate

# Atau jika sudah ada tabel:
php artisan tinker
# Pastikan role column ada di users table
```

---

### ❌ Halaman login tidak muncul / 404 error

**Solusi:**
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Cek routes
php artisan route:list | grep admin
```

---

### ❌ Login tidak berhasil

**Cek:**
1. Email dan password benar: `admin@pustakakita.com` / `password123`
2. Database sudah punya admin user
3. Clear browser cache (Ctrl+Shift+Del)

**Verifikasi admin user ada:**
```bash
php artisan tinker

# Ketik ini:
\App\Models\User::where('role', 'admin')->get()
```

---

### ❌ Animasi tidak jalan

**Solusi:**
1. Refresh browser (F5)
2. Clear cache (Ctrl+Shift+Del)
3. Buka di browser lain (Chrome/Firefox)
4. Cek console (F12 → Console)

---

### ❌ Logo tidak muncul

**Pastikan file ada:**
- `public/images/logo.png` harus ada

**Atau hardcode path:**
```php
// Di view, ganti:
{{ asset('images/logo.png') }}

// Dengan:
/images/logo.png
```

---

## 🛑 CARA MENGHENTIKAN SERVER

Tekan di terminal:
```
Ctrl + C
```

Akan muncul:
```
Terminate batch job (Y/N)? Y
```

Ketik `Y` dan Enter.

✅ Server berhenti.

---

## 🔄 RESTART SERVER

Jika perlu restart:

**Opsi 1:**
```bash
# Stop dengan Ctrl+C, lalu jalankan lagi:
php artisan serve
```

**Opsi 2:**
```bash
# Jalankan di port berbeda:
php artisan serve --port=8001
```

---

## 💾 PASTIKAN DATABASE SETUP

Sebelum jalankan, pastikan `.env` sudah benar:

**File:** `.env`
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpus_db
DB_USERNAME=root
DB_PASSWORD=
```

**Lalu jalankan:**
```bash
php artisan migrate
```

---

## 🎯 FULL SETUP DARI AWAL (Jika Belum Pernah)

Jika ini first-time setup, jalankan dalam urutan:

```bash
# 1. Navigate ke folder project
cd c:\xampp\htdocs\aplikasi-digital

# 2. Install dependencies (jika belum)
composer install

# 3. Copy .env jika belum ada
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Jalankan migrations
php artisan migrate

# 6. Buat admin user (optional, sudah ada)
php artisan db:seed --class=CreateAdminUser

# 7. Jalankan server
php artisan serve

# 8. Buka browser ke http://localhost:8000/admin-login
```

---

## 📱 DEVELOPMENT TIPS

### Hot Reload (Auto Refresh)
Laravel otomatis reload jika ada perubahan file. Cukup refresh browser.

### Debugging dengan Tinker
```bash
php artisan tinker

# Di tinker, bisa jalankan command PHP:
\App\Models\User::all()
DB::table('users')->get()
```

### Lihat Logs
```bash
# Real-time logs
tail -f storage/logs/laravel.log

# Atau di VS Code:
Ctrl+Shift+U (Output panel)
```

---

## ✅ CHECKLIST SEBELUM JALANKAN

- ✅ XAMPP sudah running (Apache + MySQL)
- ✅ `.env` sudah configured dengan DB yang benar
- ✅ Database `perpus_db` sudah dibuat
- ✅ Migrations sudah dijalankan (`php artisan migrate`)
- ✅ Admin user sudah ada di database
- ✅ Terminal sudah di folder project

---

## 🚀 SETELAH SERVER BERJALAN

1. **Buka browser:**
   ```
   http://localhost:8000/admin-login
   ```

2. **Login dengan:**
   ```
   Email:    admin@pustakakita.com
   Password: password123
   ```

3. **Lihat Dashboard Admin** dengan animasi ✨

4. **Explore menu:**
   - Dashboard (statistics & overview)
   - Pengguna (user management)
   - Buku (book management)
   - Peminjaman (borrowing management)
   - Ulasan (reviews management)

---

## 💡 QUICK COMMANDS

```bash
# Lihat routes
php artisan route:list

# Lihat routes admin saja
php artisan route:list | grep admin

# Clear semua cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Buat admin user baru
php artisan db:seed --class=CreateAdminUser

# Reset database (HATI-HATI!)
php artisan migrate:refresh

# Jalankan server di port custom
php artisan serve --port=3000
```

---

## 🎉 SELESAI!

Sekarang Anda siap:
1. ✅ Run server
2. ✅ Akses admin login
3. ✅ Login dengan admin account
4. ✅ Lihat dashboard yang indah
5. ✅ Explore admin panel

**Enjoy! 🚀**

---

**Created:** January 24, 2026  
**Framework:** Laravel 11  
**Status:** Ready to Run!
