<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "============================================\n";
echo "FULL LOGIN TEST - Simulating Form Submit\n";
echo "============================================\n\n";

// 1. Cek admin user
$admin = User::where('email', 'admin@pustaka.com')->first();
echo "1. Admin user check:\n";
if (!$admin) {
    echo "   ❌ Admin not found!\n";
    exit;
}
echo "   ✅ Found: {$admin->name} ({$admin->email})\n";
echo "   ✅ Role: [{$admin->role}]\n\n";

// 2. Simulate Auth::attempt
echo "2. Simulating Auth::attempt:\n";
$credentials = [
    'email' => 'admin@pustaka.com',
    'password' => 'admin123'
];

$login_success = Auth::attempt($credentials);
echo "   Login attempt: " . ($login_success ? "✅ SUCCESS" : "❌ FAILED") . "\n";

if ($login_success) {
    // 3. Check Auth::user()
    $user = Auth::user();
    echo "\n3. After Auth::attempt, Auth::user() returns:\n";
    echo "   ✅ Name: {$user->name}\n";
    echo "   ✅ Email: {$user->email}\n";
    echo "   ✅ Role: [{$user->role}]\n";
    echo "   ✅ Role trimmed: [" . trim($user->role) . "]\n";
    
    // 4. Check role
    echo "\n4. Role validation:\n";
    $isAdmin = trim($user->role) === 'admin';
    echo "   trim(\$role) === 'admin': " . ($isAdmin ? "✅ TRUE" : "❌ FALSE") . "\n";
    
    if ($isAdmin) {
        // 5. Generate redirect URL
        echo "\n5. Redirect URL:\n";
        echo "   ✅ url('/admin'): " . url('/admin') . "\n";
        echo "   ✅ route('admin.dashboard'): " . route('admin.dashboard') . "\n";
        
        // 6. Simulate request after login
        echo "\n6. After redirect to /admin, checking middleware:\n";
        echo "   ✅ Auth::check(): " . (Auth::check() ? "TRUE" : "FALSE") . "\n";
        echo "   ✅ Auth::user()->role: [{" . Auth::user()->role . "}]\n";
        echo "   ✅ Auth::user()->role !== 'admin': " . (Auth::user()->role !== 'admin' ? "TRUE (WILL REDIRECT!)" : "FALSE (PASS)") . "\n";
        
        if (Auth::user()->role !== 'admin') {
            echo "   ❌ PROBLEM: Middleware akan redirect ke 'index'!\n";
        } else {
            echo "   ✅ PASS: Middleware akan pass request ke dashboard\n";
        }
    } else {
        echo "   ❌ Role check failed! Will logout and show error\n";
    }
    
    Auth::logout();
    echo "\n✅ Login test complete\n";
} else {
    echo "   ❌ Auth::attempt failed!\n";
}

echo "\n============================================\n";
?>
