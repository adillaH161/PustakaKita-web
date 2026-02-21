<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

echo "=== Testing Peminjaman Functionality ===\n\n";

try {
    // Test 1: Check if user exists
    $user = \App\Models\User::find(29);
    if ($user) {
        echo "✅ User 29 exists: {$user->name}\n";
        echo "   Email: {$user->email}\n";
        echo "   ID Authenticated: " . (auth('web')->check() ? 'Yes' : 'No (test mode)') . "\n\n";
    } else {
        echo "❌ User 29 not found\n\n";
    }
    
    // Test 2: Check if book exists
    $book = \App\Models\Buku::find(1);
    if ($book) {
        echo "✅ Book 1 exists: {$book->judul}\n";
        echo "   Author: {$book->pengarang}\n";
        echo "   Category: " . ($book->kategori ? $book->kategori->nama : 'No category') . "\n\n";
    } else {
        echo "❌ Book 1 not found\n\n";
    }
    
    // Test 3: Check controller method
    echo "✅ Checking BukuController::pinjam() method...\n";
    $reflection = new ReflectionClass('App\Http\Controllers\BukuController');
    $method = $reflection->getMethod('pinjam');
    echo "   Method exists and is callable\n\n";
    
    // Test 4: Check fillable fields in model
    $peminjaman = new \App\Models\Peminjaman();
    echo "✅ Peminjaman Model Fillable:\n";
    foreach ($peminjaman->getFillable() as $field) {
        echo "   - $field\n";
    }
    echo "\n";
    
    // Test 5: Check database connection
    echo "✅ Database Connection:\n";
    try {
        $peminjamanCount = \App\Models\Peminjaman::count();
        echo "   Peminjaman records: $peminjamanCount\n";
    } catch (Exception $e) {
        echo "   ❌ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
    
    // Test 6: Check if user has active peminjaman
    if ($user) {
        $activePeminjaman = \App\Models\Peminjaman::where('user_id', $user->id)
            ->where('status', 'dipinjam')
            ->count();
        echo "✅ User {$user->id} active borrowings: $activePeminjaman\n";
        if ($activePeminjaman > 0) {
            echo "   (Note: User may not be able to borrow more books)\n";
        }
        echo "\n";
    }
    
    // Test 7: Simulate the controller request manually
    echo "✅ Simulating Peminjaman Request:\n";
    
    if ($user && $book) {
        // Create a fake peminjaman to test logic
        try {
            $durasi = 14;
            $tanggal_pinjam = now();
            $tanggal_kembali = $tanggal_pinjam->copy()->addDays($durasi);
            
            echo "   Book ID: {$book->id}\n";
            echo "   User ID: {$user->id}\n";
            echo "   Duration: $durasi days\n";
            echo "   Start Date: " . $tanggal_pinjam->format('Y-m-d H:i:s') . "\n";
            echo "   Return Date: " . $tanggal_kembali->format('Y-m-d H:i:s') . "\n";
            
            // Check fillable
            echo "\n   Creating Peminjaman record...\n";
            
            $newPeminjaman = \App\Models\Peminjaman::create([
                'user_id' => $user->id,
                'buku_id' => $book->id,
                'tanggal_pinjam' => $tanggal_pinjam,
                'tanggal_kembali' => $tanggal_kembali,
                'status' => 'menunggu',
                'denda' => 0,
            ]);
            
            echo "   ✅ SUCCESS! Created peminjaman ID: {$newPeminjaman->id}\n";
            
            // Clean up
            $newPeminjaman->delete();
            echo "   ✅ Cleaned up test record\n";
            
        } catch (\Throwable $e) {
            echo "   ❌ Error creating peminjaman: " . $e->getMessage() . "\n";
            echo "   File: " . $e->getFile() . ":" . $e->getLine() . "\n";
        }
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== END TEST ===\n";
?>
