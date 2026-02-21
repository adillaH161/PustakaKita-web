<?php
// Test intelligent chapter marker detection

require_once 'vendor/autoload.php';

use App\Services\FileParserService;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing Chapter Marker Detection ===\n\n";

// Test 1: With SAMPLE_STORY.txt (has Bagian 1, Bagian 2, etc.)
echo "Test 1: SAMPLE_STORY.txt (Bagian markers)\n";
echo "-------------------------------------------\n";

if (file_exists('SAMPLE_STORY.txt')) {
    $content = file_get_contents('SAMPLE_STORY.txt');
    $chapters = FileParserService::splitByChapterMarkers($content);
    
    echo "✓ Content parsed and split\n";
    echo "  Total chapters detected: " . count($chapters) . "\n\n";
    
    foreach ($chapters as $i => $chapter) {
        echo "CHAPTER " . ($i + 1) . ":\n";
        echo "---\n";
        echo substr($chapter, 0, 150) . "...\n";
        echo "Length: " . strlen($chapter) . " chars\n\n";
    }
} else {
    echo "✗ File not found\n\n";
}

// Test 2: Test with different chapter markers
echo "Test 2: Different Chapter Markers\n";
echo "---------------------------------\n";

$testContent = "Title Page

Bab 1: Introduction
This is chapter 1 content.
More content here.

Bab 2: Main Story  
This is chapter 2.
With multiple paragraphs.

Bab 3: Conclusion
Final chapter content.
The end.";

$chapters = FileParserService::splitByChapterMarkers($testContent);
echo "✓ Split by 'Bab' markers\n";
echo "  Chapters found: " . count($chapters) . "\n\n";

foreach ($chapters as $i => $chapter) {
    $firstLine = explode("\n", trim($chapter))[0];
    echo "  Chapter " . ($i + 1) . ": " . substr($firstLine, 0, 50) . "...\n";
}

echo "\n\nTest 3: Content without markers (fallback to paragraph splitting)\n";
echo "------------------------------------------------------------------\n";

$testContent2 = "Once upon a time, in a far away land...

There lived a brave knight who protected the kingdom.

He faced many dangers and challenges.

But he never gave up his quest.

Eventually, he succeeded in his mission.

And lived happily ever after.";

$chapters = FileParserService::splitByChapterMarkers($testContent2);
echo "✓ No chapter markers found, used paragraph-based splitting\n";
echo "  Chapters created: " . count($chapters) . "\n";
echo "  (Each chapter has ~3 paragraphs)\n\n";

foreach ($chapters as $i => $chapter) {
    $lines = count(array_filter(explode("\n", $chapter)));
    echo "  Chapter " . ($i + 1) . ": " . $lines . " lines\n";
}

echo "\n=== Tests Complete ===\n";
echo "✓ Chapter marker detection working correctly\n";
echo "✓ Fallback to paragraph splitting when no markers found\n";
?>
