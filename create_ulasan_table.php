<?php

$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'perpus_db';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password);
    
    // Create ulasan table
    $sql1 = "CREATE TABLE IF NOT EXISTS `ulasan` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `buku_id` bigint unsigned NOT NULL,
        `user_id` bigint unsigned NOT NULL,
        `rating` int NOT NULL,
        `teks` longtext NOT NULL,
        `created_at` timestamp NULL,
        `updated_at` timestamp NULL,
        PRIMARY KEY (`id`),
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    // Create like_ulasan table
    $sql2 = "CREATE TABLE IF NOT EXISTS `like_ulasan` (
        `id` bigint unsigned NOT NULL AUTO_INCREMENT,
        `ulasan_id` bigint unsigned NOT NULL,
        `user_id` bigint unsigned NOT NULL,
        `created_at` timestamp NULL,
        PRIMARY KEY (`id`),
        UNIQUE KEY `unique_ulasan_user` (`ulasan_id`, `user_id`),
        FOREIGN KEY (`ulasan_id`) REFERENCES `ulasan`(`id`) ON DELETE CASCADE,
        FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql1);
    echo "✅ Ulasan table created successfully!\n";
    
    $pdo->exec($sql2);
    echo "✅ Like_ulasan table created successfully!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
