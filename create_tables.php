<?php
require_once 'config/database.php';

$pdo = new PDO("mysql:host=127.0.0.1;dbname=perpus_db", "root", "");

try {
    // Create ulasan table
    $pdo->exec("CREATE TABLE IF NOT EXISTS ulasan (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        buku_id BIGINT UNSIGNED NOT NULL,
        user_id BIGINT UNSIGNED NOT NULL,
        rating INT NOT NULL,
        teks LONGTEXT NOT NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL,
        FOREIGN KEY (buku_id) REFERENCES buku(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    // Create like_ulasan table
    $pdo->exec("CREATE TABLE IF NOT EXISTS like_ulasan (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        ulasan_id BIGINT UNSIGNED NOT NULL,
        user_id BIGINT UNSIGNED NOT NULL,
        UNIQUE KEY unique_ulasan_user (ulasan_id, user_id),
        FOREIGN KEY (ulasan_id) REFERENCES ulasan(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    )");

    echo "Tables created successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
