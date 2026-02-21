<?php
// Simple check without Laravel
$mysqli = new mysqli("127.0.0.1", "root", "", "perpus_db");

if ($mysqli->connect_error) {
    die("Connection Error: " . $mysqli->connect_error);
}

$result = $mysqli->query("DESCRIBE peminjaman");

echo "=== KOLOM PEMINJAMAN TABLE ===\n\n";
while ($row = $result->fetch_assoc()) {
    echo "Field: " . $row['Field'] . " | Type: " . $row['Type'] . "\n";
}

// Try to see actual data
echo "\n=== SAMPLE DATA ===\n";
$result = $mysqli->query("SELECT * FROM peminjaman LIMIT 1");
if ($row = $result->fetch_assoc()) {
    print_r($row);
} else {
    echo "No data in peminjaman table\n";
}

$mysqli->close();
?>
