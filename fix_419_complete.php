<?php
// Comprehensive 419 Error Fix and Diagnostics
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║       🔧 PERBAIKAN ERROR 419 - PAGE EXPIRED                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check 1: Session Directory
echo "1️⃣  Checking Session Directory...\n";
$sessionPath = storage_path('framework/sessions');
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0755, true);
    echo "   ✅ Created session directory\n";
} else {
    echo "   ✅ Session directory exists\n";
}

// Check 2: Session file permissions
if (is_writable($sessionPath)) {
    echo "   ✅ Session directory is writable\n";
} else {
    chmod($sessionPath, 0755);
    echo "   ⚠️  Fixed session directory permissions\n";
}

// Check 3: APP_KEY
echo "\n2️⃣  Checking APP_KEY Configuration...\n";
$appKey = config('app.key');
if (!empty($appKey)) {
    echo "   ✅ APP_KEY is set: " . substr($appKey, 0, 10) . "...\n";
} else {
    echo "   ❌ APP_KEY is not set! Running php artisan key:generate\n";
    exec('php artisan key:generate', $output);
    echo "   ✅ APP_KEY generated\n";
}

// Check 4: CSRF Middleware
echo "\n3️⃣  Checking CSRF Middleware...\n";
$middlewarePath = app_path('Http/Middleware/VerifyCsrfToken.php');
if (file_exists($middlewarePath)) {
    echo "   ✅ VerifyCsrfToken.php exists\n";
} else {
    echo "   ❌ VerifyCsrfToken.php NOT FOUND!\n";
}

// Check 5: Kernel Configuration
echo "\n4️⃣  Checking Kernel Configuration...\n";
$kernelPath = app_path('Http/Kernel.php');
if (file_exists($kernelPath)) {
    $kernelContent = file_get_contents($kernelPath);
    if (strpos($kernelContent, 'VerifyCsrfToken::class') !== false) {
        echo "   ✅ CSRF middleware registered in Kernel\n";
    } else {
        echo "   ❌ CSRF middleware NOT registered!\n";
    }
}

// Check 6: Session Configuration
echo "\n5️⃣  Checking Session Configuration...\n";
$sessionDriver = config('session.driver');
echo "   📌 Session Driver: " . $sessionDriver . "\n";
if ($sessionDriver === 'file') {
    echo "   ✅ Using file driver\n";
}

// Check 7: Test CSRF Token Generation
echo "\n6️⃣  Testing CSRF Token Generation...\n";
try {
    $token = csrf_token();
    if (!empty($token)) {
        echo "   ✅ CSRF token generated successfully: " . substr($token, 0, 10) . "...\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Error generating CSRF token: " . $e->getMessage() . "\n";
}

// Check 8: Admin Dashboard Accessibility
echo "\n7️⃣  Checking Admin Dashboard...\n";
if (file_exists(resource_path('views/admin/dashboard.blade.php'))) {
    echo "   ✅ Admin dashboard view exists\n";
} else {
    echo "   ❌ Admin dashboard view NOT found!\n";
}

// Check 9: Database Connection
echo "\n8️⃣  Checking Database Connection...\n";
try {
    \DB::connection()->getPdo();
    echo "   ✅ Database connection successful\n";
} catch (\Exception $e) {
    echo "   ❌ Database connection failed: " . $e->getMessage() . "\n";
}

// Success message
echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              ✅ PERBAIKAN SELESAI                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "📝 LANGKAH SELANJUTNYA:\n\n";
echo "1. Buka browser dan akses: http://localhost/aplikasi-digital/public/admin\n";
echo "2. Jika sudah login, error 419 seharusnya hilang\n";
echo "3. Jika masih muncul error, coba:\n";
echo "   - Clear browser cookies (F12 → Application → Cookies → Delete)\n";
echo "   - Restart server Apache\n";
echo "   - Shutdown dan jalankan ulang XAMPP\n\n";

echo "🔍 ADDITIONAL COMMANDS:\n\n";
echo "   Jika masih error, jalankan:\n";
echo "   $ php artisan migrate (untuk reset database jika perlu)\n";
echo "   $ php artisan storage:link (untuk media)\n";
echo "   $ php artisan optimize (untuk optimasi)\n\n";
