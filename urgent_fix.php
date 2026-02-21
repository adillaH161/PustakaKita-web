<?php
/**
 * URGENT FIX - Check actual issue
 */

require 'vendor/autoload.php';
$app = require_once('bootstrap/app.php');
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;

echo "========================================\n";
echo "🔍 URGENT DIAGNOSTIC\n";
echo "========================================\n\n";

// 1. Check database connection
echo "1️⃣  DATABASE CONNECTION:\n";
try {
    DB::connection()->getPdo();
    echo "✅ Connected to database\n\n";
} catch (\Exception $e) {
    echo "❌ Failed: " . $e->getMessage() . "\n\n";
}

// 2. Check peminjaman table structure
echo "2️⃣  PEMINJAMAN TABLE STRUCTURE:\n";
$columns = DB::select("DESCRIBE peminjaman");
$col_names = [];
foreach ($columns as $col) {
    echo "  ✓ {$col->Field}\n";
    $col_names[] = $col->Field;
}

$required = ['id', 'user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'created_at', 'updated_at'];
$missing = array_diff($required, $col_names);
if (!empty($missing)) {
    echo "\n❌ MISSING COLUMNS: " . implode(", ", $missing) . "\n";
} else {
    echo "\n✅ All required columns exist\n";
}

echo "\n";

// 3. Check Model fillable
echo "3️⃣  MODEL CONFIGURATION:\n";
$model = new Peminjaman();
echo "Fillable: " . implode(", ", $model->fillable) . "\n";

$fillable_check = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status'];
$missing_fillable = array_diff($fillable_check, $model->fillable);
if (!empty($missing_fillable)) {
    echo "❌ MISSING IN FILLABLE: " . implode(", ", $missing_fillable) . "\n";
} else {
    echo "✅ All fields in fillable\n";
}

echo "\n";

// 4. Test actual insert
echo "4️⃣  TEST ACTUAL INSERT:\n";
try {
    $user = User::first();
    $book = Buku::first();
    
    if (!$user || !$book) {
        echo "⚠️  No test data available\n";
    } else {
        // Delete any existing test
        DB::table('peminjaman')
            ->where('user_id', $user->id)
            ->where('buku_id', $book->id)
            ->where('status', 'urgent_test')
            ->delete();
        
        // Try insert
        $now = now();
        $peminjaman = Peminjaman::create([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tanggal_pinjam' => $now,
            'tanggal_kembali' => $now->addDays(7),
            'status' => 'urgent_test'
        ]);
        
        echo "✅ INSERT SUCCESSFUL!\n";
        echo "   Peminjaman ID: " . $peminjaman->id . "\n";
        
        // Clean up
        $peminjaman->delete();
        echo "   Test data cleaned up\n";
    }
} catch (\Exception $e) {
    echo "❌ INSERT FAILED!\n";
    echo "   Error: " . $e->getMessage() . "\n";
    echo "   Code: " . $e->getCode() . "\n";
}

echo "\n";

// 5. Check recent errors
echo "5️⃣  RECENT LOGS:\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $lines = file($logFile);
    $recent = array_slice($lines, max(0, count($lines) - 20));
    foreach ($recent as $line) {
        if (strpos(strtolower($line), 'error') !== false || 
            strpos(strtolower($line), 'exception') !== false ||
            strpos(strtolower($line), 'pinjam') !== false) {
            echo trim($line) . "\n";
        }
    }
    if (empty($recent)) {
        echo "No recent errors found\n";
    }
} else {
    echo "⚠️  No log file found\n";
}

echo "\n========================================\n";
echo "DIAGNOSTIC COMPLETE\n";
echo "========================================\n";
?>
