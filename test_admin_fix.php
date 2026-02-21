<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "✅ TESTING ADMIN LOGIN DENGAN REDIRECT\n";
echo "======================================\n\n";

// Find admin
$admin = User::where('email', 'admin@pustaka.com')->first();
echo "Admin user: {$admin->name} ({$admin->email})\n";
echo "Role: [{$admin->role}]\n";
echo "Role is admin? " . (trim($admin->role) === 'admin' ? 'YES' : 'NO') . "\n\n";

// Get URL helper
echo "Base URL: " . url('/') . "\n";
echo "URL /admin: " . url('/admin') . "\n";
echo "URL /index: " . url('/index') . "\n\n";

// Simulate login
if (Auth::attempt(['email' => $admin->email, 'password' => 'admin123'])) {
    $user = Auth::user();
    echo "✅ Login berhasil\n";
    echo "User: {$user->name}\n";
    echo "Role: {$user->role}\n";
    
    if (trim($user->role) === 'admin') {
        $redirectUrl = url('/admin');
        echo "\n✅ Akan redirect ke: $redirectUrl\n";
        echo "\n✅ ADMIN LOGIN BEKERJA!\n";
    }
    Auth::logout();
} else {
    echo "❌ Login gagal\n";
}
?>
