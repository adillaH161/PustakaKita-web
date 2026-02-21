<?php
/**
 * Complete Database Structure Check
 */

echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 8px;'>";
echo "========================================\n";
echo "🔍 COMPLETE DATABASE STRUCTURE CHECK\n";
echo "========================================\n\n";

$mysqli = new mysqli("127.0.0.1", "root", "", "perpus_db");

if ($mysqli->connect_error) {
    die("❌ Connection failed: " . $mysqli->connect_error);
}

// 1. Check peminjaman table
echo "1️⃣  PEMINJAMAN TABLE COLUMNS:\n";
echo "---\n";
$result = $mysqli->query("DESCRIBE peminjaman");
$columns = [];
while ($row = $result->fetch_assoc()) {
    $columns[] = $row['Field'];
    echo "  " . $row['Field'] . " ({$row['Type']}";
    if ($row['Null'] == 'NO') echo ", NOT NULL";
    if ($row['Default'] !== null) echo ", DEFAULT: {$row['Default']}";
    if ($row['Key']) echo ", KEY: {$row['Key']}";
    echo ")\n";
}

echo "\n✓ Column Summary:\n";
$required = ['id', 'user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'denda', 'created_at', 'updated_at'];
foreach ($required as $col) {
    if (in_array($col, $columns)) {
        echo "  ✅ $col\n";
    } else {
        echo "  ❌ $col (MISSING!)\n";
    }
}

// 2. Try to insert sample data
echo "\n\n2️⃣  TEST INSERT OPERATION:\n";
echo "---\n";

// Check if we have users and books
$userResult = $mysqli->query("SELECT id FROM users LIMIT 1");
if ($userResult->num_rows == 0) {
    echo "❌ No users found in database. Can't test.\n";
} else {
    $user = $userResult->fetch_assoc();
    $userId = $user['id'];
    
    $bookResult = $mysqli->query("SELECT id FROM buku LIMIT 1");
    if ($bookResult->num_rows == 0) {
        echo "❌ No books found in database. Can't test.\n";
    } else {
        $book = $bookResult->fetch_assoc();
        $bukuId = $book['id'];
        
        echo "Test with User ID: $userId, Book ID: $bukuId\n\n";
        
        // Try insert
        $now = date('Y-m-d H:i:s');
        $kembali = date('Y-m-d H:i:s', strtotime('+7 days'));
        
        $sql = "INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, tanggal_kembali, status, denda, created_at, updated_at) 
                VALUES ($userId, $bukuId, '$now', '$kembali', 'test', 0, '$now', '$now')";
        
        echo "SQL Query:\n$sql\n\n";
        
        if ($mysqli->query($sql)) {
            echo "✅ INSERT SUCCESSFUL!\n";
            
            // Get the inserted row
            $lastId = $mysqli->insert_id;
            echo "   Inserted ID: $lastId\n";
            
            // Show the data
            $getResult = $mysqli->query("SELECT * FROM peminjaman WHERE id = $lastId");
            if ($row = $getResult->fetch_assoc()) {
                echo "\n   Data inserted:\n";
                foreach ($row as $key => $value) {
                    echo "   - $key: $value\n";
                }
            }
            
            // Delete test data
            $mysqli->query("DELETE FROM peminjaman WHERE id = $lastId");
            echo "\n   ✓ Test data cleaned up\n";
        } else {
            echo "❌ INSERT FAILED!\n";
            echo "   Error: " . $mysqli->error . "\n";
            echo "   Errno: " . $mysqli->errno . "\n";
        }
    }
}

// 3. Check table auto_increment
echo "\n\n3️⃣  TABLE PROPERTIES:\n";
echo "---\n";
$tableStatus = $mysqli->query("SHOW TABLE STATUS WHERE Name='peminjaman'");
if ($row = $tableStatus->fetch_assoc()) {
    echo "  Engine: " . $row['Engine'] . "\n";
    echo "  Auto Increment: " . $row['Auto_increment'] . "\n";
    echo "  Rows: " . $row['Rows'] . "\n";
}

// 4. Check model
echo "\n\n4️⃣  LARAVEL MODEL CHECK:\n";
echo "---\n";

require __DIR__ . '/vendor/autoload.php';
$app = require_once(__DIR__ . '/bootstrap/app.php');
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Peminjaman;

$model = new Peminjaman();
echo "  Fillable: " . implode(", ", $model->fillable) . "\n";
echo "  Table: " . $model->getTable() . "\n";

echo "\n========================================\n";
echo "✅ CHECK COMPLETE!\n";
echo "========================================\n";

$mysqli->close();
?>
