<?php
// Script untuk menambah kolom role ke tabel users
$host = 'localhost';
$port = '3306';
$dbname = 'perpus_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if role column exists
    $checkStmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'role'");
    $result = $checkStmt->fetch(PDO::FETCH_ASSOC);

    if (!$result) {
        echo "Menambah kolom role ke tabel users...\n";
        
        $sql = "ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'user' AFTER email";
        $pdo->exec($sql);
        
        echo "✓ Kolom role berhasil ditambahkan\n";
    } else {
        echo "✓ Kolom role sudah ada\n";
    }

    // Create test admin account
    $checkAdmin = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'admin'");
    $checkAdmin->execute();
    $adminExists = $checkAdmin->fetch(PDO::FETCH_ASSOC)['count'];

    if ($adminExists == 0) {
        echo "Membuat akun admin test...\n";
        
        $adminName = 'Admin PustakaKita';
        $adminEmail = 'admin@pustakakita.com';
        $adminPassword = password_hash('admin123456', PASSWORD_BCRYPT);

        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (?, ?, ?, 'admin', NOW(), NOW())");
        $stmt->execute([$adminName, $adminEmail, $adminPassword]);

        echo "✓ Akun admin berhasil dibuat\n";
        echo "  Email: $adminEmail\n";
        echo "  Password: admin123456\n";
    } else {
        echo "✓ Admin account sudah ada\n";
    }

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
