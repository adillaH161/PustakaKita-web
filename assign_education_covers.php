<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== Assigning Real Covers to Education Books ===\n\n";

// Map education books to available covers
$coverMapping = [
    2 => 'buku1.jpeg',  // UTBK Paket Lengkap
    5 => 'buku2.jpeg',  // Strategi UTBK
    6 => 'buku3.jpeg',  // Master UTBK Matematika
    7 => 'buku4.jpeg',  // Pembahasan Soal UTBK
    8 => 'buku1.jpeg',  // Panduan Sukses PTN
    11 => 'buku2.jpeg', // Berpikir Cepat Lambat
    12 => 'buku3.jpeg', // Sejarah Indonesia
    13 => 'buku4.jpeg', // Kimia Dasar
    25 => 'buku1.jpeg', // Fisika Terapan
];

foreach($coverMapping as $id => $cover) {
    $buku = Buku::find($id);
    if($buku) {
        $buku->cover = $cover;
        $buku->save();
        echo "✓ Updated Book ID $id: " . $buku->judul . " → " . $cover . "\n";
    }
}

echo "\n✓ All covers assigned!\n";
