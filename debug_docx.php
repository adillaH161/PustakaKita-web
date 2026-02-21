<?php
// Debug DOCX file content

$docxFile = 'SAMPLE_STORY.docx';

if ($docxFile && file_exists($docxFile)) {
    $zip = new ZipArchive();
    if ($zip->open($docxFile) === TRUE) {
        echo "=== DOCX File Contents ===\n";
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            $stat = $zip->statIndex($i);
            echo "File $i: $name (Size: {$stat['size']} bytes)\n";
        }
        
        echo "\n=== Extracting word/document.xml ===\n";
        $xmlData = $zip->getFromName('word/document.xml');
        
        if ($xmlData !== false) {
            echo "Successfully read " . strlen($xmlData) . " bytes\n";
            echo "First 500 chars:\n";
            echo substr($xmlData, 0, 500);
            echo "\n\n";
            
            // Check if it's valid XML
            echo "=== XML Validation ===\n";
            libxml_use_internal_errors(true);
            $xml = @simplexml_load_string($xmlData);
            if ($xml === false) {
                echo "✗ Not valid XML. Errors:\n";
                foreach (libxml_get_errors() as $error) {
                    echo "  - " . $error->message;
                }
            } else {
                echo "✓ Valid XML\n";
                // List namespaces
                $namespaces = $xml->getNamespaces(true);
                echo "Namespaces:\n";
                foreach ($namespaces as $prefix => $ns) {
                    echo "  $prefix => $ns\n";
                }
            }
            libxml_clear_errors();
        } else {
            echo "Failed to read word/document.xml\n";
        }
        
        $zip->close();
    } else {
        echo "Failed to open DOCX file\n";
    }
} else {
    echo "DOCX file not found\n";
}

// Also create one fresh to test
echo "\n\n=== Creating fresh DOCX for testing ===\n";

function createDocxForTesting($filename = 'test_docx_debug.docx')
{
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
    $docXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">
    <w:body>
        <w:p>
            <w:r>
                <w:t>This is a test document.</w:t>
            </w:r>
        </w:p>
        <w:p>
            <w:r>
                <w:t>Line 2 of test.</w:t>
            </w:r>
        </w:p>
    </w:body>
</w:document>';
    
    $zip->addFromString('word/document.xml', $docXml);
    
    $zip->close();
    
    return true;
}

createDocxForTesting();
echo "Created test_docx_debug.docx\n\n";

// Now test this
$zip = new ZipArchive();
if ($zip->open('test_docx_debug.docx') === TRUE) {
    echo "=== Test DOCX Contents ===\n";
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        echo "File $i: $name\n";
    }
    
    $xmlData = $zip->getFromName('word/document.xml');
    echo "\n=== Extracted XML ===\n";
    echo $xmlData . "\n";
    
    $zip->close();
}
?>
