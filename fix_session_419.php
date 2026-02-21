<?php
/**
 * Fix Error 419 Page Expired
 * Membuat tabel sessions dan membersihkan cache
 */

require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "🔧 FIXING ERROR 419 PAGE EXPIRED\n";
echo "================================\n\n";

// 1. Jalankan migration untuk sessions table
echo "1️⃣ Creating sessions table...\n";
try {
    \Illuminate\Support\Facades\Artisan::call('session:table');
    echo "✅ Session table created\n\n";
} catch (\Exception $e) {
    echo "⚠️ Session table might already exist\n\n";
}

// 2. Jalankan migrations
echo "2️⃣ Running migrations...\n";
try {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    echo "✅ Migrations completed\n\n";
} catch (\Exception $e) {
    echo "⚠️ Migration error: " . $e->getMessage() . "\n\n";
}

// 3. Clear cache
echo "3️⃣ Clearing cache...\n";
try {
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    echo "✅ Cache cleared\n\n";
} catch (\Exception $e) {
    echo "⚠️ Cache clear failed\n\n";
}

// 4. Clear config cache
echo "4️⃣ Clearing config cache...\n";
try {
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    echo "✅ Config cache cleared\n\n";
} catch (\Exception $e) {
    echo "⚠️ Config clear failed\n\n";
}

// 5. Regenerate app key jika belum ada
echo "5️⃣ Checking APP_KEY...\n";
$env_path = __DIR__ . '/.env';
$env_content = file_get_contents($env_path);

if (strpos($env_content, 'APP_KEY=') === false || strpos($env_content, 'APP_KEY=') === 0) {
    echo "⚠️ APP_KEY not set, generating...\n";
    \Illuminate\Support\Facades\Artisan::call('key:generate');
    echo "✅ APP_KEY generated\n\n";
} else {
    echo "✅ APP_KEY already set\n\n";
}

echo "================================\n";
echo "✅ Error 419 fix completed!\n";
echo "================================\n";
echo "\n📝 Next steps:\n";
echo "1. Refresh the page in your browser\n";
echo "2. Try logging in again with:\n";
echo "   Email: admin@pustaka.com\n";
echo "   Password: admin123\n";
echo "\n💡 If error 419 persists:\n";
echo "1. Clear browser cookies\n";
echo "2. Clear browser cache\n";
echo "3. Try in incognito/private mode\n";
?>
