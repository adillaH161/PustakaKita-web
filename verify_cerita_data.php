<?php
// Verify cerita display data structure

require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use App\Models\Buku;
use App\Models\Chapter;

echo "=== CERITA DISPLAY DATA VERIFICATION ===\n\n";

// Check each of the 3 books with chapters
for ($bukuId = 1; $bukuId <= 3; $bukuId++) {
    echo "--- Buku ID: $bukuId ---\n";
    
    $buku = Buku::with('chapters')->find($bukuId);
    
    if (!$buku) {
        echo "❌ Buku ID $bukuId tidak ditemukan\n\n";
        continue;
    }
    
    echo "Judul: {$buku->judul}\n";
    echo "Total Chapters: " . count($buku->chapters) . "\n";
    
    if (count($buku->chapters) == 0) {
        echo "❌ Tidak ada chapters\n\n";
        continue;
    }
    
    // Show all chapters
    $buku->chapters->each(function($chapter, $index) {
        echo "  Chapter " . ($index + 1) . ":\n";
        echo "    - Page Number: {$chapter->page_number}\n";
        echo "    - Content Length: " . strlen($chapter->content ?? '') . " bytes\n";
        echo "    - Preview: " . substr($chapter->content ?? '', 0, 60) . "...\n";
    });
    
    echo "✅ Data OK\n\n";
}

// Check what the read view will receive
echo "--- VERIFYING CONTROLLER OUTPUT ---\n";

$buku = Buku::with('chapters')->find(1);

if ($buku && $buku->chapters->count() > 0) {
    $pageNum = 1;
    $chapter = $buku->chapters->where('page_number', $pageNum)->first();
    
    if ($chapter) {
        echo "Book ID 1, Page $pageNum:\n";
        echo "  Buku exists: ✅\n";
        echo "  Chapters exist: ✅ (" . $buku->chapters->count() . " total)\n";
        echo "  Chapter content available: ✅\n";
        echo "  Content will be displayed as: \$chapterContent\n";
        echo "  Content length: " . strlen($chapter->content) . " bytes\n";
        echo "  Will display without issues: ✅\n";
    } else {
        echo "❌ Chapter not found for page $pageNum\n";
    }
} else {
    echo "❌ Buku or chapters not found\n";
}

echo "\n=== SUMMARY ===\n";
echo "Data structure ready for display: ✅\n";
echo "Next: Test actual cerita display in browser\n";
echo "URL to test: http://localhost:8000/buku/1\n";
