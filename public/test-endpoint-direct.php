<?php
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

header('Content-Type: text/plain');

echo "=== Direct Laravel Endpoint Test ===\n\n";

try {
    // Set up authenticated user
    $user = \App\Models\User::find(29);
    if (!$user) {
        echo "❌ User 29 not found!\n";
        exit;
    }
    
    echo "✅ Using User 29: {$user->name}\n\n";
    
    // Create a simulated request
    $request = \Illuminate\Http\Request::create('/buku/1/pinjam', 'POST', [], [], [], [], json_encode(['durasi' => 7]));
    $request->headers->set('Content-Type', 'application/json');
    $request->headers->set('Accept', 'application/json');
    
    // Authenticate the request
    $request->setUserResolver(fn() => $user);
    
    // Get the controller
    $controller = new \App\Http\Controllers\BukuController();
    
    echo "Request Details:\n";
    echo "- URI: {$request->getRequestUri()}\n";
    echo "- Method: {$request->getMethod()}\n";
    echo "- Content-Type: {$request->header('Content-Type')}\n";
    echo "- Auth User: " . (\Auth::user() ? \Auth::user()->name : 'Not set') . "\n";
    echo "- Request expects JSON: " . ($request->expectsJson() ? 'Yes' : 'No') . "\n\n";
    
    // Call the controller method
    echo "Calling BukuController::pinjam(request, 1)...\n\n";
    
    // Manually set auth to avoid middleware issues
    \Auth::setUser($user);
    
    $response = $controller->pinjam($request, 1);
    
    echo "Response Status: {$response->getStatusCode()}\n";
    echo "Response Headers:\n";
    foreach ($response->headers->all() as $key => $values) {
        echo "  {$key}: " . implode(', ', $values) . "\n";
    }
    
    echo "\nResponse Body:\n";
    echo $response->getContent() . "\n\n";
    
    // Parse JSON
    $data = json_decode($response->getContent(), true);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo "✅ Valid JSON response\n";
        echo "Success: " . ($data['success'] ? 'Yes' : 'No') . "\n";
        echo "Message: {$data['message']}\n";
        
        if (isset($data['peminjaman_id'])) {
            echo "Peminjaman ID: {$data['peminjaman_id']}\n";
        }
    } else {
        echo "❌ JSON parsing error: " . json_last_error_msg() . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Exception: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . ":" . $e->getLine() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
?>
