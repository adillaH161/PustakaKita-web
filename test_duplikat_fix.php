<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Peminjaman;

echo "=== TEST BUKU SAYA - DUPLIKAT REMOVAL ===\n\n";

// Get a test user
$user = User::first();

if (!$user) {
    echo "❌ Tidak ada user di database\n";
    exit;
}

echo "Testing user: " . $user->name . " (ID: " . $user->id . ")\n\n";

// Check peminjaman dengan status menunggu/dipinjam
$peminjaman = Peminjaman::where('user_id', $user->id)
    ->with(['buku'])
    ->whereIn('status', ['menunggu', 'dipinjam'])
    ->latest()
    ->get();

echo "1. Total peminjaman (menunggu/dipinjam): " . count($peminjaman) . "\n";

if (count($peminjaman) > 0) {
    echo "\n2. Buku yang dipinjam:\n";
    foreach($peminjaman as $p) {
        echo "   - " . $p->buku->judul . " (Peminjaman ID: " . $p->id . ")\n";
    }
    
    // Check for duplicates
    $unique_count = $peminjaman->unique('buku_id')->count();
    echo "\n3. Unique books setelah deduplication: " . $unique_count . "\n";
    
    if ($unique_count < count($peminjaman)) {
        echo "   ✓ Duplikat ditemukan: " . (count($peminjaman) - $unique_count) . " buku\n";
        echo "   ✓ Setelah deduplication, akan menampilkan: $unique_count buku unik\n";
    } else {
        echo "   ✓ Tidak ada duplikat\n";
    }
} else {
    echo "Tidak ada peminjaman aktif\n";
}

echo "\n=== TEST RIWAYAT BACA - DUPLIKAT REMOVAL ===\n\n";

// Check peminjaman dengan status dikembalikan/selesai
$riwayat = Peminjaman::where('user_id', $user->id)
    ->with(['buku'])
    ->whereIn('status', ['dikembalikan', 'selesai'])
    ->latest()
    ->get();

echo "1. Total riwayat baca: " . count($riwayat) . "\n";

if (count($riwayat) > 0) {
    echo "\n2. Buku yang sudah dibaca:\n";
    foreach($riwayat as $r) {
        echo "   - " . $r->buku->judul . " (Peminjaman ID: " . $r->id . ")\n";
    }
    
    // Check for duplicates
    $unique_count = $riwayat->unique('buku_id')->count();
    echo "\n3. Unique books setelah deduplication: " . $unique_count . "\n";
    
    if ($unique_count < count($riwayat)) {
        echo "   ✓ Duplikat ditemukan: " . (count($riwayat) - $unique_count) . " buku\n";
        echo "   ✓ Setelah deduplication, akan menampilkan: $unique_count buku unik\n";
    } else {
        echo "   ✓ Tidak ada duplikat\n";
    }
} else {
    echo "Tidak ada riwayat baca\n";
}

echo "\n=== ✓ TEST SELESAI ===\n";
