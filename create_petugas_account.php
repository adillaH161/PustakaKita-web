<?php
/**
 * Create Petugas Account
 */
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "🔨 CREATING PETUGAS ACCOUNT\n";
echo "==========================\n\n";

$petugas = User::where('email', 'petugas@pustaka.com')->first();

if ($petugas) {
    echo "✅ Petugas account already exists!\n\n";
    echo "Email: " . $petugas->email . "\n";
    echo "Name: " . $petugas->name . "\n";
    echo "Role: " . $petugas->role . "\n";
} else {
    echo "Creating petugas account...\n\n";
    
    try {
        $petugas = User::create([
            'name' => 'Petugas',
            'email' => 'petugas@pustaka.com',
            'password' => \Illuminate\Support\Facades\Hash::make('petugas123'),
            'role' => 'petugas'
        ]);
        
        echo "✅ Petugas account created!\n\n";
        echo "Email: " . $petugas->email . "\n";
        echo "Password: petugas123\n";
        echo "Role: " . $petugas->role . "\n";
    } catch (\Exception $e) {
        echo "❌ Error: " . $e->getMessage() . "\n";
    }
}

echo "\n==========================\n";
echo "✅ Done!\n";
?>
