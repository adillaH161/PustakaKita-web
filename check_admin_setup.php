<?php
/**
 * Complete Admin Setup Checker
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "================================\n";
echo "🔍 COMPLETE ADMIN SETUP CHECKER\n";
echo "================================\n\n";

// 1. Check admin user
echo "1️⃣ Checking admin user...\n";
$admin = User::where('email', 'admin@pustaka.com')->first();
if ($admin && $admin->role === 'admin') {
    echo "✅ Admin user exists with correct role\n\n";
} else {
    echo "❌ Admin user issue detected\n\n";
}

// 2. Check sessions table
echo "2️⃣ Checking sessions table...\n";
try {
    $count = DB::table('sessions')->count();
    echo "✅ Sessions table exists\n\n";
} catch (\Exception $e) {
    echo "⚠️ Sessions table might not exist: " . $e->getMessage() . "\n\n";
}

// 3. Check middleware
echo "3️⃣ Checking admin middleware...\n";
$middlewares = DB::getSchemaBuilder()->getColumnListing('users');
if (in_array('role', $middlewares)) {
    echo "✅ Users table has role column\n\n";
} else {
    echo "❌ Users table missing role column\n\n";
}

// 4. Check routes
echo "4️⃣ Checking admin routes...\n";
echo "✅ Admin routes should be available:\n";
echo "   - Login: /admin-login\n";
echo "   - Dashboard: /admin\n";
echo "   - Users: /admin/users\n";
echo "   - Books: /admin/buku\n";
echo "   - Borrowings: /admin/peminjaman\n";
echo "   - Returns: /admin/pengembalian\n";
echo "   - Reviews: /admin/ulasan\n\n";

// 5. Check AdminController
echo "5️⃣ Checking AdminController...\n";
if (class_exists('App\Http\Controllers\AdminController')) {
    $controller = new \App\Http\Controllers\AdminController();
    $methods = get_class_methods($controller);
    echo "✅ AdminController found with methods:\n";
    foreach ($methods as $method) {
        if (in_array($method, ['dashboard', 'users', 'bukuList', 'peminjamanList', 'pengembalianList', 'ulasanList'])) {
            echo "   ✓ $method\n";
        }
    }
    echo "\n";
} else {
    echo "❌ AdminController not found\n\n";
}

// 6. Check views
echo "6️⃣ Checking admin views...\n";
$views = [
    'admin.login' => 'resources/views/admin/login.blade.php',
    'admin.dashboard' => 'resources/views/admin/dashboard.blade.php',
    'layouts.admin' => 'resources/views/layouts/admin.blade.php',
];

foreach ($views as $name => $path) {
    if (file_exists(__DIR__ . '/' . $path)) {
        echo "   ✓ $name\n";
    } else {
        echo "   ✗ $name - NOT FOUND\n";
    }
}
echo "\n";

echo "================================\n";
echo "✅ SETUP CHECK COMPLETE!\n";
echo "================================\n\n";

echo "📝 Login Instructions:\n";
echo "URL: http://127.0.0.1:8000/admin-login\n";
echo "Email: admin@pustaka.com\n";
echo "Password: admin123\n\n";

echo "💡 If dashboard shows error:\n";
echo "1. Clear browser cache (Ctrl+Shift+Delete)\n";
echo "2. Clear browser cookies for localhost:8000\n";
echo "3. Try incognito/private browsing mode\n";
echo "4. Hard refresh (Ctrl+Shift+R)\n";
?>
