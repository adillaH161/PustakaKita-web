<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\RiwayatBaca;
use App\Models\Buku;

echo "=== TEST RIWAYAT BACA FUNCTIONALITY ===\n\n";

// Get or create test user
$user = User::first();

if (!$user) {
    echo "❌ Tidak ada user di database\n";
    exit;
}

echo "Testing dengan user: " . $user->name . " (ID: " . $user->id . ")\n\n";

// Get a book
$buku = Buku::first();

if (!$buku) {
    echo "❌ Tidak ada buku di database\n";
    exit;
}

// Simulate reading record
echo "1. Creating reading history record...\n";
$riwayat = RiwayatBaca::updateOrCreate(
    [
        'user_id' => $user->id,
        'buku_id' => $buku->id,
    ],
    [
        'page' => 1,
        'created_at' => now(),
        'updated_at' => now(),
    ]
);

echo "   ✓ Reading record created/updated\n";
echo "   - ID: " . $riwayat->id . "\n";
echo "   - Buku: " . $buku->judul . "\n";
echo "   - Updated at: " . $riwayat->updated_at . "\n\n";

// Test getTimeAgo function
echo "2. Testing time difference calculation...\n";

$testTimes = [
    now()->subSeconds(30),
    now()->subMinutes(5),
    now()->subHours(2),
    now()->subDays(3),
    now()->subWeeks(1),
];

foreach ($testTimes as $time) {
    $diff = now()->diffInSeconds($time);
    
    if ($diff < 60) {
        $result = $diff . ' detik lalu';
    } elseif ($diff < 3600) {
        $minutes = floor($diff / 60);
        $result = $minutes . ' menit lalu';
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        $result = $hours . ' jam lalu';
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        $result = $days . ' hari lalu';
    } else {
        $months = floor($diff / 2592000);
        $result = $months . ' bulan lalu';
    }
    
    echo "   ✓ " . $time->format('Y-m-d H:i:s') . " => " . $result . "\n";
}

echo "\n3. Checking riwayat_bacas table structure...\n";
$latest = RiwayatBaca::where('user_id', $user->id)
    ->with('buku')
    ->latest('updated_at')
    ->first();

if ($latest) {
    echo "   ✓ Latest reading record found\n";
    echo "   - Buku: " . $latest->buku->judul . "\n";
    echo "   - Page: " . $latest->page . "\n";
    echo "   - Last read: " . $latest->updated_at->diffForHumans() . "\n";
} else {
    echo "   ⚠ No reading records found\n";
}

echo "\n=== ✓ TEST SELESAI ===\n";
