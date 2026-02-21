<?php
// Fix admin password issue
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== PERBAIKAN PASSWORD ADMIN ===\n\n";

// Get all admin users
$admins = User::where('role', 'admin')->get();

if ($admins->isEmpty()) {
    echo "❌ Tidak ada admin user di database!\n";
    echo "\nMembuat admin baru...\n";
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    echo "✅ Admin baru berhasil dibuat!\n";
    echo "   Email: admin@example.com\n";
    echo "   Password: admin123\n";
} else {
    echo "Ditemukan " . $admins->count() . " admin user(s):\n\n";
    
    foreach ($admins as $admin) {
        echo "1️⃣  Email: {$admin->email}\n";
        echo "   Nama: {$admin->name}\n";
        echo "   Role: {$admin->role}\n";
        
        // Test password
        if (Hash::check('admin123', $admin->password)) {
            echo "   ✅ Password 'admin123' BENAR\n\n";
        } else {
            echo "   ❌ Password SALAH atau tidak ter-hash dengan benar\n";
            echo "   🔧 Memperbaiki password...\n";
            $admin->password = Hash::make('admin123');
            $admin->save();
            echo "   ✅ Password diperbaiki!\n\n";
        }
    }
}

echo "\n=== TESTING LOGIN ===\n";
echo "Coba login dengan:\n";
echo "   Email: admin@example.com\n";
echo "   Password: admin123\n\n";

// Test auth attempt with first admin
$firstAdmin = User::where('role', 'admin')->first();
if ($firstAdmin && Hash::check('admin123', $firstAdmin->password)) {
    echo "✅ Autentikasi akan BERHASIL!\n";
    echo "   Password hash status: VALID\n";
} else {
    echo "❌ Ada masalah dengan password hash\n";
}

echo "\n=== TROUBLESHOOTING ===\n";
echo "Jika masih error, lakukan:\n";
echo "1. Clear browser cache/cookies\n";
echo "2. Restart Laravel development server\n";
echo "3. Buka URL: http://localhost/aplikasi-digital/public/admin-login\n";
echo "4. Login dengan akun admin (email dan password)\n";
