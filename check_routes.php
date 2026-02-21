<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

echo "Checking route name resolution:\n";
echo "route('auth.loginAdmin'): " . route('auth.loginAdmin') . "\n";
echo "route('admin.dashboard'): " . route('admin.dashboard') . "\n";
?>
