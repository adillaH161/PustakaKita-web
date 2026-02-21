<?php
/**
 * Check Pengembalian Status
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;

echo "🔍 CHECKING PENGEMBALIAN (RETURNS) STATUS\n";
echo "========================================\n\n";

// Get all peminjaman yang berstatus 'dipinjam' atau 'dikembalikan'
$returns = Peminjaman::with(['user', 'buku'])
    ->whereIn('status', ['dipinjam', 'dikembalikan', 'pending'])
    ->orderBy('created_at', 'desc')
    ->get();

echo "Total records: " . $returns->count() . "\n\n";

// Group by status
$byStatus = $returns->groupBy('status');
echo "Status Distribution:\n";
foreach ($byStatus as $status => $items) {
    echo "  - '$status': " . $items->count() . " items\n";
}

echo "\n\nFirst 10 records:\n";
echo str_repeat("=", 80) . "\n";

foreach ($returns->take(10) as $return) {
    echo "ID: " . $return->id . "\n";
    echo "User: " . ($return->user->name ?? 'N/A') . "\n";
    echo "Buku: " . ($return->buku->judul ?? 'N/A') . "\n";
    echo "Status: '" . $return->status . "'\n";
    echo "Tanggal Pinjam: " . ($return->tanggal_pinjam ? $return->tanggal_pinjam->format('d M Y') : '-') . "\n";
    echo "Tanggal Kembali: " . ($return->tanggal_kembali ? $return->tanggal_kembali->format('d M Y') : '-') . "\n";
    echo str_repeat("-", 80) . "\n";
}
?>
