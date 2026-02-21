<?php
// Comprehensive Admin Login Debug
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     🔐 ADMIN LOGIN DEBUG & TROUBLESHOOTING                 ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Test 1: Check admin users
echo "1️⃣  ADMIN USERS IN DATABASE\n";
$admins = User::where('role', 'admin')->get();
echo "   Found: " . $admins->count() . " admin user(s)\n\n";

foreach ($admins as $admin) {
    echo "   Email: " . $admin->email . "\n";
    echo "   Name: " . $admin->name . "\n";
    
    // Test password
    $testPassword = 'admin123';
    $passwordMatch = Hash::check($testPassword, $admin->password);
    
    echo "   Password Test: " . ($passwordMatch ? '✅ MATCH with admin123' : '❌ NO MATCH') . "\n";
    echo "   Hash Length: " . strlen($admin->password) . " (should be 60)\n";
    echo "   Hash Type: " . (substr($admin->password, 0, 4) === '$2y$' ? '✅ bcrypt' : '❌ unknown') . "\n\n";
}

// Test 2: Test Auth::attempt directly
echo "2️⃣  TESTING AUTH::ATTEMPT DIRECTLY\n";
$testEmail = 'isa@gmail.com';
$testPassword = 'admin123';

$result = Auth::attempt([
    'email' => $testEmail,
    'password' => $testPassword
]);

echo "   Credentials: " . $testEmail . " / " . $testPassword . "\n";
echo "   Auth::attempt: " . ($result ? '✅ SUCCESS' : '❌ FAILED') . "\n";

if ($result) {
    $user = Auth::user();
    echo "   Logged in as: " . $user->email . "\n";
    echo "   Role: " . $user->role . "\n";
    Auth::logout();
}
echo "\n";

// Test 3: Check session configuration
echo "3️⃣  SESSION CONFIGURATION CHECK\n";
echo "   Driver: " . config('session.driver') . "\n";
echo "   Lifetime: " . config('session.lifetime') . " minutes\n";
echo "   Domain: " . (config('session.domain') ?? 'none (default)') . "\n";
echo "   Path: " . config('session.path') . "\n";
echo "   Same Site: " . config('session.same_site') . "\n";
echo "   Secure Cookie: " . (config('session.secure_cookie') ? 'yes' : 'no') . "\n";
echo "   HTTP Only: " . (config('session.http_only') ? 'yes' : 'no') . "\n\n";

// Test 4: Check session file storage
echo "4️⃣  SESSION STORAGE CHECK\n";
$sessionPath = storage_path('framework/sessions');
echo "   Path: " . $sessionPath . "\n";
echo "   Exists: " . (is_dir($sessionPath) ? '✅ Yes' : '❌ No') . "\n";
echo "   Writable: " . (is_writable($sessionPath) ? '✅ Yes' : '❌ No') . "\n";
$sessionFiles = glob($sessionPath . '/*');
echo "   Files: " . count($sessionFiles) . "\n\n";

// Test 5: Check cookies configuration
echo "5️⃣  COOKIES CONFIGURATION CHECK\n";
echo "   Name: LARAVEL_SESSION\n";
echo "   Path: " . config('session.path') . "\n";
echo "   Domain: " . (config('session.domain') ?? 'none') . "\n\n";

// Test 6: Check if there's an issue with password encryption
echo "6️⃣  PASSWORD ENCRYPTION TEST\n";
$plainPassword = 'admin123';
$hashedPassword = Hash::make($plainPassword);
$verifyResult = Hash::check($plainPassword, $hashedPassword);

echo "   Plain password: " . $plainPassword . "\n";
echo "   Hash: " . substr($hashedPassword, 0, 30) . "...\n";
echo "   Verify: " . ($verifyResult ? '✅ OK' : '❌ FAILED') . "\n\n";

// Test 7: Check AUTH config
echo "7️⃣  AUTH CONFIGURATION CHECK\n";
echo "   Default Guard: " . config('auth.defaults.guard') . "\n";
echo "   Provider: " . config('auth.defaults.provider') . "\n";
echo "   Model: " . config('auth.providers.users.model') . "\n\n";

// Test 8: Simulate login form submission
echo "8️⃣  SIMULATED LOGIN FORM SUBMISSION\n";
echo "   Testing with: isa@gmail.com / admin123\n";

$credentials = [
    'email' => 'isa@gmail.com',
    'password' => 'admin123'
];

if (Auth::attempt($credentials, false)) { // false = don't remember
    echo "   ✅ LOGIN ATTEMPT: SUCCESS\n";
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        echo "   ✅ ROLE CHECK: IS ADMIN\n";
        echo "   ✅ REDIRECT: Would redirect to /admin\n";
    } else {
        echo "   ❌ ROLE CHECK: NOT ADMIN (role = " . $user->role . ")\n";
    }
    
    Auth::logout();
} else {
    echo "   ❌ LOGIN ATTEMPT: FAILED\n";
    echo "   Possible causes:\n";
    echo "      - Email not found in database\n";
    echo "      - Password hash mismatch\n";
    echo "      - User account disabled or deleted\n";
}
echo "\n";

// Test 9: Generate test account if needed
echo "9️⃣  ALTERNATIVE TEST ACCOUNTS\n";
$adminCount = User::where('role', 'admin')->count();
echo "   Current admin accounts: " . $adminCount . "\n";

if ($adminCount < 2) {
    echo "   Creating additional test admin...\n";
    $admin = User::create([
        'name' => 'Admin Test',
        'email' => 'admin-test@example.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    echo "   ✅ Created: admin-test@example.com / admin123\n";
}
echo "\n";

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║          ✅ ADMIN LOGIN TROUBLESHOOTING COMPLETE          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📋 CREDENTIALS TO TEST:\n\n";
$admins = User::where('role', 'admin')->get();
foreach ($admins as $admin) {
    echo "   📧 Email: " . $admin->email . "\n";
    echo "   🔑 Password: admin123\n";
    echo "   ✅ Status: Should work\n\n";
}

echo "🔧 IF LOGIN STILL FAILS:\n\n";

echo "1. CLEAR BROWSER DATA:\n";
echo "   - Press F12 (DevTools)\n";
echo "   - Application tab → Cookies → Delete all\n";
echo "   - Also clear LocalStorage\n\n";

echo "2. CHECK BROWSER CONSOLE:\n";
echo "   - F12 → Console tab\n";
echo "   - Look for JavaScript errors\n";
echo "   - Check Network tab for failed requests\n\n";

echo "3. CHECK SERVER LOGS:\n";
echo "   - storage/logs/laravel.log\n";
echo "   - Look for 'Admin Login' entries\n\n";

echo "4. RESTART SERVICES:\n";
echo "   - Stop Apache in XAMPP\n";
echo "   - Wait 3 seconds\n";
echo "   - Start Apache again\n\n";

echo "5. VERIFY SESSION DIRECTORY:\n";
echo "   - storage/framework/sessions/ should exist\n";
echo "   - Should have write permissions\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";
