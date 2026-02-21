<?php
// Quick test for DOCX parsing
$file = 'C:/xampp/htdocs/aplikasi-digital/storage/app/temp/test.docx';

if (!file_exists($file)) {
    echo "❌ File tidak ditemukan: $file\n";
    exit;
}

echo "📄 Testing DOCX Parsing\n";
echo "File: $file\n";
echo "File exists: " . (file_exists($file) ? "✅ Ya" : "❌ Tidak") . "\n";
echo "File size: " . filesize($file) . " bytes\n";
echo "Is readable: " . (is_readable($file) ? "✅ Ya" : "❌ Tidak") . "\n\n";

try {
    $zip = new ZipArchive();
    $result = $zip->open($file);
    
    echo "ZipArchive::open() result: $result\n";
    
    if ($result === true) {
        echo "✅ File berhasil dibuka sebagai ZIP\n";
        echo "Files in archive:\n";
        for ($i = 0; $i < $zip->numFiles; $i++) {
            echo "  - " . $zip->getNameIndex($i) . "\n";
        }
        
        $xmlData = $zip->getFromName('word/document.xml');
        if ($xmlData !== false) {
            echo "\n✅ word/document.xml ditemukan\n";
            echo "XML length: " . strlen($xmlData) . " bytes\n";
            
            // Try to parse XML
            try {
                $xml = new SimpleXMLElement($xmlData);
                echo "✅ XML berhasil di-parse\n";
                
                $paragraphs = $xml->xpath('//w:p');
                echo "Paragraph count: " . count($paragraphs) . "\n";
                
            } catch (Exception $e) {
                echo "❌ XML parsing error: " . $e->getMessage() . "\n";
            }
        } else {
            echo "\n❌ word/document.xml tidak ditemukan\n";
        }
        
        $zip->close();
    } else {
        echo "❌ Gagal membuka file: Error code $result\n";
        echo "Map error code to message:\n";
        $errors = [
            0 => 'No error',
            1 => 'Multi-disk zip files not supported',
            2 => 'Renaming temporary file failed',
            3 => 'Closing failed',
            4 => 'Seek failed',  
            5 => 'Read failed',
            6 => 'Write failed',
            7 => 'CRC failed',
            8 => 'Unsupported compression method',
            9 => 'Premature end of file',
            10 => 'Invalid argument',
            11 => 'Not a zip file',
            12 => 'And of file reached',
            13 => 'Can not open file',
            14 => 'Too many open files',
            15 => 'Invalid zip file',
            16 => 'No memory',
            17 => 'No entry'
        ];
        echo "Error: " . ($errors[$result] ?? "Unknown error $result") . "\n";
    }
} catch (Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
}
?>
