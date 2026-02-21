<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $user_id = 29;
    $buku_id = 21;
    $tanggalPinjam = now();
    $tanggalKembali = $tanggalPinjam->copy()->addDays(7);
    
    echo "Testing Peminjaman::create...\n";
    echo "User ID: $user_id\n";
    echo "Buku ID: $buku_id\n";
    echo "Tanggal Pinjam: " . $tanggalPinjam . "\n";
    echo "Tanggal Kembali: " . $tanggalKembali . "\n\n";
    
    $peminjaman = \App\Models\Peminjaman::create([
        'user_id' => $user_id,
        'buku_id' => $buku_id,
        'tanggal_peminjaman' => $tanggalPinjam,
        'tanggal_kembali' => $tanggalKembali,
        'status' => 'menunggu'
    ]);
    
    echo "✅ Peminjaman created successfully!\n";
    echo "ID: {$peminjaman->id}\n";
    echo "Status: {$peminjaman->status}\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Code: " . $e->getCode() . "\n";
}
?>
