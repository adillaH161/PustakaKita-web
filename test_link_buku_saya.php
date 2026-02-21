<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\User;

echo "=== TEST LINK DI BUKU SAYA ===\n\n";

$user = User::find(4);

if ($user) {
    echo "User: " . $user->name . "\n\n";
    
    // Simulate bukuSaya data
    $peminjaman = Peminjaman::where('user_id', $user->id)
        ->with(['buku', 'buku.kategori'])
        ->whereIn('status', ['menunggu', 'dipinjam'])
        ->latest()
        ->get()
        ->unique('buku_id')
        ->values();
    
    echo "Peminjaman ditemukan: " . count($peminjaman) . "\n\n";
    
    foreach ($peminjaman as $item) {
        $buku = $item->buku;
        $detailRoute = route('buku.detail', $item->buku_id);
        $readRoute = route('buku.read', $item->buku_id);
        
        echo "Buku: " . $buku->judul . " (ID: " . $item->buku_id . ")\n";
        echo "  Detail Route: " . $detailRoute . "\n";
        echo "  Read Route: " . $readRoute . "\n";
        echo "  Kategori: " . ($buku->kategori ? $buku->kategori->nama : 'NULL') . "\n";
        echo "  Cover: " . $buku->cover . "\n\n";
    }
} else {
    echo "User tidak ditemukan\n";
}
