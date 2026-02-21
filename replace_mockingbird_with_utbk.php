<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;
use App\Models\Kategori;

echo "=== GANTI TO KILL A MOCKINGBIRD DENGAN BUKU UTBK ===\n\n";

// Get or create kategori Education
$kategori = Kategori::firstOrCreate(
    ['nama' => 'Education'],
    ['deskripsi' => 'Buku pendidikan dan pembelajaran']
);

// Find buku dengan ID 2 (To Kill a Mockingbird)
$buku = Buku::find(2);

if ($buku) {
    echo "Buku sebelumnya:\n";
    echo "- Judul: " . $buku->judul . "\n";
    echo "- Pengarang: " . $buku->pengarang . "\n\n";
    
    // Update dengan data UTBK SNBT
    $buku->update([
        'judul' => 'UTBK SNBT 2028 - Paket Lengkap',
        'pengarang' => 'Tim Bimbel Terbaik',
        'penerbit' => 'Penerbit Pendidikan',
        'tahun_terbit' => 2027,
        'isbn' => '978-9876543210',
        'deskripsi' => 'Paket lengkap persiapan UTBK SNBT 2028 dengan ribuan soal dan pembahasan. Buku ini dirancang khusus untuk membantu siswa meraih skor maksimal dalam ujian masuk perguruan tinggi.',
        'sinopsis' => 'Paket lengkap persiapan UTBK SNBT 2028 dengan ribuan soal dan pembahasan. Buku ini dirancang khusus untuk membantu siswa meraih skor maksimal dalam ujian masuk perguruan tinggi.',
        'stok' => 15,
        'kategori_id' => $kategori->id,
        'cover' => 'buku3.jpeg',
    ]);
    
    echo "✓ Buku berhasil diupdate!\n\n";
    echo "Buku sekarang:\n";
    echo "- ID: " . $buku->id . "\n";
    echo "- Judul: " . $buku->judul . "\n";
    echo "- Pengarang: " . $buku->pengarang . "\n";
    echo "- Penerbit: " . $buku->penerbit . "\n";
    echo "- Tahun Terbit: " . $buku->tahun_terbit . "\n";
    echo "- Kategori: " . $buku->kategori->nama . "\n";
    echo "- Stok: " . $buku->stok . "\n";
    echo "- Cover: " . $buku->cover . "\n";
} else {
    echo "✗ Buku dengan ID 2 tidak ditemukan\n";
}
