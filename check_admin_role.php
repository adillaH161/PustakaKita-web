<?php
// Load Laravel bootstrap
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Get the admin user
$user = \App\Models\User::where('email', 'admin@example.com')->first();

if ($user) {
    echo "✅ Admin user found!\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Role (raw): [" . $user->role . "]\n";
    echo "Role (trimmed): [" . trim($user->role) . "]\n";
    echo "Role length: " . strlen($user->role) . "\n";
    echo "Trim length: " . strlen(trim($user->role)) . "\n";
    echo "Comparison: trim(\$role) === 'admin' = " . (trim($user->role) === 'admin' ? 'TRUE' : 'FALSE') . "\n";
} else {
    echo "❌ Admin user not found\n";
    
    // List all users
    echo "\nAll users in database:\n";
    \App\Models\User::all()->each(function ($u) {
        echo "- {$u->name} ({$u->email}): [{$u->role}]\n";
    });
}
?>
