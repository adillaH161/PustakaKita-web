<?php
// Simple static HTML to verify the options
echo "<h3>Opsi Durasi yang Seharusnya Tampil:</h3>";
echo "<pre>";
$options = [
    3 => "3 Jam",
    6 => "6 Jam",
    12 => "12 Jam",
    24 => "24 Jam (1 Hari)",
    72 => "72 Jam (3 Hari)"
];

foreach ($options as $val => $label) {
    echo "$val jam => $label\n";
}
echo "</pre>";

echo "<h3>File buku-list.blade.php status:</h3>";
$file = file_get_contents(__DIR__ . '/resources/views/peminjaman/buku-list.blade.php');

// Check for hour options
$checks = [
    "3 Jam" => "3 Jam label",
    "6 Jam" => "6 Jam label",
    "12 Jam" => "12 Jam label",
    "24 Jam (1 Hari)" => "24 Jam label",
    "72 Jam (3 Hari)" => "72 Jam label",
];

foreach ($checks as $search => $desc) {
    if (strpos($file, $search) !== false) {
        echo "✅ $desc ditemukan\n";
    } else {
        echo "❌ $desc TIDAK ditemukan\n";
    }
}

// List all duration-label occurrences
echo "\n<h3>Semua duration-label:</h3>";
if (preg_match_all('/<div class="duration-label">([^<]+)<\/div>/', $file, $matches)) {
    foreach ($matches[1] as $label) {
        echo "- $label\n";
    }
}
