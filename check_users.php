<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$users = User::all();
echo "=== USERS DATA ===\n";
foreach($users as $u) {
    echo "ID: " . $u->id . " | Name: " . $u->name . " | Email: " . $u->email . " | Role: " . ($u->role ?? 'user') . "\n";
}
echo "Total: " . count($users) . "\n";
