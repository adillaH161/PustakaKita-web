<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

use App\Models\Buku;

// Create application instance
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

echo "=== Check Last 3 Buku ===\n\n";

$books = Buku::orderBy('id', 'desc')
    ->limit(3)
    ->get(['id', 'judul', 'cover', 'updated_at']);

foreach ($books as $book) {
    echo "ID: {$book->id}\n";
    echo "Judul: {$book->judul}\n";
    echo "Cover: " . ($book->cover ?? 'NULL') . "\n";
    
    if ($book->cover) {
        $filePath = storage_path('app/public/buku/' . $book->cover);
        echo "File Exists: " . (file_exists($filePath) ? 'YES ✓' : 'NO ✗') . "\n";
    }
    echo "---\n";
}
