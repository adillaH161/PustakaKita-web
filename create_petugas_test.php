<?php
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Check if petugas already exists
$petugas = User::where('email', 'petugas@test.com')->first();

if ($petugas) {
    echo "✅ Petugas sudah ada!\n";
    echo "Email: petugas@test.com\n";
    echo "Password: password123\n";
    echo "Role: " . $petugas->role . "\n";
    exit;
}

// Create petugas account
$petugas = User::create([
    'name' => 'Petugas Test',
    'email' => 'petugas@test.com',
    'password' => Hash::make('password123'),
    'role' => 'petugas'
]);

echo "✅ Akun petugas berhasil dibuat!\n";
echo "Email: petugas@test.com\n";
echo "Password: password123\n";
echo "Role: " . $petugas->role . "\n";
echo "\nAkses halaman petugas di: /petugas\n";
?>
