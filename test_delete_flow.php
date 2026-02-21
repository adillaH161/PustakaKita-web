<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/bootstrap/app.php';

use App\Models\User;
use Illuminate\Support\Facades\Auth;

$kernel = app(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║          🧪 TEST DELETE USER - FULL LIFECYCLE             ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

// Step 1: Find test user
echo "1️⃣  Finding test user...\n";
$testUser = User::where('role', 'user')
    ->where('email', '!=', Auth::user()->email ?? '')
    ->first();

if (!$testUser) {
    echo "   ⚠️  No test user found. Creating one...\n";
    $testUser = User::create([
        'name' => 'Test User For Delete',
        'email' => 'delete-test-' . time() . '@test.com',
        'password' => bcrypt('password123'),
        'role' => 'user'
    ]);
    echo "   ✅ Created: {$testUser->email}\n\n";
} else {
    echo "   ✅ Found: {$testUser->email} (ID: {$testUser->id})\n\n";
}

// Step 2: Verify user in DB
echo "2️⃣  Verifying user exists in database...\n";
$checkUser = User::find($testUser->id);
if ($checkUser) {
    echo "   ✅ User found in DB\n";
    echo "      ID: {$checkUser->id}\n";
    echo "      Email: {$checkUser->email}\n";
    echo "      Name: {$checkUser->name}\n\n";
} else {
    echo "   ❌ User not found\n\n";
    exit(1);
}

// Step 3: Simulate delete (without actually deleting yet)
echo "3️⃣  Simulating delete operation...\n";
echo "   🔍 Checking if delete would work:\n";

// Check if trying to delete own account
$admin = Auth::user();
if ($admin && (int)$testUser->id === (int)$admin->id) {
    echo "      ❌ Cannot delete own account\n\n";
} else {
    echo "      ✅ Can delete this user\n";
    echo "      ℹ️  User is different from current admin\n\n";
}

// Step 4: Show what would happen
echo "4️⃣  Delete procedure:\n";
echo "   ℹ️  Following steps would be executed:\n";
echo "   1. Verify user exists ✅\n";
echo "   2. Check if not own account ✅\n";
echo "   3. Delete from database → user->delete()\n";
echo "   4. Return JSON response\n";
echo "   5. Frontend receives success and refreshes table\n\n";

// Step 5: Instructions
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║              🎯 HOW TO TEST IN BROWSER                    ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

echo "1. Open browser and login as admin\n";
echo "2. Go to: /admin/users\n";
echo "3. Find the test user:\n";
echo "   Email: {$testUser->email}\n";
echo "4. Click the RED 'Hapus' (Delete) button\n";
echo "5. Confirm deletion when asked\n\n";

echo "Expected results:\n";
echo "✅ Modal appears asking for confirmation\n";
echo "✅ Click 'Hapus' button\n";
echo "✅ Alert shows: '✅ User berhasil dihapus!'\n";
echo "✅ User disappears from table\n";
echo "✅ Network tab shows: DELETE /admin/users/{$testUser->id} → 200 OK\n\n";

echo "If it doesn't work:\n";
echo "1. Check browser console (F12) for errors\n";
echo "2. Check Network tab for failed requests\n";
echo "3. Check Laravel logs: storage/logs/laravel.log\n";
echo "4. Run this again to verify setup\n\n";

echo "═══════════════════════════════════════════════════════════════\n\n";

?>
