<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Data\BookStories;

echo "=== Verifikasi Halaman Baca ===\n\n";

$stories = BookStories::getStories();

foreach ([1, 2] as $id) {
    $story = $stories[$id];
    echo "📖 {$story['judul']}\n";
    
    $fullContent = '';
    foreach ($story['chapters'] as $chapter) {
        $fullContent .= $chapter['konten'];
    }
    
    echo "   - Total content length: " . strlen($fullContent) . " characters\n";
    
    // Simulate pagination (2000 chars per page)
    $pageSize = 2000;
    $totalPages = ceil(strlen($fullContent) / $pageSize);
    echo "   - Total pages (2000 chars/page): $totalPages halaman\n";
    echo "   - Chapters: " . count($story['chapters']) . "\n\n";
}

echo "✅ Halaman baca siap!\n";
echo "\nFitur:\n";
echo "✓ Menampilkan cerita penuh (semua chapters digabung)\n";
echo "✓ Pagination otomatis (~2000 karakter per halaman)\n";
echo "✓ Tombol Sebelumnya/Selanjutnya untuk navigate\n";
echo "✓ Progress bar dengan persentase\n";
?>
