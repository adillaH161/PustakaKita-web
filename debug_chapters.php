<?php
require 'vendor/autoload.php';
require 'bootstrap/app.php';

use App\Models\Buku;
use App\Models\Chapter;

echo "==== DEBUG CHAPTERS ====\n\n";

// Get all books
$books = Buku::with('chapters')->get();

foreach ($books as $book) {
    echo "📚 Buku: {$book->judul} (ID: {$book->id})\n";
    echo "   - Jumlah Chapters: " . $book->chapters->count() . "\n";
    
    if ($book->chapters->count() > 0) {
        echo "   - First Chapter: " . substr($book->chapters->first()->content, 0, 100) . "...\n";
    }
    echo "\n";
}

echo "\n==== DATABASE CHAPTERS ====\n";
$allChapters = Chapter::select('id', 'buku_id', 'page_number')->get();
echo "Total Chapters in DB: " . $allChapters->count() . "\n";
foreach ($allChapters->groupBy('buku_id') as $bukuId => $chapters) {
    echo "- Buku ID {$bukuId}: {$chapters->count()} chapters\n";
}
?>
