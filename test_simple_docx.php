<?php
// Simple direct test of DOCX 파싱 without Laravel

echo "=== Simple DOCX Test ===\n\n";

// Create DOCX
$docxFile = 'test_simple.docx';
$zip = new ZipArchive();

if ($zip->open($docxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot create DOCX file");
}

$zip->addEmptyDir('_rels');
$zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
$zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
$zip->addEmptyDir('word');
$zip->addEmptyDir('word/_rels');
$zip->addFromString('word/document.xml', '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>Test content here</w:t></w:r></w:p></w:body></w:document>');
$zip->close();

echo "1. DOCX created: $docxFile\n";

// Test 1: Open and read
$zip = new ZipArchive();
$ret = $zip->open($docxFile);
echo "2. Zip open result: $ret (TRUE=6, so 0 is success in PHP 8.2)\n";

if ($ret === TRUE) {
    echo "3. Files in ZIP:\n";
    for ($i = 0; $i < $zip->numFiles; $i++) {
        echo "   - " . $zip->getNameIndex($i) . "\n";
    }
    
    echo "4. Reading word/document.xml:\n";
    $xmlData = $zip->getFromName('word/document.xml');
    
    if ($xmlData === false) {
        echo "   ERROR: getFromName returned false\n";
    } else {
        echo "   ✓ Read " . strlen($xmlData) . " bytes\n";
        echo "   Content:\n";
        echo "   " . substr($xmlData, 0, 200) . "\n";
        
        echo "\n5. Testing XML parsing:\n";
        try {
            libxml_use_internal_errors(true);
            $xml = new SimpleXMLElement($xmlData, LIBXML_NOCDATA);
            libxml_clear_errors();
            
            echo "   ✓ XML parsed successfully\n";
            
            // Try to get namespaces
            $ns = $xml->getNamespaces(true);
            echo "   Namespaces: " . json_encode($ns) . "\n";
            
            // Try to extract text
            if (!empty($ns['w'])) {
                $body = $xml->children($ns['w']);
                foreach ($body->p as $p) {
                    $r = $p->children($ns['w']);
                    foreach ($r->r as $run) {
                        $t = $run->children($ns['w']);
                        echo "   Found text: " . (string)$t->t . "\n";
                    }
                }
            }
        } catch (Exception $e) {
            echo "   ERROR: " . $e->getMessage() . "\n";
            if (function_exists('libxml_get_errors')) {
                foreach (libxml_get_errors() as $err) {
                    echo "   XML Error: " . $err->message . "\n";
                }
            }
        }
    }
    
    $zip->close();
} else {
    echo "ERROR: Failed to open ZIP, code: $ret\n";
    $error = match($ret) {
        1 => "ER_INCONS",
        2 => "ER_INVAL",
        3 => "ER_MEMORY",
        4 => "ER_NOENT",
        5 => "ER_NOZIP",
        6 => "ER_OPEN",
        7 => "ER_READ",
        8 => "ER_SEEK",
        default => "UNKNOWN"
    };
    echo "Error code: $error\n";
}

// Clean up
if (file_exists($docxFile)) {
    unlink($docxFile);
    echo "\n6. Cleaned up\n";
}
?>
