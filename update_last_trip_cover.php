<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  LAST TRIP - HORROR BOOK COVER UPDATE                      ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Update LAST TRIP book with new cover filename
$lastTrip = Buku::find(3); // ID 3 is LAST TRIP

if($lastTrip) {
    // Update cover filename to reference the horror book cover
    $lastTrip->cover = 'last_trip_horror.jpeg';
    $lastTrip->save();
    
    echo "✅ BOOK UPDATED\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "Book Title: " . $lastTrip->judul . "\n";
    echo "Author: " . $lastTrip->pengarang . "\n";
    echo "Category: " . $lastTrip->kategori->nama . "\n";
    echo "Cover File: " . $lastTrip->cover . "\n";
    echo "Location: public/images/" . $lastTrip->cover . "\n\n";
    
    echo "✅ DATABASE UPDATED SUCCESSFULLY\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "📝 NEXT STEP:\n";
    echo "Simpan gambar cover ke: public/images/last_trip_horror.jpeg\n";
    echo "\nImage harus berukuran:\n";
    echo "  • Width: minimum 300px (rekomendasi 500-600px)\n";
    echo "  • Height: minimum 450px (rekomendasi 750-900px)\n";
    echo "  • Format: JPEG atau PNG\n";
    echo "  • File size: < 2MB\n\n";
    
} else {
    echo "❌ LAST TRIP book not found!\n";
}
