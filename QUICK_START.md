# ⚡ QUICK START - 3 LANGKAH MENJALANKAN ADMIN PANEL

```
╔═══════════════════════════════════════════════════════════╗
║          🚀 ADMIN PANEL - GET RUNNING IN 60 SECONDS      ║
╚═══════════════════════════════════════════════════════════╝
```

---

## 📍 STEP 1: BUKA TERMINAL

**Klik kombinasi keyboard ini:**

```
Windows + R
```

Ketik:
```
powershell
```

Tekan Enter.

Atau buka Terminal di VS Code:
```
Ctrl + `
```

---

## 📂 STEP 2: NAVIGATE KE FOLDER PROJECT

Copy-paste command ini di terminal:

```powershell
cd c:\xampp\htdocs\aplikasi-digital
```

Tekan Enter.

---

## ⚙️ STEP 3: JALANKAN SERVER

Copy-paste command ini:

```bash
php artisan serve
```

Tekan Enter.

**Tunggu sampai muncul:**
```
   INFO  Server running on [http://127.0.0.1:8000]
   Press Ctrl+C to quit
```

✅ **SERVER BERJALAN!**

---

## 🌐 STEP 4: BUKA BROWSER

**Copy URL ini dan paste di browser:**

```
http://localhost:8000/admin-login
```

Tekan Enter.

✨ **Halaman Login Admin akan muncul!**

---

## 🔑 STEP 5: LOGIN

**Masukkan:**

```
📧 Email:    admin@pustakakita.com
🔑 Password: password123
```

**Klik tombol "MASUK"**

✅ **SELAMAT! Anda di Dashboard Admin!** 🎉

---

## 📊 DASHBOARD YANG AKAN ANDA LIHAT

```
┌─────────────────────────────────────────────────┐
│         🎨 ADMIN DASHBOARD DENGAN ANIMASI      │
├─────────────────────────────────────────────────┤
│                                                  │
│  📊 Total Pengguna       │ 1,234              │
│  📚 Total Buku           │ 567                │
│  📋 Peminjaman Aktif     │ 89                 │
│  ✅ Pengembalian Bulan   │ 234                │
│                                                  │
├─────────────────────────────────────────────────┤
│  Sidebar Menu:                                  │
│  ├─ 🏠 Dashboard                               │
│  ├─ 👥 Pengguna                                │
│  ├─ 📚 Buku                                    │
│  ├─ 📋 Peminjaman                              │
│  ├─ ⭐ Ulasan                                   │
│  └─ 🚪 Logout                                  │
└─────────────────────────────────────────────────┘
```

---

## 🎯 YANG AKAN TERJADI

```
Step 1: Terminal
   ↓
Step 2: Navigate folder
   ↓
Step 3: php artisan serve
   ↓
Step 4: Browser http://localhost:8000/admin-login
   ↓
Step 5: Login dengan admin@pustakakita.com
   ↓
✨ Dashboard Admin muncul dengan animasi! ✨
```

---

## ⚠️ JIKA TIDAK BERHASIL

### ❌ Port 8000 sudah dipakai?
```bash
php artisan serve --port=8001
# Akses: http://localhost:8001/admin-login
```

### ❌ Error database?
```bash
php artisan migrate
# Lalu jalankan serve lagi
```

### ❌ Halaman tidak muncul?
```bash
php artisan route:clear
php artisan cache:clear
# Refresh browser
```

### ❌ Login tidak berhasil?
```bash
# Verifikasi admin user ada:
php artisan tinker
\App\Models\User::where('role','admin')->first()
```

---

## ✋ MENGHENTIKAN SERVER

Di terminal, tekan:

```
Ctrl + C
```

Ketik `Y` dan Enter.

✅ Server berhenti.

---

## 🔄 RESTART SERVER

Jika perlu restart:

```bash
# Tekan Ctrl+C
Ctrl + C

# Jalankan lagi
php artisan serve
```

---

## 📱 FITUR YANG BISA DICEK

Setelah login, cek:

- ✨ **Animasi** - Lihat smooth animations di setiap elemen
- 📊 **Statistics** - 4 cards dengan data
- 👥 **Users Menu** - Buka `/admin/users`
- 📚 **Books Menu** - Buka `/admin/books`
- 📋 **Borrowings** - Buka `/admin/borrowings`
- ⭐ **Reviews** - Buka `/admin/reviews`
- 🚪 **Logout** - Test logout button

---

## 💡 TIPS

1. **Jangan tutup terminal** - Server harus tetap berjalan
2. **Refresh browser sering** - Untuk lihat perubahan
3. **DevTools (F12)** - Check console untuk errors
4. **Ctrl+Shift+Del** - Clear cache jika perlu

---

## 🎯 FINAL CHECKLIST

- ✅ Terminal buka
- ✅ Navigasi ke folder project
- ✅ Jalankan `php artisan serve`
- ✅ Akses `http://localhost:8000/admin-login`
- ✅ Login dengan `admin@pustakakita.com` / `password123`
- ✅ Lihat dashboard dengan animasi

---

```
╔═══════════════════════════════════════════════════════════╗
║                    ✅ READY TO GO!                        ║
║                                                            ║
║     Buka terminal, run php artisan serve,                ║
║     Buka browser ke http://localhost:8000/admin-login    ║
╚═══════════════════════════════════════════════════════════╝
```

**Selamat! Admin Panel Anda sudah siap!** 🚀✨

Untuk info lebih detail, baca file: `CARA_MENJALANKAN.md`
