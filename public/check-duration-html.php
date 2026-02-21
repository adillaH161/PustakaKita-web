<?php
// Extract and show the HTML being used
$file = file_get_contents(__DIR__ . '/../resources/views/peminjaman/buku-list.blade.php');

// Find the duration-options div
preg_match('/<div class="duration-options">.*?<\/div>/s', $file, $matches);

if ($matches) {
    echo "<!DOCTYPE html>";
    echo "<html><head><title>Duration Options Check</title>";
    echo "<style>
        body { font-family: monospace; padding: 20px; line-height: 1.6; }
        .found { color: #4CAF50; }
        .notfound { color: #f44336; }
        pre { background: #f5f5f5; padding: 15px; border-radius: 8px; overflow-x: auto; }
    </style>";
    echo "</head><body>";
    
     echo "<h2 class='found'>✅ Duration Options ditemukan di file:</h2>";
    echo "<pre>";
    echo htmlspecialchars(substr($matches[0], 0, 2000));
    echo "...\n</pre>";
    
    // Check for hour vs day options
    echo "<h2>Checking content:</h2>";
    
    $checks = [
        "3 Jam" => true,
        "6 Jam" => true,
        "12 Jam" => true,
        "24 Jam" => true,
        "72 Jam" => true,
        "selectDuration(3)" => true,
        "selectDuration(6)" => true,
        "selectDuration(12)" => true,
        "selectDuration(24)" => true,
        "selectDuration(72)" => true,
        "3 Hari" => false,
        "7 Hari" => false,
        "14 Hari" => false,
    ];
    
    foreach ($checks as $text => $shouldExist) {
        $found = strpos($matches[0], $text) !== false;
        if ($shouldExist && $found) {
            echo "<div class='found'>✅ Found: $text (CORRECT)</div>";
        } else if (!$shouldExist && !$found) {
            echo "<div class='found'>✅ Not found: $text (CORRECT - should not exist)</div>";
        } else if ($shouldExist && !$found) {
            echo "<div class='notfound'>❌ Missing: $text (WRONG - should exist)</div>";
        } else if (!$shouldExist && $found) {
            echo "<div class='notfound'>❌ Found: $text (WRONG - old code still there)</div>";
        }
    }
} else {
    echo "<h2 class='notfound'>❌ Duration options div NOT found!</h2>";
}
?>
