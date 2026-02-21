<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Kategori;

$kategoris = Kategori::all();
echo "=== KATEGORI DATA ===\n";
foreach($kategoris as $k) {
    echo "ID: " . $k->id . " | Nama: " . $k->nama . "\n";
}
echo "Total: " . count($kategoris) . "\n";
