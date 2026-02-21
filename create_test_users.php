<?php
require 'vendor/autoload.php';

$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Create test user
$user = User::firstOrCreate(
    ['email' => 'user@test.com'],
    [
        'name' => 'Test User',
        'password' => Hash::make('password123'),
        'role' => 'user'
    ]
);

echo "✓ User: " . $user->email . " (Role: " . $user->role . ")\n";

// Create admin
$admin = User::firstOrCreate(
    ['email' => 'admin@test.com'],
    [
        'name' => 'Admin Test',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]
);

echo "✓ Admin: " . $admin->email . " (Role: " . $admin->role . ")\n";

// List all users
echo "\nSemua user di database:\n";
$allUsers = User::all();
foreach($allUsers as $u) {
    echo "  - " . $u->email . " (Role: " . $u->role . ")\n";
}
