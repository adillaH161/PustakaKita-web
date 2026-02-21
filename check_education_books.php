<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Kategori;
use App\Models\Buku;

echo "=== Checking Categories ===\n\n";

// Get all categories
$kategoris = Kategori::all();
foreach($kategoris as $k) {
    $count = Buku::where('kategori_id', $k->id)->count();
    echo "ID: " . $k->id . " | Nama: " . $k->nama . " | Total Buku: " . $count . "\n";
}

echo "\n=== Books in Education Category ===\n";
$educationKategori = Kategori::where('nama', 'Education')->orWhere('nama', 'EDUCATION')->first();
if($educationKategori) {
    echo "Found Education kategori (ID: " . $educationKategori->id . ")\n";
    $bukuEducation = Buku::where('kategori_id', $educationKategori->id)->get();
    echo "Total books: " . count($bukuEducation) . "\n";
    foreach($bukuEducation as $b) {
        echo "  - " . $b->judul . "\n";
    }
} else {
    echo "Education kategori tidak ditemukan\n";
}

echo "\n=== Edukasi Category ===\n";
$edukasi = Kategori::where('nama', 'Edukasi')->orWhere('nama', 'EDUKASI')->first();
if($edukasi) {
    echo "Found Edukasi kategori (ID: " . $edukasi->id . ")\n";
} else {
    echo "Edukasi kategori tidak ditemukan\n";
}
