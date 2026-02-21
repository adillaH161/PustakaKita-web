<?php
// Test: Check last buku dengan cover
require_once 'app/Models/Buku.php';
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

use App\Models\Buku;

echo "=== Last 5 Buku dengan Cover ===\n\n";

$books = Buku::orderBy('id', 'desc')
    ->limit(5)
    ->get(['id', 'judul', 'cover', 'created_at', 'updated_at']);

foreach ($books as $book) {
    echo "ID: {$book->id}\n";
    echo "Judul: {$book->judul}\n";
    echo "Cover: {$book->cover}\n";
    echo "Created: {$book->created_at}\n";
    echo "Updated: {$book->updated_at}\n";
    
    if ($book->cover) {
        $filePath = 'storage/app/public/buku/' . $book->cover;
        $fileExists = file_exists($filePath);
        echo "File Path: {$filePath}\n";
        echo "File Exists: " . ($fileExists ? 'YES' : 'NO') . "\n";
    }
    echo "---\n\n";
}
