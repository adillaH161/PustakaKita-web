<?php
/**
 * Test view rendering
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Peminjaman;
use Illuminate\Support\Facades\Blade;

echo "🧪 TESTING VIEW RENDERING\n";
echo "=========================\n\n";

$peminjaman = Peminjaman::with(['user', 'buku'])
    ->where('status', 'menunggu')
    ->limit(1)
    ->get();

if ($peminjaman->count() > 0) {
    echo "✅ Found peminjaman with 'menunggu' status\n\n";
    
    $pinjam = $peminjaman->first();
    
    echo "Details:\n";
    echo "ID: " . $pinjam->id . "\n";
    echo "Status: '" . $pinjam->status . "'\n";
    echo "User: " . $pinjam->user->name . "\n";
    echo "Buku: " . $pinjam->buku->judul . "\n\n";
    
    // Test the condition
    $status = $pinjam->status ?? 'menunggu';
    echo "Status value: '$status'\n";
    echo "Is status === 'menunggu'? " . (($status === 'menunggu') ? 'YES ✅' : 'NO ❌') . "\n\n";
    
    // Test route generation
    echo "Routes:\n";
    echo "approvePeminjaman: " . route('admin.approvePeminjaman', $pinjam->id) . "\n";
    echo "rejectPeminjaman: " . route('admin.rejectPeminjaman', $pinjam->id) . "\n";
    
} else {
    echo "❌ No peminjaman with 'menunggu' status found!\n";
}
?>
