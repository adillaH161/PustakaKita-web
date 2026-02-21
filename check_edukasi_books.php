<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

$edukasiBuku = Buku::where('kategori_id', 4)->get();
echo "=== Education Books ===\n\n";
foreach($edukasiBuku as $b) {
    echo "ID: " . $b->id . " | Judul: " . $b->judul . " | Cover: " . $b->cover . "\n";
}
echo "\nTotal: " . count($edukasiBuku) . " buku\n";
