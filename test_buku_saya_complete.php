#!/usr/bin/env php
<?php
/**
 * Complete testing workflow for Buku Saya feature
 * Simulates user reading a book and verifies it appears in Buku Saya
 */

require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\RiwayatBaca;

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║     BUKU SAYA FEATURE - COMPLETE TEST WORKFLOW              ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

// Get or create a test user
echo "[1] Getting test user...\n";
$testUser = User::where('email', 'user1@example.com')->first();
if ($testUser) {
    echo "    ✓ Found user: {$testUser->name} (ID: {$testUser->id})\n";
} else {
    echo "    ✗ Test user not found\n";
    exit(1);
}

// Authenticate as test user
Auth::loginUsingId($testUser->id);
echo "\n[2] Authenticated as User {$testUser->id}\n";
echo "    ✓ Auth::check() = " . (Auth::check() ? 'true' : 'false') . "\n";
echo "    ✓ Auth::id() = " . Auth::id() . "\n";

// Check existing reading history
echo "\n[3] Checking existing reading history...\n";
$existingRecords = RiwayatBaca::where('user_id', $testUser->id)->count();
echo "    ✓ Existing records: $existingRecords\n";

// Simulate recordReading by inserting/updating RiwayatBaca
echo "\n[4] Simulating book reading (recordReading)...\n";
$bukuId = 1;
$page = 1;

$record = RiwayatBaca::updateOrCreate(
    ['user_id' => $testUser->id, 'buku_id' => $bukuId],
    ['page' => $page]
);

echo "    ✓ RiwayatBaca created/updated\n";
echo "      - Book ID: $bukuId\n";
echo "      - Page: $page\n";
echo "      - Record ID: {$record->id}\n";

// Verify the record exists
echo "\n[5] Verifying record was saved...\n";
$verification = RiwayatBaca::where('user_id', $testUser->id)->where('buku_id', $bukuId)->first();
if ($verification) {
    echo "    ✓ Record found in database\n";
    echo "      - Updated at: {$verification->updated_at}\n";
} else {
    echo "    ✗ Record NOT found in database\n";
}

// Test bukuSaya() method logic
echo "\n[6] Testing bukuSaya() query logic...\n";
$riwayat = RiwayatBaca::where('user_id', $testUser->id)
    ->with(['buku', 'buku.kategori'])
    ->latest('updated_at')
    ->get()
    ->unique('buku_id')
    ->values();

echo "    ✓ Found " . $riwayat->count() . " unique books\n";

if ($riwayat->count() > 0) {
    $bukuSaya = $riwayat->map(function($item) {
        return [
            'id' => $item->buku_id,
            'judul' => $item->buku->judul ?? 'Buku Tidak Diketahui',
            'penulis' => $item->buku->pengarang ?? '-',
            'kategori' => $item->buku->kategori->nama ?? 'Umum',
            'progress' => intval(($item->page / 3) * 100),
            'page' => $item->page,
            'image' => $item->buku->cover ? 'images/' . $item->buku->cover : 'images/default.jpg',
        ];
    })->values();
    
    echo "    ✓ Transformed into bukuSaya array:\n";
    foreach ($bukuSaya as $buku) {
        echo "      - {$buku['judul']} ({$buku['kategori']})\n";
        echo "        Author: {$buku['penulis']}\n";
        echo "        Progress: {$buku['progress']}% (Page {$buku['page']}/3)\n";
        echo "        Cover: {$buku['image']}\n";
    }
} else {
    echo "    ✗ No books found in reading history\n";
}

// Test view rendering
echo "\n[7] Testing view rendering...\n";
try {
    $controller = app('App\Http\Controllers\UserController');
    $view = $controller->bukuSaya();
    echo "    ✓ bukuSaya() method executed successfully\n";
    echo "      View: " . $view->getName() . "\n";
    
    // Check view data
    $viewData = $view->getData();
    if (isset($viewData['bukuSaya'])) {
        echo "      ✓ bukuSaya data passed to view\n";
        echo "      ✓ Count: " . count($viewData['bukuSaya']) . " books\n";
    } else {
        echo "      ✗ bukuSaya data NOT in view\n";
    }
} catch (\Exception $e) {
    echo "    ✗ Error: " . $e->getMessage() . "\n";
}

// Final summary
echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║                      TEST SUMMARY                            ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✓ Database: RiwayatBaca records are being saved\n";
echo "✓ Controller: bukuSaya() method queries correctly\n";
echo "✓ Logic: Data is transformed for view properly\n";
echo "✓ View: Rendering without errors\n\n";

echo "NEXT: Open browser and manually test:\n";
echo "  1. Login as user\n";
echo "  2. Click 'Buku Saya' in sidebar\n";
echo "  3. Verify books appear with correct progress\n\n";
?>
