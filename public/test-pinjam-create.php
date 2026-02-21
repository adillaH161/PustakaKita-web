<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

// Clear all caches
try {
    $app['cache']->flush();
    echo "✅ Cache flushed\n";
} catch (\Exception $e) {
    echo "Cache error: " . $e->getMessage() . "\n";
}

// Test Peminjaman::create with tanggal_peminjaman
try {
    $peminjaman = \App\Models\Peminjaman::create([
        'user_id' => 29,
        'buku_id' => 1,
        'tanggal_peminjaman' => now(),
        'tanggal_kembali' => now()->addDays(7),
        'status' => 'menunggu'
    ]);
    
    echo "✅ Peminjaman created successfully!\n";
    echo "ID: {$peminjaman->id}\n";
    echo "Tanggal Peminjaman: {$peminjaman->tanggal_peminjaman}\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
