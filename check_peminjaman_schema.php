<?php
// Direct database connection
$conn = new mysqli("127.0.0.1", "root", "", "perpus_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Peminjaman Table Columns:\n";
echo "=======================\n";

$result = $conn->query("DESCRIBE peminjaman");
while ($row = $result->fetch_assoc()) {
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}

$conn->close();
