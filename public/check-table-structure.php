<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

echo "=== MySQL Table Structure ===\n\n";

try {
    // Get the full table structure
    $result = \DB::select('DESCRIBE peminjaman');
    
    echo "Table: peminjaman\n";
    echo "Columns:\n";
    foreach ($result as $col) {
        $nullable = $col->Null == 'YES' ? ' (nullable)' : '';
        $key = $col->Key ? " [KEY: {$col->Key}]" : '';
        echo "- {$col->Field}: {$col->Type}{$nullable}{$key}\n";
    }
    
    // Show current records
    echo "\n=== Sample Records (Last 3) ===\n";
    $records = \DB::table('peminjaman')
        ->orderBy('id', 'DESC')
        ->limit(3)
        ->get();
    
    if (count($records) > 0) {
        foreach ($records as $rec) {
            echo "\nID: {$rec->id}\n";
            echo "  User: {$rec->user_id}\n";
            echo "  Buku: {$rec->buku_id}\n";
            echo "  Status: {$rec->status}\n";
            if (isset($rec->tanggal_peminjaman)) {
                echo "  Tanggal Peminjaman: {$rec->tanggal_peminjaman}\n";
            } else if (isset($rec->tanggal_pinjam)) {
                echo "  Tanggal Pinjam: {$rec->tanggal_pinjam}\n";
            }
        }
    } else {
        echo "No records found\n";
    }
    
    // Check for duplicate column names
    echo "\n=== Checking for Conflicts ===\n";
    $allColumns = \DB::select('SHOW COLUMNS FROM peminjaman');
    $columnNames = array_map(fn($c) => $c->Field, $allColumns);
    
    if (in_array('tanggal_peminjaman', $columnNames) && in_array('tanggal_pinjam', $columnNames)) {
        echo "⚠️  WARNING: Both 'tanggal_peminjaman' and 'tanggal_pinjam' columns exist!\n";
    } else if (in_array('tanggal_peminjaman', $columnNames)) {
        echo "✅ Column 'tanggal_peminjaman' exists\n";
    } else if (in_array('tanggal_pinjam', $columnNames)) {
        echo "❌ Only 'tanggal_pinjam' exists (WRONG!)\n";
    } else {
        echo "❌ Neither column exists!\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
