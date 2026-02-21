<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== GANTI COVER UTBK MENJADI buku4.jpeg ===\n\n";

$buku = Buku::find(2);

if ($buku) {
    echo "Buku: " . $buku->judul . "\n";
    echo "Cover sebelumnya: " . $buku->cover . "\n\n";
    
    $buku->update([
        'cover' => 'buku4.jpeg'
    ]);
    
    echo "✓ Cover berhasil diupdate!\n";
    echo "Cover sekarang: " . $buku->cover . "\n";
} else {
    echo "✗ Buku dengan ID 2 tidak ditemukan\n";
}
