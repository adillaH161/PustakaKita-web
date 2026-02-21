<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

$buku = Buku::where('judul', 'LIKE', '%Lover%Sea%')->first();

if ($buku) {
    echo "✓ Buku 'Lover by the Sea' sudah ada\n";
    echo "ID: " . $buku->id . "\n";
    echo "Judul: " . $buku->judul . "\n";
    echo "Cover: " . $buku->cover . "\n";
} else {
    echo "✗ Buku 'Lover by the Sea' belum ada di database\n";
}
