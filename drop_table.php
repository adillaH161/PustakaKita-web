<?php
require_once 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

DB::statement('DROP TABLE IF EXISTS riwayat_bacas');
echo "✓ Dropped riwayat_bacas table\n";
?>
