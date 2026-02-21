<?php
// Direct test of what happens when admin uploads a DOCX file

require_once 'vendor/autoload.php';

use App\Services\FileParserService;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Simulating Admin Form Upload with DOCX ===\n\n";

// Step 1: Create test DOCX
echo "Step 1: Creating test DOCX file for upload...\n";

$storyFile = 'upload_test.docx';
$zip = new ZipArchive();

if ($zip->open($storyFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    echo "✗ Cannot create DOCX\n";
    exit(1);
}

$zip->addEmptyDir('_rels');
$zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
$zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
$zip->addEmptyDir('word');
$zip->addEmptyDir('word/_rels');

$docXml = '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>';
$docXml .= '<w:p><w:r><w:t>PERCOBAAN UPLOAD DOCX</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t></w:t></w:r></w:p>';  // Empty line
$docXml .= '<w:p><w:r><w:t>Bab 1: Pengenalan</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>Ini adalah cerita pertama yang di-upload dalam format DOCX.</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>Testing DOCX parsing dengan FileParserService.</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t></w:t></w:r></w:p>';  // Empty line
$docXml .= '<w:p><w:r><w:t>Bab 2: Isi Cerita</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>Ini adalah bagian kedua dari cerita test.</w:t></w:r></w:p>';
$docXml .= '</w:body></w:document>';

$zip->addFromString('word/document.xml', $docXml);
$zip->close();

echo "✓ Created DOCX file: $storyFile (" . filesize($storyFile) . " bytes)\n\n";

// Step 2: Parse file (what AdminController::addBuku or updateBuku does)
echo "Step 2: Parsing file with FileParserService::parseFile()...\n";

try {
    $content = FileParserService::parseFile($storyFile);
    
    echo "✓ File parsed successfully!\n";
    echo "  Content length: " . strlen($content) . " characters\n";
    echo "  Content lines: " . count(array_filter(explode("\n", $content))) . "\n\n";
    
    echo "Parsed content:\n";
    echo "---\n" . $content . "\n---\n\n";
} catch (\Exception $e) {
    echo "✗ Parsing failed:\n";
    echo "  Error: " . $e->getMessage() . "\n";
    echo "  Trace: " . $e->getTraceAsString() . "\n";
    
    // Clean up and exit
    if (file_exists($storyFile)) {
        unlink($storyFile);
    }
    exit(1);
}

// Step 3: Simulate chapter creation (what AdminController does)
echo "Step 3: Simulating chapter creation...\n";

$lines = explode("\n", $content);
$chapters = [];
$currentChapter = '';

foreach ($lines as $line) {
    $trimmed = trim($line);
    
    if (empty($trimmed)) {
        if (!empty($currentChapter)) {
            $chapters[] = trim($currentChapter);
            $currentChapter = '';
        }
    } else {
        $currentChapter .= $trimmed . " ";
    }
}

if (!empty($currentChapter)) {
    $chapters[] = trim($currentChapter);
}

echo "✓ Would create " . count($chapters) . " chapters:\n";
foreach ($chapters as $i => $chapter) {
    echo "  [Chapter " . ($i + 1) . "] " . substr($chapter, 0, 60) . "...\n";
}

// Step 4: Check for any errors in logs
echo "\nStep 4: Checking Laravel error logs...\n";

$logFile = 'storage/logs/laravel.log';
if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    
    // Check for recent errors
    $lines = explode("\n", $logContent);
    $recentErrors = array_filter(array_slice($lines, -20), function($line) {
        return strpos($line, 'ERROR') !== false || strpos($line, 'Exception') !== false;
    });
    
    if (!empty($recentErrors)) {
        echo "⚠ Found errors in logs:\n";
        foreach ($recentErrors as $error) {
            echo "  " . substr($error, 0, 100) . "...\n";
        }
    } else {
        echo "✓ No recent errors in logs\n";
    }
}

// Clean up
if (file_exists($storyFile)) {
    unlink($storyFile);
    echo "\n✓ Cleaned up test file\n";
}

echo "\n=== Simulation Complete ===\n";
echo "✓ DOCX parsing works correctly!\n";
echo "✓ Admin upload should now work without Zip errors\n";
?>
