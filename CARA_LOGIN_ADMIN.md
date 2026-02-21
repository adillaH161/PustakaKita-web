# 👤 Cara Membuat & Login sebagai Admin

## 🎯 Ada 3 Cara untuk Masuk sebagai Admin

---

## **Cara 1: Menggunakan Database Seeder (RECOMMENDED - Paling Mudah)**

### Step 1: Buat Migration untuk Menambah Kolom Role

Jalankan command berikut di terminal:

```bash
php artisan make:migration add_role_to_users_table --table=users
```

Kemudian edit file migration yang baru dibuat di: `database/migrations/XXXX_XX_XX_XXXXXX_add_role_to_users_table.php`

Tambahkan kode ini di method `up()`:

```php
Schema::table('users', function (Blueprint $table) {
    $table->string('role')->default('user')->after('password');
});
```

Dan di method `down()`:

```php
Schema::table('users', function (Blueprint $table) {
    $table->dropColumn('role');
});
```

### Step 2: Jalankan Migration

```bash
php artisan migrate
```

### Step 3: Update User Model

Edit file: `app/Models/User.php`

Tambahkan `'role'` ke array `$fillable`:

```php
protected $fillable = [
    'name',
    'email',
    'password',
    'role',  // <-- Tambahkan ini
];
```

### Step 4: Buat Admin User dengan Seeder

Buat file seeder baru:

```bash
php artisan make:seeder CreateAdminUser
```

Edit file: `database/seeders/CreateAdminUser.php`

```php
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@pustakakita.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        echo "✅ Admin user berhasil dibuat!\n";
        echo "Email: admin@pustakakita.com\n";
        echo "Password: password123\n";
    }
}
```

### Step 5: Jalankan Seeder

```bash
php artisan db:seed --class=CreateAdminUser
```

✅ **Admin user berhasil dibuat!**

---

## **Cara 2: Update User Existing Menjadi Admin**

### Jika Anda Sudah Punya User Account

Jalankan command Artisan Tinker:

```bash
php artisan tinker
```

Kemudian ketik command ini:

```php
$user = User::where('email', 'nama-email-anda@example.com')->first();
$user->update(['role' => 'admin']);
```

Contoh lebih lengkap:

```php
// Cari user dengan email
$user = User::where('email', 'ahmad@example.com')->first();

// Update role ke admin
$user->update(['role' => 'admin']);

// Verifikasi
$user->refresh();
dd($user->role); // Akan menampilkan "admin"
```

Ketik `exit` untuk keluar dari Tinker.

---

## **Cara 3: Insert Direct ke Database**

### Menggunakan SQL Command

```bash
php artisan tinker
```

```php
DB::table('users')->insert([
    'name' => 'Admin PustakaKita',
    'email' => 'admin@pustakakita.com',
    'password' => Hash::make('password123'),
    'role' => 'admin',
    'created_at' => now(),
    'updated_at' => now(),
]);
```

---

## 🔐 Data Login Admin Default

Setelah mengikuti salah satu cara di atas, gunakan data berikut untuk login:

| Field | Value |
|-------|-------|
| **Email** | `admin@pustakakita.com` |
| **Password** | `password123` |
| **URL Login** | `http://localhost:8000/admin-login` |

---

## 🚀 Langkah-Langkah Login

### 1. Pastikan Sudah Ada Admin User
Cek dengan Tinker:

```bash
php artisan tinker
```

```php
User::where('role', 'admin')->get()
```

Jika ada data, berarti sudah berhasil!

### 2. Buka Browser
Masuk ke URL: `http://localhost:8000/admin-login`

### 3. Login dengan Kredensial Admin
```
Email: admin@pustakakita.com
Password: password123
```

### 4. Klik Tombol "MASUK"

✅ **Otomatis diarahkan ke Dashboard Admin!**

---

## ✨ Jika Login Berhasil, Anda Akan Melihat:

- 📊 Dashboard dengan 4 statistik card
- 👥 Menu untuk manajemen pengguna
- 📚 Menu untuk manajemen buku
- 📋 Menu untuk manajemen peminjaman
- ⭐ Menu untuk manajemen ulasan
- 🚪 Tombol logout di sidebar

---

## ⚠️ Troubleshooting

### "Kolom 'role' tidak ada di tabel users"

**Solusi:**
```bash
php artisan migrate
```

### "User berhasil login tapi tidak masuk ke admin dashboard"

**Solusi:** Cek apakah role user benar-benar 'admin'

```bash
php artisan tinker
```

```php
Auth::user(); // Jika sudah login
// Atau
User::where('email', 'admin@pustakakita.com')->first();
```

### "Login page tidak ada atau error"

**Solusi:** Cek route sudah registered

```bash
php artisan route:list | grep admin-login
```

---

## 📝 Tips Keamanan

⚠️ **PENTING:** 
- Ganti password default `password123` dengan password yang kuat!
- Jangan share email/password admin kepada siapa pun
- Untuk production, gunakan environment variables untuk credentials

Ganti password dengan command:

```bash
php artisan tinker
```

```php
$admin = User::where('email', 'admin@pustakakita.com')->first();
$admin->update(['password' => Hash::make('password-baru-yang-kuat')]);
```

---

## 🎯 Ringkasan

| Langkah | Aksi |
|---------|------|
| 1 | Buat migration untuk tambah kolom `role` |
| 2 | Jalankan `php artisan migrate` |
| 3 | Update User model tambahkan `'role'` di fillable |
| 4 | Buat admin user dengan seeder atau Tinker |
| 5 | Login di `/admin-login` dengan email & password |
| 6 | Masuk ke dashboard admin 🚀 |

---

**Status:** Ready to use  
**Framework:** Laravel 11  
**Database:** MySQL/MariaDB

Selamat! Admin panel Anda sudah siap digunakan! 🎉
