<?php
/**
 * Direct Test Pinjam Function
 */

require 'vendor/autoload.php';
$app = require_once('bootstrap/app.php');
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 8px;'>";
echo "========================================\n";
echo "🧪 DIRECT PINJAM TEST\n";
echo "========================================\n\n";

try {
    // 1. Get test user
    echo "1️⃣  Getting test user...\n";
    $user = User::where('email', 'like', '%test%')->orWhere('email', 'like', '%admin%')->first();
    if (!$user) {
        $user = User::first();
    }
    
    if (!$user) {
        die("❌ No users found in database!\n");
    }
    echo "   ✓ User found: ID=" . $user->id . ", Name=" . $user->name . "\n\n";
    
    // 2. Get test book
    echo "2️⃣  Getting test book...\n";
    $book = Buku::first();
    if (!$book) {
        die("❌ No books found in database!\n");
    }
    echo "   ✓ Book found: ID=" . $book->id . ", Title=" . $book->judul . "\n\n";
    
    // 3. Prepare data
    echo "3️⃣  Preparing peminjaman data...\n";
    $tanggalPinjam = now();
    $tanggalKembali = $tanggalPinjam->copy()->addDays(7);
    
    $data = [
        'user_id' => $user->id,
        'buku_id' => $book->id,
        'tanggal_pinjam' => $tanggalPinjam,
        'tanggal_kembali' => $tanggalKembali,
        'status' => 'menunggu'
    ];
    
    echo "   Data to insert:\n";
    foreach ($data as $key => $value) {
        echo "     - $key: " . (is_object($value) ? $value->format('Y-m-d H:i:s') : $value) . "\n";
    }
    echo "\n";
    
    // 4. Check if already borrowed
    echo "4️⃣  Checking if already borrowed...\n";
    $existing = Peminjaman::where('user_id', $user->id)
        ->where('buku_id', $book->id)
        ->whereIn('status', ['menunggu', 'dipinjam'])
        ->first();
    
    if ($existing) {
        echo "   ⚠️  Already borrowed (ID: " . $existing->id . ")\n";
        echo "   Deleting old record for clean test...\n";
        $existing->delete();
        echo "   ✓ Old record deleted\n\n";
    } else {
        echo "   ✓ No existing borrow found\n\n";
    }
    
    // 5. Try to create peminjaman
    echo "5️⃣  Creating peminjaman record...\n";
    $peminjaman = Peminjaman::create($data);
    echo "   ✅ PEMINJAMAN CREATED SUCCESSFULLY!\n";
    echo "   ID: " . $peminjaman->id . "\n";
    echo "   User: " . $peminjaman->user_id . "\n";
    echo "   Book: " . $peminjaman->buku_id . "\n";
    echo "   Status: " . $peminjaman->status . "\n";
    echo "   Tanggal Pinjam: " . $peminjaman->tanggal_pinjam->format('Y-m-d H:i:s') . "\n";
    echo "   Tanggal Kembali: " . $peminjaman->tanggal_kembali->format('Y-m-d H:i:s') . "\n";
    
    // 6. Clean up test data
    echo "\n6️⃣  Cleaning up test data...\n";
    $peminjaman->delete();
    echo "   ✓ Test record deleted\n";
    
    echo "\n========================================\n";
    echo "✅ TEST PASSED - PINJAM FUNCTION WORKS!\n";
    echo "========================================\n";
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString();
}
?>
