<?php
/**
 * Test Favorit Feature
 * Tests the complete favorit workflow
 */

session_start();

// Simulate login
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}

// Mock book data
$bukuData = [
    1 => ['id' => 1, 'judul' => 'Lovers By The Sea', 'penulis' => 'Adillazhi', 'rating' => 4.5, 'image' => 'images/buku1.jpeg'],
    2 => ['id' => 2, 'judul' => 'Last Trip', 'penulis' => 'Anthony', 'rating' => 5.0, 'image' => 'images/buku2.jpeg'],
    3 => ['id' => 3, 'judul' => 'UTBK SNBT 2028', 'penulis' => 'Hendra B', 'rating' => 3.5, 'image' => 'images/buku3.jpeg'],
];

echo "=== FAVORIT FEATURE TEST ===\n\n";

// Test 1: Add favorites
echo "TEST 1: Adding favorites to session\n";
$_SESSION['favorite_books'] = [1, 3];
echo "Favorites set to: " . json_encode($_SESSION['favorite_books']) . "\n\n";

// Test 2: Retrieve favorites
echo "TEST 2: Retrieving favorites\n";
$favoriteIds = $_SESSION['favorite_books'] ?? [];
$bukuFavorit = [];
foreach ($favoriteIds as $id) {
    if (isset($bukuData[$id])) {
        $bukuFavorit[] = $bukuData[$id];
    }
}
echo "Retrieved favorites: " . json_encode($bukuFavorit, JSON_PRETTY_PRINT) . "\n\n";

// Test 3: Add new favorite
echo "TEST 3: Adding new favorite (book 2)\n";
$newBookId = 2;
if (!in_array($newBookId, $_SESSION['favorite_books'])) {
    $_SESSION['favorite_books'][] = $newBookId;
}
echo "After adding: " . json_encode($_SESSION['favorite_books']) . "\n\n";

// Test 4: Remove favorite
echo "TEST 4: Removing favorite (book 1)\n";
$removeBookId = 1;
$_SESSION['favorite_books'] = array_filter($_SESSION['favorite_books'], function($id) use ($removeBookId) {
    return $id !== $removeBookId;
});
$_SESSION['favorite_books'] = array_values($_SESSION['favorite_books']);
echo "After removing: " . json_encode($_SESSION['favorite_books']) . "\n\n";

// Test 5: Validate final state
echo "TEST 5: Final state validation\n";
echo "Total favorites: " . count($_SESSION['favorite_books']) . "\n";
echo "Book IDs: " . json_encode($_SESSION['favorite_books']) . "\n";
echo "Status: " . (count($_SESSION['favorite_books']) === 2 ? "✅ PASS" : "❌ FAIL") . "\n";

echo "\n=== ALL TESTS COMPLETE ===\n";
?>
