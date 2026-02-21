<?php
/**
 * Alternative: Switch Session Driver to FILE
 * Jika session database masih bermasalah
 */

$env_file = __DIR__ . '/.env';
$env_content = file_get_contents($env_file);

// Replace SESSION_DRIVER from database to file
$updated_content = str_replace(
    'SESSION_DRIVER=database',
    'SESSION_DRIVER=file',
    $env_content
);

file_put_contents($env_file, $updated_content);

echo "✅ SESSION_DRIVER changed to 'file' in .env\n";
echo "\n💡 This might help fix error 419 if database sessions are problematic.\n";
echo "\n⚠️ Important: Clear browser cache and cookies before testing login again.\n";
?>
