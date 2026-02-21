<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: text/plain; charset=utf-8');

echo "=== Database Table Structure ===\n\n";

try {
    // Get exact column names
    $result = \DB::select("SHOW COLUMNS FROM peminjaman");
    
    echo "Table: peminjaman\n";
    echo "Columns:\n";
    foreach ($result as $col) {
        $type = $col->Type;
        $null = $col->Null === 'YES' ? '(nullable)' : '(NOT NULL)';
        $key = $col->Key ? "[" . $col->Key . "]" : "";
        echo "  - {$col->Field}: $type $null $key\n";
    }
    
    echo "\n=== Model vs Database Mismatch Check ===\n\n";
    
    $pem = new \App\Models\Peminjaman();
    $fillable = $pem->getFillable();
    
    echo "Model Fillable: " . implode(", ", $fillable) . "\n\n";
    
    // Extract just the column names from database
    $dbColumns = array_map(fn($c) => $c->Field, $result);
    
    echo "Database Columns: " . implode(", ", $dbColumns) . "\n\n";
    
    echo "=== Analysis ===\n\n";
    
    // Check for tanggal_ columns
    $tanggalCols = array_filter($dbColumns, fn($c) => strpos($c, 'tanggal') !== false);
    echo "Date-related columns in database:\n";
    foreach ($tanggalCols as $col) {
        $inFillable = in_array($col, $fillable) ? "✅" : "❌";
        $inModel = $inFillable === "✅" ? "YES" : "NO";
        echo "  - $col: In model fillable? $inModel\n";
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
