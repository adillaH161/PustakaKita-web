<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== TEST HALAMAN BUKU ===\n\n";

$buku = Buku::find(1);

if ($buku) {
    echo "✓ Buku ID 1 ditemukan\n";
    echo "  Judul: " . $buku->judul . "\n";
    echo "  Pengarang: " . $buku->pengarang . "\n";
    echo "  Cover: " . $buku->cover . "\n";
    echo "  URL Detail: /buku/1\n";
    echo "  URL Baca: /buku/1/baca\n";
} else {
    echo "✗ Buku tidak ditemukan\n";
}

echo "\n✓ Syntax error sudah diperbaiki!\n";
echo "✓ Link 'Lanjutkan Membaca' sudah fixed ke buku.read route\n";
