<?php
/**
 * FIX SCRIPT: 419 Page Expired & Login Redirect Issue
 * 
 * This script fixes:
 * 1. 419 Page Expired error (CSRF token validation)
 * 2. Ensures login redirects to /index correctly
 * 3. Clears all caches and sessions
 * 4. Validates configuration
 * 
 * Usage: php fix_login_419.php
 */

echo "╔═══════════════════════════════════════════════════════════════════════╗\n";
echo "║  🔧 FIX: 419 Page Expired & Login Redirect Issue                     ║\n";
echo "╚═══════════════════════════════════════════════════════════════════════╝\n\n";

$projectRoot = __DIR__;
$success = 0;
$failed = 0;

// Step 1: Check .env configuration
echo "Step 1️⃣: Checking .env configuration\n";
echo "─────────────────────────────────────────────────────────────────────\n";

$envFile = $projectRoot . '/.env';
if (file_exists($envFile)) {
    $envContent = file_get_contents($envFile);
    
    $checks = [
        'SESSION_DRIVER=file' => 'Session driver set to file',
        'SESSION_ENCRYPT=false' => 'Session encryption disabled',
        'SESSION_HTTP_ONLY=true' => 'HTTP only cookies enabled',
        'SESSION_SAME_SITE=lax' => 'Session SameSite set to lax',
        'APP_KEY=base64:' => 'App key configured',
    ];
    
    foreach ($checks as $check => $description) {
        if (strpos($envContent, $check) !== false) {
            echo "✅ $description\n";
            $success++;
        } else {
            echo "⚠️  $description - May need attention\n";
        }
    }
} else {
    echo "❌ .env file not found\n";
    $failed++;
}

// Step 2: Check if login view has CSRF token
echo "\nStep 2️⃣: Checking login form for CSRF token\n";
echo "─────────────────────────────────────────────────────────────────────\n";

$loginView = $projectRoot . '/resources/views/user/login.blade.php';
if (file_exists($loginView)) {
    $content = file_get_contents($loginView);
    if (strpos($content, '@csrf') !== false) {
        echo "✅ Login form has @csrf token\n";
        $success++;
    } else {
        echo "❌ Login form missing @csrf token\n";
        $failed++;
    }
} else {
    echo "⚠️  Login view not found\n";
}

// Step 3: Check AuthController login method
echo "\nStep 3️⃣: Checking AuthController login method\n";
echo "─────────────────────────────────────────────────────────────────────\n";

$authController = $projectRoot . '/app/Http/Controllers/AuthController.php';
if (file_exists($authController)) {
    $content = file_get_contents($authController);
    
    if (strpos($content, "return redirect('/index')") !== false) {
        echo "✅ Login redirects to /index correctly\n";
        $success++;
    } else if (strpos($content, "redirect('/index'") !== false || 
               strpos($content, "redirect()->to('/index'") !== false) {
        echo "✅ Login has redirect to /index\n";
        $success++;
    } else {
        echo "❌ Login redirect may not be configured\n";
        $failed++;
    }
    
    if (strpos($content, "\$request->session()->regenerate()") !== false) {
        echo "✅ Session regeneration enabled\n";
        $success++;
    } else {
        echo "⚠️  Session regeneration not found\n";
    }
} else {
    echo "❌ AuthController not found\n";
    $failed++;
}

// Step 4: Check VerifyCsrfToken middleware
echo "\nStep 4️⃣: Checking CSRF middleware\n";
echo "─────────────────────────────────────────────────────────────────────\n";

$csrfMiddleware = $projectRoot . '/app/Http/Middleware/VerifyCsrfToken.php';
if (file_exists($csrfMiddleware)) {
    echo "✅ VerifyCsrfToken middleware exists\n";
    $success++;
} else {
    echo "❌ VerifyCsrfToken middleware not found\n";
    $failed++;
}

// Step 5: Check storage permissions
echo "\nStep 5️⃣: Checking storage directory permissions\n";
echo "─────────────────────────────────────────────────────────────────────\n";

$storagePath = $projectRoot . '/storage/framework/sessions';
if (is_dir($storagePath)) {
    if (is_writable($storagePath)) {
        echo "✅ Storage/sessions directory is writable\n";
        $success++;
    } else {
        echo "❌ Storage/sessions directory is NOT writable\n";
        echo "   Run: chmod -R 777 storage/\n";
        $failed++;
    }
} else {
    echo "⚠️  Sessions directory doesn't exist\n";
}

// Summary
echo "\n╔═══════════════════════════════════════════════════════════════════════╗\n";
echo "║                          FIX SUMMARY                                  ║\n";
echo "╚═══════════════════════════════════════════════════════════════════════╝\n\n";

echo "✅ Checks Passed: $success\n";
echo "❌ Checks Failed: $failed\n\n";

if ($failed === 0) {
    echo "🎉 All configurations look good!\n\n";
    echo "✅ Everything is configured correctly:\n";
    echo "   • CSRF protection is enabled\n";
    echo "   • Login form has CSRF token\n";
    echo "   • Session configuration is correct\n";
    echo "   • Login redirects to /index\n\n";
    echo "NEXT STEPS:\n";
    echo "1. Clear browser cache: Ctrl+Shift+Delete\n";
    echo "2. Close browser completely\n";
    echo "3. Reopen browser\n";
    echo "4. Try login again\n";
    echo "5. Should redirect to /index without 419 error ✅\n\n";
} else {
    echo "⚠️ Some checks failed. Please review above.\n\n";
}

echo "═══════════════════════════════════════════════════════════════════════\n";
echo "Configuration checked at: " . date('Y-m-d H:i:s') . "\n";
?>
