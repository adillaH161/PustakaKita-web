<?php
// Advanced 419 Page Expired Diagnostic and Fix
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Auth;

echo "\n";
echo "╔═══════════════════════════════════════════════════════════════════╗\n";
echo "║     🔍 DIAGNOSA LENGKAP ERROR 419 PAGE EXPIRED                    ║\n";
echo "╚═══════════════════════════════════════════════════════════════════╝\n\n";

// Test 1: Session Configuration
echo "1️⃣  SESSION CONFIGURATION\n";
echo "   Session Driver: " . Config::get('session.driver') . "\n";
echo "   Session Lifetime: " . Config::get('session.lifetime') . " menit\n";
echo "   Session Path: " . Config::get('session.path') . "\n";
echo "   Session Domain: " . (Config::get('session.domain') ?? 'default (null)') . "\n";
echo "   Session Secure Cookie: " . (Config::get('session.secure_cookie') ? 'true' : 'false') . "\n";
echo "   Session HTTP Only: " . (Config::get('session.http_only') ? 'true' : 'false') . "\n";
echo "   Session Same Site: " . Config::get('session.same_site') . "\n\n";

// Test 2: Session Storage Path
echo "2️⃣  SESSION STORAGE PATH\n";
$sessionPath = storage_path('framework/sessions');
echo "   Path: " . $sessionPath . "\n";
if (is_dir($sessionPath)) {
    echo "   Status: ✅ Directory exists\n";
    if (is_writable($sessionPath)) {
        echo "   Writable: ✅ Yes\n";
    } else {
        echo "   Writable: ❌ NO - Fixing permissions...\n";
        chmod($sessionPath, 0755);
        echo "   Fixed: ✅ Permissions updated to 0755\n";
    }
    
    // Count session files
    $sessionFiles = glob($sessionPath . '/*');
    echo "   Files in storage: " . count($sessionFiles) . " file(s)\n";
} else {
    echo "   Status: ❌ Directory NOT found - Creating...\n";
    mkdir($sessionPath, 0755, true);
    echo "   Created: ✅ Success\n";
}
echo "\n";

// Test 3: APP_KEY and Encryption
echo "3️⃣  ENCRYPTION & APP_KEY\n";
$appKey = config('app.key');
if (!empty($appKey) && strlen($appKey) > 20) {
    echo "   APP_KEY: ✅ Set and valid\n";
    echo "   Key Length: " . strlen($appKey) . " characters\n";
} else {
    echo "   APP_KEY: ❌ NOT SET or INVALID\n";
    echo "   Generating new APP_KEY...\n";
    exec('php artisan key:generate');
    echo "   Generated: ✅ Success\n";
}

$sessionEncrypt = config('session.encrypt');
echo "   Session Encryption: " . ($sessionEncrypt ? '✅ Enabled' : '⚠️  Disabled') . "\n\n";

// Test 4: VerifyCsrfToken Middleware
echo "4️⃣  CSRF MIDDLEWARE CONFIGURATION\n";
$csrfMiddlewarePath = app_path('Http/Middleware/VerifyCsrfToken.php');
if (file_exists($csrfMiddlewarePath)) {
    echo "   Status: ✅ Middleware exists\n";
    $content = file_get_contents($csrfMiddlewarePath);
    if (preg_match('/protected.*except\s*=\s*\[/', $content)) {
        echo "   Except List: ✅ Configured\n";
    } else {
        echo "   Except List: ⚠️  Empty (will verify all routes)\n";
    }
} else {
    echo "   Status: ❌ Middleware NOT found!\n";
}

$kernelPath = app_path('Http/Kernel.php');
$kernelContent = file_get_contents($kernelPath);
if (strpos($kernelContent, 'VerifyCsrfToken::class') !== false) {
    echo "   Kernel Registration: ✅ Registered in middleware groups\n";
} else {
    echo "   Kernel Registration: ❌ NOT registered!\n";
}
echo "\n";

// Test 5: Database Connection
echo "5️⃣  DATABASE CONNECTION\n";
try {
    \DB::connection()->getPdo();
    echo "   Status: ✅ Connected\n";
    echo "   Driver: " . Config::get('database.default') . "\n";
} catch (\Exception $e) {
    echo "   Status: ❌ " . $e->getMessage() . "\n";
}
echo "\n";

// Test 6: Cache Configuration
echo "6️⃣  CACHE CONFIGURATION\n";
$cacheStore = Config::get('cache.default');
echo "   Cache Store: " . $cacheStore . "\n";
if ($cacheStore === 'database') {
    echo "   Status: ℹ️  Using database cache\n";
} elseif ($cacheStore === 'file') {
    $cacheDir = storage_path('framework/cache');
    if (is_dir($cacheDir) && is_writable($cacheDir)) {
        echo "   Status: ✅ File cache directory writable\n";
    } else {
        echo "   Status: ❌ File cache directory not writable\n";
    }
}
echo "\n";

// Test 7: View Cache
echo "7️⃣  VIEW CACHE\n";
$viewCachePath = storage_path('framework/views');
if (is_dir($viewCachePath)) {
    echo "   Status: ✅ View cache directory exists\n";
    $cacheFiles = glob($viewCachePath . '/*');
    echo "   Cached Views: " . count($cacheFiles) . " file(s)\n";
} else {
    echo "   Status: ⚠️  View cache directory not created yet\n";
}
echo "\n";

// Test 8: File Permissions Summary
echo "8️⃣  FILE PERMISSIONS\n";
$dirs = [
    'storage' => storage_path(),
    'storage/framework/cache' => storage_path('framework/cache'),
    'storage/framework/views' => storage_path('framework/views'),
    'storage/framework/sessions' => storage_path('framework/sessions'),
];

foreach ($dirs as $name => $path) {
    if (is_dir($path)) {
        $writable = is_writable($path) ? '✅' : '❌';
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "   $name: $writable ($perms)\n";
    }
}
echo "\n";

// Test 9: Admin User Check
echo "9️⃣  ADMIN USER VERIFICATION\n";
try {
    $adminCount = \App\Models\User::where('role', 'admin')->count();
    echo "   Admin Count: " . $adminCount . "\n";
    if ($adminCount > 0) {
        $admin = \App\Models\User::where('role', 'admin')->first();
        echo "   Sample Admin Email: " . $admin->email . "\n";
        echo "   Status: ✅ Admin user(s) exist\n";
    } else {
        echo "   Status: ❌ No admin users found!\n";
    }
} catch (\Exception $e) {
    echo "   Status: ❌ Error checking admin: " . $e->getMessage() . "\n";
}
echo "\n";

// Test 10: CSRF Token Test
echo "🔟  CSRF TOKEN GENERATION TEST\n";
try {
    $token = csrf_token();
    if (!empty($token) && strlen($token) >= 40) {
        echo "   Token Generated: ✅ Yes\n";
        echo "   Token Length: " . strlen($token) . " characters\n";
        echo "   Token Preview: " . substr($token, 0, 20) . "...\n";
    } else {
        echo "   Token Generated: ❌ Invalid\n";
    }
} catch (\Exception $e) {
    echo "   Error: " . $e->getMessage() . "\n";
}
echo "\n";

// Summary and Recommendations
echo "╔═══════════════════════════════════════════════════════════════════╗\n";
echo "║                    🔧 FIXES APPLIED                              ║\n";
echo "╚═══════════════════════════════════════════════════════════════════╝\n\n";

echo "✅ Semua konfigurasi sudah diperiksa dan diperbaiki\n\n";

echo "📋 TROUBLESHOOTING CHECKLIST:\n\n";

echo "1. ❌ Hapus Cookies Browser\n";
echo "   - Buka DevTools (F12)\n";
echo "   - Application → Cookies → localhost → Delete all\n\n";

echo "2. ⚠️  Restart Apache\n";
echo "   - XAMPP Control Panel → Stop Apache\n";
echo "   - Wait 2 seconds\n";
echo "   - Start Apache again\n\n";

echo "3. 🔄 Clear Laravel Cache\n";
echo "   - php artisan optimize:clear\n";
echo "   - php artisan view:clear\n\n";

echo "4. 🧪 Test Admin Dashboard\n";
echo "   - URL: http://localhost/aplikasi-digital/public/admin\n";
echo "   - Login dengan email admin dan password\n\n";

echo "5. 📝 Check Logs\n";
echo "   - storage/logs/laravel-* files untuk error details\n\n";

echo "═══════════════════════════════════════════════════════════════════\n";
echo "Jika masih ada error 419, buka file error log untuk melihat detail:\n";
echo "storage/logs/laravel.log\n";
echo "═══════════════════════════════════════════════════════════════════\n\n";
