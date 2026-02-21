<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\User;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║            🔍 DEBUG ADMIN SESSION ISSUE                   ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check 1: Session config
echo "1️⃣  Session Configuration:\n";
echo "   Driver: " . config('session.driver') . "\n";
echo "   Lifetime: " . config('session.lifetime') . " minutes\n";
echo "   Path: " . config('session.path') . "\n";
echo "   Domain: " . config('session.domain') . "\n";
echo "   HTTP Only: " . (config('session.http_only') ? 'YES' : 'NO') . "\n";
echo "   Secure Cookie: " . (config('session.secure') ? 'YES' : 'NO') . "\n";
echo "   Same Site: " . config('session.same_site') . "\n\n";

// Check 2: Session directory
echo "2️⃣  Session Storage:\n";
if (config('session.driver') === 'file') {
    $sessionPath = storage_path('framework/sessions');
    echo "   Path: {$sessionPath}\n";
    
    if (is_dir($sessionPath)) {
        echo "   Status: ✅ Directory exists\n";
        echo "   Writable: " . (is_writable($sessionPath) ? "✅ YES" : "❌ NO") . "\n";
        
        $files = glob("{$sessionPath}/*");
        echo "   Session files: " . count($files) . "\n";
    } else {
        echo "   Status: ❌ Directory NOT found\n";
    }
} else {
    echo "   Driver: " . config('session.driver') . " (not file)\n";
}
echo "\n";

// Check 3: APP_URL
echo "3️⃣  APP Configuration:\n";
echo "   APP_URL: " . config('app.url') . "\n";
echo "   APP_DEBUG: " . (config('app.debug') ? 'YES' : 'NO') . "\n\n";

// Check 4: IsAdmin middleware
echo "4️⃣  Middleware Configuration:\n";
$routeMiddleware = config('middleware.route_middleware', []);
if (isset($routeMiddleware['admin'])) {
    echo "   ✅ 'admin' middleware registered\n";
    echo "      Class: " . $routeMiddleware['admin'] . "\n";
} else {
    echo "   ⚠️  'admin' middleware NOT in old config location\n";
}

// Check via Kernel
$middlewareAliases = config('kernel.middleware_aliases', []);
if (isset($middlewareAliases['admin'])) {
    echo "   ✅ 'admin' middleware found in kernel aliases\n";
    echo "      Class: " . $middlewareAliases['admin'] . "\n";
}
echo "\n";

// Check 5: Routes with admin middleware
echo "5️⃣  Admin Routes Check:\n";
$routes = app('router')->getRoutes();
$adminRoutes = [];
foreach ($routes as $route) {
    if (strpos($route->getName() ?? '', 'admin') === 0) {
        $middlewares = $route->middleware();
        $hasAuth = in_array('auth', $middlewares);
        $hasAdmin = in_array('admin', $middlewares);
        
        if ($adminRoutes >= 5) break; // Limit to 5 routes
        $adminRoutes[] = [
            'name' => $route->getName(),
            'path' => $route->uri,
            'auth' => $hasAuth,
            'admin' => $hasAdmin
        ];
    }
}

foreach ($adminRoutes as $route) {
    echo "   Route: " . $route['name'] . "\n";
    echo "      URI: " . $route['path'] . "\n";
    echo "      Auth middleware: " . ($route['auth'] ? "✅" : "❌") . "\n";
    echo "      Admin middleware: " . ($route['admin'] ? "✅" : "❌") . "\n";
}

if (count($adminRoutes) > 0) {
    echo "\n";
}

// Check 6: Admin user
echo "6️⃣  Admin User Check:\n";
$admin = User::where('email', 'admin@pustaka.com')->first();
if ($admin) {
    echo "   ✅ Admin user found\n";
    echo "      ID: " . $admin->id . "\n";
    echo "      Email: " . $admin->email . "\n";
    echo "      Role: " . $admin->role . "\n";
} else {
    echo "   ⚠️  Admin user not found\n";
}
echo "\n";

// Check 7: Session middleware
echo "7️⃣  Session & Auth Middleware Order:\n";
$middleware = config('app.middleware', []);
echo "   Global middleware registered\n\n";

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              POTENTIAL ISSUES                             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$issues = [];

if (config('session.driver') === 'file') {
    if (!is_writable(storage_path('framework/sessions'))) {
        $issues[] = "Session directory not writable - sessions won't persist";
    }
}

if (config('session.same_site') === 'strict') {
    $issues[] = "SESSION_SAME_SITE=strict might cause CSRF issues - consider 'lax'";
}

if (config('session.lifetime') < 60) {
    $issues[] = "Session timeout too short (" . config('session.lifetime') . " min)";
}

if (empty($issues)) {
    echo "✅ No obvious issues detected\n\n";
} else {
    echo "⚠️  Potential problems:\n";
    foreach ($issues as $i => $issue) {
        echo ($i + 1) . ". {$issue}\n";
    }
    echo "\n";
}

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              SOLUTION STEPS                               ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "Option 1: Use Database Sessions (Recommended)\n";
echo "──────────────────────────────────────────────\n";
echo "1. Edit .env:\n";
echo "   SESSION_DRIVER=database\n\n";
echo "2. Run migration:\n";
echo "   php artisan session:table\n";
echo "   php artisan migrate\n\n";

echo "Option 2: Fix File Sessions\n";
echo "──────────────────────────────\n";
echo "1. Ensure storage/framework/sessions directory exists\n";
echo "2. Set correct permissions (755 for dir, 644 for files)\n";
echo "3. Check .env SESSION settings\n\n";

echo "Option 3: Debug After Login\n";
echo "──────────────────────────────\n";
echo "1. Login as admin to /admin-login\n";
echo "2. Open browser DevTools (F12)\n";
echo "3. Application → Cookies → Find PHPSESSID or LARAVEL_SESSION\n";
echo "4. Visit /admin/buku (or other page)\n";
echo "5. Check if session cookie changed or disappeared\n\n";

?>
