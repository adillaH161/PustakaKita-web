<?php
/**
 * Advanced 419 Error Troubleshooting Script
 * Untuk mengatasi error "419 Page Expired" pada admin dashboard
 */

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "  🔧 ADVANCED TROUBLESHOOTING: 419 PAGE EXPIRED ERROR\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

// Fungsi helper untuk warna output
function success($text) { echo "✅ $text\n"; }
function error($text) { echo "❌ $text\n"; }
function warning($text) { echo "⚠️  $text\n"; }
function info($text) { echo "ℹ️  $text\n"; }

// =============================================================================
// SECTION 1: VERIFY MIDDLEWARE CHAIN
// =============================================================================
echo "[SECTION 1] Memverifikasi Middleware Chain\n";
echo "───────────────────────────────────────────────────────────────\n";

$kernelPath = 'app/Http/Kernel.php';
if (!file_exists($kernelPath)) {
    error("Kernel.php tidak ditemukan!");
    exit(1);
}

$kernelContent = file_get_contents($kernelPath);

$requiredMiddleware = [
    'EncryptCookies' => 'Enkripsi Cookies',
    'AddQueuedCookiesToResponse' => 'Queue Cookies ke Response',
    'StartSession' => 'Mulai Session',
    'ShareErrorsFromSession' => 'Share Error dari Session',
    'VerifyCsrfToken' => 'Verifikasi CSRF Token',
    'SubstituteBindings' => 'Route Model Binding',
];

$middlewareOk = true;
foreach ($requiredMiddleware as $class => $description) {
    if (strpos($kernelContent, $class) !== false) {
        success("$description - FOUND");
    } else {
        error("$description - NOT FOUND");
        $middlewareOk = false;
    }
}

if (!$middlewareOk) {
    error("⚠️  Ada middleware yang hilang!");
    warning("Pastikan file app/Http/Kernel.php sudah lengkap dengan semua middleware.");
}

// =============================================================================
// SECTION 2: VERIFY CSRF TOKEN IN FORMS
// =============================================================================
echo "\n[SECTION 2] Memverifikasi CSRF Token dalam Forms\n";
echo "───────────────────────────────────────────────────────────────\n";

$dashboardPath = 'resources/views/admin/dashboard.blade.php';
if (!file_exists($dashboardPath)) {
    error("Dashboard view tidak ditemukan!");
} else {
    $dashboardContent = file_get_contents($dashboardPath);
    
    if (strpos($dashboardContent, '@csrf') !== false) {
        success("@csrf directive ditemukan di dashboard");
    } else {
        warning("@csrf directive TIDAK ditemukan di dashboard");
        warning("Tambahkan @csrf ke dalam setiap form yang ada!");
    }
    
    if (preg_match_all('/<form[^>]*>/i', $dashboardContent, $matches)) {
        info("Ditemukan " . count($matches[0]) . " form(s) di dashboard");
    }
}

// =============================================================================
// SECTION 3: VERIFY SESSION CONFIGURATION
// =============================================================================
echo "\n[SECTION 3] Memverifikasi Konfigurasi Session\n";
echo "───────────────────────────────────────────────────────────────\n";

$envPath = '.env';
if (!file_exists($envPath)) {
    error(".env file tidak ditemukan!");
    exit(1);
}

$envContent = file_get_contents($envPath);

$sessionConfig = [
    'SESSION_DRIVER' => 'file',
    'SESSION_LIFETIME' => '120',
    'SESSION_ENCRYPT' => 'false',
];

foreach ($sessionConfig as $key => $expectedValue) {
    if (preg_match("/$key=(.+)/", $envContent, $matches)) {
        $value = trim($matches[1]);
        success("$key = $value");
    } else {
        warning("$key tidak ditemukan di .env");
    }
}

// Check session files directory
$sessionDir = 'storage/framework/sessions';
if (is_dir($sessionDir)) {
    success("Session directory EXISTS: $sessionDir");
    $files = glob($sessionDir . '/*');
    info("Jumlah session files: " . count($files));
    
    // Check writable
    if (is_writable($sessionDir)) {
        success("Session directory WRITABLE");
    } else {
        error("Session directory NOT WRITABLE - FIX THIS!");
        echo "   Run: chmod -R 755 $sessionDir\n";
    }
} else {
    warning("Session directory TIDAK ADA - akan dibuat otomatis");
}

// =============================================================================
// SECTION 4: VERIFY APP KEY AND ENCRYPTION
// =============================================================================
echo "\n[SECTION 4] Memverifikasi APP_KEY dan Encryption\n";
echo "───────────────────────────────────────────────────────────────\n";

if (preg_match('/APP_KEY=(.+)/', $envContent, $matches)) {
    $appKey = trim($matches[1]);
    if (!empty($appKey) && $appKey !== 'null') {
        success("APP_KEY terset: " . substr($appKey, 0, 20) . "...");
    } else {
        error("APP_KEY kosong atau null!");
        echo "   Run: php artisan key:generate\n";
    }
} else {
    error("APP_KEY tidak ditemukan di .env!");
}

if (preg_match('/APP_URL=(.+)/', $envContent, $matches)) {
    $appUrl = trim($matches[1]);
    success("APP_URL: $appUrl");
    
    if (strpos($appUrl, '/public') === false) {
        warning("APP_URL tidak mengandung /public - pastikan URL pointing ke folder public");
    }
} else {
    warning("APP_URL tidak ditemukan di .env");
}

// =============================================================================
// SECTION 5: VERIFY MIDDLEWARE FILES EXIST
// =============================================================================
echo "\n[SECTION 5] Memverifikasi Middleware Files\n";
echo "───────────────────────────────────────────────────────────────\n";

$middlewareDir = 'app/Http/Middleware';
$requiredFiles = [
    'VerifyCsrfToken.php',
    'TrustProxies.php',
    'EncryptCookies.php',
    'Authenticate.php',
    'RedirectIfAuthenticated.php',
    'TrimStrings.php',
    'ValidateSignature.php',
    'PreventRequestsDuringMaintenance.php',
];

$filesOk = true;
foreach ($requiredFiles as $file) {
    $path = "$middlewareDir/$file";
    if (file_exists($path)) {
        success("$file - EXISTS");
    } else {
        error("$file - MISSING!");
        $filesOk = false;
    }
}

// =============================================================================
// SECTION 6: VERIFY ROUTE SERVICE PROVIDER
// =============================================================================
echo "\n[SECTION 6] Memverifikasi RouteServiceProvider\n";
echo "───────────────────────────────────────────────────────────────\n";

$providerPath = 'app/Providers/RouteServiceProvider.php';
if (file_exists($providerPath)) {
    success("RouteServiceProvider.php - EXISTS");
    
    $providerContent = file_get_contents($providerPath);
    if (strpos($providerContent, 'public const HOME') !== false) {
        success("HOME constant terdefinisi");
    }
} else {
    error("RouteServiceProvider.php - MISSING!");
}

// =============================================================================
// SECTION 7: RECOMMENDED ACTIONS
// =============================================================================
echo "\n[SECTION 7] Tindakan yang Direkomendasikan\n";
echo "───────────────────────────────────────────────────────────────\n";

echo "\n1️⃣  Clear Application Cache:\n";
echo "    php artisan cache:clear\n";
echo "    php artisan config:clear\n";
echo "    php artisan route:clear\n";
echo "    php artisan view:clear\n\n";

echo "2️⃣  Verify APP_KEY:\n";
echo "    Jika APP_KEY kosong, jalankan:\n";
echo "    php artisan key:generate\n\n";

echo "3️⃣  Check Session Storage:\n";
echo "    Pastikan folder storage/framework/sessions writable:\n";
echo "    chmod -R 755 storage/framework/sessions\n\n";

echo "4️⃣  Debug dengan Log:\n";
echo "    Tambahkan ke file .env:\n";
echo "    LOG_LEVEL=debug\n\n";

echo "5️⃣  Restart Web Server:\n";
echo "    Jika menggunakan XAMPP, stop dan start Apache\n\n";

// =============================================================================
// SECTION 8: QUICK FIX COMMANDS
// =============================================================================
echo "[SECTION 8] Quick Fix Commands\n";
echo "───────────────────────────────────────────────────────────────\n";
echo "\nJalankan semua commands ini secara berurutan:\n\n";
echo "php artisan cache:clear\n";
echo "php artisan config:clear\n";
echo "php artisan route:clear\n";
echo "php artisan view:clear\n";
echo "\nKemudian:\n";
echo "1. Logout dari admin\n";
echo "2. Login kembali\n";
echo "3. Akses /admin\n\n";

// =============================================================================
// SUMMARY
// =============================================================================
echo "═══════════════════════════════════════════════════════════════\n";
echo "  📊 RINGKASAN TROUBLESHOOTING\n";
echo "═══════════════════════════════════════════════════════════════\n\n";

if ($middlewareOk && $filesOk) {
    success("SEMUA KOMPONEN MIDDLEWARE SUDAH TERPENUHI ✅");
    success("Lakukan cache clear dan coba akses /admin lagi");
} else {
    error("Ada komponen yang perlu diperbaiki");
    error("Silakan jalankan fix commands di atas");
}

echo "\n🆘 Jika masih mengalami error 419:\n";
echo "   1. Periksa browser cookies (clear cookies)\n";
echo "   2. Matikan cache plugin di browser\n";
echo "   3. Coba dengan incognito/private window\n";
echo "   4. Check file storage/logs/laravel.log untuk error detail\n\n";

?>
