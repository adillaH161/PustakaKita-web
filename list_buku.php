<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== DAFTAR BUKU DI DATABASE ===\n\n";

$buku = Buku::all();

foreach ($buku as $b) {
    echo "ID: " . $b->id . "\n";
    echo "Judul: " . $b->judul . "\n";
    echo "Pengarang: " . $b->pengarang . "\n";
    echo "Cover: " . $b->cover . "\n";
    echo "---\n";
}

echo "\nTotal: " . count($buku) . " buku\n";
