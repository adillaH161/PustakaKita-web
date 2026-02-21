<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Buku;

echo "=== Testing Favorite Indicator Logic ===\n\n";

// Get a test user
$user = User::first();
if(!$user) {
    echo "No users found. Please create a user first.\n";
    exit(1);
}

echo "Test User: " . $user->nama . " (ID: " . $user->id . ")\n\n";

// Check favorit relationship
echo "User's Favorit Books:\n";
$favorits = $user->favorits;
echo "Count: " . count($favorits) . "\n\n";

if(count($favorits) > 0) {
    foreach($favorits as $fav) {
        $isFav = $user->favorits->contains('buku_id', $fav->buku_id);
        echo "- Book ID: " . $fav->buku_id . " | Detected as Favorite: " . ($isFav ? "YES" : "NO") . "\n";
    }
}

// Test the logic that appears in buku-saya.blade.php
echo "\n=== Testing Blade Logic ===\n";
$testBooks = Buku::limit(5)->get();
foreach($testBooks as $book) {
    $isFavorite = $user->favorits && $user->favorits->contains('buku_id', $book->id);
    echo "Book: " . $book->judul . " | Favorite: " . ($isFavorite ? "YES (Sudah Disimpan)" : "NO (Belum Disimpan)") . "\n";
}

echo "\n✓ Test complete!\n";
