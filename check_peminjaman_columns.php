<?php
require 'bootstrap/app.php';

$app = app();
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

echo "Peminjaman Table Columns:\n";
echo "=======================\n";

if (Schema::hasTable('peminjaman')) {
    $columns = Schema::getColumns('peminjaman');
    foreach ($columns as $col) {
        echo $col['name'] . ' (' . $col['type'] . ')' . PHP_EOL;
    }
} else {
    echo "Table not found\n";
}

// Also check with raw query
echo "\n\nRaw Schema Info:\n";
$result = DB::select("DESCRIBE perpus_db.peminjaman");
foreach ($result as $row) {
    echo $row->Field . " - " . $row->Type . "\n";
}
