<?php
// Simple database check script
$hostname = "localhost";
$username = "root";
$password = "";
$database = "perpus_db";

$conn = new mysqli($hostname, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "=== DATABASE CHAPTERS ===\n\n";
$result = $conn->query("SELECT id, buku_id, page_number, SUBSTRING(content, 1, 80) as content_preview FROM chapters ORDER BY buku_id, page_number");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"];
        echo " | Book ID: " . $row["buku_id"];
        echo " | Page: " . $row["page_number"];
        echo " | Content preview: " . $row["content_preview"] . "...\n";
    }
} else {
    echo "No chapters found\n";
}

echo "\n=== DATABASE BOOKS ===\n\n";
$result = $conn->query("SELECT id, judul, pengarang FROM buku WHERE id IN (1,2,3,4) ORDER BY id");

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . " - Title: " . $row["judul"] . " - Author: " . $row["pengarang"] . "\n";
    }
} else {
    echo "No books found\n";
}

$conn->close();
?>
