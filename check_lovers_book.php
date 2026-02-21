<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Buku;

// Get Lovers By The Sea book
$buku = Buku::where('judul', 'like', '%Lovers%')->first();

if ($buku) {
    echo "Book ID: " . $buku->id . "\n";
    echo "Title: " . $buku->judul . "\n";
    echo "Author: " . $buku->pengarang . "\n";
    echo "Cover field in DB: " . $buku->cover . "\n";
    echo "Category: " . ($buku->kategori ? $buku->kategori->nama : 'N/A') . "\n";
} else {
    echo "Book not found in database\n";
}
?>
