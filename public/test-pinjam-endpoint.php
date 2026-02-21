<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

// Initialize Laravel
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Simulate user session
session_start();
$_SESSION['user_id'] = 29;

try {
    echo "=== Testing Pinjam Endpoint ===\n\n";
    
    // Test 1: Check if book exists
    $book = \App\Models\Buku::find(1);
    echo "1. Book Check:\n";
    if ($book) {
        echo "✅ Book ID 1 exists: {$book->judul}\n";
    } else {
        echo "❌ Book ID 1 not found\n";
    }
    
    echo "\n2. Database Column Check:\n";
    $peminjaman = new \App\Models\Peminjaman();
    echo "Fillable: " . json_encode($peminjaman->getFillable()) . "\n";
    echo "Table: " . $peminjaman->getTable() . "\n";
    
    // Check actual database table structure
    $columns = \DB::select('DESCRIBE peminjaman');
    echo "\nDatabase Columns:\n";
    foreach ($columns as $col) {
        if (strpos($col->Field, 'tanggal') !== false) {
            echo "- {$col->Field} ({$col->Type})\n";
        }
    }
    
    // Test 3: Try to create peminjaman
    echo "\n3. Testing Peminjaman::create:\n";
    try {
        $newPeminjaman = \App\Models\Peminjaman::create([
            'user_id' => 29,
            'buku_id' => 1,
            'tanggal_peminjaman' => now(),
            'tanggal_kembali' => now()->addDays(7),
            'status' => 'menunggu'
        ]);
        echo "✅ Created! ID: {$newPeminjaman->id}\n";
        echo "   tanggal_peminjaman: {$newPeminjaman->tanggal_peminjaman}\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
    
    // Test 4: Check the actual controller code
    echo "\n4. Controller Code Check:\n";
    $controllerPath = '../app/Http/Controllers/BukuController.php';
    $content = file_get_contents($controllerPath);
    if (strpos($content, "'tanggal_peminjaman'") !== false) {
        echo "✅ Controller uses 'tanggal_peminjaman'\n";
    } else {
        echo "❌ Controller uses wrong column name\n";
    }
    
} catch (\Exception $e) {
    echo "Fatal Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
?>
