<?php
/**
 * Test Admin Dashboard
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;

echo "🧪 TESTING ADMIN DASHBOARD DATA\n";
echo "================================\n\n";

try {
    // Test database connection
    echo "1️⃣ Testing database connection...\n";
    DB::connection()->getPdo();
    echo "✅ Database connected\n\n";
    
    // Count users
    echo "2️⃣ Counting users...\n";
    $totalUsers = User::where('role', 'user')->count();
    echo "✅ Total users: $totalUsers\n\n";
    
    // Count petugas
    echo "3️⃣ Counting petugas...\n";
    $totalPetugas = User::where('role', 'petugas')->count();
    echo "✅ Total petugas: $totalPetugas\n\n";
    
    // Count buku
    echo "4️⃣ Counting buku...\n";
    $totalBuku = Buku::count();
    echo "✅ Total buku: $totalBuku\n\n";
    
    // Count peminjaman
    echo "5️⃣ Counting peminjaman...\n";
    $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
    echo "✅ Total peminjaman: $totalPeminjaman\n\n";
    
    // Count pengembalian
    echo "6️⃣ Counting pengembalian...\n";
    $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
    echo "✅ Total pengembalian: $totalPengembalian\n\n";
    
    // Count ulasan
    echo "7️⃣ Counting ulasan...\n";
    $totalUlasan = Ulasan::count();
    echo "✅ Total ulasan: $totalUlasan\n\n";
    
    // Count pending
    echo "8️⃣ Counting pending...\n";
    $totalPending = Peminjaman::where('status', 'pending')->count();
    echo "✅ Total pending: $totalPending\n\n";
    
    // Get recent peminjaman
    echo "9️⃣ Getting recent peminjaman...\n";
    $recentPeminjaman = Peminjaman::with(['user', 'buku'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();
    echo "✅ Recent peminjaman count: " . $recentPeminjaman->count() . "\n\n";
    
    echo "================================\n";
    echo "✅ ALL TESTS PASSED!\n";
    echo "================================\n\n";
    echo "💡 Dashboard should work now!\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}
?>
