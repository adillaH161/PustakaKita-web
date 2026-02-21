<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== Checking Book IDs in For You Section ===\n\n";

$bookIds = [1, 2, 3, 4];

foreach($bookIds as $id) {
    $buku = Buku::find($id);
    if($buku) {
        echo "ID: " . $id . "\n";
        echo "Title: " . $buku->judul . "\n";
        echo "Author: " . $buku->pengarang . "\n";
        echo "Category: " . $buku->kategori->nama . "\n";
        echo "---\n";
    }
}

echo "\n\n=== HARDCODED vs DATABASE ===\n\n";
echo "For You section hardcodes:\n";
echo "1. Lovers By The Sea (Adillazhi) - Book ID 1\n";
echo "2. Last Trip (Anthony) - Book ID 2\n";
echo "3. UTBK SNBT 2028 (Hendra B) - Book ID 3 ← WRONG!\n";
echo "4. The Adventure (Sarah King) - Book ID 4\n";
