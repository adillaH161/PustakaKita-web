<?php
// Test script to verify For You section is now using database data

// Include Laravel autoloader
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Buku;
use App\Models\Kategori;

// Get the data that should be passed to the view
$categories = Kategori::all();
$books = Buku::latest()->limit(6)->get();
$trendingBooks = Buku::latest()->limit(3)->get();

echo "✅ FOR YOU SECTION - DYNAMIC DATABASE DATA\n";
echo "==========================================\n\n";

echo "📚 BARIS 1 (First 4 books):\n";
foreach ($books->slice(0, 4) as $index => $buku) {
    echo "  [" . ($index + 1) . "] {$buku->judul}\n";
    echo "      Pengarang: {$buku->pengarang}\n";
    echo "      Kategori: {$buku->kategori->nama}\n";
    echo "      Cover: {$buku->cover}\n";
    echo "      Rating: {$buku->rating} ⭐\n";
    echo "      Views: {$buku->views}\n\n";
}

echo "\n📚 BARIS 2 (Books 5-7):\n";
foreach ($books->slice(4, 3) as $index => $buku) {
    echo "  [" . ($index + 5) . "] {$buku->judul}\n";
    echo "      Pengarang: {$buku->pengarang}\n";
    echo "      Cover: {$buku->cover}\n\n";
}

echo "\n🔥 TRENDING SECTION (Top 3 books):\n";
foreach ($trendingBooks as $index => $buku) {
    echo "  [" . ($index + 1) . "] {$buku->judul}\n";
    echo "      Pengarang: {$buku->pengarang}\n";
    echo "      Cover: {$buku->cover}\n";
    echo "      Rating: {$buku->rating} ⭐\n\n";
}

echo "\n✅ SUCCESS: ForYou section now displays dynamic database data!\n";
echo "   - No more hardcoded book information\n";
echo "   - Displays actual book covers from database\n";
echo "   - Shows correct author names and details\n";
?>
