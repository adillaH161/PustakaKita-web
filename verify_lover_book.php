<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== VERIFIKASI BUKU LOVER BY THE SEA ===\n\n";

$buku = Buku::find(22);

if ($buku) {
    echo "✓ Buku ditemukan!\n\n";
    echo "ID: " . $buku->id . "\n";
    echo "Judul: " . $buku->judul . "\n";
    echo "Pengarang: " . $buku->pengarang . "\n";
    echo "Penerbit: " . $buku->penerbit . "\n";
    echo "Tahun Terbit: " . $buku->tahun_terbit . "\n";
    echo "Kategori: " . ($buku->kategori ? $buku->kategori->nama : 'Tidak ada') . "\n";
    echo "Stok: " . $buku->stok . "\n";
    echo "Cover: " . $buku->cover . "\n";
    echo "Deskripsi: " . substr($buku->deskripsi, 0, 100) . "...\n";
    echo "\nURL Membaca: /buku/22/baca\n";
} else {
    echo "✗ Buku tidak ditemukan!\n";
}
