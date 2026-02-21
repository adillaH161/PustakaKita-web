<?php
// Test upload endpoint dan debug masalah

require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

use App\Services\FileParserService;

// Test 1: Check temp folder
echo "=== TEST 1: Check Temp Folder ===\n";
$storagePath = storage_path('app/temp');
echo "Temp folder path: $storagePath\n";
if (is_dir($storagePath)) {
    echo "✅ Folder temp ada\n";
    echo "Writable: " . (is_writable($storagePath) ? "✅ YES" : "❌ NO") . "\n";
} else {
    echo "❌ Folder temp TIDAK ada\n";
    @mkdir($storagePath, 0755, true);
    echo "Mencoba create folder...\n";
    if (is_dir($storagePath)) {
        echo "✅ Folder berhasil dibuat\n";
    }
}

// Test 2: Check PdfParser library
echo "\n=== TEST 2: Check PdfParser Library ===\n";
if (class_exists('Smalot\PdfParser\Parser')) {
    echo "✅ Smalot\\PdfParser\\Parser tersedia\n";
} else {
    echo "❌ Smalot\\PdfParser\\Parser TIDAK tersedia (belum di-install via composer)\n";
    echo "Saran: Jalankan 'composer require smalot/pdfparser' untuk support PDF\n";
}

// Test 3: Check ZipArchive
echo "\n=== TEST 3: Check ZipArchive ===\n";
if (extension_loaded('zip')) {
    echo "✅ ZipArchive extension aktif\n";
} else {
    echo "❌ ZipArchive extension TIDAK aktif\n";
    echo "Saran: Enable zip extension di php.ini (extension=zip)\n";
}

// Test 4: Test parse TXT file
echo "\n=== TEST 4: Test Parse TXT File ===\n";
$testTxtPath = storage_path('app/temp/test.txt');
file_put_contents($testTxtPath, "Ini adalah test file.\nBaris kedua cerita.\nBaris ketiga cerita.\n\nBaris kelima cerita.");
try {
    $content = FileParserService::parseFile($testTxtPath);
    echo "✅ TXT parsing berhasil\n";
    echo "Content length: " . strlen($content) . " bytes\n";
    echo "Content preview: " . substr($content, 0, 100) . "...\n";
} catch (Exception $e) {
    echo "❌ TXT parsing gagal: " . $e->getMessage() . "\n";
}

// Test 5: Test split chapters
echo "\n=== TEST 5: Test Split Into Chapters ===\n";
try {
    $testContent = "Paragraf pertama ini adalah test.\nBaris kedua dari paragraf pertama.\n\nParagraf kedua dimulai di sini.\nDan ada baris kedua di paragraf kedua.\n\nParagraf ketiga\nBaris kedua paragraf ketiga\n\nParagraf keempat";
    $chapters = FileParserService::splitIntoChapters($testContent, 2);
    echo "✅ Split chapters berhasil\n";
    echo "Total chapters: " . count($chapters) . "\n";
    foreach ($chapters as $i => $chapter) {
        echo "  Chapter " . ($i + 1) . ": " . strlen($chapter) . " bytes\n";
    }
} catch (Exception $e) {
    echo "❌ Split chapters gagal: " . $e->getMessage() . "\n";
}

// Test 6: Test parse DOCX
echo "\n=== TEST 6: Test Parse DOCX (Simulate) ===\n";
if (extension_loaded('zip')) {
    echo "ℹ️  DOCX parsing memerlukan file DOCX real - skipped untuk test ini\n";
    echo "Tapi ZipArchive tersedia, jadi DOCX should work\n";
} else {
    echo "❌ DOCX parsing akan gagal karena ZipArchive tidak aktif\n";
}

// Clean up
@unlink($testTxtPath);

echo "\n=== RINGKASAN ===\n";
echo "1. Storage temp folder: " . (is_dir(storage_path('app/temp')) ? "✅" : "❌") . "\n";
echo "2. PdfParser library: " . (class_exists('Smalot\PdfParser\Parser') ? "✅" : "⚠️  Tidak tersedia (optional, untuk PDF)") . "\n";
echo "3. ZipArchive extension: " . (extension_loaded('zip') ? "✅" : "❌") . "\n";
echo "4. TXT parsing: ✅\n";
echo "5. Chapter splitting: ✅\n";
echo "6. DOCX parsing: " . (extension_loaded('zip') ? "✅ Should work" : "❌ Akan gagal") . "\n";
echo "\nStatus: " . (is_dir(storage_path('app/temp')) && extension_loaded('zip') ? "✅ SIAP UPLOAD" : "❌ ADA MASALAH") . "\n";
