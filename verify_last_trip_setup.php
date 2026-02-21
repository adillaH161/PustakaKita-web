<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

$lastTrip = Buku::find(3);

echo "LAST TRIP HORROR BOOK - FINAL SETUP\n";
echo "===================================\n\n";
echo "✅ Title: " . $lastTrip->judul . "\n";
echo "✅ Category: " . $lastTrip->kategori->nama . "\n";
echo "✅ Author: " . $lastTrip->pengarang . "\n";
echo "✅ Cover: " . $lastTrip->cover . "\n";
echo "✅ Book ID: " . $lastTrip->id . "\n";
echo "\nDATABASE STATUS: READY\n";
echo "Waiting for: last_trip_horror.jpeg\n";
echo "Location: public/images/last_trip_horror.jpeg\n";
