<?php
// Test delete user functionality
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;

echo "\n";
echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║        🧪 TEST DELETE USER FUNCTIONALITY                 ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// Check AdminController deleteUser method
echo "1️⃣  Checking AdminController deleteUser method...\n";
$controllerPath = app_path('Http/Controllers/AdminController.php');
$controllerContent = file_get_contents($controllerPath);

if (strpos($controllerContent, 'expectsJson()') !== false) {
    echo "   ✅ Controller handles JSON responses\n";
} else {
    echo "   ❌ Controller doesn't handle JSON responses\n";
}

if (strpos($controllerContent, 'try') !== false && strpos($controllerContent, 'catch') !== false) {
    echo "   ✅ Error handling implemented\n";
} else {
    echo "   ❌ Error handling missing\n";
}
echo "\n";

// Check route configuration
echo "2️⃣  Checking Route Configuration...\n";
$routePath = base_path('routes/web.php');
$routeContent = file_get_contents($routePath);

if (strpos($routeContent, "Route::delete('/users/{id}'") !== false) {
    echo "   ✅ DELETE route configured for users\n";
} else {
    echo "   ❌ DELETE route not found\n";
}
echo "\n";

// Check JavaScript implementation
echo "3️⃣  Checking JavaScript deleteUser function...\n";
$viewPath = resource_path('views/admin/users/index.blade.php');
$viewContent = file_get_contents($viewPath);

if (strpos($viewContent, 'response.ok') !== false) {
    echo "   ✅ JavaScript checks response status\n";
} else {
    echo "   ⚠️  JavaScript may not check response status\n";
}

if (strpos($viewContent, 'catch(error)') !== false) {
    echo "   ✅ Error handling in JavaScript\n";
} else {
    echo "   ⚠️  Error handling may be missing\n";
}

if (strpos($viewContent, '.json()') !== false) {
    echo "   ✅ JavaScript parses JSON response\n";
} else {
    echo "   ⚠️  JSON parsing may be missing\n";
}
echo "\n";

// Test user count
echo "4️⃣  Checking User Database...\n";
$userCount = User::count();
echo "   Total users in database: " . $userCount . "\n";

$adminCount = User::where('role', 'admin')->count();
echo "   Admin users: " . $adminCount . "\n";

$testUser = User::where('email', 'test@example.com')->first();
if ($testUser) {
    echo "   ✅ Test user exists (ID: " . $testUser->id . ")\n";
} else {
    echo "   ℹ️  No test user found\n";
}
echo "\n";

// Check CSRF in view
echo "5️⃣  Checking CSRF Token in View...\n";
if (strpos($viewContent, '@csrf') !== false) {
    echo "   ✅ CSRF token present in forms\n";
} else {
    echo "   ❌ CSRF token missing\n";
}

if (strpos($viewContent, 'meta[name=\"csrf-token\"]') !== false) {
    echo "   ✅ CSRF meta tag being read by JavaScript\n";
} else {
    echo "   ❌ CSRF meta tag not found\n";
}
echo "\n";

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║              ✅ CHECKS COMPLETE                           ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

echo "📋 HOW TO TEST DELETE USER:\n\n";

echo "1. Open admin user management page:\n";
echo "   URL: http://localhost/aplikasi-digital/public/admin/users\n\n";

echo "2. Find a user in the table (NOT your own account!)\n\n";

echo "3. Click the RED 'Hapus' button next to the user\n\n";

echo "4. Confirm the deletion when prompted\n\n";

echo "5. Expected results:\n";
echo "   ✅ Alert shows: '✅ User berhasil dihapus!'\n";
echo "   ✅ Table automatically refreshes\n";
echo "   ✅ User is removed from the list\n\n";

echo "🐛 TROUBLESHOOTING:\n\n";

echo "If delete doesn't work:\n";
echo "1. Open DevTools (F12)\n";
echo "2. Go to Console tab\n";
echo "3. Try deleting a user again\n";
echo "4. Check for error messages in console\n";
echo "5. Report the error message\n\n";

echo "═══════════════════════════════════════════════════════════\n\n";
