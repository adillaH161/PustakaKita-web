<?php
// Script untuk membuat test users dan menambah ulasan dummy
$host = 'localhost';
$port = '3306';
$dbname = 'perpus_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if users exist
    $checkUsersStmt = $pdo->query("SELECT COUNT(*) FROM users");
    $userCount = $checkUsersStmt->fetchColumn();
    
    if ($userCount == 0) {
        echo "Membuat test users...\n";
        
        // Create test users
        $testUsers = [
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
            ['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
            ['name' => 'Rini Wijaya', 'email' => 'rini@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
        ];

        $userStmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
        
        foreach ($testUsers as $user) {
            $userStmt->execute([$user['name'], $user['email'], $user['password']]);
        }
        
        echo "✓ " . count($testUsers) . " test user berhasil dibuat\n";
    } else {
        echo "✓ Sudah ada " . $userCount . " user di database\n";
        // Add more users if only 1 exists
        if ($userCount == 1) {
            echo "Menambah test users tambahan...\n";
            $testUsers = [
                ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
                ['name' => 'Siti Nurhaliza', 'email' => 'siti@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
                ['name' => 'Rini Wijaya', 'email' => 'rini@example.com', 'password' => password_hash('password123', PASSWORD_BCRYPT)],
            ];

            $userStmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at, updated_at) VALUES (?, ?, ?, NOW(), NOW())");
            
            foreach ($testUsers as $user) {
                try {
                    $userStmt->execute([$user['name'], $user['email'], $user['password']]);
                } catch (Exception $e) {
                    // Email already exists, skip
                }
            }
        }
    }

    // Check if there are any reviews
    $checkReviewsStmt = $pdo->query("SELECT COUNT(*) FROM ulasan");
    $reviewCount = $checkReviewsStmt->fetchColumn();
    
    if ($reviewCount < 5) {
        echo "Menambah ulasan dummy...\n";
        
        // Get user IDs
        $usersStmt = $pdo->query("SELECT id FROM users ORDER BY id");
        $userIds = [];
        while ($row = $usersStmt->fetch(PDO::FETCH_ASSOC)) {
            $userIds[] = $row['id'];
        }

        if (count($userIds) >= 3) {
            // Insert dummy reviews
            $reviews = [
                [
                    'buku_id' => 1,
                    'user_id' => $userIds[0],
                    'rating' => 5,
                    'teks' => 'Buku yang sangat menarik! Cerita tentang cinta di tepi pantai sangat indah dan menyentuh hati. Saya tidak bisa berhenti membaca sampai selesai. Highly recommended!'
                ],
                [
                    'buku_id' => 1,
                    'user_id' => $userIds[1],
                    'rating' => 4,
                    'teks' => 'Bagus! Karakter-karakternya well-developed dan plot yang menarik. Hanya saja ending-nya agak predictable. Tapi overall masih worth to read.'
                ],
                [
                    'buku_id' => 1,
                    'user_id' => $userIds[2],
                    'rating' => 4,
                    'teks' => 'Cerita yang romantis dan dramatis. Penulis berhasil menangkap emosi dengan baik. Cocok dibaca di sore hari dengan secangkir kopi.'
                ],
                [
                    'buku_id' => 2,
                    'user_id' => $userIds[0],
                    'rating' => 5,
                    'teks' => 'Petualangan yang epik! Last Trip adalah masterpiece. Setiap halaman penuh dengan kejutan dan makna mendalam tentang kehidupan.'
                ],
                [
                    'buku_id' => 2,
                    'user_id' => $userIds[1],
                    'rating' => 5,
                    'teks' => 'Luar biasa! Cerita tentang perjalanan terakhir ini benar-benar mengubah perspektif saya tentang kehidupan. Sangat inspiratif!'
                ],
            ];

            $reviewStmt = $pdo->prepare("INSERT INTO ulasan (buku_id, user_id, rating, teks, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())");
            
            $addedCount = 0;
            foreach ($reviews as $review) {
                try {
                    $reviewStmt->execute([
                        $review['buku_id'],
                        $review['user_id'],
                        $review['rating'],
                        $review['teks']
                    ]);
                    $addedCount++;
                } catch (Exception $e) {
                    // Review already exists, skip
                }
            }
            
            if ($addedCount > 0) {
                echo "✓ " . $addedCount . " ulasan dummy berhasil ditambahkan\n";
            } else {
                echo "✓ Semua ulasan sudah ada\n";
            }
        }
    } else {
        echo "✓ Sudah ada " . $reviewCount . " ulasan di database\n";
    }

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
