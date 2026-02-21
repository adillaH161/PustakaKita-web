<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Comprehensive Pinjam Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; }
        .section { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h2 { color: #2e8b57; margin-top: 0; }
        .status-ok { color: #2e8b57; font-weight: bold; }
        .status-error { color: #ef5350; font-weight: bold; }
        code { background: #f0f0f0; padding: 3px 8px; border-radius: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f0f0f0; font-weight: bold; }
        .json-output { background: #f5f5f5; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
<div class="container">
    <h1>🔧 Comprehensive Pinjam System Test</h1>
    
    <div class="section">
        <h2>1. Database & Model Check</h2>
        <?php
        try {
            // Check database
            $user = \App\Models\User::find(29);
            $book = \App\Models\Buku::find(1);
            
            echo '<table>';
            echo '<tr><th>Item</th><th>Status</th><th>Details</th></tr>';
            
            if ($user) {
                echo '<tr><td>User #29</td><td><span class="status-ok">✅ Found</span></td><td>' . $user->name . ' (' . $user->email . ')</td></tr>';
            } else {
                echo '<tr><td>User #29</td><td><span class="status-error">❌ NOT FOUND</span></td><td>Cannot proceed without user</td></tr>';
            }
            
            if ($book) {
                echo '<tr><td>Book #1</td><td><span class="status-ok">✅ Found</span></td><td>' . $book->judul . '</td></tr>';
            } else {
                echo '<tr><td>Book #1</td><td><span class="status-error">❌ NOT FOUND</span></td><td>Cannot proceed without book</td></tr>';
            }
            
            $pem = new \App\Models\Peminjaman();
            echo '<tr><td>Peminjaman Model</td><td><span class="status-ok">✅ Loaded</span></td><td>Table: ' . $pem->getTable() . '</td></tr>';
            
            // Check fillable
            $fillable = $pem->getFillable();
            $hasTanggalPeminjaman = in_array('tanggal_peminjaman', $fillable);
            if ($hasTanggalPeminjaman) {
                echo '<tr><td>Fillable: tanggal_peminjaman</td><td><span class="status-ok">✅ Present</span></td><td>' . implode(', ', $fillable) . '</td></tr>';
            } else {
                echo '<tr><td>Fillable: tanggal_peminjaman</td><td><span class="status-error">❌ MISSING</span></td><td>Current: ' . implode(', ', $fillable) . '</td></tr>';
            }
            
            echo '</table>';
            
        } catch (\Exception $e) {
            echo '<p class="status-error">❌ Error: ' . $e->getMessage() . '</p>';
        }
        ?>
    </div>
    
    <div class="section">
        <h2>2. Database Table Structure</h2>
        <?php
        try {
            $columns = \DB::select('DESCRIBE peminjaman');
            
            $hasColumn = false;
            $columnName = '';
            
            echo '<table>';
            echo '<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th></tr>';
            
            foreach ($columns as $col) {
                $style = '';
                if (strpos($col->Field, 'tanggal') !== false) {
                    $style = 'style="background: #fffacd;"';
                    if ($col->Field === 'tanggal_peminjaman') {
                        $hasColumn = true;
                        $columnName = $col->Field;
                    }
                }
                echo '<tr ' . $style . '><td><code>' . $col->Field . '</code></td><td>' . $col->Type . '</td><td>' . $col->Null . '</td><td>' . ($col->Key ?: '-') . '</td></tr>';
            }
            
            echo '</table>';
            
            if ($hasColumn) {
                echo '<p class="status-ok">✅ Column <code>tanggal_peminjaman</code> exists!</p>';
            } else {
                echo '<p class="status-error">❌ Column <code>tanggal_peminjaman</code> NOT FOUND!</p>';
            }
            
        } catch (\Exception $e) {
            echo '<p class="status-error">❌ Error: ' . $e->getMessage() . '</p>';
        }
        ?>
    </div>
    
    <div class="section">
        <h2>3. Test Create Operation</h2>
        <?php
        try {
            // Delete any test records first
            \App\Models\Peminjaman::where('user_id', 29)->where('buku_id', 1)->delete();
            
            $result = \App\Models\Peminjaman::create([
                'user_id' => 29,
                'buku_id' => 1,
                'tanggal_peminjaman' => now(),
                'tanggal_kembali' => now()->addDays(7),
                'status' => 'menunggu'
            ]);
            
            echo '<p class="status-ok">✅ Successfully created record ID: ' . $result->id . '</p>';
            echo '<div class="json-output"><pre>' . json_encode($result->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . '</pre></div>';
            
            // Clean up
            $result->delete();
            echo '<p style="color: #999; font-size: 12px;">Test record cleaned up</p>';
            
        } catch (\Exception $e) {
            echo '<p class="status-error">❌ Error: ' . $e->getMessage() . '</p>';
            echo '<p><code>' . $e->getFile() . ':' . $e->getLine() . '</code></p>';
        }
        ?>
    </div>
    
    <div class="section">
        <h2>4. Route Check</h2>
        <?php
        try {
            $routes = \Route::getRoutes();
            $found = false;
            
            foreach ($routes as $route) {
                if ($route->uri === 'buku/{id}/pinjam' && $route->methods[0] === 'POST') {
                    $found = true;
                    echo '<table>';
                    echo '<tr><th>Property</th><th>Value</th></tr>';
                    echo '<tr><td>URI</td><td><code>' . $route->uri . '</code></td></tr>';
                    echo '<tr><td>Method</td><td>POST</td></tr>';
                    echo '<tr><td>Name</td><td><code>' . ($route->getName() ?: 'NO NAME') . '</code></td></tr>';
                    echo '<tr><td>Controller</td><td><code>' . $route->getActionName() . '</code></td></tr>';
                    echo '<tr><td>Middleware</td><td>' . implode(', ', $route->middleware()) . '</td></tr>';
                    echo '</table>';
                    break;
                }
            }
            
            if (!$found) {
                echo '<p class="status-error">❌ Route <code>POST /buku/{id}/pinjam</code> not found!</p>';
            } else {
                echo '<p class="status-ok">✅ Route configured correctly</p>';
            }
            
        } catch (\Exception $e) {
            echo '<p class="status-error">❌ Error: ' . $e->getMessage() . '</p>';
        }
        ?>
    </div>
    
    <div class="section" style="background: #fffacd; border-left: 4px solid #ffc107;">
        <h2>5. Next Steps</h2>
        <p>If all checks above pass, try these:</p>
        <ol>
            <li>Login to the application (if not already)</li>
            <li>Go to a book detail page</li>
            <li>Click the "Pinjam Buku" button</li>
            <li>Select duration and submit</li>
            <li>Check if you see the green "Menunggu Konfirmasi" loading state</li>
        </ol>
        <p>If still getting error, open DevTools (F12) and check Console for detailed error messages.</p>
    </div>
</div>
</body>
</html>
