<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     🔐 RECREATE ADMIN: admin@pustaka.com / admin123       ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Delete old admin if exists
User::where('email', 'admin@pustaka.com')->delete();
echo "1️⃣  Cleaned up old accounts\n\n";

// Create new admin account
echo "1️⃣  Creating new admin account...\n";
$admin = User::create([
    'name' => 'Admin Pustaka',
    'email' => 'admin@pustaka.com',
    'password' => Hash::make('admin123'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);

if ($admin) {
    echo "   ✅ Admin account created! ID: " . $admin->id . "\n\n";
} else {
    echo "   ❌ Failed to create admin account\n";
    exit(1);
}

// Verify password
echo "2️⃣  Verifying password...\n";
if (Hash::check('admin123', $admin->password)) {
    echo "   ✅ Password verified\n\n";
} else {
    echo "   ❌ Password verification failed\n";
    exit(1);
}

// Test login
echo "3️⃣  Testing login...\n";
if (Auth::attempt(['email' => 'admin@pustaka.com', 'password' => 'admin123'])) {
    $user = Auth::user();
    echo "   ✅ LOGIN SUCCESS\n";
    echo "   Email: " . $user->email . "\n";
    echo "   Role: " . $user->role . "\n";
    Auth::logout();
} else {
    echo "   ❌ LOGIN FAILED\n";
    exit(1);
}

echo "\n╔════════════════════════════════════════════════════════════╗\n";
echo "║                  ✅ RECREATE COMPLETE!                    ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";
echo "📝 LOGIN CREDENTIALS:\n\n";
echo "Email: admin@pustaka.com\n";
echo "Password: admin123\n\n";
echo "═══════════════════════════════════════════════════════════════\n";
