<?php
// Script untuk membuat tabel peminjaman
$host = 'localhost';
$port = '3306';
$dbname = 'perpus_db';
$username = 'root';
$password = '';

try {
    $dsn = "mysql:host=$host;port=$port";
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Gunakan database
    $pdo->exec("USE $dbname");

    // Buat tabel peminjaman jika belum ada
    $sql = "CREATE TABLE IF NOT EXISTS peminjaman (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT UNSIGNED NOT NULL,
        buku_id BIGINT UNSIGNED NOT NULL,
        tanggal_peminjaman TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        tanggal_kembali TIMESTAMP NULL,
        status VARCHAR(50) DEFAULT 'dipinjam' COMMENT 'dipinjam, dikembalikan',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

    $pdo->exec($sql);
    echo "✓ Tabel peminjaman berhasil dibuat/diperiksa\n";

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
?>
