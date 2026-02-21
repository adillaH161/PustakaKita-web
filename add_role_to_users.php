<?php
// Add role column to users table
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
    $columnExists = $checkStmt->rowCount() > 0;

    if (!$columnExists) {
        echo "Menambahkan kolom role...\n";
        $pdo->exec("ALTER TABLE users ADD COLUMN role VARCHAR(50) DEFAULT 'user' AFTER password");
        echo "✓ Kolom role berhasil ditambahkan\n";
    } else {
        echo "✓ Kolom role sudah ada\n";
    }

    // Create admin account
    $adminEmail = 'admin@pustaka.com';
    $checkAdmin = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $checkAdmin->execute([$adminEmail]);
    $adminExists = $checkAdmin->fetchColumn() > 0;

    if (!$adminExists) {
        echo "Membuat admin account...\n";
        $adminStmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $adminStmt->execute([
            'Admin PustakaKita',
            $adminEmail,
            password_hash('admin123', PASSWORD_BCRYPT),
            'admin'
        ]);
        echo "✓ Admin account berhasil dibuat\n";
        echo "  Email: $adminEmail\n";
        echo "  Password: admin123\n";
    } else {
        echo "✓ Admin account sudah ada\n";
    }

    // Create petugas (staff) account
    $petugasEmail = 'petugas@pustaka.com';
    $checkPetugas = $pdo->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
    $checkPetugas->execute([$petugasEmail]);
    $petugasExists = $checkPetugas->fetchColumn() > 0;

    if (!$petugasExists) {
        echo "Membuat petugas account...\n";
        $petugasStmt = $pdo->prepare("INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
        $petugasStmt->execute([
            'Petugas Perpustakaan',
            $petugasEmail,
            password_hash('petugas123', PASSWORD_BCRYPT),
            'petugas'
        ]);
        echo "✓ Petugas account berhasil dibuat\n";
        echo "  Email: $petugasEmail\n";
        echo "  Password: petugas123\n";
    } else {
        echo "✓ Petugas account sudah ada\n";
    }

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
