<?php
// Test FileParserService with test_docx_debug.docx

require_once 'vendor/autoload.php';

use App\Services\FileParserService;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Create test DOCX
echo "=== Creating test DOCX ===\n";

$zip = new ZipArchive();
$docxFile = 'test_docx_debug.docx';

if ($zip->open($docxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot create DOCX file");
}

$zip->addEmptyDir('_rels');

$relsContent = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
    <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>
</Relationships>';
$zip->addFromString('_rels/.rels', $relsContent);

$contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
    <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
    <Default Extension="xml" ContentType="application/xml"/>
    <Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>
</Types>';
$zip->addFromString('[Content_Types].xml', $contentTypesXml);

$zip->addEmptyDir('word');
$zip->addEmptyDir('word/_rels');

$docXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:body>
        <w:p>
            <w:r>
                <w:t>This is a test paragraph.</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:r>
                <w:t>This is the second paragraph.</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:r>
                <w:t>And a third one for completeness.</w:t>
            </w:r>
        </w:p>
    </w:body>
</w:document>';

$zip->addFromString('word/document.xml', $docXml);
$zip->close();

echo "✓ Created $docxFile\n\n";

// Now test parsing
echo "=== Testing FileParserService::parseFile() ===\n";

try {
    $result = FileParserService::parseFile($docxFile);
    echo "✓ Parsing successful!\n";
    echo "Result:\n";
    echo $result;
    echo "\n\n";
    
    // Verify it contains expected text
    if (strpos($result, 'test document') !== false || strpos($result, 'second paragraph') !== false) {
        echo "✓ Content verified - contains expected text\n";
    } else {
        echo "✗ Content verification failed - does not contain expected text\n";
        echo "Raw result length: " . strlen($result) . "\n";
        echo "Raw output (hex): " . bin2hex(substr($result, 0, 50)) . "\n";
    }
} catch (\Exception $e) {
    echo "✗ Parsing failed with error:\n";
    echo $e->getMessage() . "\n";
    echo "\nFull trace:\n";
    echo $e->getTraceAsString() . "\n";
}

// Clean up
if (file_exists($docxFile)) {
    unlink($docxFile);
    echo "\n✓ Cleaned up test file\n";
}
?>
