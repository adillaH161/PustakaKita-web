<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';

$buku = \App\Models\Buku::find(1);

if($buku) {
    echo "=== Data Buku ID 1 ===\n";
    echo "Judul: " . $buku->judul . "\n";
    echo "Pengarang: " . $buku->pengarang . "\n";
    echo "Deskripsi length: " . (strlen($buku->deskripsi ?? '') > 0 ? strlen($buku->deskripsi) . " karakter" : "KOSONG") . "\n";
    echo "Cover: " . ($buku->cover ?? "KOSONG") . "\n";
    echo "\nDeskripsi:\n";
    echo $buku->deskripsi ?? "(KOSONG)";
    echo "\n";
} else {
    echo "Buku dengan ID 1 tidak ditemukan di database!\n";
    echo "\nMenampilkan dummy data:\n";
    echo "Judul: Lovers By The Sea\n";
    echo "Pengarang: Adillazhi\n";
    echo "Sinopsis ada di dummy data di controller\n";
}
?>
