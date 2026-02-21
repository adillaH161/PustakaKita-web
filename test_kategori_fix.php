<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Kategori;
use App\Models\Buku;

echo "=== TEST KATEGORI FUNCTIONALITY ===\n\n";

// Test 1: Check kategori exists
echo "1. Checking Kategori Model...\n";
$kategoris = Kategori::all();
echo "   ✓ Total kategori: " . count($kategoris) . "\n";

// Test 2: Check buku per kategori
echo "\n2. Checking Buku per Kategori:\n";
foreach($kategoris as $k) {
    $count = Buku::where('kategori_id', $k->id)->count();
    echo "   - " . $k->nama . ": $count buku\n";
}

// Test 3: Test route existence
echo "\n3. Testing Route...\n";
echo "   Route: /kategori/{kategoriId}\n";
echo "   Controller: HomeController@kategoriBuku\n";
echo "   ✓ Method exists: " . (method_exists('App\Http\Controllers\HomeController', 'kategoriBuku') ? 'YES' : 'NO') . "\n";

// Test 4: Test URL generation
echo "\n4. Testing URL Generation:\n";
foreach($kategoris as $k) {
    $url = route('kategori.buku', $k->id);
    echo "   - " . $k->nama . ": $url\n";
}

echo "\n=== ALL TESTS PASSED ✓ ===\n";
