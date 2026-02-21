<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

header('Content-Type: text/plain');

echo "=== Pinjam Function - Direct Test ===\n\n";

try {
    // Get user
    $user = \App\Models\User::find(29);
    if (!$user) {
        echo "❌ User 29 not found\n";
        exit;
    }
    
    echo "✅ User: {$user->name}\n";
    
    // Set auth
    \Auth::setUser($user);
    
    // Create request
    $request = \Illuminate\Http\Request::create('/buku/1/pinjam', 'POST');
    $request->setUserResolver(fn() => $user);
    $request->request->add(['durasi' => 7]);
    
    // Call controller
    $controller = new \App\Http\Controllers\BukuController();
    $response = $controller->pinjam($request, 1);
    
    echo "\nResponse Status: {$response->getStatusCode()}\n";
    echo "Response Content:\n";
    
    $data = json_decode($response->getContent(), true);
    if ($data) {
        echo json_encode($data, JSON_PRETTY_PRINT) . "\n";
    } else {
        echo $response->getContent() . "\n";
    }
    
    // Check if created
    if ($data && $data['success']) {
        echo "\n✅ SUCCESS - Peminjaman created\n";
        $pem = \App\Models\Peminjaman::find($data['peminjaman_id']);
        if ($pem) {
            echo "ID: {$pem->id}\n";
            echo "tanggal_pinjam: {$pem->tanggal_pinjam}\n";
            echo "tanggal_kembali: {$pem->tanggal_kembali}\n";
            
            // Clean up
            $pem->delete();
            echo "✓ Test record deleted\n";
        }
    }
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
?>
