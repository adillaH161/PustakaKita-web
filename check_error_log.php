<?php
/**
 * Check Laravel Error Logs
 */

$logFile = __DIR__ . '/storage/logs/laravel.log';

echo "========================================\n";
echo "📋 LARAVEL ERROR LOG\n";
echo "========================================\n\n";

if (!file_exists($logFile)) {
    echo "❌ Log file not found: $logFile\n";
    exit;
}

// Get last 100 lines
$lines = file($logFile);
$lastLines = array_slice($lines, max(0, count($lines) - 100));

echo "Last 100 lines from log:\n\n";
foreach ($lastLines as $line) {
    echo $line;
}

echo "\n========================================\n";
echo "✅ Check complete!\n";
echo "========================================\n";
?>
