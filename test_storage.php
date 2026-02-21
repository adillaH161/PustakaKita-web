<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Storage;

echo "=== Storage Test ===\n\n";

// Test 1: Check if storage disk configured
echo "1. Disk Configuration:\n";
echo "   Default disk: " . config('filesystems.default') . "\n";
echo "   Public disk driver: " . config('filesystems.disks.public.driver') . "\n";
echo "   Public disk root: " . config('filesystems.disks.public.root') . "\n";
echo "   Public disk url: " . config('filesystems.disks.public.url') . "\n\n";

// Test 2: Check directory
echo "2. Directory Check:\n";
$dir = storage_path('app/public/buku');
echo "   Directory path: {$dir}\n";
echo "   Directory exists: " . (is_dir($dir) ? 'YES' : 'NO') . "\n";
echo "   Is writable: " . (is_writable($dir) ? 'YES' : 'NO') . "\n";
echo "   Permissions: " . substr(sprintf('%o', fileperms($dir)), -4) . "\n\n";

// Test 3: Try to create test file
echo "3. Test File Creation:\n";
try {
    $testContent = "test content";
    $testFile = "test_" . time() . ".txt";
    
    // Method 1: Direct write
    $result1 = file_put_contents("{$dir}/{$testFile}", $testContent);
    echo "   Direct file_put_contents: " . ($result1 ? 'SUCCESS' : 'FAILED') . "\n";
    
    if ($result1) {
        $testPath = "{$dir}/{$testFile}";
        echo "   File created: {$testPath}\n";
        echo "   File exists: " . (file_exists($testPath) ? 'YES' : 'NO') . "\n";
        echo "   File size: " . filesize($testPath) . " bytes\n";
        
        // Clean up
        unlink($testPath);
        echo "   Cleaned up test file\n";
    }
} catch (\Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}

// Test 4: Check existing files
echo "\n4. Existing Files:\n";
$files = scandir($dir);
$count = 0;
foreach ($files as $file) {
    if ($file !== '.' && $file !== '..' && $file !== '.gitkeep') {
        echo "   - {$file}\n";
        $count++;
    }
}
if ($count === 0) {
    echo "   (none)\n";
}

echo "\nDone.\n";
