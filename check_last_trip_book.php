<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;
use App\Models\Kategori;

echo "=== Checking LAST TRIP Book ===\n\n";

// Check if LAST TRIP exists
$lastTrip = Buku::where('judul', 'LIKE', '%LAST TRIP%')
    ->orWhere('judul', 'LIKE', '%Last Trip%')
    ->first();

if($lastTrip) {
    echo "Book found!\n";
    echo "ID: " . $lastTrip->id . "\n";
    echo "Title: " . $lastTrip->judul . "\n";
    echo "Author: " . $lastTrip->pengarang . "\n";
    echo "Category: " . ($lastTrip->kategori->nama ?? 'N/A') . "\n";
    echo "Current Cover: " . ($lastTrip->cover ?? 'None') . "\n";
} else {
    echo "LAST TRIP book not found.\n\n";
    echo "Creating new LAST TRIP book...\n\n";
    
    // Get or create Horror category
    $horror = Kategori::where('nama', 'Horror')->first();
    if(!$horror) {
        echo "Horror category not found. Creating...\n";
        $horror = Kategori::create([
            'nama' => 'Horror',
            'deskripsi' => 'Buku horror dan cerita menakutkan'
        ]);
    }
    
    // Create LAST TRIP book
    $lastTrip = Buku::create([
        'kategori_id' => $horror->id,
        'judul' => 'Last Trip',
        'pengarang' => 'Unknown',
        'penerbit' => 'Horror Publications',
        'tahun_terbit' => 2025,
        'deskripsi' => 'A thrilling horror story about a fateful journey',
        'stok' => 10,
        'cover' => 'last_trip_horror.jpeg'
    ]);
    
    echo "✓ LAST TRIP book created!\n";
    echo "ID: " . $lastTrip->id . "\n";
}

echo "\n=== Book Details ===\n";
echo "Book ID for cover update: " . $lastTrip->id . "\n";
echo "Category: Horror\n";
echo "Ready to receive cover: last_trip_horror.jpeg\n";
