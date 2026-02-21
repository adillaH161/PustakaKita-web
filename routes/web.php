<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamanController;

// AUTH ROUTES
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/admin-login-process', [AuthController::class, 'loginAdmin'])->name('auth.loginAdmin');
Route::post('/petugas-login-process', [AuthController::class, 'loginPetugas'])->name('auth.loginPetugas');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// SEARCH API
Route::get('/api/search-books', [BukuController::class, 'searchBooks'])->name('api.searchBooks');
Route::get('/api/get-favorites', [BukuController::class, 'getFavorites'])->name('api.getFavorites');

// DIAGNOSTIC API - For testing (remove in production)
Route::get('/api/diagnostic/users-data', [AdminController::class, 'getUsersDataDiagnostic'])->name('api.diagnostic.usersData');

// SEARCH RESULTS PAGE
Route::get('/search', [BukuController::class, 'search'])->name('search');

// HOME PAGE
Route::get('/home', [HomeController::class, 'index'])->name('home');

// LANDING PAGE (HALAMAN PERTAMA)
Route::get('/', function () {
    // Jika user sudah login
    if (Auth::check()) {
        // Admin ke dashboard admin
        if (Auth::user()->role === 'admin') {
            return redirect('/admin');
        }
        // User/petugas ke user dashboard
        return redirect()->route('index');
    }
    // User belum login, tampilkan landing page
    return view('user.landing');
})->name('landing');

// USER DASHBOARD (Accessible to all users - logged in or not)
Route::get('/index', [HomeController::class, 'index'])->name('index');

// BUKU ROUTES
Route::get('/buku/{id}', [BukuController::class, 'detail'])->name('buku.detail');
Route::get('/buku/{id}/baca', [BukuController::class, 'read'])->name('buku.read');
Route::get('/api/buku/{id}/chapter/{pageNumber}', [BukuController::class, 'getChapterContent'])->name('api.chapter.content');
Route::get('/kategori-list', [HomeController::class, 'allKategori'])->name('kategori.list');
Route::get('/kategori/{kategoriId}', [HomeController::class, 'kategoriBuku'])->name('kategori.buku');
Route::get('/favorit', [BukuController::class, 'favorit'])->name('buku.favorit');
Route::post('/buku/toggle-like', [BukuController::class, 'toggleLike'])->name('buku.toggleLike');
Route::post('/buku/{id}/ulasan', [BukuController::class, 'tambahUlasan'])->name('buku.ulasan');
Route::post('/buku/{id}/pinjam', [BukuController::class, 'pinjam'])->name('buku.pinjam');
Route::post('/ulasan/{id}/like', [BukuController::class, 'toggleLikeUlasan'])->name('ulasan.like');
Route::post('/ulasan/{id}/reply', [BukuController::class, 'replyUlasan'])->name('ulasan.reply');
Route::post('/ulasan/{id}/edit', [BukuController::class, 'editUlasan'])->name('ulasan.edit');
Route::post('/ulasan/{id}/delete', [BukuController::class, 'deleteUlasan'])->name('ulasan.delete');
Route::delete('/ulasan/{id}', [BukuController::class, 'deleteUlasan'])->name('ulasan.delete');

// TEST ROUTE - Set dummy favorites
Route::get('/test-set-favorites', function () {
    session(['favorite_books' => [1, 2, 3, 4, 5, 6]]);
    return redirect()->route('buku.favorit')->with('message', 'Dummy favorites sudah diatur');
});

// USER ROUTES (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/buku-saya', [UserController::class, 'bukuSaya'])->name('user.buku-saya');
    Route::get('/riwayat-baca', [UserController::class, 'riwayatBaca'])->name('user.riwayat-baca');
    Route::delete('/riwayat-baca/{id}', [UserController::class, 'deleteRiwayatBaca'])->name('user.riwayat-baca.delete');
    Route::get('/pengaturan', [UserController::class, 'pengaturan'])->name('user.pengaturan');
    Route::post('/pengaturan/update-profile', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::post('/pengaturan/update-password', [UserController::class, 'updatePassword'])->name('user.updatePassword');
    Route::get('/riwayat-peminjaman', [UserController::class, 'riwayatPeminjaman'])->name('user.riwayat-peminjaman');
    Route::get('/peminjaman-buku', [UserController::class, 'peminjamanBuku'])->name('user.peminjaman-buku');
    Route::post('/peminjaman/store', [UserController::class, 'storePeminjaman'])->name('user.peminjaman-store');
    Route::post('/peminjaman/{id}/kembalikan', [UserController::class, 'kembalikanBuku'])->name('user.kembalikan-buku');
});

Route::get('/login', function () {
    return view('user.login');
})->name('login')->middleware('guest');

Route::get('/register', function () {
    return view('user.register');
})->name('register')->middleware('guest');

// ADMIN LOGIN ROUTE - Hanya untuk guest atau admin yang sudah login
Route::get('/admin-login', function () {
    \Log::info('🔐 ADMIN LOGIN PAGE ACCESSED');
    
    // Jika sudah login
    if (Auth::check()) {
        $user = Auth::user();
        \Log::info('User sudah login', ['email' => $user->email, 'role' => $user->role]);
        
        // Hanya admin yang bisa akses admin login page
        if ($user->role === 'admin') {
            return redirect('/admin');
        }
        
        // Non-admin tidak bisa akses halaman admin login
        Auth::logout();
        return redirect()->route('login')->with('error', 'Halaman admin hanya untuk admin');
    }
    
    return view('admin.login');
})->name('admin.login');

// PETUGAS LOGIN ROUTE
Route::get('/petugas-login', function () {
    \Log::info('🔐 PETUGAS LOGIN PAGE ACCESSED');
    
    // Jika sudah login
    if (Auth::check()) {
        $user = Auth::user();
        \Log::info('User sudah login', ['email' => $user->email, 'role' => $user->role]);
        
        // Petugas dan admin langsung ke dashboard petugas
        if ($user->role === 'petugas' || $user->role === 'admin') {
            return redirect('/petugas');
        }
        
        // User biasa ke index
        return redirect('/index');
    }
    
    // Jika belum login, tampilkan halaman login petugas
    return view('petugas.login');
})->name('petugas.login');

// PETUGAS ROUTES (Protected with auth and petugas check)
Route::middleware(['auth', 'petugas'])->group(function () {
    // Alias for /petugas redirect to /petugas/
    Route::get('/petugas', function () {
        return redirect('/petugas/');
    });
    
    Route::prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/', [PetugasController::class, 'dashboard'])->name('dashboard');
        Route::get('/peminjaman', [PetugasController::class, 'peminjaman'])->name('peminjaman');
        Route::get('/pengembalian', [PetugasController::class, 'pengembalian'])->name('pengembalian');
        Route::get('/users', [PetugasController::class, 'users'])->name('users');
        Route::get('/upload-buku', [PetugasController::class, 'uploadBuku'])->name('upload-buku');
        Route::post('/upload-buku', [PetugasController::class, 'storeBuku'])->name('store-buku');
        Route::post('/buku/{id}/upload-cover', [PetugasController::class, 'uploadCover'])->name('upload-cover');
    });
});

// ADMIN ROUTES (Protected with auth and admin check)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/add', [AdminController::class, 'addUser'])->name('addUser');
    Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('updateUser');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('deleteUser');
    
    // API - Get users data (untuk auto-sync)
    Route::get('/api/users-data', [AdminController::class, 'getUsersData'])->name('api.usersData');
    
    // Books Management
    Route::get('/buku', [AdminController::class, 'bukuList'])->name('buku');
    Route::get('/buku/test-upload', function() { return view('admin.test_upload_simple'); })->name('buku.testUpload');
    Route::post('/buku/add', [AdminController::class, 'addBuku'])->name('addBuku');
    Route::put('/buku/{id}', [AdminController::class, 'updateBuku'])->name('updateBuku');
    Route::delete('/buku/{id}', [AdminController::class, 'deleteBuku'])->name('deleteBuku');
    
    // Chapter Management
    Route::get('/buku/{bukuId}/chapters/edit', [AdminController::class, 'editChapters'])->name('chapter.edit');
    Route::post('/buku/{bukuId}/chapters', [AdminController::class, 'storeChapter'])->name('chapter.store');
    Route::post('/buku/{bukuId}/chapters/upload', [AdminController::class, 'uploadStoryFile'])->name('chapter.upload');
    Route::put('/chapter/{chapterId}', [AdminController::class, 'updateChapter'])->name('chapter.update');
    Route::delete('/chapter/{chapterId}', [AdminController::class, 'deleteChapter'])->name('chapter.delete');
    
    // Category Management
    Route::get('/kategori', [AdminController::class, 'kategoriList'])->name('kategori');
    Route::get('/kategori/create', [AdminController::class, 'createKategori'])->name('kategori.create');
    Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');
    Route::get('/kategori/{id}/edit', [AdminController::class, 'editKategori'])->name('kategori.edit');
    Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'deleteKategori'])->name('kategori.delete');
    
    // Staff Management
    Route::get('/petugas', [AdminController::class, 'petugasList'])->name('petugas');
    Route::post('/petugas/add', [AdminController::class, 'addPetugas'])->name('addPetugas');
    Route::put('/petugas/{id}', [AdminController::class, 'updatePetugas'])->name('updatePetugas');
    Route::delete('/petugas/{id}', [AdminController::class, 'deletePetugas'])->name('deletePetugas');
    
    // Borrowings Management
    Route::get('/peminjaman', [AdminController::class, 'peminjamanList'])->name('peminjaman');
    Route::post('/peminjaman/{id}/approve', [AdminController::class, 'approvePeminjaman'])->name('approvePeminjaman');
    Route::post('/peminjaman/{id}/reject', [AdminController::class, 'rejectPeminjaman'])->name('rejectPeminjaman');
    
    // Returns Management
    Route::get('/pengembalian', [AdminController::class, 'pengembalianList'])->name('pengembalian');
    Route::post('/pengembalian/{id}/approve', [AdminController::class, 'approvePengembalian'])->name('approvePengembalian');
    
    // Reviews Management
    Route::get('/ulasan', [AdminController::class, 'ulasanList'])->name('ulasan');
    Route::delete('/ulasan/{id}', [AdminController::class, 'deleteUlasan'])->name('deleteUlasan');
    
    // Reports
    Route::get('/laporan', [AdminController::class, 'laporanStatistik'])->name('laporan');
});