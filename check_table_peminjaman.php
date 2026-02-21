<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$columns = \Illuminate\Support\Facades\DB::select('DESCRIBE peminjaman');

echo "=== PEMINJAMAN TABLE COLUMNS ===\n";
foreach ($columns as $col) {
    echo "Column: {$col->Field}\n";
}

echo "\n=== PEMINJAMAN MODEL FILLABLE ===\n";
$peminjaman = new \App\Models\Peminjaman();
print_r($peminjaman->getFillable());

echo "\n=== TABLE NAME ===\n";
echo "Table: " . $peminjaman->getTable() . "\n";
?>
