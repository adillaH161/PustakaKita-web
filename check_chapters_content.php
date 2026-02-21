<?php
require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\DB;

$app = require_once 'bootstrap/app.php';
$container = $app->make(Illuminate\Contracts\Container\Container::class);
$app->boot();

// Get all chapters
$chapters = DB::table('chapters')->orderBy('buku_id')->orderBy('page_number')->get();

echo "=== DATABASE CHAPTERS ===\n\n";
foreach ($chapters as $chapter) {
    echo "ID: {$chapter->id}\n";
    echo "Book ID: {$chapter->buku_id}\n";
    echo "Page: {$chapter->page_number}\n";
    echo "Content (first 100 chars): " . substr($chapter->content, 0, 100) . "...\n";
    echo "---\n";
}

// Show books table to verify
echo "\n=== DATABASE BOOKS ===\n\n";
$books = DB::table('buku')->get();
foreach ($books as $book) {
    echo "ID: {$book->id} - Title: {$book->judul}\n";
}
?>
