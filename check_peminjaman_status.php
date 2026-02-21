<?php
/**
 * Check Peminjaman Status Values
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;

echo "🔍 CHECKING PEMINJAMAN STATUS VALUES\n";
echo "====================================\n\n";

$peminjamans = Peminjaman::all();

if ($peminjamans->count() > 0) {
    echo "Total Peminjaman: " . $peminjamans->count() . "\n\n";
    
    // Group by status
    $statuses = $peminjamans->groupBy('status');
    
    echo "Status Distribution:\n";
    foreach ($statuses as $status => $items) {
        echo "  - '$status': " . $items->count() . " items\n";
    }
    
    echo "\n\nSample Peminjaman:\n";
    echo str_repeat("=", 80) . "\n";
    foreach ($peminjamans->take(10) as $p) {
        echo "ID: " . $p->id . "\n";
        echo "User: " . ($p->user->name ?? 'N/A') . "\n";
        echo "Buku: " . ($p->buku->judul ?? 'N/A') . "\n";
        echo "Status: '" . $p->status . "'\n";
        echo "Tanggal Pinjam: " . $p->tanggal_pinjam . "\n";
        echo "Tanggal Kembali: " . $p->tanggal_kembali . "\n";
        echo str_repeat("-", 80) . "\n";
    }
} else {
    echo "❌ No peminjaman found!\n";
}
?>
