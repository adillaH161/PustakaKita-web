<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "📋 SEMUA USER DI DATABASE:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$users = \App\Models\User::all();
foreach ($users as $user) {
    echo $user->id . ". " . $user->email . " => Role: " . ($user->role ?? 'NULL') . "\n";
}

echo "\n✅ Admin user yang tersedia:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

// Get all admins
$admins = \App\Models\User::where('role', 'admin')->get();

if ($admins->isEmpty()) {
    echo "❌ Tidak ada admin user!\n\n";
} else {
    foreach ($admins as $admin) {
        echo "Email: " . $admin->email . "\n";
        echo "Nama: " . $admin->name . "\n";
        echo "Role: " . $admin->role . "\n";
        echo "ID: " . $admin->id . "\n";
        echo "Password untuk coba: admin123\n";
        echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    }
}

?>
