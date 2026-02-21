<?php
// Fix database schema dengan direct SQL
$mysqli = new mysqli("127.0.0.1", "root", "", "perpus_db");

if ($mysqli->connect_error) {
    die("❌ Connection Error: " . $mysqli->connect_error);
}

// Check if tanggal_pinjam column exists
$result = $mysqli->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS 
                         WHERE TABLE_NAME='peminjaman' AND COLUMN_NAME='tanggal_pinjam'");

if ($result->num_rows == 0) {
    echo "❌ Column 'tanggal_pinjam' not found!\n";
    echo "\nℹ️ Checking actual columns in peminjaman table:\n";
    
    $cols = $mysqli->query("DESCRIBE peminjaman");
    while ($row = $cols->fetch_assoc()) {
        echo "  - " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
    
    echo "\n⚙️ Adding tanggal_pinjam column...\n";
    
    // Check if the column needs TIMESTAMP type for now() compatibility
    $alter = "ALTER TABLE peminjaman ADD COLUMN tanggal_pinjam TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER buku_id";
    
    if ($mysqli->query($alter)) {
        echo "✅ Successfully added tanggal_pinjam column!\n";
    } else {
        echo "❌ Error adding column: " . $mysqli->error . "\n";
    }
} else {
    echo "✅ Column 'tanggal_pinjam' already exists!\n";
    
    // Check the type
    $result = $mysqli->query("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS 
                             WHERE TABLE_NAME='peminjaman' AND COLUMN_NAME='tanggal_pinjam'");
    $row = $result->fetch_assoc();
    echo "   Type: " . $row['COLUMN_TYPE'] . "\n";
}

$mysqli->close();
?>
