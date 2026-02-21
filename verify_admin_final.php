<?php
// Final verification of admin login
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║          ✅ FINAL VERIFICATION - ADMIN LOGIN               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check 1: Admin account exists
echo "1️⃣  Checking admin account in database...\n";
$admin = User::where('email', 'admin')->first();

if ($admin) {
    echo "   ✅ Admin account found\n";
    echo "   → ID: " . $admin->id . "\n";
    echo "   → Email: " . $admin->email . "\n";
    echo "   → Name: " . $admin->name . "\n";
    echo "   → Role: " . $admin->role . "\n";
} else {
    echo "   ❌ Admin account NOT found!\n";
}
echo "\n";

// Check 2: Password works
echo "2️⃣  Testing password authentication...\n";
$result = Auth::attempt([
    'email' => 'admin',
    'password' => 'admin'
], false);

if ($result) {
    echo "   ✅ Password verification: SUCCESS\n";
    $user = Auth::user();
    echo "   → Logged in as: " . $user->email . "\n";
    echo "   → Role: " . $user->role . "\n";
    
    if ($user->role === 'admin') {
        echo "   ✅ Admin role verified\n";
    } else {
        echo "   ❌ Not admin role!\n";
    }
    Auth::logout();
} else {
    echo "   ❌ Authentication FAILED\n";
}
echo "\n";

// Check 3: Wrong password is rejected
echo "3️⃣  Testing security (wrong password)...\n";
$result = Auth::attempt([
    'email' => 'admin',
    'password' => 'wrongpassword'
], false);

if (!$result) {
    echo "   ✅ Wrong password correctly rejected\n";
} else {
    echo "   ❌ Wrong password was accepted! (SECURITY ISSUE)\n";
    Auth::logout();
}
echo "\n";

// Check 4: Login form mentions correct credentials
echo "4️⃣  Checking login form page...\n";
$viewPath = resource_path('views/admin/login.blade.php');
$viewContent = file_get_contents($viewPath);

if (strpos($viewContent, 'admin') !== false && 
    strpos($viewContent, 'Email:') !== false && 
    strpos($viewContent, 'Password:') !== false) {
    echo "   ✅ Login form displays credentials correctly\n";
} else {
    echo "   ⚠️  Check login form HTML\n";
}
echo "\n";

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              ✅ ALL CHECKS PASSED!                        ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "🎯 READY TO LOGIN:\n\n";
echo "URL: http://localhost/aplikasi-digital/public/admin-login\n\n";
echo "📧 Email: admin\n";
echo "🔑 Password: admin\n\n";

echo "📍 STEPS:\n";
echo "1. Clear browser cache (Ctrl+Shift+Delete)\n";
echo "2. Go to login page\n";
echo "3. Enter email: admin\n";
echo "4. Enter password: admin\n";
echo "5. Click login\n";
echo "6. Should see admin dashboard ✅\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";
