<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$request = \Illuminate\Http\Request::capture();
$response = $kernel->handle($request);

use App\Models\Buku;

echo "=== VERIFY COVER SETUP ===\n\n";

// Check buku with cover
$bukuWithCover = Buku::whereNotNull('cover')->first();

if ($bukuWithCover) {
    echo "✓ Found Buku with Cover\n";
    echo "  ID: {$bukuWithCover->id}\n";
    echo "  Judul: {$bukuWithCover->judul}\n";
    echo "  Cover DB: {$bukuWithCover->cover}\n";
    
    $filePath = storage_path('app/public/buku/' . $bukuWithCover->cover);
    $fileExists = file_exists($filePath);
    echo "  File Path: $filePath\n";
    echo "  File Exists: " . ($fileExists ? 'YES ✓' : 'NO ✗') . "\n";
    
    if ($fileExists) {
        echo "  File Size: " . (filesize($filePath) / 1024) . " KB\n";
        echo "  Asset Path: asset('storage/buku/{$bukuWithCover->cover}')\n";
    }
} else {
    echo "✗ No buku with cover found in database\n";
}

echo "\n=== FILES IN STORAGE ===\n";
$storageDir = storage_path('app/public/buku');
if (is_dir($storageDir)) {
    $files = array_diff(scandir($storageDir), ['.', '..', '.gitkeep']);
    if (count($files) > 0) {
        echo "Total files: " . count($files) . "\n";
        foreach (array_slice($files, 0, 5) as $file) {
            $size = filesize("$storageDir/$file");
            echo "  - $file (" . ($size / 1024) . " KB)\n";
        }
    } else {
        echo "No files in storage\n";
    }
} else {
    echo "Storage directory not found!\n";
}

echo "\nDone.\n";
