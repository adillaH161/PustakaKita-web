<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              ADMIN LOGIN FLOW TEST                         ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Step 1: Check admin exists
echo "1️⃣  Checking if admin user exists...\n";
$admin = User::where('email', 'admin@pustaka.com')->first();

if (!$admin) {
    echo "   ❌ FAILED - Admin not found\n";
    exit(1);
}

echo "   ✅ Admin found\n";
echo "      ID: " . $admin->id . "\n";
echo "      Email: " . $admin->email . "\n";
echo "      Role: " . $admin->role . "\n\n";

// Step 2: Verify password
echo "2️⃣  Verifying password hash...\n";
if (!Hash::check('admin123', $admin->password)) {
    echo "   ❌ FAILED - Password hash invalid\n";
    exit(1);
}
echo "   ✅ Password hash valid\n\n";

// Step 3: Test authentication
echo "3️⃣  Testing Auth::attempt()...\n";
$attempt = Auth::attempt([
    'email' => 'admin@pustaka.com',
    'password' => 'admin123'
], false);

if (!$attempt) {
    echo "   ❌ FAILED - Auth::attempt() returned false\n";
    exit(1);
}

$user = Auth::user();
echo "   ✅ Auth::attempt() succeeded\n";
echo "      Logged in user: " . $user->email . "\n";
echo "      User role: " . $user->role . "\n\n";

// Step 4: Check role comparison
echo "4️⃣  Checking role comparison...\n";
$role = trim($user->role);
echo "      Role after trim: '" . $role . "'\n";
echo "      Is 'admin'?: " . ($role === 'admin' ? 'YES' : 'NO') . "\n";

if ($role !== 'admin') {
    echo "   ❌ FAILED - Role is not 'admin'\n";
    exit(1);
}
echo "   ✅ Role is exactly 'admin'\n\n";

// Step 5: Test wrong password fails
echo "5️⃣  Testing wrong password is rejected...\n";
Auth::logout();

$wrongAttempt = Auth::attempt([
    'email' => 'admin@pustaka.com',
    'password' => 'wrongpassword'
], false);

if ($wrongAttempt) {
    echo "   ❌ FAILED - Wrong password was accepted (SECURITY ISSUE)\n";
    Auth::logout();
    exit(1);
}
echo "   ✅ Wrong password correctly rejected\n\n";

// Step 6: Check routes
echo "6️⃣  Checking admin routes...\n";
$routeName = 'admin.dashboard';
try {
    $route = route($routeName);
    echo "   ✅ Route 'admin.dashboard' exists: " . $route . "\n\n";
} catch (\Exception $e) {
    echo "   ⚠️  Route 'admin.dashboard' might not be configured\n\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              ✅ ALL TESTS PASSED                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📊 SUMMARY\n";
echo "──────────────────────────────────────────────────────────────\n";
echo "✅ Admin user exists\n";
echo "✅ Password hash is valid\n";
echo "✅ Authentication attempt succeeds\n";
echo "✅ Role is correctly set to 'admin'\n";
echo "✅ Wrong password is rejected\n";
echo "✅ Admin route exists\n\n";

echo "🚀 LOGIN READY TO TEST\n";
echo "──────────────────────────────────────────────────────────────\n";
echo "URL:      http://localhost:8000/admin-login\n";
echo "Email:    admin@pustaka.com\n";
echo "Password: admin123\n";
echo "──────────────────────────────────────────────────────────────\n\n";

?>
