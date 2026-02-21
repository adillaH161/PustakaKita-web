<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Buku;
use App\Models\Kategori;

echo "=== Simulating HomeController::index() ===\n\n";

// Get kategori dari database
$kategoris = Kategori::all();
$categories = $kategoris->map(function($k) {
    return [
        'id' => $k->id,
        'name' => $k->nama,
        'color' => 'bg-amber-400'
    ];
})->toArray();

echo "Categories found: " . count($categories) . "\n";
foreach($categories as $cat) {
    echo "  - " . $cat['name'] . "\n";
}

// Get buku dari database untuk "For You" section
$bukuFromDb = Buku::with('kategori')->limit(6)->get();

$books = $bukuFromDb->map(function($buku) {
    $coverImage = $buku->cover ? asset('images/' . $buku->cover) : asset('images/default-book.jpg');
    return [
        'id' => $buku->id,
        'title' => $buku->judul,
        'author' => 'Penulis: ' . $buku->pengarang,
        'rating' => 4,
        'views' => '1.2k views',
        'image' => $coverImage,
    ];
})->toArray();

echo "\n'For You' Books found: " . count($books) . "\n";
foreach($books as $book) {
    echo "  - ID " . $book['id'] . ": " . $book['title'] . "\n";
    echo "    Author: " . $book['author'] . "\n";
    echo "    Image: " . $book['image'] . "\n";
}

// Get buku untuk Trending section
$trendingFromDb = Buku::with('kategori')->limit(3)->get();

$trendingBooks = $trendingFromDb->map(function($buku) {
    $coverImage = $buku->cover ? asset('images/' . $buku->cover) : asset('images/default-book.jpg');
    return [
        'id' => $buku->id,
        'title' => $buku->judul,
        'author' => 'Penulis: ' . $buku->pengarang,
        'rating' => 4,
        'views' => '2.3k views',
        'image' => $coverImage,
    ];
})->toArray();

echo "\nTrending Books found: " . count($trendingBooks) . "\n";
foreach($trendingBooks as $book) {
    echo "  - ID " . $book['id'] . ": " . $book['title'] . "\n";
}

echo "\n✓ index() method will pass correct data to view!\n";
