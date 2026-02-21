<?php
// Load Laravel bootstrap
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "========================================\n";
echo "ADMIN LOGIN VERIFICATION TEST\n";
echo "========================================\n\n";

// Check if admin user exists
$admin = User::where('email', 'admin@pustaka.com')->first();

if ($admin) {
    echo "✅ Admin user found!\n";
    echo "   Email: " . $admin->email . "\n";
    echo "   Name: " . $admin->name . "\n";
    echo "   Role: [" . $admin->role . "]\n";
    echo "   Role (trimmed): [" . trim($admin->role) . "]\n";
    echo "   ID: " . $admin->id . "\n\n";
    
    // Simulate login check
    $isAdmin = trim($admin->role) === 'admin';
    echo "Role check (trim(\$role) === 'admin'): " . ($isAdmin ? "✅ TRUE" : "❌ FALSE") . "\n\n";
    
    if ($isAdmin) {
        echo "✅ Admin login will work correctly!\n";
        echo "\n📝 To test admin login:\n";
        echo "   1. Go to http://localhost/aplikasi-digital/public/admin-login\n";
        echo "   2. Enter email: admin@pustaka.com\n";
        echo "   3. Enter password: admin123\n";
        echo "   4. Click 'Masuk ke Dashboard'\n";
        echo "   5. Should redirect to http://localhost/aplikasi-digital/public/admin\n";
        echo "\n✅ Admin features available:\n";
        echo "   - Dashboard: /admin\n";
        echo "   - User Management: /admin/users\n";
        echo "   - Book Management: /admin/buku\n";
        echo "   - Reviews: /admin/ulasan\n";
        echo "   - Borrowings: /admin/peminjaman\n";
        echo "   - Returns: /admin/pengembalian\n";
        echo "   - Reports: /admin/laporan\n";
    } else {
        echo "❌ Role does not match! Admin login will fail.\n";
    }
} else {
    echo "❌ Admin user NOT found!\n";
    echo "\nAvailable users:\n";
    User::all()->each(function ($u) {
        echo "   - {$u->name} ({$u->email}): role=[{$u->role}]\n";
    });
}

echo "\n========================================\n";
?>
