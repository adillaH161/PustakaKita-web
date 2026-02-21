<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'perpus_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "FIXING BOOK TITLES...\n\n";

// Update ID 2 to be 'Last Trip'
$result1 = $conn->query("UPDATE buku SET judul='Last Trip', pengarang='Anthony' WHERE id=2");
if ($result1) {
    echo "✓ Book ID 2 updated to 'Last Trip'\n";
} else {
    echo "✗ Failed to update Book ID 2: " . $conn->error . "\n";
}

// Update ID 3 to be 'UTBK SNBT 2028'
$result2 = $conn->query("UPDATE buku SET judul='UTBK SNBT 2028 - Paket Lengkap', pengarang='Tim Bimbel Terbaik' WHERE id=3");
if ($result2) {
    echo "✓ Book ID 3 updated to 'UTBK SNBT 2028'\n";
} else {
    echo "✗ Failed to update Book ID 3: " . $conn->error . "\n";
}

echo "\n=== VERIFICATION ===\n\n";
$result = $conn->query("SELECT id, judul, pengarang FROM buku WHERE id IN (1,2,3,4) ORDER BY id");
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID " . $row['id'] . ": " . $row['judul'] . " - " . $row['pengarang'] . "\n";
    }
} else {
    echo "No books found\n";
}

// Also verify chapter mapping is correct
echo "\n=== CHAPTER VERIFICATION ===\n\n";
$result = $conn->query("
    SELECT 
        b.id, 
        b.judul, 
        COUNT(c.id) as chapter_count, 
        SUBSTRING(c.content, 1, 50) as sample_content
    FROM buku b
    LEFT JOIN chapters c ON b.id = c.buku_id
    WHERE b.id IN (2, 3)
    GROUP BY b.id, b.judul
    ORDER BY b.id
");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Book ID " . $row['id'] . " (" . $row['judul'] . "): " . $row['chapter_count'] . " chapters\n";
        echo "  Sample content: " . $row['sample_content'] . "...\n";
    }
}

$conn->close();
?>
