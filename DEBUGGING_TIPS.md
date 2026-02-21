# 🔧 Tips Debugging & Pencegahan Error

## 📋 Daftar Masalah yang Sudah Diperbaiki

### 1. ❌ Error di `riwayat-baca.blade.php`
**Masalah:** `count(): Argument #1 ($value) must be of type Countable|array, null given`

**Penyebab:** `$riwayatBaca` bisa bernilai `null` tapi di-check langsung dengan `count()` tanpa pengecekan null dulu.

**Solusi:**
```blade
<!-- ❌ SALAH -->
@if(count($riwayatBaca) > 0)

<!-- ✅ BENAR -->
@if($riwayatBaca && count($riwayatBaca) > 0)
```

---

## 🛡️ Best Practices Pencegahan Error

### 1. **Selalu Cek Variable Sebelum Menggunakan**

```blade
<!-- Template Blade -->

<!-- ❌ BAHAYA: Bisa null -->
<h1>{{ $user->name }}</h1>

<!-- ✅ AMAN: Cek dulu -->
<h1>{{ $user->name ?? 'Guest' }}</h1>

<!-- ✅ LEBIH AMAN: Cek keberadaan variable -->
@if(isset($user) && $user)
    <h1>{{ $user->name }}</h1>
@endif
```

### 2. **Untuk Count, Selalu Cek Dulu**

```blade
<!-- ❌ BAHAYA: Bisa error jika null -->
@if(count($items) > 0)

<!-- ✅ AMAN: Cek null + count -->
@if($items && count($items) > 0)

<!-- ✅ ATAU GUNAKAN: -->
@forelse($items as $item)
    <!-- render item -->
@empty
    <p>Tidak ada data</p>
@endforelse
```

### 3. **Di Controller, Selalu Return Data dengan Default**

```php
// ❌ BAHAYA: Bisa return null
public function riwayatBaca()
{
    $riwayatBaca = [];  // Kalau tidak ada data
    return view('user.riwayat-baca', ['riwayatBaca' => $riwayatBaca]);
}

// ✅ AMAN: Selalu ada nilai
public function bukuSaya()
{
    $bukuSaya = [];  // Empty array, bukan null
    return view('user.buku-saya', ['bukuSaya' => $bukuSaya]);
}

// ✅ TERBAIK: Gunakan compact dengan fallback
public function pengaturan()
{
    $user = Auth::user();
    return view('user.pengaturan', compact('user'));
}
```

### 4. **Selalu Gunakan Optional Chaining**

```php
// ❌ BAHAYA: Bisa error jika $peminjaman->buku null
echo $peminjaman->buku->judul;

// ✅ AMAN: Gunakan optional
echo $peminjaman->buku?->judul ?? 'Tidak ada judul';

// ✅ DI VIEW:
{{ $peminjaman->buku->judul ?? 'Tidak ada' }}
```

---

## 📊 Cara Monitoring Error

### 1. **Cek Log File**
```bash
# Windows PowerShell
type storage\logs\laravel.log | Select-String "ERROR" -Last 10

# Atau buka file di editor
storage/logs/laravel.log
```

### 2. **Jalankan di Development Mode**
Pastikan `.env` memiliki:
```
APP_DEBUG=true
```

### 3. **Gunakan Laravel Debugbar** (Opsional)
```bash
composer require barryvdh/laravel-debugbar --dev
```

---

## 🔍 Checklist Sebelum Deploy

- [ ] Cek semua variable di Blade dengan `??` atau `isset()`
- [ ] Cek semua `count()` dengan null check
- [ ] Cek semua relasi database bisa null
- [ ] Gunakan `@forelse` untuk loop array
- [ ] Jangan hardcode ID, gunakan dynamic route
- [ ] Validasi semua input dari user

---

## 📝 Template Error Handling yang Aman

### Blade Template Pattern

```blade
<!-- Safe Variable Rendering -->
<h1>{{ $title ?? 'Default Title' }}</h1>

<!-- Safe Collection Rendering -->
@forelse($items as $item)
    <div>{{ $item->name }}</div>
@empty
    <p>Tidak ada item</p>
@endforelse

<!-- Safe Conditional -->
@if($user?->isAdmin)
    <p>Anda admin</p>
@endif

<!-- Safe Nested Data -->
@if($post && $post->author)
    <p>Oleh: {{ $post->author->name }}</p>
@endif
```

### Controller Pattern

```php
public function show($id)
{
    $post = Post::find($id);
    
    if (!$post) {
        abort(404, 'Post tidak ditemukan');
    }
    
    return view('post.show', [
        'post' => $post,
        'comments' => $post->comments ?? [],
        'author' => $post->author,
    ]);
}
```

---

## 🚀 Tips Menghindari Error Mendadak

1. **Commit Perubahan Sebelum Test**
   - Selalu commit ke git sebelum testing besar
   - Jika ada error, bisa di-revert dengan `git revert`

2. **Test Local Sebelum Deploy**
   - Selalu test di localhost dulu
   - Cek error log setelah setiap perubahan

3. **Gunakan Try-Catch untuk Critical Code**
   ```php
   try {
       $user = User::findOrFail($id);
   } catch (ModelNotFoundException $e) {
       return back()->withError('User tidak ditemukan');
   }
   ```

4. **Log Penting untuk Debugging**
   ```php
   \Log::info('User logged in', ['user_id' => $user->id]);
   \Log::error('Error occurred', ['exception' => $exception->getMessage()]);
   ```

5. **Gunakan IDE yang Good**
   - VS Code dengan extension PHP Intelephense
   - PhpStorm (berbayar tapi sangat powerful)

---

## 🔗 Resources Bermanfaat

- [Laravel Error Handling](https://laravel.com/docs/11.x/errors)
- [Blade Template](https://laravel.com/docs/11.x/blade)
- [Laravel Collections](https://laravel.com/docs/11.x/collections)

**Perbarui dokumen ini setiap kali menemukan pattern error baru! 📌**
