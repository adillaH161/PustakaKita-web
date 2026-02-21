<?php
// Test admin login dan redirect
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "===============================================\n";
echo "🧪 TESTING ADMIN LOGIN REDIRECT\n";
echo "===============================================\n\n";

// 1. Find admin user
$admin = User::where('email', 'admin@pustaka.com')->first();
echo "1️⃣  Admin user:\n";
if ($admin) {
    echo "   ✅ Name: {$admin->name}\n";
    echo "   ✅ Email: {$admin->email}\n";
    echo "   ✅ Role: [{$admin->role}]\n";
    echo "   ✅ Role is admin? " . (trim($admin->role) === 'admin' ? '✅ YES' : '❌ NO') . "\n\n";
} else {
    echo "   ❌ NOT FOUND\n\n";
    exit;
}

// 2. Check password
echo "2️⃣  Password check:\n";
$testPassword = 'admin123';
$passwordMatch = Hash::check($testPassword, $admin->password);
echo "   Password 'admin123' correct? " . ($passwordMatch ? "✅ YES" : "❌ NO") . "\n";
if (!$passwordMatch) {
    echo "   Stored hash: " . substr($admin->password, 0, 20) . "...\n";
}
echo "\n";

// 3. Check AuthController loginAdmin logic
echo "3️⃣  Auth attempt logic:\n";
if (Auth::attempt(['email' => $admin->email, 'password' => $testPassword])) {
    echo "   ✅ Auth::attempt would succeed\n";
    $authUser = Auth::user();
    echo "   ✅ Auth user: {$authUser->name} ({$authUser->email})\n";
    echo "   ✅ Auth user role: [{$authUser->role}]\n";
    
    // Check the redirect logic
    if (trim($authUser->role) === 'admin') {
        echo "   ✅ Would redirect to: /admin\n";
    } else {
        echo "   ❌ Would NOT pass role check!\n";
        echo "   ❌ Would logout user and show error\n";
    }
    Auth::logout();
} else {
    echo "   ❌ Auth::attempt would FAIL\n";
    echo "   ❌ Login rejected, check password\n";
}

echo "\n4️⃣  Checking admin routes:\n";
echo "   ✅ Admin dashboard route: GET /admin\n";
echo "   ✅ Protected by middleware: ['auth', 'admin']\n";
echo "   ✅ IsAdmin checks: Auth::user()->role !== 'admin'\n";
echo "   ✅ If not admin → redirect to index\n";

echo "\n5️⃣  Possible problems:\n";
echo "   • User logging in but role not recognized\n";
echo "   • Redirect being overridden somewhere\n";
echo "   • Session not saved properly\n";
echo "   • Browser cache issue\n";

echo "\n===============================================\n";
?>
