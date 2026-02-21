<?php
// Test endpoint directly
$_SERVER['REQUEST_METHOD'] = 'POST';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['REQUEST_URI'] = '/buku/21/pinjam';
$_SERVER['SERVER_NAME'] = 'localhost';
$_SERVER['SERVER_PORT'] = '80';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = __FILE__;
$_SERVER['PHP_SELF'] = '/index.php';

// Simulate form input
$_POST['durasi'] = 7;

// Set authenticated user
session_start();
$_SESSION['user_id'] = 29;
$_SESSION['authenticated'] = true;

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Http\Kernel::class);

// Create request
$request = \Illuminate\Http\Request::create('/buku/21/pinjam', 'POST', ['durasi' => 7]);
$request->setUserResolver(function () {
    return \App\Models\User::find(29);
});

// Handle request
$response = $kernel->handle($request);
echo $response->getContent();
?>
