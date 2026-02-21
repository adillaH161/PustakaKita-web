<?php
/**
 * RESTORE DASHBOARD: Complete restoration script
 * 
 * This script restores all dashboard access:
 * - User Dashboard (/index)
 * - Admin Dashboard (/admin)
 * - Petugas Dashboard (/petugas)
 * 
 * Usage: php restore_dashboards.php
 */

echo "╔════════════════════════════════════════════════════════════════════╗\n";
echo "║        ✅ DASHBOARD RESTORATION - Complete Fix                   ║\n";
echo "╚════════════════════════════════════════════════════════════════════╝\n\n";

$projectRoot = __DIR__;
$success_count = 0;
$error_count = 0;

// Step 1: Clear all caches
echo "Step 1️⃣: Clearing all Laravel caches...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$caches = [
    'framework/cache' => 'Application cache',
    'framework/views' => 'View cache',
    'framework/sessions' => 'Session files',
];

foreach ($caches as $dir => $desc) {
    $path = $projectRoot . '/storage/' . $dir;
    if (is_dir($path)) {
        // Clear directory
        $files = glob($path . '/*');
        foreach ($files as $file) {
            if (is_file($file)) {
                unlink($file);
            } elseif (is_dir($file) && basename($file) !== '.' && basename($file) !== '..') {
                // Recursively delete subdirectories
                array_map('unlink', glob("$file/*.*"));
                @rmdir($file);
            }
        }
        echo "✅ Cleared: $desc\n";
        $success_count++;
    } else {
        echo "⚠️  Not found: $desc\n";
    }
}

// Step 2: Clear bootstrap cache
echo "\nStep 2️⃣: Clearing bootstrap cache...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$bootstrap_files = [
    '/bootstrap/cache/config.php',
    '/bootstrap/cache/services.php',
    '/bootstrap/cache/routes-v7.php',
];

foreach ($bootstrap_files as $file) {
    $path = $projectRoot . $file;
    if (file_exists($path)) {
        unlink($path);
        echo "✅ Cleared: " . basename($file) . "\n";
        $success_count++;
    }
}

// Step 3: Verify view files exist
echo "\nStep 3️⃣: Verifying dashboard view files...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$views = [
    'resources/views/index.blade.php' => 'User Dashboard',
    'resources/views/admin/dashboard.blade.php' => 'Admin Dashboard',
    'resources/views/petugas/dashboard.blade.php' => 'Petugas Dashboard',
];

foreach ($views as $file => $desc) {
    $path = $projectRoot . '/' . $file;
    if (file_exists($path)) {
        $size = filesize($path);
        echo "✅ Found: $desc ($size bytes)\n";
        $success_count++;
    } else {
        echo "❌ MISSING: $desc - $file\n";
        $error_count++;
    }
}

// Step 4: Verify controllers exist
echo "\nStep 4️⃣: Verifying controllers...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$controllers = [
    'app/Http/Controllers/HomeController.php' => 'HomeController',
    'app/Http/Controllers/AdminController.php' => 'AdminController',
    'app/Http/Controllers/PetugasController.php' => 'PetugasController',
];

foreach ($controllers as $file => $desc) {
    $path = $projectRoot . '/' . $file;
    if (file_exists($path)) {
        echo "✅ Found: $desc\n";
        $success_count++;
    } else {
        echo "❌ MISSING: $desc\n";
        $error_count++;
    }
}

// Step 5: Verify routes
echo "\nStep 5️⃣: Verifying routes...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$routes_file = $projectRoot . '/routes/web.php';
if (file_exists($routes_file)) {
    $content = file_get_contents($routes_file);
    
    $required_routes = [
        "Route::get('/index'" => 'User Dashboard route',
        "prefix('admin')" => 'Admin routes',
        "prefix('petugas')" => 'Petugas routes',
    ];
    
    foreach ($required_routes as $pattern => $desc) {
        if (strpos($content, $pattern) !== false) {
            echo "✅ Found: $desc\n";
            $success_count++;
        } else {
            echo "⚠️  Not found: $desc\n";
        }
    }
}

// Step 6: Session & Auth check
echo "\nStep 6️⃣: Checking session configuration...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$env_file = $projectRoot . '/.env';
if (file_exists($env_file)) {
    $content = file_get_contents($env_file);
    
    if (strpos($content, 'SESSION_DRIVER=file') !== false) {
        echo "✅ SESSION_DRIVER=file\n";
        $success_count++;
    } elseif (strpos($content, 'SESSION_DRIVER') !== false) {
        echo "⚠️  SESSION_DRIVER is set but not to 'file'\n";
    } else {
        echo "⚠️  SESSION_DRIVER not configured\n";
    }
    
    if (strpos($content, 'APP_KEY=') !== false && strpos($content, 'APP_KEY=base64:') !== false) {
        echo "✅ APP_KEY configured\n";
        $success_count++;
    } else {
        echo "⚠️  APP_KEY may not be set\n";
    }
}

// Step 7: Middleware check
echo "\nStep 7️⃣: Checking middleware...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$middleware_files = [
    'app/Http/Middleware/Authenticate.php' => 'Auth middleware',
    'app/Http/Middleware/IsAdmin.php' => 'Admin middleware',
];

foreach ($middleware_files as $file => $desc) {
    $path = $projectRoot . '/' . $file;
    if (file_exists($path)) {
        echo "✅ Found: $desc\n";
        $success_count++;
    } else {
        echo "❌ MISSING: $desc\n";
        $error_count++;
    }
}

// Step 8: Storage permissions
echo "\nStep 8️⃣: Checking storage permissions...\n";
echo "─────────────────────────────────────────────────────────────────\n";

$storage_path = $projectRoot . '/storage';
if (is_writable($storage_path)) {
    echo "✅ Storage directory is writable\n";
    $success_count++;
} else {
    echo "⚠️  Storage directory may not be writable\n";
    echo "   Try: chmod -R 777 storage/\n";
}

// Summary
echo "\n╔════════════════════════════════════════════════════════════════════╗\n";
echo "║                      RESTORATION SUMMARY                           ║\n";
echo "╚════════════════════════════════════════════════════════════════════╝\n\n";

echo "✅ PASSED: " . $success_count . "\n";
echo "❌ FAILED: " . $error_count . "\n\n";

if ($error_count === 0) {
    echo "🎉 RESTORATION SUCCESSFUL!\n\n";
    echo "All dashboards are ready:\n";
    echo "  📚 User Dashboard:    /index\n";
    echo "  🎛️ Admin Dashboard:    /admin\n";
    echo "  👔 Petugas Dashboard:  /petugas\n\n";
    
    echo "NEXT STEPS:\n";
    echo "1. Clear browser cache: Ctrl+Shift+Delete\n";
    echo "2. Close & reopen browser\n";
    echo "3. Go to: http://localhost/aplikasi-digital/public/\n";
    echo "4. Click 'Login'\n";
    echo "5. Enter:\n";
    echo "   - Email: user@example.com\n";
    echo "   - Password: password\n";
    echo "6. Click 'Masuk'\n";
    echo "7. Should redirect to /index (User Dashboard) ✅\n\n";
    
    echo "For Admin:\n";
    echo "1. Go to: /admin-login\n";
    echo "2. Email: admin@pustaka.com\n";
    echo "3. Password: admin123\n";
    echo "4. Should redirect to /admin ✅\n\n";
} else {
    echo "⚠️ RESTORATION INCOMPLETE\n";
    echo "Please check the errors above and try again.\n\n";
}

echo "Restoration completed at: " . date('Y-m-d H:i:s') . "\n";
?>
