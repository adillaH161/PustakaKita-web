<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║  UTBK SNBT 2026 - EDUCATION BOOK COVER UPDATE              ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Update primary UTBK book with new cover
$utbk = Buku::find(2); // ID 2 is the primary UTBK book

if($utbk) {
    $utbk->cover = 'utbk_snbt_2026.jpeg';
    $utbk->save();
    
    echo "✅ BOOK UPDATED\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    echo "Book Title: " . $utbk->judul . "\n";
    echo "Author: " . $utbk->pengarang . "\n";
    echo "Category: " . $utbk->kategori->nama . "\n";
    echo "Cover File: " . $utbk->cover . "\n";
    echo "Location: public/images/" . $utbk->cover . "\n\n";
    
    echo "✅ DATABASE UPDATED SUCCESSFULLY\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
    echo "📸 IMAGE SPECIFICATIONS:\n";
    echo "  • Format: JPEG (recommended) or PNG\n";
    echo "  • Width: Minimum 300px (recommended 500-600px)\n";
    echo "  • Height: Minimum 450px (recommended 750-900px)\n";
    echo "  • File size: < 2MB\n";
    echo "  • Aspect ratio: ~2:3 (portrait for book cover)\n\n";
    
    echo "📁 SAVE LOCATION:\n";
    echo "  → C:\\xampp\\htdocs\\aplikasi-digital\\public\\images\\utbk_snbt_2026.jpeg\n\n";
    
} else {
    echo "❌ UTBK book not found!\n";
}
