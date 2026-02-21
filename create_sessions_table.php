<?php

$host = '127.0.0.1';
$user = 'root';
$password = '';
$database = 'perpus_db';

try {
    $pdo = new PDO("mysql:host=$host", $user, $password);
    
    // Create sessions table
    $sql = "CREATE TABLE IF NOT EXISTS `perpus_db`.`sessions` (
        `id` varchar(255) NOT NULL,
        `user_id` bigint unsigned NULL,
        `ip_address` varchar(45) NULL,
        `user_agent` text NULL,
        `payload` longtext NOT NULL,
        `last_activity` int NOT NULL,
        PRIMARY KEY (`id`),
        KEY `sessions_user_id_index` (`user_id`),
        KEY `sessions_last_activity_index` (`last_activity`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "✅ Sessions table created successfully!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>
