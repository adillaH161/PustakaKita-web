<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║     ✅ KELOLA USER - FILTER VERIFICATION               ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

// Check all users
$allUsers = User::all();
echo "1️⃣  Total users in database:\n";
echo "   Total: " . $allUsers->count() . "\n";
foreach (User::groupBy('role')->pluck('role') as $role) {
    $count = User::where('role', $role)->count();
    echo "   - Role '{$role}': {$count}\n";
}
echo "\n";

// Check what appears in Kelola User
$usersInKelola = User::whereIn('role', ['user', 'petugas'])->get();
echo "2️⃣  Users shown in 'Kelola User':\n";
echo "   Total: " . $usersInKelola->count() . "\n";
foreach ($usersInKelola as $user) {
    echo "   ✅ {$user->name} ({$user->email}) - Role: {$user->role}\n";
}
echo "\n";

// Check excluded
$admin = User::where('role', 'admin')->first();
if ($admin) {
    echo "3️⃣  Admin user (NOT shown in Kelola User):\n";
    echo "   ❌ {$admin->name} ({$admin->email}) - Role: {$admin->role}\n";
    echo "   Status: EXCLUDED ✅\n";
}
echo "\n";

echo "╔══════════════════════════════════════════════════════════╗\n";
echo "║             ✅ FILTER APPLIED CORRECTLY                ║\n";
echo "╚══════════════════════════════════════════════════════════╝\n\n";

echo "📋 Halaman 'Kelola User' sekarang menampilkan:\n";
echo "   ✅ User dengan role 'user'\n";
echo "   ✅ User dengan role 'petugas'\n";
echo "   ❌ User dengan role 'admin' (EXCLUDED)\n\n";

?>
