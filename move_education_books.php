<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\Kategori;
use App\Models\Buku;

echo "=== Moving Books from Education to Edukasi ===\n\n";

// Get Education and Edukasi categories
$educationKategori = Kategori::where('nama', 'Education')->first();
$edukasi = Kategori::where('nama', 'Edukasi')->first();

if($educationKategori && $edukasi) {
    // Get all books in Education category
    $bukuEducation = Buku::where('kategori_id', $educationKategori->id)->get();
    
    echo "Moving " . count($bukuEducation) . " book(s) from Education to Edukasi...\n";
    
    // Move books
    foreach($bukuEducation as $buku) {
        echo "Moving: " . $buku->judul . "\n";
        $buku->kategori_id = $edukasi->id;
        $buku->save();
    }
    
    echo "\n✓ Books moved successfully!\n";
    
    // Delete Education category
    echo "\nDeleting Education category...\n";
    $educationKategori->delete();
    echo "✓ Education category deleted!\n";
    
    // Verify
    echo "\n=== Verification ===\n";
    $edukasiBuku = Buku::where('kategori_id', $edukasi->id)->get();
    echo "Books in Edukasi now: " . count($edukasiBuku) . "\n";
    foreach($edukasiBuku as $b) {
        echo "  - " . $b->judul . "\n";
    }
    
    $educationCheck = Kategori::where('nama', 'Education')->first();
    if(!$educationCheck) {
        echo "\n✓ Education category successfully deleted!\n";
    }
    
} else {
    echo "Error: Could not find Education or Edukasi category\n";
}
