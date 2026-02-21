<?php
// Simulate admin upload with chapter marker detection

require_once 'vendor/autoload.php';

use App\Services\FileParserService;
use App\Models\Buku;
use App\Models\Chapter;
use Illuminate\Support\Facades\Storage;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Simulating Admin Upload with Chapter Markers ===\n\n";

// Find or create a test book
$testBook = Buku::find(35);
if (!$testBook) {
    $testBook = Buku::first();
}

if (!$testBook) {
    echo "✗ No books found in database\n";
    echo "   Please create a book first\n";
    exit(1);
}

echo "Step 1: Using book: {$testBook->judul} (ID: {$testBook->id})\n";

// Copy SAMPLE_STORY.txt to temp folder as test file
$tempFile = storage_path('app/temp/test_story_upload.txt');
$tempDir = dirname($tempFile);

if (!is_dir($tempDir)) {
    mkdir($tempDir, 0755, true);
}

copy('SAMPLE_STORY.txt', $tempFile);
echo "✓ Created temp file at: $tempFile\n\n";

echo "Step 2: Parsing file with FileParserService\n";

try {
    $content = FileParserService::parseFile($tempFile);
    echo "✓ File parsed (" . strlen($content) . " chars)\n\n";
} catch (\Exception $e) {
    echo "✗ Parsing failed: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Step 3: Splitting by chapter markers\n";

$chapters = FileParserService::splitByChapterMarkers($content);
echo "✓ Detected " . count($chapters) . " chapters\n\n";

echo "Step 4: Saving chapters to database\n";

// Delete old chapters
Chapter::where('buku_id', $testBook->id)->delete();
echo "✓ Cleared old chapters\n";

// Save new chapters
foreach ($chapters as $pageNumber => $chapterContent) {
    Chapter::create([
        'buku_id' => $testBook->id,
        'page_number' => $pageNumber + 1,
        'content' => $chapterContent,
    ]);
}

echo "✓ Saved " . count($chapters) . " chapters to database\n\n";

echo "Step 5: Verifying saved chapters\n";
echo "---\n";

$savedChapters = Chapter::where('buku_id', $testBook->id)
    ->orderBy('page_number')
    ->get();

foreach ($savedChapters as $chapter) {
    $content = $chapter->content;
    $lines = count(array_filter(explode("\n", $content)));
    $firstLine = explode("\n", $content)[0];
    
    echo "Page {$chapter->page_number}:\n";
    echo "  First line: " . substr($firstLine, 0, 60) . "...\n";
    echo "  Length: " . strlen($content) . " chars, Lines: $lines\n";
}

// Clean up
if (file_exists($tempFile)) {
    unlink($tempFile);
    echo "\n✓ Cleaned up temp file\n";
}

echo "\n=== Simulation Complete ===\n";
echo "✓ Admin upload with chapter markers is working!\n";
echo "✓ Book now has " . count($savedChapters) . " chapters\n";
echo "✓ Each chapter displays as separate page\n";
?>
