<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

$kategoris = [
    ['nama' => 'Fiksi', 'deskripsi' => 'Novel dan cerita fiksi menarik'],
    ['nama' => 'Non-Fiksi', 'deskripsi' => 'Buku pengetahuan dan referensi'],
    ['nama' => 'Misteri', 'deskripsi' => 'Buku misteri dan thriller'],
    ['nama' => 'Fantasi', 'deskripsi' => 'Buku fantasi dan dunia magis'],
    ['nama' => 'Romantis', 'deskripsi' => 'Buku genre romantis'],
    ['nama' => 'Teknologi', 'deskripsi' => 'Buku tentang teknologi dan coding'],
];

foreach ($kategoris as $kategori) {
    DB::table('kategori')->insert([
        'nama' => $kategori['nama'],
        'deskripsi' => $kategori['deskripsi'],
        'foto' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

echo "✅ Berhasil menambahkan " . count($kategoris) . " kategori\n";
