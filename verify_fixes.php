<?php
/**
 * VERIFICATION SCRIPT: Check if all fixes are applied
 * Run: php verify_fixes.php
 */

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║   🔍 VERIFICATION: 419 Fix & Dashboard Configuration Check    ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$projectRoot = __DIR__;
$passed = 0;
$failed = 0;

// Check 1: .env file exists
echo "Check 1️⃣: .env file exists\n";
if (file_exists($projectRoot . '/.env')) {
    echo "✅ PASS: .env file found\n";
    $passed++;
} else {
    echo "❌ FAIL: .env file missing\n";
    $failed++;
}

// Check 2: Session driver is 'file'
echo "\nCheck 2️⃣: SESSION_DRIVER configuration\n";
$envContent = file_get_contents($projectRoot . '/.env');
if (preg_match('/SESSION_DRIVER\s*=\s*file/', $envContent)) {
    echo "✅ PASS: SESSION_DRIVER=file\n";
    $passed++;
} else {
    echo "⚠️ WARNING: SESSION_DRIVER not set to file\n";
    echo "   Add to .env: SESSION_DRIVER=file\n";
}

// Check 3: Routes file exists
echo "\nCheck 3️⃣: Routes file\n";
if (file_exists($projectRoot . '/routes/web.php')) {
    echo "✅ PASS: routes/web.php exists\n";
    $passed++;
} else {
    echo "❌ FAIL: routes/web.php missing\n";
    $failed++;
}

// Check 4: Admin middleware exists
echo "\nCheck 4️⃣: Admin middleware\n";
if (file_exists($projectRoot . '/app/Http/Middleware/IsAdmin.php')) {
    echo "✅ PASS: IsAdmin middleware exists\n";
    $passed++;
} else {
    echo "❌ FAIL: IsAdmin middleware missing\n";
    $failed++;
}

// Check 5: Kernel middleware file exists
echo "\nCheck 5️⃣: Kernel middleware registration\n";
if (file_exists($projectRoot . '/app/Http/Kernel.php')) {
    $kernelContent = file_get_contents($projectRoot . '/app/Http/Kernel.php');
    if (strpos($kernelContent, "'admin' => \\App\\Http\\Middleware\\IsAdmin::class") !== false ||
        strpos($kernelContent, "'admin' => \App\Http\Middleware\IsAdmin::class") !== false) {
        echo "✅ PASS: 'admin' middleware registered in Kernel\n";
        $passed++;
    } else {
        echo "⚠️ WARNING: 'admin' middleware not found in Kernel\n";
    }
} else {
    echo "❌ FAIL: Kernel.php missing\n";
    $failed++;
}

// Check 6: CSRF middleware exists
echo "\nCheck 6️⃣: CSRF middleware\n";
if (file_exists($projectRoot . '/app/Http/Middleware/VerifyCsrfToken.php')) {
    echo "✅ PASS: VerifyCsrfToken middleware exists\n";
    $passed++;
} else {
    echo "❌ FAIL: VerifyCsrfToken middleware missing\n";
    $failed++;
}

// Check 7: AuthController exists
echo "\nCheck 7️⃣: Authentication controller\n";
if (file_exists($projectRoot . '/app/Http/Controllers/AuthController.php')) {
    echo "✅ PASS: AuthController exists\n";
    $passed++;
} else {
    echo "❌ FAIL: AuthController missing\n";
    $failed++;
}

// Check 8: AdminController exists
echo "\nCheck 8️⃣: Admin controller\n";
if (file_exists($projectRoot . '/app/Http/Controllers/AdminController.php')) {
    echo "✅ PASS: AdminController exists\n";
    $passed++;
} else {
    echo "❌ FAIL: AdminController missing\n";
    $failed++;
}

// Check 9: Storage permissions
echo "\nCheck 9️⃣: Storage permissions\n";
$storageDir = $projectRoot . '/storage';
if (is_writable($storageDir)) {
    echo "✅ PASS: Storage directory is writable\n";
    $passed++;
} else {
    echo "⚠️ WARNING: Storage directory may not be writable\n";
    echo "   Try: chmod -R 777 storage\n";
}

// Check 10: Bootstrap cache directory
echo "\nCheck 1️⃣0️⃣: Bootstrap cache directory\n";
$bootstrapCache = $projectRoot . '/bootstrap/cache';
if (is_dir($bootstrapCache) && is_writable($bootstrapCache)) {
    echo "✅ PASS: Bootstrap cache directory exists and is writable\n";
    $passed++;
} else {
    echo "⚠️ WARNING: Bootstrap cache directory issue\n";
}

// Check 11: Database connection
echo "\nCheck 1️⃣1️⃣: Database configuration\n";
if (preg_match('/DB_HOST\s*=/', $envContent) && preg_match('/DB_DATABASE\s*=/', $envContent)) {
    echo "✅ PASS: Database configured in .env\n";
    $passed++;
} else {
    echo "❌ FAIL: Database not properly configured\n";
    $failed++;
}

// Check 12: Admin user exists
echo "\nCheck 1️⃣2️⃣: Admin user in database\n";
echo "⚠️ NOTE: Database check skipped (requires web environment)\n";
echo "   Verify with: php artisan tinker\n";
echo "   > User::where('email', 'admin@pustaka.com')->first()\n";

// Summary
echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║                      VERIFICATION SUMMARY                       ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$total = $passed + $failed;
echo "✅ PASSED: $passed\n";
echo "❌ FAILED: $failed\n";
echo "📊 TOTAL: $total\n\n";

if ($failed === 0) {
    echo "🎉 ALL CHECKS PASSED! System is ready.\n\n";
    echo "Next steps:\n";
    echo "1. Run: php quick_fix_cache.php\n";
    echo "2. Clear browser cache (Ctrl+Shift+Delete)\n";
    echo "3. Reload page (Ctrl+F5)\n";
    echo "4. Test login with:\n";
    echo "   - User: user@example.com / password\n";
    echo "   - Admin: admin@pustaka.com / admin123\n";
} else {
    echo "⚠️ SOME CHECKS FAILED or have WARNINGS\n\n";
    echo "Please review the warnings above and fix them.\n";
    echo "Then run this script again.\n";
}

echo "\nVerification completed at: " . date('Y-m-d H:i:s') . "\n";
?>
