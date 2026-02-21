<?php
// Test both TXT and DOCX parsing

require_once 'vendor/autoload.php';

use App\Services\FileParserService;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Comprehensive File Parsing Test ===\n\n";

// Test 1: TXT file
echo "TEST 1: TXT File Parsing\n";
echo "------------------------\n";

if (file_exists('SAMPLE_STORY.txt')) {
    try {
        $result = FileParserService::parseFile('SAMPLE_STORY.txt');
        echo "✓ TXT parsing successful!\n";
        echo "  Length: " . strlen($result) . " chars, Lines: " . count(explode("\n", $result)) . "\n";
        echo "  First 100 chars: " . substr($result, 0, 100) . "...\n\n";
    } catch (\Exception $e) {
        echo "✗ TXT parsing failed: " . $e->getMessage() . "\n\n";
    }
} else {
    echo "✗ SAMPLE_STORY.txt not found\n\n";
}

// Test 2: DOCX from TXT
echo "TEST 2: DOCX Created from TXT\n";
echo "-----------------------------\n";

$docxFile = 'TEST_STORY_FROM_TXT.docx';

// Read TXT
$txtContent = file_get_contents('SAMPLE_STORY.txt');
$lines = array_filter(explode("\n", $txtContent));

// Create DOCX
$zip = new ZipArchive();
if ($zip->open($docxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    $zip->addEmptyDir('_rels');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
    $zip->addEmptyDir('word');
    $zip->addEmptyDir('word/_rels');
    
    $docXml = '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>';
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line) && $line !== '---') {
            $line = htmlspecialchars($line, ENT_XML1, 'UTF-8');
            $docXml .= '<w:p><w:r><w:t>' . $line . '</w:t></w:r></w:p>';
        }
    }
    
    $docXml .= '</w:body></w:document>';
    
    $zip->addFromString('word/document.xml', $docXml);
    $zip->close();
    
    echo "✓ Created $docxFile\n";
    
    // Parse it
    try {
        $result = FileParserService::parseFile($docxFile);
        echo "✓ DOCX parsing successful!\n";
        echo "  Length: " . strlen($result) . " chars, Lines: " . count(array_filter(explode("\n", $result))) . "\n";
        echo "  First 100 chars: " . substr($result, 0, 100) . "...\n";
        
        // Verify key content
        if (strpos($result, 'KISAH CINTA') !== false && strpos($result, 'Rina') !== false) {
            echo "✓ Content verified - contains expected story text\n";
        } else {
            echo "⚠ Warning: Expected story content not found\n";
        }
    } catch (\Exception $e) {
        echo "✗ DOCX parsing failed: " . $e->getMessage() . "\n";
    }
    
    // Clean up
    if (file_exists($docxFile)) {
        unlink($docxFile);
        echo "✓ Cleaned up test file\n";
    }
} else {
    echo "✗ Could not create DOCX file\n";
}

echo "\n=== All Tests Complete ===\n";
?>
