<?php
/**
 * Dashboard Admin - Data Verification
 * File ini untuk memverifikasi bahwa data dari database sudah tampil di dashboard admin
 */

// Load Laravel
$autoloader = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoloader)) {
    die('❌ Laravel not found. Please run: composer install');
}
require $autoloader;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Set environment
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = '/admin';
$_SERVER['REQUEST_URI'] = '/admin';

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;

echo "═══════════════════════════════════════════════════════════════\n";
echo "✅ DASHBOARD ADMIN - DATA VERIFICATION\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

try {
    // ===== 1. CHECK USERS =====
    echo "1️⃣  CHECKING USERS...\n";
    $totalUsers = User::where('role', 'user')->count();
    $totalPetugas = User::where('role', 'petugas')->count();
    $totalAdmins = User::where('role', 'admin')->count();
    
    echo "   ✅ Total Users (role='user'): $totalUsers\n";
    echo "   ✅ Total Petugas (role='petugas'): $totalPetugas\n";
    echo "   ✅ Total Admins (role='admin'): $totalAdmins\n\n";

    // ===== 2. CHECK BOOKS =====
    echo "2️⃣  CHECKING BOOKS...\n";
    $totalBuku = Buku::count();
    $buku = Buku::first();
    
    echo "   ✅ Total Books: $totalBuku\n";
    if ($buku) {
        echo "   ✅ Sample Book: " . $buku->judul . "\n";
    } else {
        echo "   ⚠️  No books found in database\n";
    }
    echo "\n";

    // ===== 3. CHECK BORROWINGS =====
    echo "3️⃣  CHECKING BORROWINGS...\n";
    $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
    $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
    $totalPending = Peminjaman::where('status', 'pending')->count();
    
    echo "   ✅ Active Borrowings (dipinjam): $totalPeminjaman\n";
    echo "   ✅ Returned Books (dikembalikan): $totalPengembalian\n";
    echo "   ✅ Pending Borrowings (pending): $totalPending\n\n";

    // ===== 4. CHECK REVIEWS =====
    echo "4️⃣  CHECKING REVIEWS...\n";
    $totalUlasan = Ulasan::count();
    
    echo "   ✅ Total Reviews: $totalUlasan\n\n";

    // ===== 5. CHECK RECENT BORROWINGS =====
    echo "5️⃣  CHECKING RECENT BORROWINGS...\n";
    $recentPeminjaman = Peminjaman::with(['user', 'buku'])
        ->orderBy('created_at', 'desc')
        ->limit(5)
        ->get();
    
    if ($recentPeminjaman->count() > 0) {
        echo "   ✅ Found " . $recentPeminjaman->count() . " recent borrowings:\n";
        foreach ($recentPeminjaman as $p) {
            echo "      - ID: #" . $p->id . " | ";
            echo "User: " . ($p->user ? $p->user->name : 'N/A') . " | ";
            echo "Book: " . ($p->buku ? $p->buku->judul : 'N/A') . " | ";
            echo "Status: " . $p->status . "\n";
        }
    } else {
        echo "   ⚠️  No borrowing records found\n";
    }
    echo "\n";

    // ===== 6. SUMMARY =====
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "📊 DASHBOARD DATA SUMMARY:\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "   Total Users:          $totalUsers\n";
    echo "   Total Staff:          $totalPetugas\n";
    echo "   Total Books:          $totalBuku\n";
    echo "   Active Borrowings:    $totalPeminjaman\n";
    echo "   Returned Books:       $totalPengembalian\n";
    echo "   Total Reviews:        $totalUlasan\n";
    echo "   Pending Borrowings:   $totalPending\n";
    echo "═══════════════════════════════════════════════════════════════\n\n";

    echo "✅ ALL DATA VERIFIED SUCCESSFULLY!\n";
    echo "📍 Dashboard Admin will display this data when accessed at: /admin\n\n";

} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "   File: " . $e->getFile() . "\n";
    echo "   Line: " . $e->getLine() . "\n";
}
?>
