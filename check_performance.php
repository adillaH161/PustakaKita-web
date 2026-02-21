<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

use App\Models\Kategori;
use App\Models\Buku;

echo "=== PERFORMANCE CHECK ===\n\n";

echo "Total Kategori: " . Kategori::count() . "\n";
echo "Total Buku: " . Buku::count() . "\n";

// Check queries that would be executed
echo "\n=== CATEGORIES WITH COUNT ===\n";
$kategoris = Kategori::withCount('buku')->get();
foreach ($kategoris as $kat) {
    echo "  - {$kat->nama} ({$kat->buku_count} buku)\n";
}

echo "\nDone.\n";
