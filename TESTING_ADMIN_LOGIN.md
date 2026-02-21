# 🧪 TESTING ADMIN LOGIN - STEP BY STEP

## ✅ Perbaikan Sudah Dilakukan

Admin login telah diperbaiki dengan:
- ✅ AuthController redirect konsisten
- ✅ Admin user dibuat dengan credentials benar
- ✅ Semua validasi backend sudah verified

---

## 🎯 TEST DI BROWSER

### Step 1️⃣ - Bersihkan Cache Browser
```
Ctrl + Shift + Delete (atau Cmd + Shift + Delete untuk Mac)
```
Hapus:
- ✅ Cookies
- ✅ Cached images and files

### Step 2️⃣ - Buka Halaman Admin Login
```
http://localhost:8000/admin-login
```

**Expected:**
- Form dengan 2 field (Email & Password)
- Box dengan hint credentials
- Tombol "Masuk ke Dashboard"

### Step 3️⃣ - Masukkan Credentials
```
📧 Email:    admin@pustaka.com
🔑 Password: admin123
```

### Step 4️⃣ - Klik "Masuk ke Dashboard"

**Expected Results:**

✅ **Jika Login Berhasil:**
- URL berubah ke: `http://localhost:8000/admin`
- Page title: "Admin Dashboard"
- Muncul statistik (Total Users, Total Books, etc)
- Sidebar/menu admin visible

❌ **Jika Login Gagal:**
- Kembali ke form login
- Error message muncul di atas form
- URL tetap `/admin-login`

---

## 🔧 TROUBLESHOOTING

### Masalah 1: "Email atau password salah"
**Solusi:**
```bash
# Jalankan ini di terminal
cd c:\xampp\htdocs\aplikasi-digital
php verify_admin_fix.php
```
Admin akan dibuat ulang jika tidak ada.

### Masalah 2: Login berhasil tapi redirect salah
**Solusi:**
1. Clear Laravel cache:
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

2. Restart server (jika menggunakan `php artisan serve`)

### Masalah 3: "Hanya admin yang bisa login di halaman ini"
**Penyebab:** Role di database tidak `admin`

**Solusi:**
```bash
php artisan tinker
# Paste ini:
$admin = App\Models\User::where('email', 'admin@pustaka.com')->first();
$admin->role = 'admin';
$admin->save();
exit
```

### Masalah 4: 419 Page Expired (CSRF)
**Solusi:**
- Buka F12 → Application → Clear all cookies
- Refresh page
- Login lagi

---

## 📊 Test Checklist

| Item | Status | Notes |
|------|--------|-------|
| Admin user exists (admin@pustaka.com) | ✅ | ID: 47 |
| Password hash valid | ✅ | Verified with 'admin123' |
| Form showing | 🔄 | Test di browser |
| Login attempt works | 🔄 | Test di browser |
| Redirect to /admin | 🔄 | Test di browser |
| Dashboard loads | 🔄 | Test di browser |

---

## 📱 Command Line Testing (Alternative)

Jika ingin verify via CLI:
```bash
cd c:\xampp\htdocs\aplikasi-digital

# Test 1: Verify admin exists
php verify_admin_fix.php

# Test 2: Full login flow test
php test_admin_full.php

# Test 3: Check logs
php artisan tail
```

---

## 🎓 Important Notes

**Admin Credentials:**
- ✅ Email: `admin@pustaka.com` (bukan admin@example.com)
- ✅ Password: `admin123` (bukan admin)
- ✅ Role: `admin` (persis, case-sensitive)

**Routes:**
- Login form: `/admin-login`
- Process: POST to `/admin-login-process`
- Dashboard: `/admin` (protected by `admin` middleware)

**Session:**
- Jika tidak logged in → redirect ke `/admin-login`
- Jika non-admin login → error message
- Jika admin login → redirect ke `/admin` dashboard

---

## ✨ Success Indication

Ketika login berhasil, Anda akan melihat:

1. **Dashboard Admin Page**
   - Header dengan nama "PustakaKita" & "Admin Dashboard"
   - Statistics cards (Total Users, Books, Borrowings, etc)
   - Recent borrowings table

2. **Sidebar Menu** (jika responsive)
   - Users Manager
   - Books Manager  
   - Categories
   - Staff
   - Borrowings
   - Returns

3. **URL Bar**
   - Menunjukkan: `http://localhost:8000/admin`

---

**SEMUANYA SUDAH SIAP! Test di browser sekarang! 🚀**

*Jika ada masalah, jalankan: `php verify_admin_fix.php` dan share hasilnya*
