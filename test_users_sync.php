<?php
/**
 * Quick Test Script - Verify API dan Database Users
 */

// Add to admin panel untuk testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load Laravel
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Connect to database manually
use App\Models\User;

// Check users in database
$dbUsers = User::where('role', 'user')
    ->select('id', 'name', 'email', 'role', 'created_at')
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

echo "=== DATABASE CHECK ===\n";
echo "Total users with role='user': " . User::where('role', 'user')->count() . "\n\n";
echo "Sample users from database:\n";
foreach ($dbUsers as $user) {
    echo "ID: {$user->id} | Name: {$user->name} | Email: {$user->email}\n";
}

echo "\n=== API SIMULATION ===\n";
// Simulate API response
$users = $dbUsers->map(function ($user) {
    return [
        'id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'created_at' => $user->created_at->format('d M Y'),
    ];
});

echo "API would return " . count($users) . " users:\n";
echo json_encode($users->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";

echo "\n✅ Script completed successfully\n";
