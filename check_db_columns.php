<?php
require 'vendor/autoload.php';
$app = require_once('bootstrap/app.php');
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

// Check columns in peminjaman table
$columns = DB::select("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'peminjaman' AND TABLE_SCHEMA = 'perpus_db'");

echo "=== KOLOM DI TABLE PEMINJAMAN ===\n\n";
foreach ($columns as $col) {
    echo "✓ " . $col->COLUMN_NAME . "\n";
}

// Also check raw query
echo "\n=== RAW DESCRIBE ===\n";
$raw = DB::select("DESCRIBE peminjaman");
foreach ($raw as $row) {
    echo json_encode($row) . "\n";
}
?>
