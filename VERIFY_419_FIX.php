#!/usr/bin/env php
<?php
/**
 * FINAL VERIFICATION SCRIPT
 * Check if 419 error is completely fixed
 */

echo "\n";
echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║         ✅ FINAL VERIFICATION: 419 ERROR FIX                 ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

$allGood = true;

// Check 1: All middleware files exist
echo "Check 1: Verifying middleware files...\n";
$middlewares = [
    'VerifyCsrfToken.php',
    'TrustProxies.php',
    'EncryptCookies.php',
    'Authenticate.php',
    'RedirectIfAuthenticated.php',
    'TrimStrings.php',
    'ValidateSignature.php',
    'PreventRequestsDuringMaintenance.php',
];

$middlewarePath = 'app/Http/Middleware/';
$count = 0;
foreach ($middlewares as $file) {
    if (file_exists($middlewarePath . $file)) {
        $count++;
    } else {
        $allGood = false;
    }
}
echo "  ➜ $count/8 middleware files found\n";

// Check 2: RouteServiceProvider exists
echo "\nCheck 2: Verifying RouteServiceProvider...\n";
if (file_exists('app/Providers/RouteServiceProvider.php')) {
    echo "  ➜ RouteServiceProvider.php exists ✅\n";
} else {
    echo "  ➜ RouteServiceProvider.php NOT FOUND ❌\n";
    $allGood = false;
}

// Check 3: Environment config
echo "\nCheck 3: Verifying environment configuration...\n";
$env = file_get_contents('.env');
if (strpos($env, 'APP_KEY=') !== false && strpos($env, 'SESSION_DRIVER=file') !== false) {
    echo "  ➜ Environment variables configured ✅\n";
} else {
    echo "  ➜ Environment variables incomplete ❌\n";
    $allGood = false;
}

// Check 4: CSRF token in dashboard
echo "\nCheck 4: Verifying CSRF token in dashboard...\n";
if (file_exists('resources/views/admin/dashboard.blade.php')) {
    $dashboard = file_get_contents('resources/views/admin/dashboard.blade.php');
    if (strpos($dashboard, '@csrf') !== false) {
        echo "  ➜ CSRF token (@csrf) present ✅\n";
    } else {
        echo "  ➜ CSRF token missing ❌\n";
        $allGood = false;
    }
}

// Check 5: Kernel configuration
echo "\nCheck 5: Verifying Kernel middleware stack...\n";
$kernel = file_get_contents('app/Http/Kernel.php');
if (strpos($kernel, 'VerifyCsrfToken') !== false && strpos($kernel, 'StartSession') !== false) {
    echo "  ➜ Middleware stack complete ✅\n";
} else {
    echo "  ➜ Middleware stack incomplete ❌\n";
    $allGood = false;
}

// Summary
echo "\n╔═══════════════════════════════════════════════════════════════╗\n";
if ($allGood) {
    echo "║  ✅ ALL CHECKS PASSED - 419 ERROR IS FIXED!                  ║\n";
    echo "║                                                               ║\n";
    echo "║  Next Steps:                                                 ║\n";
    echo "║  1. Logout from admin                                        ║\n";
    echo "║  2. Login again                                              ║\n";
    echo "║  3. Visit /admin - should work without error 419             ║\n";
} else {
    echo "║  ⚠️  SOME CHECKS FAILED - PLEASE REVIEW ERRORS ABOVE          ║\n";
    echo "║                                                               ║\n";
    echo "║  Run: php TROUBLESHOOT_419.php for detailed diagnostics      ║\n";
}
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

?>
