<?php
// Simple test to check admin login flow

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

// Get Laravel app instance
$app = app();

// Check database connection
try {
    $users = User::where('role', 'admin')->get();
    echo "✅ Admin users found: " . count($users) . "\n\n";
    
    if ($users->count() > 0) {
        foreach ($users as $user) {
            echo "Admin User: {$user->email} | ID: {$user->id} | Role: {$user->role}\n";
        }
    } else {
        echo "❌ No admin users found in database\n";
    }
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

// Check router
echo "\n\n--- Checking Routes ---\n";
$routes = app('router')->getRoutes();
$adminRoutes = $routes->where('name', 'like', 'admin%');
echo "Admin routes count: " . count($adminRoutes) . "\n";
foreach ($adminRoutes as $route) {
    echo "Route: {$route->getName()} | URL: {$route->uri} | Methods: " . implode(',', $route->methods) . "\n";
}
?>
