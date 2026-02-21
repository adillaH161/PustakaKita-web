<?php
// Setup admin account with email "adminpustaka@gmail.com"
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║    🔐 SETUP ADMIN: adminpustaka@gmail.com / admin         ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Delete old "admin" account if exists
$oldAdmin = User::where('email', 'admin')->first();
if ($oldAdmin) {
    $oldAdmin->delete();
    echo "1️⃣  Deleted old 'admin' account\n\n";
}

// Check if admin account exists with new email
$adminUser = User::where('email', 'adminpustaka@gmail.com')->first();

if ($adminUser) {
    echo "1️⃣  Admin account found with email 'adminpustaka@gmail.com'\n";
    
    // Update password and role
    $adminUser->update([
        'password' => Hash::make('admin'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Password updated to 'admin'\n";
    echo "   ✅ Role updated to 'admin'\n";
} else {
    echo "1️⃣  Creating new admin account...\n";
    
    $adminUser = User::create([
        'name' => 'Administrator',
        'email' => 'adminpustaka@gmail.com',
        'password' => Hash::make('admin'),
        'role' => 'admin'
    ]);
    
    echo "   ✅ Admin account created!\n";
}

echo "\n";

// Verify password
echo "2️⃣  Verifying password...\n";
$adminUser = User::where('email', 'adminpustaka@gmail.com')->first();

if (Hash::check('admin', $adminUser->password)) {
    echo "   ✅ Password 'admin' verified successfully\n";
} else {
    echo "   ❌ Password verification failed\n";
}

echo "\n";

// Test login
echo "3️⃣  Testing login...\n";
$result = \Illuminate\Support\Facades\Auth::attempt([
    'email' => 'adminpustaka@gmail.com',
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
echo "Email: adminpustaka@gmail.com\n";
echo "Password: admin\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";
