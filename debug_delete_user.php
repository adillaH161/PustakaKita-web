<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Route;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║         🧪 DEBUG DELETE USER FUNCTIONALITY                ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Check 1: Route exists
echo "1️⃣  Checking DELETE user route...\n";
$routes = Route::getRoutes();
$deleteRoute = $routes->getByName('admin.deleteUser');

if ($deleteRoute) {
    echo "   ✅ Route 'admin.deleteUser' exists\n";
    echo "      Method: " . implode(', ', $deleteRoute->methods) . "\n";
    echo "      URI: " . $deleteRoute->uri . "\n";
    echo "      Full Path: /admin/users/{id}\n\n";
} else {
    echo "   ❌ Route 'admin.deleteUser' NOT FOUND!\n";
    echo "      Available admin routes:\n";
    foreach ($routes as $route) {
        if (strpos($route->getName() ?? '', 'admin') === 0) {
            echo "      - " . $route->getName() . " (" . implode(',', $route->methods) . ") → " . $route->uri . "\n";
        }
    }
    echo "\n";
}

// Check 2: Controller method exists
echo "2️⃣  Checking AdminController::deleteUser method...\n";
$controllerPath = app_path('Http/Controllers/AdminController.php');
$controllerContent = file_get_contents($controllerPath);

if (strpos($controllerContent, 'public function deleteUser') !== false) {
    echo "   ✅ Method 'deleteUser' exists in AdminController\n";
    
    // Check for error handling
    if (strpos($controllerContent, 'Auth::id()') !== false) {
        echo "   ✅ Self-delete prevention implemented\n";
    }
    
    if (strpos($controllerContent, 'User::findOrFail') !== false) {
        echo "   ✅ User lookup implemented\n";
    }
    
    if (strpos($controllerContent, '\$user->delete()') !== false) {
        echo "   ✅ Delete method called\n";
    }
    echo "\n";
} else {
    echo "   ❌ Method 'deleteUser' NOT FOUND in AdminController\n\n";
}

// Check 3: Middleware
echo "3️⃣  Checking AuthAdmin middleware...\n";
$middlewarePath = app_path('Http/Middleware/IsAdmin.php');
if (file_exists($middlewarePath)) {
    echo "   ✅ IsAdmin middleware exists\n";
} else {
    echo "   ⚠️  IsAdmin middleware might be missing\n";
}
echo "\n";

// Check 4: Form and delete button in view
echo "4️⃣  Checking view form...\n";
$viewPath = resource_path('views/admin/users/index.blade.php');
$viewContent = file_get_contents($viewPath);

if (strpos($viewContent, "route('admin.deleteUser'") !== false) {
    echo "   ✅ Form action uses route('admin.deleteUser')\n";
} else {
    echo "   ⚠️  Form action might not be using correct route\n";
}

if (strpos($viewContent, "@method('DELETE')") !== false) {
    echo "   ✅ @method('DELETE') present in form\n";
} else {
    echo "   ⚠️  @method('DELETE') might be missing\n";
}

if (strpos($viewContent, "showConfirmModal") !== false) {
    echo "   ✅ showConfirmModal function called\n";
} else {
    echo "   ⚠️  showConfirmModal not found\n";
}

if (strpos($viewContent, "@csrf") !== false) {
    echo "   ✅ CSRF token present\n";
} else {
    echo "   ⚠️  CSRF token missing\n";
}
echo "\n";

// Check 5: Test actual deletion
echo "5️⃣  Testing user deletion (without actually deleting)...\n";

// Get a test user
$testUser = User::where('role', 'user')->first();

if ($testUser) {
    echo "   ℹ️  Test user found: {$testUser->email} (ID: {$testUser->id})\n";
    echo "   ℹ️  In production, sending DELETE request would delete this user\n";
    echo "\n";
} else {
    echo "   ⚠️  No test user found in database\n";
    echo "\n";
}

// Summary
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║                   CHECK COMPLETE                          ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "🎯 NEXT STEPS:\n";
echo "─────────────────────────────────────────────────────────────\n";
echo "1. Check browser console for JavaScript errors (F12)\n";
echo "2. Check network tab to see if DELETE request is sent\n";
echo "3. Check Laravel logs: storage/logs/laravel.log\n";
echo "4. Test with curl:\n";
echo "   curl -X DELETE http://localhost:8000/admin/users/[ID] \\\n";
echo "        -H 'X-CSRF-TOKEN: [token]'\n";
echo "\n";

?>
