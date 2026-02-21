<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Buku;

echo "=== Updating Education Books ===\n\n";

// Sample educational book covers and data
$educationBooksData = [
    2 => [
        'judul' => 'UTBK SNBT 2028 - Paket Lengkap',
        'pengarang' => 'Tim Bimbel Terbaik',
        'deskripsi' => 'Paket lengkap persiapan UTBK SNBT 2028 dengan ribuan soal dan pembahasan komprehensif. Dirancang khusus untuk membantu siswa meraih skor maksimal dalam ujian masuk perguruan tinggi.',
        'cover' => 'buku_edukasi1.jpeg', // Will represent educational book
    ],
    5 => [
        'judul' => 'Strategi Jitu UTBK SNBT Tes Skolastik',
        'pengarang' => 'Dr. Ahmad Hidayat',
        'deskripsi' => 'Strategi andal untuk menghadapi Tes Skolastik UTBK SNBT dengan tips, trik, dan ratusan soal latihan yang sudah direvisi untuk tahun 2028.',
        'cover' => 'buku_edukasi2.jpeg',
    ],
    6 => [
        'judul' => 'Master UTBK SNBT - Matematika & Sains',
        'pengarang' => 'Prof. Siti Nurhaliza',
        'deskripsi' => 'Modul pembelajaran lengkap untuk Matematika dan Sains dalam UTBK SNBT. Dilengkapi dengan pembahasan detail dan strategi penyelesaian cepat.',
        'cover' => 'buku_edukasi3.jpeg',
    ],
    7 => [
        'judul' => 'Pembahasan Soal UTBK SNBT Literasi Indonesia',
        'pengarang' => 'Team Pendidikan Nasional',
        'deskripsi' => 'Kumpulan soal UTBK SNBT bidang Literasi Indonesia dengan pembahasan mendalam, analisis jawaban, dan tips meningkatkan skor.',
        'cover' => 'buku_edukasi4.jpeg',
    ],
    8 => [
        'judul' => 'Panduan Sukses Masuk PTN - Strategi Holistik',
        'pengarang' => 'Dr. Budi Santoso',
        'deskripsi' => 'Panduan komprehensif untuk meraih kesuksesan masuk Perguruan Tinggi Negeri. Membahas strategi akademik, mental, dan teknis mengerjakan soal UTBK.',
        'cover' => 'buku_edukasi5.jpeg',
    ],
    11 => [
        'judul' => 'Berpikir Cepat dan Lambat - Versi Belajar',
        'pengarang' => 'Daniel Kahneman (Adaptasi)',
        'deskripsi' => 'Adaptasi buku terkenal tentang kognitif untuk siswa. Membahas bagaimana otak bekerja dalam pengambilan keputusan dan pemecahan masalah.',
        'cover' => 'buku_edukasi6.jpeg',
    ],
    12 => [
        'judul' => 'Sejarah Indonesia Modern - Panduan Pelajar',
        'pengarang' => 'Prof. Asvi Warman Adam',
        'deskripsi' => 'Ringkasan komprehensif sejarah Indonesia modern dari masa kolonial hingga kontemporer. Dilengkapi dengan garis waktu dan peta historis.',
        'cover' => 'buku_edukasi7.jpeg',
    ],
    13 => [
        'judul' => 'Kimia Dasar untuk Pemula - Konsep hingga Soal',
        'pengarang' => 'Dr. Farida Arti',
        'deskripsi' => 'Panduan lengkap kimia dasar untuk pemula dengan penjelasan konsep yang mudah dipahami dan contoh soal aplikatif.',
        'cover' => 'buku_edukasi8.jpeg',
    ],
    25 => [
        'judul' => 'Fisika Terapan - Dari Teori ke Praktik',
        'pengarang' => 'Ir. Muhammad Azis',
        'deskripsi' => 'Pengenalan fisika terapan dengan fokus pada aplikasi praktis dalam kehidupan sehari-hari dan teknologi modern.',
        'cover' => 'buku_edukasi9.jpeg',
    ],
];

foreach($educationBooksData as $id => $data) {
    $buku = Buku::find($id);
    if($buku) {
        $buku->update($data);
        echo "✓ Updated: " . $data['judul'] . "\n";
        echo "  Cover: " . $data['cover'] . "\n\n";
    } else {
        echo "✗ Book ID $id not found\n\n";
    }
}

echo "=== All education books updated! ===\n";
