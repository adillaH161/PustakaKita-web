<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Buku;

class BukuExtraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bukuData = [
            [
                'judul' => 'UTBK SNBT 2028 - Paket Lengkap',
                'pengarang' => 'Tim Bimbel Terbaik',
                'penerbit' => 'Penerbit Pendidikan',
                'tahun_terbit' => 2027,
                'deskripsi' => 'Paket lengkap persiapan UTBK SNBT 2028 dengan ribuan soal dan pembahasan',
                'stok' => 12,
                'kategori_id' => 1,
            ],
            [
                'judul' => 'Strategi Jitu UTBK SNBT Tes Skolastik',
                'pengarang' => 'Dr. Bambang Sutrisno',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2027,
                'deskripsi' => 'Strategi dan trik mengerjakan soal Tes Skolastik UTBK SNBT',
                'stok' => 8,
                'kategori_id' => 1,
            ],
            [
                'judul' => 'Pembahasan Soal UTBK SNBT Literasi Indonesia',
                'pengarang' => 'Prof. Siti Nurhaliza',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2027,
                'deskripsi' => 'Kumpulan soal dan pembahasan lengkap untuk literasi Indonesia',
                'stok' => 15,
                'kategori_id' => 1,
            ],
            [
                'judul' => 'Master UTBK SNBT - Matematika & Sains',
                'pengarang' => 'Tim Expert Matematika',
                'penerbit' => 'Penerbit Cerdas',
                'tahun_terbit' => 2027,
                'deskripsi' => 'Penguasaan lengkap materi Matematika dan Sains untuk UTBK SNBT',
                'stok' => 10,
                'kategori_id' => 1,
            ],
            [
                'judul' => 'Harry Potter dan Batu Bertuah',
                'pengarang' => 'J.K. Rowling',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2008,
                'deskripsi' => 'Novel fantasi yang menceritakan petualangan Harry Potter di Hogwarts',
                'stok' => 7,
                'kategori_id' => 2,
            ],
            [
                'judul' => 'Laskar Pelangi',
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2005,
                'deskripsi' => 'Cerita inspiratif tentang perjuangan siswa di sekolah di Belitung',
                'stok' => 9,
                'kategori_id' => 2,
            ],
            [
                'judul' => 'Berpikir Cepat dan Lambat',
                'pengarang' => 'Daniel Kahneman',
                'penerbit' => 'Esensi',
                'tahun_terbit' => 2013,
                'deskripsi' => 'Buku tentang psikologi keputusan dan cara kerja pikiran manusia',
                'stok' => 6,
                'kategori_id' => 3,
            ],
            [
                'judul' => 'Sejarah Indonesia Modern',
                'pengarang' => 'Prof. M.C. Ricklefs',
                'penerbit' => 'Penerbit Sejarah',
                'tahun_terbit' => 2012,
                'deskripsi' => 'Kajian mendalam tentang perkembangan Indonesia modern',
                'stok' => 5,
                'kategori_id' => 4,
            ],
            [
                'judul' => 'Kimia Dasar untuk Pemula',
                'pengarang' => 'Prof. Sukardjo',
                'penerbit' => 'Kencana',
                'tahun_terbit' => 2015,
                'deskripsi' => 'Pengenalan lengkap ilmu kimia dasar dengan contoh praktis',
                'stok' => 8,
                'kategori_id' => 3,
            ],
            [
                'judul' => 'Biologi Sel dan Genetika',
                'pengarang' => 'Dr. Endang Widjaja',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2016,
                'deskripsi' => 'Studi lengkap tentang struktur sel dan pewarisan genetik',
                'stok' => 7,
                'kategori_id' => 3,
            ],
        ];

        foreach ($bukuData as $data) {
            Buku::firstOrCreate(
                ['judul' => $data['judul']],
                $data
            );
        }
    }
}
