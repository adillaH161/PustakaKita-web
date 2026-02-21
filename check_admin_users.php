<?php
// Check admin credentials
require_once __DIR__ . '/vendor/autoload.php';

$env_path = __DIR__ . '/.env';
if (file_exists($env_path)) {
    $env = parse_ini_file($env_path);
    
    $conn = new mysqli($env['DB_HOST'], $env['DB_USERNAME'], $env['DB_PASSWORD'], $env['DB_DATABASE']);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $result = $conn->query("SELECT id, name, email, role FROM users WHERE role='admin' LIMIT 5");
    
    echo "=== Admin Users ===\n";
    while ($row = $result->fetch_assoc()) {
        echo "ID: {$row['id']}, Name: {$row['name']}, Email: {$row['email']}, Role: {$row['role']}\n";
    }
    
    $conn->close();
} else {
    echo ".env file not found";
}
?>
