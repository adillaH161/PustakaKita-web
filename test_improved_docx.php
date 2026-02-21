<?php
// Test improved FileParserService with DOCX

require_once 'vendor/autoload.php';

use App\Services\FileParserService;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Testing FileParserService with Improved DOCX Handler ===\n\n";

// Create test DOCX
$docxFile = 'test_docx_improved.docx';
$zip = new ZipArchive();

if ($zip->open($docxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot create DOCX");
}

$zip->addEmptyDir('_rels');
$zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
$zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
$zip->addEmptyDir('word');
$zip->addEmptyDir('word/_rels');

$docXml = '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>';
$docXml .= '<w:p><w:r><w:t>Chapter 1: Introduction</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>This is the first paragraph of our test document.</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>It contains multiple lines.</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t></w:t></w:r></w:p>';  // Empty paragraph
$docXml .= '<w:p><w:r><w:t>Chapter 2: Main Content</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>Here is more content in the second chapter.</w:t></w:r></w:p>';
$docXml .= '</w:body></w:document>';

$zip->addFromString('word/document.xml', $docXml);
$zip->close();

echo "✓ Created test DOCX file: $docxFile\n\n";

// Test parsing
echo "=== Testing parseFile() ===\n";

try {
    $result = FileParserService::parseFile($docxFile);
    
    echo "✓ Parsing successful!\n";
    echo "Content length: " . strlen($result) . " characters\n";
    echo "Lines: " . count(array_filter(explode("\n", $result))) . "\n\n";
    
    echo "=== Parsed Content ===\n";
    echo $result;
    echo "\n";
    
    // Verify expected content
    $checks = [
        'Chapter 1' => strpos($result, 'Chapter 1') !== false,
        'Introduction' => strpos($result, 'Introduction') !== false,
        'first paragraph' => strpos($result, 'first paragraph') !== false,
        'Chapter 2' => strpos($result, 'Chapter 2') !== false,
    ];
    
    echo "\n=== Content Verification ===\n";
    foreach ($checks as $label => $ok) {
        echo ($ok ? "✓" : "✗") . " Found: $label\n";
    }
    
} catch (\Exception $e) {
    echo "✗ Parsing failed:\n";
    echo $e->getMessage() . "\n\n";
    echo "Trace:\n" . $e->getTraceAsString() . "\n";
}

// Clean up
if (file_exists($docxFile)) {
    unlink($docxFile);
    echo "\n✓ Cleaned up test file\n";
}
?>
