<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== CEK ADMIN ACCOUNT ===\n";
$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    echo "✅ Admin ditemukan: " . $admin->email . "\n";
    echo "   ID: " . $admin->id . "\n";
    echo "   Role: " . $admin->role . "\n";
    echo "   Password Hash: " . substr($admin->password, 0, 30) . "...\n";
    
    echo "\n=== TEST PASSWORD ===\n";
    $test = Hash::check('admin123', $admin->password);
    echo "Password admin123: " . ($test ? "✅ COCOK" : "❌ TIDAK COCOK") . "\n";
} else {
    echo "❌ Admin tidak ditemukan!\n";
    echo "Daftar user dengan role admin:\n";
    $admins = User::where('role', 'admin')->get();
    foreach ($admins as $user) {
        echo "  - " . $user->email . " (ID: " . $user->id . ")\n";
    }
}
