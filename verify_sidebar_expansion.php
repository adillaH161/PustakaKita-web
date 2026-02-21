<?php
// Test verify CSS changes
$cssFile = 'public/Css/page.css';
$content = file_get_contents($cssFile);

echo "=== CSS Changes Verification ===\n\n";

// Check sidebar width
if (preg_match('/\.sidebar\s*\{[^}]*width:\s*320px/s', $content)) {
    echo "✓ Sidebar width: 320px\n";
} else {
    echo "✗ Sidebar width: NOT UPDATED\n";
}

// Check book-card width
if (preg_match('/\.book-card\s*\{[^}]*width:\s*380px/s', $content)) {
    echo "✓ Book card width: 380px\n";
} else {
    echo "✗ Book card width: NOT UPDATED\n";
}

// Check book-card img width
if (preg_match('/\.book-card\s*img\s*\{[^}]*width:\s*130px/s', $content)) {
    echo "✓ Book card image width: 130px\n";
} else {
    echo "✗ Book card image width: NOT UPDATED\n";
}

// Check book-card img height
if (preg_match('/\.book-card\s*img\s*\{[^}]*height:\s*180px/s', $content)) {
    echo "✓ Book card image height: 180px\n";
} else {
    echo "✗ Book card image height: NOT UPDATED\n";
}

// Check book-card h4 font size
if (preg_match('/\.book-card\s*h4\s*\{[^}]*font-size:\s*15px/s', $content)) {
    echo "✓ Book card title font size: 15px\n";
} else {
    echo "✗ Book card title font size: NOT UPDATED\n";
}

// Check book-card p font size
if (preg_match('/\.book-card\s*p\s*\{[^}]*font-size:\s*12px/s', $content)) {
    echo "✓ Book card text font size: 12px\n";
} else {
    echo "✗ Book card text font size: NOT UPDATED\n";
}

echo "\n=== Summary ===\n";
echo "Sidebar diperbesar dari 250px → 320px\n";
echo "Book cards diperbesar dari 280px → 380px\n";
echo "Gambar book diperbesar dari 100x140 → 130x180\n";
echo "Teks book diperbesar dari 13px/11px → 15px/12px\n";
echo "\nPerubahan ini membuat layout lebih seimbang dan ruang kanan tidak kosong!\n";
