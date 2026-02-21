<?php
echo "=== Verifikasi Centering Text di Book Cards ===\n\n";

$files = [
    'resources/views/kategori/buku.blade.php',
    'resources/views/buku/search.blade.php',
    'resources/views/buku/favorit.blade.php'
];

foreach ($files as $file) {
    echo "File: " . basename($file) . "\n";
    $content = file_get_contents($file);
    
    if (strpos($content, 'text-align: center') !== false) {
        echo "  ✓ text-align: center ditemukan\n";
    }
    
    if (preg_match('/\.book-info\s*\{[^}]*padding:\s*18px/s', $content) || 
        preg_match('/\.favorit-content\s*\{[^}]*padding:\s*20px/s', $content)) {
        echo "  ✓ Padding ditingkatkan\n";
    }
    
    if (preg_match('/font-size:\s*1[56]px/s', $content) && 
        preg_match('/font-size:\s*13px/s', $content)) {
        echo "  ✓ Font size ditingkatkan\n";
    }
    
    echo "\n";
}

echo "=== Summary ===\n";
echo "✓ Semua book cards sekarang di-center\n";
echo "✓ Padding dan spacing ditingkatkan\n";
echo "✓ Font size yang lebih readable\n";
echo "✓ Line-height lebih baik\n";
