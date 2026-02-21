<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

use App\Models\Buku;

echo "=== Check Buku ID 1 ===\n\n";

$buku = Buku::find(1);
if ($buku) {
    echo "ID: {$buku->id}\n";
    echo "Judul: {$buku->judul}\n";
    echo "Cover: " . ($buku->cover ?? 'NULL') . "\n";
    echo "Updated: {$buku->updated_at}\n\n";
    
    if ($buku->cover) {
        $filePath = storage_path('app/public/buku/' . $buku->cover);
        echo "Storage Path: {$filePath}\n";
        echo "File Exists: " . (file_exists($filePath) ? 'YES ✓' : 'NO ✗') . "\n";
        echo "File Size: " . (file_exists($filePath) ? filesize($filePath) . ' bytes' : 'N/A') . "\n";
    }
} else {
    echo "Buku not found\n";
}

echo "\n=== Check All Files in Storage ===\n";
$dir = storage_path('app/public/buku');
if (is_dir($dir)) {
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..' && $file !== '.gitkeep') {
            echo "  - {$file}\n";
        }
    }
} else {
    echo "Directory not found\n";
}
