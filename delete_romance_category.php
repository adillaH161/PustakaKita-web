<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Kategori;
use App\Models\Buku;

echo "=== HAPUS KATEGORI ROMANTIS ===\n\n";

// Find kategori Romantis
$kategori = Kategori::where('nama', 'Romantis')->first();

if ($kategori) {
    echo "Kategori ditemukan: " . $kategori->nama . " (ID: " . $kategori->id . ")\n\n";
    
    // Check buku yang menggunakan kategori ini
    $buku = Buku::where('kategori_id', $kategori->id)->get();
    
    echo "Buku yang menggunakan kategori ini: " . count($buku) . "\n";
    foreach ($buku as $b) {
        echo "- " . $b->judul . " (ID: " . $b->id . ")\n";
    }
    
    echo "\nMenghapus kategori...\n";
    $kategori->delete();
    
    echo "✓ Kategori 'Romantis' berhasil dihapus!\n";
} else {
    echo "✗ Kategori 'Romantis' tidak ditemukan\n";
}
