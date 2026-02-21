<?php

// Test controller response
header('Content-Type: application/json');

// Simulate Ulasan data
$ulasan = [
    'id' => 15,
    'nama' => 'Leya',
    'avatar' => 'https://ui-avatars.com/api/?name=Leya',
    'rating' => 4,  // Ini integer
    'teks' => 'tessss ke 2',
    'tanggal' => '2 jam yang lalu',
    'likes' => 0,
    'is_liked' => false,
    'user_id' => 1,
    'replies' => [],
];

$response = [
    'success' => true,
    'message' => 'Ulasan berhasil ditambahkan!',
    'ulasan' => $ulasan
];

echo json_encode($response, JSON_PRETTY_PRINT);
?>
