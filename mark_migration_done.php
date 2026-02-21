<?php
$conn = new mysqli('127.0.0.1', 'root', '', 'perpus_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$migration_name = '2026_02_14_080313_update_peminjaman_for_hour_duration';

// Get max batch
$result = $conn->query("SELECT MAX(batch) as max_batch FROM migrations");
$row = $result->fetch_assoc();
$batch = $row['max_batch'] + 1;

// Insert migration record
$conn->query("INSERT INTO migrations (migration, batch) VALUES ('{$migration_name}', {$batch})");
echo "Migration marked as completed\n";

$conn->close();
