#!/usr/bin/env php
<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

echo "=== Users in Database ===\n";
$users = \App\Models\User::all();
echo "Total users: " . count($users) . "\n";

if (count($users) > 0) {
    foreach ($users as $u) {
        echo "- " . $u->email . " (role: " . $u->role . ")\n";
    }
}
