<?php
// Hardcode database connection
$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'perpus_db';

try {
    $conn = new mysqli($host, $user, $password, $database);
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query books with chapter count
    $sql = "SELECT buku.id, buku.judul, COUNT(chapters.id) as chapters_count FROM buku LEFT JOIN chapters ON buku.id = chapters.buku_id GROUP BY buku.id ORDER BY chapters_count DESC LIMIT 15";
    $result = $conn->query($sql);

    echo "=== BOOKS WITH CHAPTERS ===\n";
    echo str_repeat("-", 80) . "\n";
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo $row["id"] . " | " . str_pad($row["judul"], 30) . " | Chapters: " . $row["chapters_count"] . "\n";
        }
    }

    // Check specific book
    echo "\n=== CHECKING 'STILL WITH YOU' ===\n";
    $sql2 = "SELECT * FROM buku WHERE judul LIKE '%Still With You%' LIMIT 1";
    $result2 = $conn->query($sql2);
    if ($result2->num_rows > 0) {
        $row = $result2->fetch_assoc();
        echo "Book found: " . $row['judul'] . " (ID: " . $row['id'] . ")\n";
        
        // Count chapters for this book
        $sql3 = "SELECT COUNT(*) as count FROM chapters WHERE buku_id = " . $row['id'];
        $result3 = $conn->query($sql3);
        $chapter_row = $result3->fetch_assoc();
        echo "Chapters in DB: " . $chapter_row['count'] . "\n";
        
        if ($chapter_row['count'] > 0) {
            $sql4 = "SELECT page_number, SUBSTR(content, 1, 100) as content_preview FROM chapters WHERE buku_id = " . $row['id'] . " LIMIT 3";
            $result4 = $conn->query($sql4);
            echo "\nFirst 3 chapters:\n";
            while($ch = $result4->fetch_assoc()) {
                echo "  Page " . $ch['page_number'] . ": " . $ch['content_preview'] . "...\n";
            }
        }
    } else {
        echo "Book 'Still With You' not found\n";
    }

    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
