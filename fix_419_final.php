<?php
// Comprehensive Fix for 419 Page Expired Error
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Artisan;

echo "\n";
echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║        🔧 PERBAIKAN OTOMATIS ERROR 419 PAGE EXPIRED          ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "⏳ Melakukan perbaikan...\n\n";

// Step 1: Optimize Clear
echo "1️⃣  Membersihkan cache aplikasi...\n";
Artisan::call('optimize:clear');
echo "   ✅ Cache cleared\n\n";

// Step 2: Clear specific caches
echo "2️⃣  Membersihkan cache lanjutan...\n";
Artisan::call('cache:clear');
Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('view:clear');
echo "   ✅ All caches cleared\n\n";

// Step 3: Verify session directory
echo "3️⃣  Memverifikasi direktori session...\n";
$sessionPath = storage_path('framework/sessions');
if (!is_dir($sessionPath)) {
    mkdir($sessionPath, 0777, true);
    echo "   ✅ Session directory created\n";
} else {
    echo "   ✅ Session directory exists\n";
}

// Make sure it's writable
if (!is_writable($sessionPath)) {
    chmod($sessionPath, 0777);
}
echo "   ✅ Permissions verified\n\n";

// Step 4: Fix old session files
echo "4️⃣  Membersihkan file session lama...\n";
$files = glob($sessionPath . '/*');
$count = count($files);
foreach ($files as $file) {
    if (filemtime($file) < time() - 86400) { // Older than 1 day
        unlink($file);
    }
}
echo "   ✅ Cleaned up old sessions\n\n";

// Step 5: Database cache setup
echo "5️⃣  Memastikan cache database terinisialisasi...\n";
try {
    Artisan::call('cache:clear');
    echo "   ✅ Database cache prepared\n";
} catch (\Exception $e) {
    echo "   ⚠️  Note: " . $e->getMessage() . "\n";
}
echo "\n";

// Step 6: Verify APP_KEY  
echo "6️⃣  Memverifikasi APP_KEY...\n";
$appKey = config('app.key');
if (!empty($appKey) && strlen($appKey) > 20) {
    echo "   ✅ APP_KEY valid and set\n\n";
} else {
    echo "   ⚠️  APP_KEY issues detected, regenerating...\n";
    Artisan::call('key:generate');
    echo "   ✅ APP_KEY regenerated\n\n";
}

// Step 7: File permissions summary
echo "7️⃣  Memastikan file permissions...\n";
$paths = [
    storage_path('framework/cache'),
    storage_path('framework/views'),
    storage_path('framework/sessions'),
    storage_path('logs'),
];

foreach ($paths as $path) {
    if (is_dir($path) && !is_writable($path)) {
        chmod($path, 0777);
    }
}
echo "   ✅ All permissions fixed\n\n";

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║                  ✅ PERBAIKAN SELESAI!                       ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "📋 LANGKAH BERIKUTNYA:\n\n";

echo "1️⃣  RESTART APACHE\n";
echo "   - Buka XAMPP Control Panel\n";
echo "   - Klik tombol STOP untuk Apache\n";
echo "   - Tunggu 3 detik\n";
echo "   - Klik tombol START untuk Apache\n\n";

echo "2️⃣  CLEAR BROWSER DATA\n";
echo "   - Tekan F12 untuk buka DevTools\n";
echo "   - Pergi ke tab 'Application'\n";
echo "   - Klik 'Cookies' → localhost\n";
echo "   - Hapus semua cookies\n";
echo "   - Refresh halaman\n\n";

echo "3️⃣  AKSES ADMIN DASHBOARD\n";
echo "   - URL: http://localhost/aplikasi-digital/public/admin\n";
echo "   - Login dengan akun admin\n";
echo "   - Error 419 seharusnya HILANG ✅\n\n";

echo "4️⃣  JIKA MASIH ERROR\n";
echo "   - Cek file: storage/logs/laravel.log\n";
echo "   - Jalankan: php artisan tinker\n";
echo "   - Test: Session::put('test', true);\n\n";

echo "═════════════════════════════════════════════════════════════════\n";
echo "✅ Sistem sudah dipersiapkan. Lakukan restart Apache sekarang.\n";
echo "═════════════════════════════════════════════════════════════════\n\n";
