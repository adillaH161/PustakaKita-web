<?php
/**
 * Fix Admin Role
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "🔧 FIXING ADMIN ROLE\n";
echo "===================\n\n";

$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    $admin->update(['role' => 'admin']);
    echo "✅ Admin role updated!\n\n";
    echo "Email: " . $admin->email . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Role: " . $admin->role . "\n";
} else {
    echo "❌ Admin not found, creating new admin...\n\n";
    
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@pustaka.com',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'role' => 'admin'
    ]);
    
    echo "✅ Admin created!\n\n";
    echo "Email: " . $admin->email . "\n";
    echo "Password: admin123\n";
    echo "Role: " . $admin->role . "\n";
}

echo "\n===================\n";
echo "✅ Fix complete!\n";
?>
