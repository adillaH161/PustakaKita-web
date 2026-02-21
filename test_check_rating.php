<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

$ulasan = \App\Models\Ulasan::latest()->first();
echo "Rating value: " . $ulasan->rating . "\n";
echo "Rating type: " . gettype($ulasan->rating) . "\n";
echo "JSON: " . json_encode(['rating' => $ulasan->rating]) . "\n";
