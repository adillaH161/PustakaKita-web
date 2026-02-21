<?php
// Test script untuk ulasan

// Start session
session_start();

// Simulate login - set user session
$_SESSION['login_id'] = 4;  // User ID 4 = user1@example.com

// Sekarang kita bisa access form
echo "Session User ID: " . ($_SESSION['login_id'] ?? 'Not set') . "\n";
echo "Test login simulation berhasil!\n";
?>
