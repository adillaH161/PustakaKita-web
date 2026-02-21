<?php
// Test FileParserService with sample story files

require_once 'vendor/autoload.php';

use App\Services\FileParserService;
use Illuminate\Support\Facades\Storage;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test 1: Parse TXT file
echo "=== TEST 1: Parse TXT file ===\n";

$sampleFile = 'SAMPLE_STORY.txt';
if (file_exists($sampleFile)) {
    try {
        $content = FileParserService::parseFile($sampleFile);
        echo "✓ TXT parsing successful!\n";
        echo "Content length: " . strlen($content) . " characters\n";
        echo "First 200 chars: " . substr($content, 0, 200) . "...\n\n";
    } catch (\Exception $e) {
        echo "✗ TXT parsing failed: " . $e->getMessage() . "\n\n";
    }
} else {
    echo "✗ Sample file not found\n\n";
}

// Test 2: Create and parse DOCX file
echo "=== TEST 2: Create DOCX from TXT and parse ===\n";

try {
    $docxFile = 'SAMPLE_STORY.docx';
    createSimpleDocx($docxFile);
    echo "✓ DOCX file created at: $docxFile\n";
    
    // Parse DOCX
    $content = FileParserService::parseFile($docxFile);
    echo "✓ DOCX parsing successful!\n";
    echo "Content length: " . strlen($content) . " characters\n";
    echo "First 200 chars: " . substr($content, 0, 200) . "...\n\n";
    
    // Clean up
    if (file_exists($docxFile)) {
        unlink($docxFile);
        echo "✓ DOCX file cleaned up\n";
    }
} catch (\Exception $e) {
    echo "✗ DOCX test failed: " . $e->getMessage() . "\n";
    if (function_exists('xdebug_get_traceback')) {
        echo "\nTraceback:\n";
        echo xdebug_get_traceback();
    }
}

// Helper function to create a simple DOCX
function createSimpleDocx($filename = 'SAMPLE_STORY.docx')
{
    // Read TXT content
    $txtContent = file_get_contents('SAMPLE_STORY.txt');
    
    // Create DOCX (ZIP) structure
    $zip = new ZipArchive();
    
    if ($zip->open($filename, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
        throw new Exception("Cannot create DOCX file");
    }
    
    // Add _rels directory
    $zip->addEmptyDir('_rels');
    
    // Add .rels file
    $relsContent = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>';
    $zip->addFromString('_rels/.rels', $relsContent);
    
    // Add [Content_Types].xml
    $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>';
    $zip->addFromString('[Content_Types].xml', $contentTypesXml);
    
    // Add word directory
    $zip->addEmptyDir('word');
    
    // Add word/_rels directory
    $zip->addEmptyDir('word/_rels');
    
    // Add word/document.xml with content
    $docXml = createDocumentXml($txtContent);
    $zip->addFromString('word/document.xml', $docXml);
    
    $zip->close();
    
    return true;
}

// Helper function to create document.xml content
function createDocumentXml($text)
{
    $lines = explode("\n", $text);
    
    $paragraphs = '';
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line) && $line !== '---') {
            // Escape XML special chars
            $line = htmlspecialchars($line, ENT_XML1, 'UTF-8');
            $paragraphs .= '<w:p>
                <w:r>
                    <w:t>' . $line . '</w:t>
                </w:r>
            </w:p>
            ';
        }
    }
    
    return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main" 
           xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
    <w:body>
        ' . $paragraphs . '
    </w:body>
</w:document>';
}

echo "\n=== Test Complete ===\n";
?>