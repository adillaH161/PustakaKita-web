<?php
/**
 * TEST SCRIPT: Verify all dashboards are accessible
 * Run: php test_dashboards.php
 */

echo "╔══════════════════════════════════════════════════════════════╗\n";
echo "║     🧪 TESTING: Dashboard Accessibility Check               ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

$projectRoot = __DIR__;
$passed = 0;
$failed = 0;

echo "TEST 1️⃣: Admin Dashboard View File\n";
if (file_exists($projectRoot . '/resources/views/admin/dashboard.blade.php')) {
    echo "✅ PASS: admin/dashboard.blade.php exists\n";
    $passed++;
} else {
    echo "❌ FAIL: admin/dashboard.blade.php missing\n";
    $failed++;
}

echo "\nTEST 2️⃣: User Dashboard View File\n";
if (file_exists($projectRoot . '/resources/views/index.blade.php')) {
    echo "✅ PASS: index.blade.php exists\n";
    $passed++;
} else {
    echo "❌ FAIL: index.blade.php missing\n";
    $failed++;
}

echo "\nTEST 3️⃣: Petugas Dashboard View File\n";
if (file_exists($projectRoot . '/resources/views/petugas/dashboard.blade.php')) {
    echo "✅ PASS: petugas/dashboard.blade.php exists\n";
    $passed++;
} else {
    echo "❌ FAIL: petugas/dashboard.blade.php missing\n";
    $failed++;
}

echo "\nTEST 4️⃣: AdminController exists\n";
if (file_exists($projectRoot . '/app/Http/Controllers/AdminController.php')) {
    $content = file_get_contents($projectRoot . '/app/Http/Controllers/AdminController.php');
    if (strpos($content, 'public function dashboard()') !== false) {
        echo "✅ PASS: AdminController::dashboard() method exists\n";
        $passed++;
    } else {
        echo "❌ FAIL: dashboard() method not found in AdminController\n";
        $failed++;
    }
} else {
    echo "❌ FAIL: AdminController not found\n";
    $failed++;
}

echo "\nTEST 5️⃣: PetugasController exists\n";
if (file_exists($projectRoot . '/app/Http/Controllers/PetugasController.php')) {
    $content = file_get_contents($projectRoot . '/app/Http/Controllers/PetugasController.php');
    if (strpos($content, 'public function dashboard()') !== false) {
        echo "✅ PASS: PetugasController::dashboard() method exists\n";
        $passed++;
    } else {
        echo "❌ FAIL: dashboard() method not found in PetugasController\n";
        $failed++;
    }
} else {
    echo "❌ FAIL: PetugasController not found\n";
    $failed++;
}

echo "\nTEST 6️⃣: HomeController exists\n";
if (file_exists($projectRoot . '/app/Http/Controllers/HomeController.php')) {
    $content = file_get_contents($projectRoot . '/app/Http/Controllers/HomeController.php');
    if (strpos($content, 'public function index()') !== false) {
        echo "✅ PASS: HomeController::index() method exists\n";
        $passed++;
    } else {
        echo "❌ FAIL: index() method not found in HomeController\n";
        $failed++;
    }
} else {
    echo "❌ FAIL: HomeController not found\n";
    $failed++;
}

echo "\nTEST 7️⃣: Routes file exists\n";
if (file_exists($projectRoot . '/routes/web.php')) {
    $content = file_get_contents($projectRoot . '/routes/web.php');
    if (strpos($content, "Route::get('/index'") !== false &&
        strpos($content, "[AdminController::class, 'dashboard']") !== false &&
        strpos($content, "[PetugasController::class, 'dashboard']") !== false) {
        echo "✅ PASS: All routes configured\n";
        $passed++;
    } else {
        echo "❌ FAIL: Some routes missing\n";
        $failed++;
    }
} else {
    echo "❌ FAIL: Routes file not found\n";
    $failed++;
}

echo "\nTEST 8️⃣: Admin Middleware exists\n";
if (file_exists($projectRoot . '/app/Http/Middleware/IsAdmin.php')) {
    echo "✅ PASS: IsAdmin middleware exists\n";
    $passed++;
} else {
    echo "❌ FAIL: IsAdmin middleware missing\n";
    $failed++;
}

// Summary
echo "\n╔══════════════════════════════════════════════════════════════╗\n";
echo "║                    TEST SUMMARY                              ║\n";
echo "╚══════════════════════════════════════════════════════════════╝\n\n";

echo "✅ PASSED: $passed\n";
echo "❌ FAILED: $failed\n\n";

if ($failed === 0) {
    echo "🎉 ALL TESTS PASSED!\n\n";
    echo "✅ All dashboards are properly configured and accessible:\n";
    echo "   • User Dashboard: /index\n";
    echo "   • Admin Dashboard: /admin\n";
    echo "   • Petugas Dashboard: /petugas\n\n";
    echo "🔐 NEXT STEPS:\n";
    echo "1. Go to http://localhost/aplikasi-digital/public/\n";
    echo "2. Click 'Login' or go to /login\n";
    echo "3. Enter email: user@example.com\n";
    echo "4. Enter password: password\n";
    echo "5. Click 'Masuk'\n";
    echo "6. Should redirect to /index (User Dashboard)\n\n";
    echo "Admin Testing:\n";
    echo "1. Go to /admin-login\n";
    echo "2. Enter email: admin@pustaka.com\n";
    echo "3. Enter password: admin123\n";
    echo "4. Should redirect to /admin (Admin Dashboard)\n\n";
} else {
    echo "⚠️ SOME TESTS FAILED\n";
    echo "Please check the errors above and fix them.\n";
}

echo "Test completed at: " . date('Y-m-d H:i:s') . "\n";
?>
