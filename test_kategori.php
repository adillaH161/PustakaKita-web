<?php

// Tambah kategori dummy untuk test
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Kategori;

// Data kategori dummy
$kategoriData = [
    [
        'nama' => 'Fiksi',
        'deskripsi' => 'Buku-buku bergenre fiksi dengan berbagai cerita menarik'
    ],
    [
        'nama' => 'Pendidikan',
        'deskripsi' => 'Buku-buku pendidikan untuk semua tingkat pembelajaran'
    ],
    [
        'nama' => 'Biografi',
        'deskripsi' => 'Kisah hidup tokoh-tokoh terkenal dan menginspirasi'
    ],
    [
        'nama' => 'Teknologi',
        'deskripsi' => 'Buku-buku tentang teknologi, programming, dan inovasi'
    ],
    [
        'nama' => 'Sastra',
        'deskripsi' => 'Karya sastra klasik dan modern dari berbagai penulis'
    ],
];

// Insert kategori jika belum ada
foreach ($kategoriData as $data) {
    if (!Kategori::where('nama', $data['nama'])->exists()) {
        Kategori::create($data);
        echo "Kategori '{$data['nama']}' berhasil dibuat\n";
    } else {
        echo "Kategori '{$data['nama']}' sudah ada\n";
    }
}

// Tampilkan semua kategori
echo "\nDaftar Kategori:\n";
$allKategori = Kategori::withCount('buku')->get();
foreach ($allKategori as $k) {
    echo "- {$k->nama} ({$k->buku_count} buku)\n";
}

echo "\nSelesai!\n";
