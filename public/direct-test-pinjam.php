<?php
// Simulate a peminjaman request directly in PHP
require '../vendor/autoload.php';
$app = require_once '../bootstrap/app.php';

// Setup for testing
$app->make('config')->set('app.debug', true);

echo "=== DIRECT PEMINJAMAN TEST ===\n\n";

try {
    // Use container to get controller
    $controller = $app->make('App\Http\Controllers\BukuController');
    
    // Create fake request
    $request = new \Illuminate\Http\Request();
    $request->merge(['durasi' => 14]);
    $request->setMethod('POST');
    $request->setJson(new \Symfony\Component\HttpFoundation\ParameterBag(['durasi' => 14]));
    
    // Manually set auth
    $user = \App\Models\User::find(29);
    if ($user) {
        auth()->setUser($user);
        echo "✅ User authenticated: {$user->name}\n";
    } else {
        echo "❌ User 29 not found\n";
        exit;
    }
    
    // Call the pinjam method
    echo "✅ Calling pinjam method with book ID 1...\n\n";
    $response = $controller->pinjam($request, 1);
    
    // Get response content
    if (method_exists($response, 'getOriginalContent')) {
        $content = $response->getOriginalContent();
    } else {
        $content = $response->content();
    }
    
    echo "Response Status: " . $response->status() . "\n";
    echo "Response Content:\n";
    echo $content . "\n\n";
    
    // Parse JSON
    $data = json_decode($content, true);
    if ($data) {
        echo "✅ Parsed JSON:\n";
        print_r($data);
    } else {
        echo "❌ Failed to parse JSON\n";
    }
    
} catch (\Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
    echo "\nStack Trace:\n";
    echo $e->getTraceAsString() . "\n";
}

?>
