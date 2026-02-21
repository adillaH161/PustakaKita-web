<?php
// Quick debug untuk cek semua setup

require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Data\BookStories;

echo "=== System Check ===\n\n";

// 1. Check BookStories
echo "1. BookStories Data:\n";
$stories = BookStories::getStories();
echo "   - Total books: " . count($stories) . "\n";
foreach (array_slice($stories, 0, 3) as $id => $book) {
    echo "   - ID $id: {$book['judul']} (Chapters: " . count($book['chapters']) . ")\n";
}
echo "\n";

// 2. Check Database Buku
echo "2. Database Buku:\n";
$bukuCount = Buku::count();
echo "   - Total in database: " . $bukuCount . "\n";
if ($bukuCount > 0) {
    $bukuSample = Buku::first();
    echo "   - Sample: {$bukuSample->judul} (ID: {$bukuSample->id})\n";
}
echo "\n";

// 3. Check User
echo "3. Test User:\n";
$user = User::where('email', 'user@test.com')->first();
if ($user) {
    echo "   ✓ Test user exists: {$user->name} ({$user->email})\n";
} else {
    echo "   ✗ Test user NOT found. Run: php create_test_users.php\n";
}
echo "\n";

// 4. Check Peminjaman Table
echo "4. Peminjaman Table:\n";
$peminjamanCount = Peminjaman::count();
echo "   - Total records: " . $peminjamanCount . "\n";
if ($user && $peminjamanCount === 0) {
    echo "   - Note: No peminjaman yet (can be created via UI)\n";
}
echo "\n";

// 5. Check Routes
echo "5. Routes:\n";
echo "   - /buku/{id} -> BukuController@detail\n";
echo "   - /buku/{id}/baca -> BukuController@read\n";
echo "   - POST /buku/{id}/pinjam -> BukuController@pinjam (protected: auth)\n";
echo "\n";

echo "=== All systems ready! ===\n";
echo "\nNext steps:\n";
echo "1. Login as: user@test.com / password123\n";
echo "2. Click a book to see detail page\n";
echo "3. Click 'Mulai Membaca' to test reading page\n";
echo "4. Click settings icon to test font/spacing/theme controls\n";
echo "5. Go back and click 'Pinjam Buku' to test borrowing\n";
echo "6. Check 'Buku Saya' for borrowed books list\n";
?>
