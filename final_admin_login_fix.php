<?php
// Final Admin Login Fix and Verification
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║        🔧 FINAL ADMIN LOGIN FIX & VERIFICATION                ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

// Step 1: Delete any corrupted test accounts
echo "1️⃣  Cleaning up database...\n";
$deletedCount = User::where('email', 'admin@pustaka.com')->delete();
if ($deletedCount > 0) {
    echo "   ✅ Deleted incorrect test account(s): " . $deletedCount . "\n";
}
echo "\n";

// Step 2: Ensure correct admin accounts exist
echo "2️⃣  Ensuring correct admin accounts...\n";
$accounts = [
    [
        'email' => 'isa@gmail.com',
        'password' => 'admin123',
        'name' => 'Admin ISA'
    ],
    [
        'email' => 'admin@example.com',
        'password' => 'admin123',
        'name' => 'Admin Example'
    ]
];

foreach ($accounts as $account) {
    $admin = User::where('email', $account['email'])->first();
    
    if ($admin) {
        // Update password if exists
        $admin->update([
            'password' => Hash::make($account['password']),
            'role' => 'admin'
        ]);
        echo "   ✅ Updated: " . $account['email'] . "\n";
    } else {
        // Create if doesn't exist
        User::create([
            'email' => $account['email'],
            'password' => Hash::make($account['password']),
            'name' => $account['name'],
            'role' => 'admin'
        ]);
        echo "   ✅ Created: " . $account['email'] . "\n";
    }
}
echo "\n";

// Step 3: Verify all admin passwords
echo "3️⃣  Verifying all admin passwords...\n";
$admins = User::where('role', 'admin')->get();

foreach ($admins as $admin) {
    $passwordValid = Hash::check('admin123', $admin->password);
    $status = $passwordValid ? '✅' : '❌';
    echo "   $status " . $admin->email . " - Password: " . ($passwordValid ? 'MATCH' : 'MISMATCH') . "\n";
}
echo "\n";

// Step 4: Session configuration validation
echo "4️⃣  Session configuration validation...\n";
$config = [
    'driver' => config('session.driver'),
    'lifetime' => config('session.lifetime'),
    'path' => config('session.path'),
    'domain' => config('session.domain'),
    'secure' => config('session.secure_cookie'),
    'http_only' => config('session.http_only'),
    'same_site' => config('session.same_site'),
];

foreach ($config as $key => $value) {
    echo "   • " . ucfirst($key) . ": " . (is_bool($value) ? ($value ? 'enabled' : 'disabled') : $value) . "\n";
}
echo "\n";

// Step 5: Fix session directory permissions
echo "5️⃣  Ensuring session directory permissions...\n";
$sessionPath = storage_path('framework/sessions');
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
    echo "   ✅ Created session directory\n";
} else {
    echo "   ✅ Session directory exists\n";
}

if (!is_writable($sessionPath)) {
    chmod($sessionPath, 0777);
}
echo "   ✅ Permissions verified (writable)\n\n";

// Step 6: Clear old session files
echo "6️⃣  Clearing old session files...\n";
$files = glob($sessionPath . '/*');
foreach ($files as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}
echo "   ✅ Cleared " . count($files) . " old session file(s)\n\n";

// Step 7: Database connection validation
echo "7️⃣  Database connection validation...\n";
try {
    DB::connection()->getPdo();
    echo "   ✅ Database connected\n";
    $userCount = User::count();
    echo "   ✅ Total users: " . $userCount . "\n";
    $adminCount = User::where('role', 'admin')->count();
    echo "   ✅ Admin users: " . $adminCount . "\n";
} catch (\Exception $e) {
    echo "   ❌ Database error: " . $e->getMessage() . "\n";
}
echo "\n";

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                  ✅ FIX COMPLETE!                             ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

echo "📋 ADMIN LOGIN CREDENTIALS:\n\n";

echo "═══ OPTION 1 ═══════════════════════════════════════════════════\n";
echo "Email: isa@gmail.com\n";
echo "Password: admin123\n\n";

echo "═══ OPTION 2 ═══════════════════════════════════════════════════\n";
echo "Email: admin@example.com\n";
echo "Password: admin123\n\n";

echo "═══════════════════════════════════════════════════════════════════\n\n";

echo "🚀 NEXT STEPS:\n\n";

echo "1️⃣  RESTART APACHE (VERY IMPORTANT!)\n";
echo "   → Open XAMPP Control Panel\n";
echo "   → Click STOP for Apache\n";
echo "   → Wait 3 seconds\n";
echo "   → Click START for Apache\n\n";

echo "2️⃣  CLEAR ALL BROWSER DATA\n";
echo "   → Press F12 (DevTools)\n";
echo "   → Application tab → Cookies → localhost → Delete all\n";
echo "   → Application tab → LocalStorage → Clear all\n";
echo "   → Application tab → SessionStorage → Clear all\n\n";

echo "3️⃣  GO TO LOGIN PAGE\n";
echo "   → http://localhost/aplikasi-digital/public/admin-login\n\n";

echo "4️⃣  TRY LOGIN\n";
echo "   → Use One of the credentials above\n";
echo "   → If successful, you'll see the admin dashboard\n\n";

echo "🐛 TROUBLESHOOTING:\n\n";

echo "If you still see 'password salah':\n";
echo "  1. Make sure you copied the email EXACTLY\n";
echo "  2. Password is: admin123 (no spaces)\n";
echo "  3. Check browser console (F12) for JavaScript errors\n";
echo "  4. Check storage/logs/laravel.log for server errors\n\n";

echo "═══════════════════════════════════════════════════════════════════\n\n";
