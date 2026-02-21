<?php
/**
 * QUICK FIX: Clear all caches and sessions
 * Run: php quick_fix_cache.php
 */

echo "========================================\n";
echo "🔧 QUICK FIX: Clearing Caches & Sessions\n";
echo "========================================\n\n";

// Get project root
$projectRoot = __DIR__;
$storageDir = $projectRoot . '/storage';
$sessionDir = $storageDir . '/framework/sessions';
$cacheDir = $storageDir . '/framework/cache';
$viewDir = $storageDir . '/framework/views';

echo "📁 Project Root: " . $projectRoot . "\n\n";

// Step 1: Clear Laravel cache
echo "Step 1️⃣ : Clearing Laravel cache...\n";
if (file_exists($cacheDir)) {
    array_map('unlink', array_filter((array) glob("$cacheDir/*")));
    echo "✅ Cache cleared\n";
} else {
    echo "⚠️ Cache directory not found\n";
}

// Step 2: Clear Laravel view cache
echo "\nStep 2️⃣: Clearing view cache...\n";
if (file_exists($viewDir)) {
    array_map('unlink', array_filter((array) glob("$viewDir/*")));
    echo "✅ View cache cleared\n";
} else {
    echo "⚠️ View directory not found\n";
}

// Step 3: Clear Laravel sessions
echo "\nStep 3️⃣: Clearing sessions...\n";
if (file_exists($sessionDir)) {
    $deletedCount = 0;
    foreach (glob("$sessionDir/*") as $file) {
        if (is_file($file)) {
            unlink($file);
            $deletedCount++;
        }
    }
    echo "✅ Cleared " . $deletedCount . " session files\n";
} else {
    echo "⚠️ Sessions directory not found\n";
}

// Step 4: Clear .env cache (if exists)
echo "\nStep 4️⃣: Clearing .env cache...\n";
$bootstrapCacheDir = $projectRoot . '/bootstrap/cache';
if (file_exists($bootstrapCacheDir . '/config.php')) {
    unlink($bootstrapCacheDir . '/config.php');
    echo "✅ Config cache cleared\n";
}
if (file_exists($bootstrapCacheDir . '/services.php')) {
    unlink($bootstrapCacheDir . '/services.php');
    echo "✅ Services cache cleared\n";
}
if (file_exists($bootstrapCacheDir . '/routes-v7.php')) {
    unlink($bootstrapCacheDir . '/routes-v7.php');
    echo "✅ Routes cache cleared\n";
}

// Step 5: Create .env.local if needed (to avoid config cache issues)
echo "\nStep 5️⃣: Verifying environment setup...\n";
$envFile = $projectRoot . '/.env';
if (!file_exists($envFile)) {
    echo "⚠️ .env file not found\n";
} else {
    echo "✅ .env file exists\n";
}

echo "\n========================================\n";
echo "✨ CLEANUP COMPLETE!\n";
echo "========================================\n";
echo "\n📝 NEXT STEPS:\n";
echo "1. Clear your browser cache (Ctrl+Shift+Delete)\n";
echo "2. Close and reopen your browser\n";
echo "3. Reload the page (Ctrl+F5)\n";
echo "4. Try logging in again\n\n";

echo "🌐 URLs to test:\n";
echo "   • User Dashboard: http://localhost/aplikasi-digital/public/index\n";
echo "   • Admin Login: http://localhost/aplikasi-digital/public/admin-login\n";
echo "   • Admin Dashboard: http://localhost/aplikasi-digital/public/admin\n\n";

echo "✅ Done!\n";
?>
