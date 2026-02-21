<?php
/**
 * Clear Laravel Cache & Config
 */

require 'vendor/autoload.php';
$app = require_once('bootstrap/app.php');

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

echo "Clearing cache...\n";
$kernel->call('cache:clear');
echo "Clearing config...\n";
$kernel->call('config:clear');
echo "Clearing view...\n";
$kernel->call('view:clear');

echo "\n✅ All caches cleared!\n";
?>
