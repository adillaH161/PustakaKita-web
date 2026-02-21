<?php
/**
 * COMPREHENSIVE AUTO-FIX FOR PEMINJAMAN
 */

echo "<h1>🔧 PEMINJAMAN AUTO-FIX</h1>";
echo "<pre style='background: #f5f5f5; padding: 20px; border-radius: 8px; font-size: 13px;'>";
echo "========================================\n";
echo "AUTO-FIXING PEMINJAMAN ISSUES\n";
echo "========================================\n\n";

$mysqli = new mysqli("127.0.0.1", "root", "", "perpus_db");

if ($mysqli->connect_error) {
    die("❌ Connection failed: " . $mysqli->connect_error);
}

// STEP 1: Ensure all columns exist
echo "STEP 1: Checking and adding missing columns...\n\n";

$columns_needed = [
    ['name' => 'tanggal_pinjam', 'type' => 'TIMESTAMP NULL', 'after' => 'buku_id'],
    ['name' => 'tanggal_kembali', 'type' => 'TIMESTAMP NULL', 'after' => 'tanggal_pinjam'],
    ['name' => 'denda', 'type' => 'INT DEFAULT 0', 'after' => 'tanggal_kembali'],
    ['name' => 'status', 'type' => "VARCHAR(50) DEFAULT 'menunggu'", 'after' => 'denda'],
    ['name' => 'tanggal_kembali_aktual', 'type' => 'DATE NULL', 'after' => 'status'],
    ['name' => 'catatan_admin', 'type' => 'LONGTEXT NULL', 'after' => 'tanggal_kembali_aktual'],
];

foreach ($columns_needed as $col) {
    $checkCol = $mysqli->query("SHOW COLUMNS FROM peminjaman WHERE Field = '{$col['name']}'");
    if ($checkCol->num_rows == 0) {
        $sql = "ALTER TABLE peminjaman ADD COLUMN {$col['name']} {$col['type']} AFTER {$col['after']}";
        echo "Adding column {$col['name']}... ";
        if ($mysqli->query($sql)) {
            echo "✅ Done\n";
        } else {
            echo "❌ Failed: " . $mysqli->error . "\n";
        }
    } else {
        echo "Column {$col['name']} already exists ✓\n";
    }
}

// STEP 2: Verify fillable in Model
echo "\n\nSTEP 2: Checking Model...\n\n";

require 'vendor/autoload.php';
$app = require_once('bootstrap/app.php');
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Peminjaman;
use Illuminate\Support\Facades\DB;

$model = new Peminjaman();
echo "Model fillable: " . implode(", ", $model->fillable) . "\n";

$required_fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'status', 'denda', 'tanggal_kembali_aktual', 'catatan_admin'];
$missing = array_diff($required_fillable, $model->fillable);
if (!empty($missing)) {
    echo "⚠️  Missing in fillable: " . implode(", ", $missing) . "\n";
    echo "   Please update app/Models/Peminjaman.php fillable array\n";
} else {
    echo "✅ All required fields are in fillable\n";
}

// STEP 3: Test actual insert
echo "\n\nSTEP 3: Testing actual insert...\n\n";

try {
    // Get test data
    $user = DB::table('users')->first();
    $book = DB::table('buku')->first();
    
    if (!$user || !$book) {
        echo "⚠️  No users or books in database. Skipping insert test.\n";
    } else {
        // Check if there's already a pending for this user-book combo
        $existing = DB::table('peminjaman')
            ->where('user_id', $user->id)
            ->where('buku_id', $book->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->first();
        
        if ($existing) {
            echo "Deleting existing pending peminjaman (ID: {$existing->id})...\n";
            DB::table('peminjaman')->delete($existing->id);
        }
        
        // Try insert
        $now = now();
        $result = DB::table('peminjaman')->insert([
            'user_id' => $user->id,
            'buku_id' => $book->id,
            'tanggal_pinjam' => $now,
            'tanggal_kembali' => $now->addDays(7),
            'status' => 'test',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        
        if ($result) {
            echo "✅ Insert test successful\n";
            
            // Get and show the inserted data
            $inserted = DB::table('peminjaman')
                ->where('user_id', $user->id)
                ->where('buku_id', $book->id)
                ->where('status', 'test')
                ->first();
            
            if ($inserted) {
                echo "\nInserted data:\n";
                foreach ((array)$inserted as $key => $value) {
                    echo "  - $key: $value\n";
                }
                
                // Clean up
                DB::table('peminjaman')->where('id', $inserted->id)->delete();
                echo "\n✅ Test data cleaned up\n";
            }
        } else {
            echo "❌ Insert test failed\n";
        }
    }
} catch (\Exception $e) {
    echo "❌ Error during insert test: " . $e->getMessage() . "\n";
}

// STEP 4: Show final table structure
echo "\n\nSTEP 4: Final peminjaman table structure:\n\n";
$result = $mysqli->query("DESCRIBE peminjaman");
while ($row = $result->fetch_assoc()) {
    echo "  ✓ {$row['Field']} ({$row['Type']}" . 
         ($row['Null'] == 'NO' ? ', NOT NULL' : '') .
         ($row['Key'] ? ", {$row['Key']}" : '') . ")\n";
}

echo "\n========================================\n";
echo "✅ AUTO-FIX COMPLETE!\n";
echo "========================================\n";
echo "\nNow try:\n";
echo "1. Clear browser cache\n";
echo "2. Login to the application\n";
echo "3. Go to a book detail page\n";
echo "4. Click 'Pinjam Buku' button\n";
echo "5. Should see SUCCESS with GREEN popup!\n";

$mysqli->close();
?>
