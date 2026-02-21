<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;
use App\Models\Kategori;

echo "=== Checking UTBK Books in Edukasi Category ===\n\n";

// Get Edukasi category
$edukasi = Kategori::where('nama', 'Edukasi')->first();

if($edukasi) {
    $utbkBooks = Buku::where('kategori_id', $edukasi->id)
        ->where(function($query) {
            $query->where('judul', 'LIKE', '%UTBK%')
                  ->orWhere('judul', 'LIKE', '%utbk%');
        })
        ->get();
    
    echo "Found " . count($utbkBooks) . " UTBK book(s) in Edukasi category:\n\n";
    
    foreach($utbkBooks as $buku) {
        echo "ID: " . $buku->id . "\n";
        echo "Title: " . $buku->judul . "\n";
        echo "Author: " . $buku->pengarang . "\n";
        echo "Current Cover: " . ($buku->cover ?? 'None') . "\n";
        echo "---\n";
    }
    
    // Find the most general UTBK book (usually the first one or "Paket Lengkap")
    $mainUtbk = $utbkBooks->first();
    
    if($mainUtbk) {
        echo "\n✓ Primary UTBK Book Selected: " . $mainUtbk->judul . " (ID: " . $mainUtbk->id . ")\n";
        echo "\nReady to update with cover: utbk_snbt_2026.jpeg\n";
    }
} else {
    echo "Edukasi category not found!\n";
}
