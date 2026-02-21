<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Simulating the pinjam POST request
try {
    echo "=== Simulating Pinjam Endpoint ===\n\n";
    
    // Create a simulated request
    $uri = '/buku/1/pinjam';
    $method = 'POST';
    $parameters = [];
    $cookies = [];
    $files = [];
    $server = [
        'REQUEST_METHOD' => 'POST',
        'REQUEST_URI' => $uri,
        'SERVER_NAME' => 'localhost',
        'SERVER_PORT' => '80',
        'HTTP_CONTENT_TYPE' => 'application/json',
        'HTTP_X_CSRF_TOKEN' => csrf_token(),
        'CONTENT_TYPE' => 'application/json',
    ];
    $content = json_encode(['durasi' => 7]);
    
    $request = \Illuminate\Http\Request::create($uri, $method, $parameters, $cookies, $files, $server, $content);
    
    // Set authenticated user
    $user = \App\Models\User::find(29);
    if (!$user) {
        echo "❌ User 29 not found. Creating...\n";
        // Create test user if needed
    } else {
        echo "✅ User found: {$user->name}\n";
        
        // Manually set auth
        \Auth::setUser($user);
        $request->setUserResolver(fn() => $user);
    }
    
    echo "\nRequest Details:\n";
    echo "- URI: {$request->getRequestUri()}\n";
    echo "- Method: {$request->getMethod()}\n";
    echo "- Content-Type: {$request->header('Content-Type')}\n";
    echo "- CSRF Token Present: " . ($request->header('X-CSRF-TOKEN') ? 'Yes' : 'No') . "\n";
    echo "- Authenticated: " . (\Auth::check() ? 'Yes' : 'No') . "\n";
    
    // Test the actual controller method
    $controller = new \App\Http\Controllers\BukuController();
    
    echo "\n=== Calling BukuController::pinjam() ===\n";
    $response = $controller->pinjam($request, 1);
    
    echo "\nResponse Status: " . $response->getStatusCode() . "\n";
    echo "Response Content:\n";
    echo $response->getContent() . "\n";
    
    // Parse response
    $data = json_decode($response->getContent(), true);
    if ($data) {
        echo "\nParsed Response:\n";
        echo "- Success: " . ($data['success'] ? 'Yes' : 'No') . "\n";
        echo "- Message: {$data['message']}\n";
        if (isset($data['peminjaman_id'])) {
            echo "- Peminjaman ID: {$data['peminjaman_id']}\n";
        }
    }
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString();
}
?>
