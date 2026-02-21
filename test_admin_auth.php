<?php
// Test admin login directly
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Testing Admin Login ===\n\n";

// Check if admin exists
$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    echo "✅ Admin found: {$admin->email}\n";
    echo "   Name: {$admin->name}\n";
    echo "   Role: {$admin->role}\n";
    echo "   ID: {$admin->id}\n\n";
    
    // Test password
    if (Hash::check('admin123', $admin->password)) {
        echo "✅ Password 'admin123' is correct\n\n";
    } else {
        echo "❌ Password 'admin123' is incorrect\n\n";
    }
} else {
    echo "❌ Admin not found, creating...\n";
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@pustaka.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);
    echo "✅ Admin created successfully\n";
}

// Test Auth::attempt
echo "\n=== Testing Auth::attempt ===\n";
$result = \Illuminate\Support\Facades\Auth::attempt([
    'email' => 'admin@pustaka.com',
    'password' => 'admin123'
]);

if ($result) {
    echo "✅ Auth::attempt SUCCESS\n";
    $user = \Illuminate\Support\Facades\Auth::user();
    echo "   Logged in as: {$user->email}\n";
    echo "   Role: {$user->role}\n";
} else {
    echo "❌ Auth::attempt FAILED\n";
}
?>
