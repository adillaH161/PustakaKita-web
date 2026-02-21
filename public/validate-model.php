<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

echo "=== Database & Model Validation ===\n\n";

try {
    // 1. Check User
    $user = \App\Models\User::find(29);
    if ($user) {
        echo "✅ User 29 exists: {$user->name} ({$user->email})\n";
    } else {
        echo "❌ User 29 not found!\n";
    }
    
    // 2. Check Book
    $book = \App\Models\Buku::find(1);
    if ($book) {
        echo "✅ Book 1 exists: {$book->judul}\n";
    } else {
        echo "❌ Book 1 not found!\n";
    }
    
    // 3. Check Peminjaman Model
    echo "\n=== Peminjaman Model ===\n";
    $peminjaman = new \App\Models\Peminjaman();
    echo "✅ Fillable: " . implode(", ", $peminjaman->getFillable()) . "\n";
    echo "✅ Casts: " . implode(", ", array_keys($peminjaman->getCasts())) . "\n";
    echo "✅ Table: " . $peminjaman->getTable() . "\n";
    
    // 4. Check Database Columns
    echo "\n=== Database Table Columns ===\n";
    $columns = \DB::select('DESCRIBE peminjaman');
    foreach ($columns as $col) {
        if (strpos($col->Field, 'tanggal') !== false) {
            echo "- {$col->Field}: {$col->Type}\n";
        }
    }
    
    // 5. Try to create record
    echo "\n=== Test Create ===\n";
    try {
        // Delete any existing test record first
        \App\Models\Peminjaman::where('user_id', 29)->where('buku_id', 1)->where('status', 'menunggu')->delete();
        
        $newRecord = \App\Models\Peminjaman::create([
            'user_id' => 29,
            'buku_id' => 1,
            'tanggal_peminjaman' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'menunggu'
        ]);
        
        echo "✅ Record created! ID: {$newRecord->id}\n";
        echo "   tanggal_peminjaman: {$newRecord->tanggal_peminjaman}\n";
        echo "   tanggal_kembali: {$newRecord->tanggal_kembali}\n";
        
        // Clean up
        $newRecord->delete();
        echo "✅ Test record cleaned up\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
        echo $e->getTraceAsString();
    }
    
} catch (\Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
}
?>
