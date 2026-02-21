<?php
/**
 * Verify Admin Account Exists
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "🔍 CHECKING ADMIN ACCOUNT\n";
echo "========================\n\n";

$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    echo "✅ Admin account found!\n\n";
    echo "Email: " . $admin->email . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Role: " . $admin->role . "\n";
    echo "ID: " . $admin->id . "\n";
} else {
    echo "❌ Admin account NOT found!\n\n";
    echo "Creating admin account...\n\n";
    
    try {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@pustaka.com',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin'
        ]);
        
        echo "✅ Admin account created successfully!\n\n";
        echo "Email: " . $admin->email . "\n";
        echo "Password: admin123\n";
        echo "Role: " . $admin->role . "\n";
    } catch (\Exception $e) {
        echo "❌ Error creating admin: " . $e->getMessage() . "\n";
    }
}

echo "\n========================\n";
echo "✅ Check complete!\n";
?>
