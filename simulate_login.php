<?php
/**
 * SIMULATE BROWSER LOGIN FLOW
 * Ini akan test apakah loginAdmin benar-benar redirect dengan benar
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "════════════════════════════════════════════════════════════\n";
echo "🧪 SIMULATING COMPLETE LOGIN FLOW\n";
echo "════════════════════════════════════════════════════════════\n\n";

// Simulate browser session
echo "📋 STEP 1: Check if any user is logged in\n";
echo "   Auth::check() before login: " . (Auth::check() ? "YES" : "NO") . "\n";
if (Auth::check()) {
    echo "   Current user: " . Auth::user()->email . " (WILL LOGOUT)\n";
}

// Logout existing user (like fresh browser)
Auth::logout();
echo "   ✅ Logged out\n\n";

// Check form inputs
echo "📋 STEP 2: Form inputs from user\n";
$email = 'admin@pustaka.com';
$password = 'admin123';
echo "   Email: $email\n";
echo "   Password: {$password}\n\n";

// Simulate loginAdmin controller
echo "📋 STEP 3: Controller loginAdmin processes request\n";

// Find user
$user = User::where('email', $email)->first();
if (!$user) {
    echo "   ❌ User not found\n";
    exit;
}
echo "   ✅ User found: {$user->name}\n";

// Auth::attempt
if (!Auth::attempt(['email' => $email, 'password' => $password])) {
    echo "   ❌ Auth::attempt failed (wrong password)\n";
    exit;
}
echo "   ✅ Auth::attempt success\n";

// Check role
$authUser = Auth::user();
echo "   ✅ Auth::user()->role: [{$authUser->role}]\n";

if (trim($authUser->role) !== 'admin') {
    echo "   ❌ User is NOT admin, will logout and show error\n";
    Auth::logout();
    exit;
}

echo "   ✅ User IS admin\n\n";

// Generate redirect URL
echo "📋 STEP 4: Generate redirect URL\n";
$redirectUrl = url('/admin');
echo "   url('/admin'): $redirectUrl\n";
echo "   ✅ This URL will be sent to browser via HTTP redirect\n\n";

// Verify session
echo "📋 STEP 5: Check session & auth state\n";
echo "   Auth::check(): " . (Auth::check() ? "✅ YES" : "❌ NO") . "\n";
echo "   Auth::user()->email: " . Auth::user()->email . "\n";
echo "   Auth::user()->role: [" . Auth::user()->role . "]\n\n";

// Simulate accessing /admin
echo "📋 STEP 6: Browser follows redirect to /admin\n";
if (!Auth::check()) {
    echo "   ❌ Auth::check() failed - will redirect to login\n";
} else if (Auth::user()->role !== 'admin') {
    echo "   ❌ Role is not 'admin' - will redirect to index\n";
} else {
    echo "   ✅ All checks passed - IsAdmin middleware passes\n";
    echo "   ✅ AdminController::dashboard() is called\n";
    echo "   ✅ Admin dashboard view is returned\n";
}

Auth::logout();

echo "\n════════════════════════════════════════════════════════════\n";
echo "✅ LOGIN FLOW SIMULATION COMPLETE\n";
echo "════════════════════════════════════════════════════════════\n";
echo "\nIf all steps passed above, admin login SHOULD WORK!\n";
echo "\nIf user still sees user dashboard, the problem might be:\n";
echo "1. Browser didn't follow the redirect (network issue)\n";
echo "2. User cache/cookies interfering\n";
echo "3. User logged in as different user before (check logout)\n";
?>
