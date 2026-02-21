<?php
/**
 * AUTO FIX DATABASE SCHEMA
 * Fix missing tanggal_pinjam column in peminjaman table
 */

echo "========================================\n";
echo "🔧 DATABASE SCHEMA AUTO-FIX\n";
echo "========================================\n\n";

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'perpus_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

echo "✅ Connected to database: $db\n\n";

// Get current columns
echo "📋 Current peminjaman table structure:\n";
$result = $conn->query("DESCRIBE peminjaman");
$hasColumn = false;

while ($row = $result->fetch_assoc()) {
    echo "  - " . $row['Field'] . " (" . $row['Type'] . ")\n";
    if ($row['Field'] === 'tanggal_pinjam') {
        $hasColumn = true;
    }
}

echo "\n";

if (!$hasColumn) {
    echo "⚠️  Column 'tanggal_pinjam' NOT FOUND!\n";
    echo "🔧 Adding column...\n\n";
    
    // Add the column
    $sql = "ALTER TABLE peminjaman ADD COLUMN tanggal_pinjam TIMESTAMP NULL AFTER buku_id";
    if ($conn->query($sql)) {
        echo "✅ Column 'tanggal_pinjam' added successfully!\n";
    } else {
        echo "❌ Error: " . $conn->error . "\n";
    }
} else {
    echo "✅ Column 'tanggal_pinjam' already exists!\n";
}

// Add other missing columns
$columns_to_add = [
    ['tanggal_kembali_aktual', 'DATE NULL'],
    ['catatan_admin', 'LONGTEXT NULL'],
];

echo "\n🔍 Checking other required columns...\n";
foreach ($columns_to_add as $col_info) {
    $col_name = $col_info[0];
    $col_type = $col_info[1];
    
    $check = $conn->query("SHOW COLUMNS FROM peminjaman WHERE Field = '$col_name'");
    if ($check->num_rows == 0) {
        echo "⚠️  Column '$col_name' missing, adding...\n";
        $sql = "ALTER TABLE peminjaman ADD COLUMN $col_name $col_type";
        if ($conn->query($sql)) {
            echo "  ✅ Added successfully!\n";
        } else {
            echo "  ❌ Error: " . $conn->error . "\n";
        }
    } else {
        echo "✅ Column '$col_name' exists\n";
    }
}

echo "\n📋 Final peminjaman table structure:\n";
$result = $conn->query("DESCRIBE peminjaman");
while ($row = $result->fetch_assoc()) {
    echo "  ✓ " . $row['Field'] . " (" . $row['Type'] . ")\n";
}

echo "\n========================================\n";
echo "✅ DATABASE FIX COMPLETE!\n";
echo "========================================\n";

$conn->close();
?>
