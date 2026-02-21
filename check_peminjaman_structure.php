<?php
// Check peminjaman table structure

$host = '127.0.0.1';
$user = 'root';
$pass = '';
$db = 'perpus_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get table structure
$result = $conn->query("DESCRIBE peminjaman");

echo "=== STRUKTUR TABLE PEMINJAMAN ===\n\n";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Field: " . $row["Field"] . "\n";
        echo "Type: " . $row["Type"] . "\n";
        echo "Null: " . $row["Null"] . "\n";
        echo "Key: " . $row["Key"] . "\n";
        echo "Default: " . $row["Default"] . "\n";
        echo "Extra: " . $row["Extra"] . "\n";
        echo "---\n";
    }
} else {
    echo "No columns found\n";
}

$conn->close();
?>
