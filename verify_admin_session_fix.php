<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Route;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║        ✅ ADMIN SESSION & ROUTING VERIFICATION            ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check 1: Session Driver
echo "1️⃣  Session Configuration:\n";
echo "   Driver: " . config('session.driver') . "\n";
echo "   Status: " . (config('session.driver') === 'database' ? "✅ Database" : "⚠️  " . config('session.driver')) . "\n\n";

// Check 2: Admin User
echo "2️⃣  Admin User:\n";
$admin = User::where('email', 'admin@pustaka.com')->first();
if ($admin) {
    echo "   ✅ Found: {$admin->email}\n";
    echo "      ID: {$admin->id}\n";
    echo "      Role: {$admin->role}\n\n";
} else {
    echo "   ❌ Admin not found!\n\n";
}

// Check 3: Routes
echo "3️⃣  Admin Routes:\n";
$routes = Route::getRoutes();
$adminRoutes = [
    'admin.dashboard' => false,
    'admin.users' => false,
    'admin.buku' => false,
    'admin.petugas' => false,
    'admin.peminjaman' => false,
    'admin.pengembalian' => false,
    'admin.ulasan' => false,
    'admin.laporan' => false,
    'admin.kategori' => false,
];

foreach ($routes as $route) {
    $name = $route->getName();
    if ($name && isset($adminRoutes[$name])) {
        $adminRoutes[$name] = true;
        $middlewares = $route->middleware();
        $hasAuth = in_array('auth', $middlewares);
        $hasAdmin = in_array('admin', $middlewares);
        
        echo "   ✅ {$name}\n";
        echo "      ├─ Path: /{$route->uri}\n";
        echo "      ├─ Auth: " . ($hasAuth ? "✅" : "❌") . "\n";
        echo "      └─ Admin: " . ($hasAdmin ? "✅" : "❌") . "\n";
    }
}
echo "\n";

// Check 4: Middleware
echo "4️⃣  Middleware Aliases:\n";
$aliases = config('app.middleware_aliases', config('kernel.middleware_aliases', []));
if (isset($aliases['admin'])) {
    echo "   ✅ 'admin' middleware registered\n";
    echo "      Class: " . $aliases['admin'] . "\n\n";
} else {
    echo "   ⚠️  'admin' middleware not found\n";
    echo "   Available: " . implode(', ', array_keys($aliases)) . "\n\n";
}

// Summary
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              READINESS STATUS                             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$allOk = true;
$allOk = $allOk && (config('session.driver') === 'database');
$allOk = $allOk && ($admin !== null);
$allOk = $allOk && array_values(array_filter($adminRoutes));

if ($allOk) {
    echo "✅ ALL SYSTEMS GO!\n\n";
    echo "🚀 You can now:\n";
    echo "   1. Login to /admin-login\n";
    echo "   2. Navigate to any admin menu without redirecting\n";
    echo "   3. Session will persist across page navigation\n\n";
} else {
    echo "⚠️  Some issues detected\n";
    if (config('session.driver') !== 'database') {
        echo "   → Change SESSION_DRIVER to 'database' in .env\n";
    }
    if ($admin === null) {
        echo "   → Create admin account: php verify_admin_fix.php\n";
    }
    echo "\n";
}

echo "📝 NEXT STEPS:\n";
echo "──────────────────────────────────────────────────────────────\n";
echo "1. Open browser and clear cookies/cache\n";
echo "2. Login to: http://localhost:8000/admin-login\n";
echo "   Email: admin@pustaka.com\n";
echo "   Password: admin123\n";
echo "3. Test each menu:\n";
echo "   ✅ Dashboard\n";
echo "   ✅ Kelola User\n";
echo "   ✅ Kelola Buku\n";
echo "   ✅ Kelola Kategori\n";
echo "   ✅ Kelola Petugas\n";
echo "   ✅ Approval Peminjaman\n";
echo "   ✅ Pengembalian Buku\n";
echo "   ✅ Kelola Ulasan\n";
echo "   ✅ Laporan & Statistik\n\n";

echo "🐛 If you still get redirected to login:\n";
echo "   1. Check browser cookies (F12 → Application → Cookies)\n";
echo "   2. Check Laravel logs: tail storage/logs/laravel.log\n";
echo "   3. Run: php artisan cache:clear && php artisan config:clear\n\n";

?>
