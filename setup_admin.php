<?php
// Setup admin account with email "admin" and password "admin"
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║      🔐 SETUP ADMIN ACCOUNT (admin / admin)               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check if admin account exists
$adminUser = User::where('email', 'admin')->first();

if ($adminUser) {
    echo "1️⃣  Admin account found with email 'admin'\n";
    echo "   ID: " . $adminUser->id . "\n";
    echo "   Name: " . $adminUser->name . "\n";
    
    // Update password
    $adminUser->update([
        'password' => Hash::make('admin'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Password updated to 'admin'\n";
    echo "   ✅ Role updated to 'admin'\n";
} else {
    echo "1️⃣  Admin account with email 'admin' not found\n";
    echo "   Creating new admin account...\n";
    
    $adminUser = User::create([
        'name' => 'Administrator',
        'email' => 'admin',
        'password' => Hash::make('admin'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Admin account created!\n";
    echo "   ID: " . $adminUser->id . "\n";
}

echo "\n";

// Verify password
echo "2️⃣  Verifying password...\n";
$adminUser = User::where('email', 'admin')->first();

if (Hash::check('admin', $adminUser->password)) {
    echo "   ✅ Password 'admin' verified successfully\n";
} else {
    echo "   ❌ Password verification failed\n";
}

echo "\n";

// Test login
echo "3️⃣  Testing login with email 'admin'...\n";
$result = \Illuminate\Support\Facades\Auth::attempt([
    'email' => 'admin',
    'password' => 'admin'
], false);

if ($result) {
    echo "   ✅ LOGIN SUCCESS\n";
    echo "   User: " . \Illuminate\Support\Facades\Auth::user()->email . "\n";
    echo "   Role: " . \Illuminate\Support\Facades\Auth::user()->role . "\n";
    \Illuminate\Support\Facades\Auth::logout();
} else {
    echo "   ❌ LOGIN FAILED\n";
}

echo "\n";

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║                  ✅ SETUP COMPLETE!                       ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📝 LOGIN CREDENTIALS:\n\n";
echo "Email: admin\n";
echo "Password: admin\n\n";

echo "🚀 STEPS:\n\n";
echo "1. Clear browser cookies/cache\n";
echo "2. Go to: http://localhost/aplikasi-digital/public/admin-login\n";
echo "3. Login with:\n";
echo "   - Email: admin\n";
echo "   - Password: admin\n";
echo "4. Should redirect to admin dashboard ✅\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";
