<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔍 VERIFYING ADMIN ACCOUNT\n";
echo "================================\n\n";

$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    echo "✅ Admin ditemukan\n";
    echo "   Email: " . $admin->email . "\n";
    echo "   Nama: " . $admin->name . "\n";
    echo "   Role: " . $admin->role . "\n";
    echo "   ID: " . $admin->id . "\n\n";
    
    // Test password
    echo "🔐 Testing password 'admin123'...\n";
    if (Hash::check('admin123', $admin->password)) {
        echo "✅ Password VALID\n\n";
    } else {
        echo "❌ Password INVALID - Memperbaiki...\n";
        $admin->password = Hash::make('admin123');
        $admin->save();
        echo "✅ Password sudah diperbaiki!\n\n";
    }
} else {
    echo "❌ Admin tidak ditemukan!\n\n";
    echo "📝 Membuat admin baru...\n";
    
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@pustaka.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    
    if ($admin) {
        echo "✅ Admin berhasil dibuat!\n";
        echo "   Email: " . $admin->email . "\n";
        echo "   Password: admin123\n";
        echo "   Role: " . $admin->role . "\n\n";
    } else {
        echo "❌ Gagal membuat admin\n";
        exit(1);
    }
}

echo "================================\n";
echo "✅ SELESAI - Admin siap digunakan\n";
echo "   URL: http://localhost:8000/admin-login\n";
echo "   Email: admin@pustaka.com\n";
echo "   Password: admin123\n";
echo "================================\n";
?>
