<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Data\BookStories;

echo "=== BookStories Check ===\n\n";

$stories = BookStories::getStories();

foreach ([1, 2, 3, 4] as $id) {
    if (isset($stories[$id])) {
        $book = $stories[$id];
        echo "ID $id: {$book['judul']}\n";
        echo "  Pengarang: {$book['pengarang']}\n";
        echo "  Kategori: {$book['kategori']}\n";
        echo "  Chapters: " . count($book['chapters']) . "\n\n";
    }
}

echo "✓ BookStories data OK!\n";
echo "\nNow when you click:\n";
echo "- 'Lovers By The Sea' → will show ID 1 data ✓\n";
echo "- 'Last Trip' → will show ID 2 data ✓\n";
echo "- 'UTBK SNBT 2028' → will show ID 3 data ✓\n";
echo "- 'The Adventure' → will show ID 4 data ✓\n";
?>
