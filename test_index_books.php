<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Buku;

$books = Buku::limit(6)->get();

echo "=== Database Books untuk index() ===\n";
foreach($books as $b) {
    echo "ID: " . $b->id . " | Judul: " . $b->judul . " | Pengarang: " . $b->pengarang . " | Cover: " . $b->cover . "\n";
}

echo "\n=== Verifikasi Book ID 2 ===\n";
$buku2 = Buku::find(2);
if($buku2) {
    echo "ID 2: " . $buku2->judul . " | Pengarang: " . $buku2->pengarang . " | Cover: " . $buku2->cover . "\n";
} else {
    echo "Buku ID 2 tidak ditemukan\n";
}
