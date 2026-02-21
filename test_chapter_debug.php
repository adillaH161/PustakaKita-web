<?php
// Test script to debug what's being passed to the view
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->boot();

use App\Models\Buku;

$buku = Buku::with('chapters')->find(1);

echo "=== BOOK 1 DEBUG ===\n";
echo "Book: " . $buku->judul . "\n";
echo "Chapters count: " . $buku->chapters->count() . "\n\n";

echo "CHAPTERS DATA:\n";
foreach ($buku->chapters as $ch) {
    echo "Page {$ch->page_number}: " . substr($ch->content, 0, 50) . "...\n";
}

echo "\n=== FORMATTED FOR VIEW ===\n";

// Format chapters like controller does
$chapters = [];
foreach ($buku->chapters()->orderBy('page_number', 'asc')->get() as $ch) {
    $chapters[$ch->page_number] = [
        'judul' => 'Halaman ' . $ch->page_number,
        'konten' => $ch->content
    ];
}

foreach ($chapters as $num => $ch) {
    echo "[$num] => judul: {$ch['judul']}\n";
    echo "    konten: " . substr($ch['konten'], 0, 50) . "...\n";
}
?>
