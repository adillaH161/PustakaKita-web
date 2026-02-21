<?php
// Test admin form upload with DOCX file

require_once 'vendor/autoload.php';

use Illuminate\Http\UploadedFile;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');

echo "=== Testing Admin Book Upload with DOCX ===\n\n";

// Create HTTP client
$client = new \GuzzleHttp\Client([
    'base_uri' => 'http://localhost/aplikasi-digital/',
    'verify' => false,
    'cookies' => \GuzzleHttp\Cookie\CookieJar::fromArray([], 'localhost'),
]);

// Step 1: Get login page to extract CSRF token
echo "Step 1: Getting CSRF token...\n";

try {
    $response = $client->get('login');
    $html = $response->getBody()->getContents();
    
    // Extract CSRF token
    preg_match('/<input[^>]*name="csrf_field"[^>]*value="([^"]*)"/', $html, $matches);
    $csrfToken = $matches[1] ?? null;
    
    if (!$csrfToken) {
        preg_match('/<meta[^>]*name="csrf-token"[^>]*content="([^"]*)"/', $html, $matches);
        $csrfToken = $matches[1] ?? null;
    }
    
    if (!$csrfToken) {
        echo "✗ Could not extract CSRF token\n";
        echo "  HTML snippet: " . substr($html, 0, 500) . "\n";
        exit(1);
    }
    
    echo "✓ Got CSRF token: " . substr($csrfToken, 0, 20) . "...\n\n";
} catch (\Exception $e) {
    echo "✗ Failed to get login page: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 2: Login as admin
echo "Step 2: Logging in as admin...\n";

try {
    $response = $client->post('login', [
        'form_params' => [
            'csrf_field' => $csrfToken,
            'email' => 'admin@example.com',
            'password' => 'password123',
        ],
        'allow_redirects' => true,
    ]);
    
    echo "✓ Login request sent\n\n";
} catch (\Exception $e) {
    echo "✗ Login failed: " . $e->getMessage() . "\n";
    // Continue anyway, some tests might work without login
}

// Step 3: Create test DOCX file
echo "Step 3: Creating test DOCX file...\n";

$docxFile = 'test_upload_story.docx';
$zip = new ZipArchive();

if ($zip->open($docxFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot create DOCX file\n");
}

$zip->addEmptyDir('_rels');
$zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
$zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/></Types>');
$zip->addEmptyDir('word');
$zip->addEmptyDir('word/_rels');

$docXml = '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>';
$docXml .= '<w:p><w:r><w:t>Chapter 1: Test Story</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>This is a test story for upload testing.</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>Chapter 2: More Content</w:t></w:r></w:p>';
$docXml .= '<w:p><w:r><w:t>This chapter contains additional test content.</w:t></w:r></w:p>';
$docXml .= '</w:body></w:document>';

$zip->addFromString('word/document.xml', $docXml);
$zip->close();

echo "✓ Created test DOCX file\n\n";

// Step 4: Test direct file parsing (what admin form will do)
echo "Step 4: Testing direct file parsing (admin flow)...\n";

require_once 'app/Services/FileParserService.php';

use App\Services\FileParserService;

try {
    $result = FileParserService::parseFile($docxFile);
    
    echo "✓ File parsed successfully!\n";
    echo "  Content length: " . strlen($result) . " characters\n";
    echo "  Content preview:\n";
    echo "    " . str_replace("\n", "\n    ", substr($result, 0, 150)) . "\n\n";
    
    // Simulate chapter splitting
    $lines = array_filter(explode("\n", $result));
    echo "  Total lines: " . count($lines) . "\n";
    echo "  Would create " . count($lines) . " chapters\n\n";
} catch (\Exception $e) {
    echo "✗ Parsing failed: " . $e->getMessage() . "\n\n";
}

// Clean up
if (file_exists($docxFile)) {
    unlink($docxFile);
    echo "✓ Cleaned up test file\n";
}

echo "\n=== Test Complete ===\n";
?>
