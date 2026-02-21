<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;
use App\Models\Kategori;

echo "=== MENAMBAHKAN BUKU LOVER BY THE SEA ===\n\n";

// Get or create kategori Romance
$kategori = Kategori::firstOrCreate(
    ['nama' => 'Romantis'],
    ['deskripsi' => 'Buku genre romantis']
);

echo "Kategori: " . $kategori->nama . " (ID: " . $kategori->id . ")\n\n";

// Create the book
$buku = Buku::create([
    'judul' => 'Lover by the Sea',
    'pengarang' => 'Adillazhi',
    'penerbit' => 'Penerbit Favorit',
    'tahun_terbit' => 2024,
    'isbn' => '978-1234567890',
    'deskripsi' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
    'sinopsis' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
    'stok' => 10,
    'kategori_id' => $kategori->id,
    'cover' => 'buku1.jpeg', // Sesuai dengan nama file gambar
]);

echo "✓ Buku berhasil ditambahkan!\n";
echo "ID: " . $buku->id . "\n";
echo "Judul: " . $buku->judul . "\n";
echo "Pengarang: " . $buku->pengarang . "\n";
echo "Kategori: " . $buku->kategori->nama . "\n";
echo "Stok: " . $buku->stok . "\n";
echo "Cover: " . $buku->cover . "\n";
