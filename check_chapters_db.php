<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'perpus_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  CERITA BUKU - DATABASE CHECK                         ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

// 1. Check if chapters table exists
echo "1️⃣  Checking 'chapters' table:\n";
$result = $conn->query("SHOW TABLES LIKE 'chapters'");
if ($result && $result->num_rows > 0) {
    echo "   ✅ Table 'chapters' EXISTS\n\n";
    
    // Get column info
    $columns = $conn->query("DESCRIBE chapters");
    echo "   Columns:\n";
    while ($row = $columns->fetch_assoc()) {
        echo "   - " . $row['Field'] . " (" . $row['Type'] . ")\n";
    }
} else {
    echo "   ❌ Table 'chapters' NOT FOUND\n";
    echo "   ⚠️  Chapters mungkin belum di-setup\n\n";
}

// 2. Count total chapters
echo "\n2️⃣  Total chapters in database:\n";
$result = $conn->query("SELECT COUNT(*) as total FROM chapters");
$row = $result->fetch_assoc();
$totalChapters = $row['total'];
echo "   Total: " . $totalChapters . " chapters\n";

// 3. Show chapters per buku
if ($totalChapters > 0) {
    echo "\n3️⃣  Chapters per buku:\n";
    $result = $conn->query("
        SELECT 
            c.buku_id,
            b.judul,
            COUNT(c.id) as chapter_count,
            MIN(LENGTH(c.content)) as min_length,
            MAX(LENGTH(c.content)) as max_length
        FROM chapters c
        LEFT JOIN buku b ON c.buku_id = b.id
        GROUP BY c.buku_id, b.judul
        ORDER BY c.buku_id
    ");
    
    while ($row = $result->fetch_assoc()) {
        echo "   Buku ID " . $row['buku_id'] . ": " . $row['judul'] . "\n";
        echo "     - Chapters: " . $row['chapter_count'] . "\n";
        echo "     - Content size: " . $row['min_length'] . " - " . $row['max_length'] . " bytes\n";
    }
} else {
    echo "   ❌ Tidak ada chapters di database!\n";
}

// 4. Show buku yang belum punya chapter
echo "\n4️⃣  Buku TANPA cerita (chapters):\n";
$result = $conn->query("
    SELECT b.id, b.judul, COUNT(c.id) as chapter_count
    FROM buku b
    LEFT JOIN chapters c ON b.id = c.buku_id
    GROUP BY b.id, b.judul
    HAVING COUNT(c.id) = 0
    ORDER BY b.id
    LIMIT 10
");

$withoutStory = 0;
while ($row = $result->fetch_assoc()) {
    echo "   ID " . $row['id'] . ": " . $row['judul'] . " (❌ No chapters)\n";
    $withoutStory++;
}

if ($withoutStory == 0) {
    echo "   ✅ Semua buku sudah punya chapters\n";
}

// 5. Sample content dari chapter pertama
echo "\n5️⃣  Sample chapter content:\n";
$result = $conn->query("
    SELECT c.id, c.buku_id, c.page_number, b.judul, c.content
    FROM chapters c
    LEFT JOIN buku b ON c.buku_id = b.id
    LIMIT 1
");

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "   Chapter ID " . $row['id'] . " (Buku: " . $row['judul'] . ")\n";
    echo "   Page: " . $row['page_number'] . "\n";
    echo "   Content preview:\n";
    echo "   " . substr($row['content'], 0, 200) . "...\n";
} else {
    echo "   ❌ No chapters found\n";
}

echo "\n";
$conn->close();
