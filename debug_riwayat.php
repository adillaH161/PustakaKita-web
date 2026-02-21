<?php
/**
 * Simple test to verify reading history is being recorded
 */

require_once __DIR__ . '/bootstrap/app.php';
require_once __DIR__ . '/app/Models/RiwayatBaca.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

echo "=== RIWAYAT BACA RECORDS ===\n\n";

try {
    // Get all records
    $records = \DB::table('riwayat_bacas')->get();
    
    echo "Total records: " . count($records) . "\n\n";
    
    foreach ($records as $record) {
        echo "ID: {$record->id}\n";
        echo "  User ID: {$record->user_id}\n";
        echo "  Book ID: {$record->buku_id}\n";
        echo "  Page: {$record->page}\n";
        echo "  Updated: {$record->updated_at}\n";
        echo "\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
