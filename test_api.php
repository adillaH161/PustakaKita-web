<?php
/**
 * TEST FILE - Hanya untuk debugging API endpoint
 * Akses: http://localhost/aplikasi-digital/test_api.php
 */

require __DIR__ . '/vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Simulate a request
$request = \Illuminate\Http\Request::create('/admin/api/users-data', 'GET');
$response = $kernel->handle($request);

echo "API Response Status: " . $response->getStatusCode() . "\n";
echo "API Response Content-Type: " . $response->headers->get('Content-Type') . "\n\n";
echo "API Response Body:\n";
echo $response->getContent();

$kernel->terminate($request, $response);
