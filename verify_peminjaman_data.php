<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;

echo "════════════════════════════════════════════\n";
echo "🔍 VERIFYING PEMINJAMAN DATA\n";
echo "════════════════════════════════════════════\n\n";

// Get all peminjaman
$peminjaman = Peminjaman::with(['user', 'buku'])->orderBy('created_at', 'desc')->get();

if ($peminjaman->count() === 0) {
    echo "❌ Tidak ada data peminjaman\n\n";
} else {
    echo "✅ Total peminjaman: " . $peminjaman->count() . "\n\n";
    
    foreach ($peminjaman as $index => $pinjam) {
        echo "─────────────────────────────────────────\n";
        echo "📌 PEMINJAMAN #" . ($index + 1) . "\n";
        echo "─────────────────────────────────────────\n";
        
        echo "User ID: " . $pinjam->user_id . "\n";
        echo "User Name: " . ($pinjam->user?->name ?? 'NOT FOUND') . "\n";
        echo "User Email: " . ($pinjam->user?->email ?? 'NOT FOUND') . "\n\n";
        
        echo "Buku ID: " . $pinjam->buku_id . "\n";
        echo "Buku Title: " . ($pinjam->buku?->judul ?? 'NOT FOUND') . "\n";
        echo "Buku Pengarang: " . ($pinjam->buku?->pengarang ?? 'NOT FOUND') . "\n\n";
        
        echo "Tanggal Pinjam: " . ($pinjam->tanggal_pinjam ? $pinjam->tanggal_pinjam->format('d M Y H:i:s') : 'NULL') . "\n";
        echo "Tanggal Kembali: " . ($pinjam->tanggal_kembali ? $pinjam->tanggal_kembali->format('d M Y H:i:s') : 'NULL') . "\n";
        
        if ($pinjam->tanggal_pinjam && $pinjam->tanggal_kembali) {
            $durasi = $pinjam->tanggal_pinjam->diffInDays($pinjam->tanggal_kembali);
            echo "Durasi: " . $durasi . " hari ✓\n";
        }
        
        echo "\nStatus: " . $pinjam->status . "\n";
        echo "Denda: Rp " . number_format($pinjam->denda ?? 0, 0, ',', '.') . "\n";
        echo "Created: " . $pinjam->created_at->format('d M Y H:i:s') . "\n\n";
    }
}

echo "════════════════════════════════════════════\n";
echo "✅ VERIFICATION COMPLETE\n";
echo "════════════════════════════════════════════\n";
?>
