<?php
// Setup admin account with email "admin@pustaka.com" and password "admin123"
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     🔐 SETUP ADMIN: admin@pustaka.com / admin123          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Delete old accounts
User::where('email', 'admin')->delete();
User::where('email', 'adminpustaka@gmail.com')->delete();
echo "1️⃣  Cleaned up old accounts\n\n";

// Create/update admin account
$adminUser = User::where('email', 'admin@pustaka.com')->first();

if ($adminUser) {
    echo "1️⃣  Admin account found\n";
    
    $adminUser->update([
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Password updated\n";
} else {
    echo "1️⃣  Creating new admin account...\n";
    
    $adminUser = User::create([
        'name' => 'Administrator Pustaka',
        'email' => 'admin@pustaka.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Admin account created!\n";
}

echo "\n";

// Verify password
echo "2️⃣  Verifying password...\n";
if (Hash::check('admin123', $adminUser->password)) {
    echo "   ✅ Password verified\n";
} else {
    echo "   ❌ Password verification failed\n";
}

echo "\n";

// Test login
echo "3️⃣  Testing login...\n";
$result = \Illuminate\Support\Facades\Auth::attempt([
    'email' => 'admin@pustaka.com',
    'password' => 'admin123'
], false);

if ($result) {
    echo "   ✅ LOGIN SUCCESS\n";
    echo "   Email: " . \Illuminate\Support\Facades\Auth::user()->email . "\n";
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
echo "Email: admin@pustaka.com\n";
echo "Password: admin123\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";
