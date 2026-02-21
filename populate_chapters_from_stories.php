<?php
// Ini akan mengambil cerita dari BookStories.php dan memasukkan ke database chapters
require 'bootstrap/app.php';
$app = app();
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Data\BookStories;
use App\Models\Chapter;
use Illuminate\Support\Facades\DB;

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  POPULATE CHAPTERS DARI BOOK STORIES                  ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

try {
    $stories = BookStories::getStories();
    
    echo "📚 Processing cerita...\n\n";
    
    foreach ($stories as $bookId => $storyData) {
        if (isset($storyData['chapters']) && is_array($storyData['chapters'])) {
            // Hapus chapters lama jika ada
            Chapter::where('buku_id', $bookId)->delete();
            
            $pageNumber = 1;
            foreach ($storyData['chapters'] as $chapNumber => $chapter) {
                Chapter::create([
                    'buku_id' => $bookId,
                    'page_number' => $pageNumber,
                    'content' => $chapter['konten'] ?? $chapter['content'] ?? '',
                ]);
                $pageNumber++;
            }
            
            $chapterCount = count($storyData['chapters']);
            echo "✅ Buku ID $bookId: " . $storyData['judul'] . "\n";
            echo "   ├─ Chapters: $chapterCount\n";
            if (!empty($chapter['judul'])) {
                echo "   └─ Sample: " . substr($chapter['konten'] ?? '', 0, 100) . "...\n";
            }
        }
    }
    
    // Verify
    echo "\n" . str_repeat("═", 56) . "\n";
    echo "📋 Verification:\n";
    
    $result = DB::table('chapters')
        ->select(DB::raw('buku_id, COUNT(*) as chapter_count'))
        ->groupBy('buku_id')
        ->get();
    
    $totalChapters = 0;
    foreach ($result as $row) {
        $totalChapters += $row->chapter_count;
        echo "   ✓ Buku $row->buku_id: $row->chapter_count chapters\n";
    }
    
    echo "\n✅ Total chapters created: $totalChapters\n";
    echo "✅ Cerita siap ditampilkan saat user membaca buku!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Stack: " . $e->getTraceAsString() . "\n";
}
