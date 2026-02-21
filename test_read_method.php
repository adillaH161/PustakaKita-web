<?php
// Test script to see what the read() method returns for book 1
require_once 'vendor/autoload.php';
require_once 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->boot();

$container = $app->make('Illuminate\Contracts\Container\Container');

// Set up a fake request
$app['request'] = new \Illuminate\Http\Request();
$app['request']->setRouteResolver(function () {
    return new class {
        public function parameter($name, $default = null) {
            return $default;
        }
    };
});

// Simulate Auth
\Illuminate\Support\Facades\Auth::shouldReceive('check')->andReturn(false);

// Create controller and test
$controller = new \App\Http\Controllers\BukuController();

echo "Testing read(1) output...\n\n";

// Use reflection to test the private method behavior
$reflectionMethod = new ReflectionMethod($controller, 'read');
$reflectionMethod->setAccessible(true);

// Call read method - but we can't get return directly, so let's check the data preparation
$buku = \App\Models\Buku::with('chapters')->find(1);

if ($buku && $buku->chapters->count() > 0) {
    echo "✓ Book found with chapters\n";
    echo "  Title: {$buku->judul}\n";
    echo "  Chapters: {$buku->chapters->count()}\n\n";
    
    echo "CHAPTER CONTENT PREVIEW:\n";
    foreach ($buku->chapters as $ch) {
        echo "  Page {$ch->page_number}: " . substr($ch->content, 0, 60) . "...\n";
    }
} else {
    echo "✗ Book not found or no chapters\n";
}
?>
