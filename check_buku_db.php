<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Buku;

echo "=== Database Buku Records ===\n\n";

for ($i = 1; $i <= 8; $i++) {
    $buku = Buku::find($i);
    if ($buku) {
        echo "ID $i: {$buku->judul}\n";
    } else {
        echo "ID $i: (tidak ada di database)\n";
    }
}
?>
