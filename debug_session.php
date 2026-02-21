<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Http\Kernel');
$kernel->bootstrap();

// Simulate session/auth
$user = \Illuminate\Support\Facades\Auth::user();

if ($user) {
    echo "✅ User yang sedang login:\n";
    echo "Email: " . $user->email . "\n";
    echo "Name: " . $user->name . "\n";
    echo "Role: " . $user->role . "\n";
    echo "ID: " . $user->id . "\n";
} else {
    echo "❌ Tidak ada user yang login\n";
}

// Check admin user in DB
$admin = \App\Models\User::where('role', 'admin')->first();
if ($admin) {
    echo "\n✅ Admin di database:\n";
    echo "Email: " . $admin->email . "\n";
    echo "Name: " . $admin->name . "\n";
    echo "Role: " . $admin->role . "\n";
} else {
    echo "\n❌ Tidak ada admin di database\n";
}
?>
