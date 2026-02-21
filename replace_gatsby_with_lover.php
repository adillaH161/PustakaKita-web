<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== GANTI BUKU THE GREAT GATSBY DENGAN LOVER BY THE SEA ===\n\n";

// Find buku dengan ID 1 (The Great Gatsby)
$buku = Buku::find(1);

if ($buku) {
    echo "Buku sebelumnya:\n";
    echo "- Judul: " . $buku->judul . "\n";
    echo "- Pengarang: " . $buku->pengarang . "\n";
    echo "- Cover: " . $buku->cover . "\n\n";
    
    // Update dengan data Lover by the Sea
    $buku->update([
        'judul' => 'Lover by the Sea',
        'pengarang' => 'Adillazhi',
        'penerbit' => 'Penerbit Favorit',
        'tahun_terbit' => 2024,
        'isbn' => '978-1234567890',
        'deskripsi' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
        'sinopsis' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
        'stok' => 10,
        'cover' => 'buku2.jpeg',
    ]);
    
    echo "✓ Buku berhasil diupdate!\n\n";
    echo "Buku sekarang:\n";
    echo "- ID: " . $buku->id . "\n";
    echo "- Judul: " . $buku->judul . "\n";
    echo "- Pengarang: " . $buku->pengarang . "\n";
    echo "- Penerbit: " . $buku->penerbit . "\n";
    echo "- Tahun Terbit: " . $buku->tahun_terbit . "\n";
    echo "- Stok: " . $buku->stok . "\n";
    echo "- Cover: " . $buku->cover . "\n";
    
    // Hapus buku duplicate dengan ID 22
    $duplicate = Buku::find(22);
    if ($duplicate) {
        echo "\n\nMenghapus buku duplicate (ID 22)...\n";
        $duplicate->delete();
        echo "✓ Buku duplicate dihapus!\n";
    }
} else {
    echo "✗ Buku dengan ID 1 tidak ditemukan\n";
}
