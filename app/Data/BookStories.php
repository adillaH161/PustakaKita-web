<?php

namespace App\Data;

class BookStories
{
    public static function getStories()
    {
        return [
            // Buku 1-3 HANYA menggunakan data dari database (chapter.php)
            // Jangan tambah chapter data di sini untuk ID 1, 2, 3
            // Mereka akan mengambil data dari tabel chapters di database
            
            1 => [
                'judul' => 'Lovers By The Sea',
                'pengarang' => 'Adillazhi',
                'penerbit' => 'Gramedia Pustaka',
                'tahun_terbit' => 2023,
                'kategori' => 'Romance',
                'rating' => 4.5,
                'deskripsi' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai dengan latar belakang berbeda namun cinta sejati.',
                'chapters' => [] // KOSONG - akan ambil dari database
            ],
            2 => [
                'judul' => 'Last Trip',
                'pengarang' => 'Anthony',
                'penerbit' => 'Elex Media',
                'tahun_terbit' => 2023,
                'kategori' => 'Adventure',
                'rating' => 5.0,
                'deskripsi' => 'Perjalanan terakhir seorang pria sebelum memulai kehidupan baru, mengunjungi tempat-tempat kenangan untuk mengatasi masa lalu.',
                'chapters' => [] // KOSONG - akan ambil dari database
            ],
            3 => [
                'judul' => 'UTBK SNBT 2028',
                'pengarang' => 'Hendra B',
                'penerbit' => 'Mizan',
                'tahun_terbit' => 2023,
                'kategori' => 'Education',
                'rating' => 3.5,
                'deskripsi' => 'Panduan lengkap persiapan UTBK SNBT 2028 dengan strategi belajar efektif dan soal-soal pilihan.',
                'chapters' => [] // KOSONG - akan ambil dari database
            ],
            4 => [
                'judul' => 'The Adventure',
                'pengarang' => 'Sarah King',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2023,
                'kategori' => 'Adventure',
                'rating' => 4.5,
                'deskripsi' => 'Petualangan seorang pemuda mencari harta karun tersembunyi di pulau-pulau eksotis dengan tantangan dan rahasia gelap.',
                'chapters' => [
                    1 => ['judul' => 'Bab 1: Peta Harta Karun', 'konten' => 'Menemukan peta tua yang mengungkap lokasi harta karun misterius adalah awal dari petualangan yang mengubah segalanya.'],
                    2 => ['judul' => 'Bab 2: Mengumpulkan Tim', 'konten' => 'Mengumpulkan tim yang tepat dengan keahlian berbeda adalah kunci kesuksesan perjalanan ini.'],
                    3 => ['judul' => 'Bab 3: Pulau Misteri', 'konten' => 'Tiba di pulau yang penuh rahasia, kami menghadapi bahaya dan musuh yang tidak terduga.'],
                    4 => ['judul' => 'Bab 4: Harta Sejati', 'konten' => 'Harta sejati bukan emas dan batu mulia, tetapi pengalaman dan pembelajaran yang kami dapat dari perjalanan.']
                ]
            ],
            5 => [
                'judul' => 'Horror Stories',
                'pengarang' => 'Mystery Writer',
                'penerbit' => 'Grasindo',
                'tahun_terbit' => 2023,
                'kategori' => 'Horror',
                'rating' => 4.0,
                'deskripsi' => 'Kumpulan cerita horor yang menggugah jiwa dengan ketakutan berbeda dan ending yang tidak terduga.',
                'chapters' => [
                    1 => ['judul' => 'Bab 1: Rumah Hantu', 'konten' => 'Rumah tua di sudut kota telah menjadi legenda karena peristiwa mengerikan yang terjadi di dalamnya.'],
                    2 => ['judul' => 'Bab 2: Bayangan Gelap', 'konten' => 'Mereka yang berani masuk ke rumah itu selalu kembali dengan cerita yang membuuat mereka ketakutan.'],
                    3 => ['judul' => 'Bab 3: Kehadiran Jahat', 'konten' => 'Ada sesuatu yang menunggu di dalam gelap, sesuatu yang tidak ingin ditinggalkan sendiri.'],
                    4 => ['judul' => 'Bab 4: Misteri Terungkap', 'konten' => 'Akhirnya kebenaran tentang apa yang terjadi di rumah itu diungkapkan dengan harga yang mahal.']
                ]
            ],
            6 => [
                'judul' => 'Mystery Novel',
                'pengarang' => 'Emma Watson',
                'penerbit' => 'Penguin Books',
                'tahun_terbit' => 2023,
                'kategori' => 'Mystery',
                'rating' => 4.8,
                'deskripsi' => 'Novel misteri menarik dengan karakter mendalam dan plot penuh kejutan yang membuat pembaca terpukau.',
                'chapters' => [
                    1 => ['judul' => 'Bab 1: Pembunuhan di Mansion', 'konten' => 'Detektif Maya Clarke tiba di mansion Gothic ketika seorang wanita kaya ditemukan meninggal dengan cara misterius.'],
                    2 => ['judul' => 'Bab 2: Rahasia Keluarga', 'konten' => 'Setiap anggota keluarga memiliki rahasia yang bisa menjadi motif pembunuhan dalam kasus ini.'],
                    3 => ['judul' => 'Bab 3: Pengungkapan', 'konten' => 'Identitas pelaku membawa kejutan luar biasa yang mengubah pemahaman Maya tentang kasus.'],
                    4 => ['judul' => 'Bab 4: Keadilan Tercapai', 'konten' => 'Misteri terpecahkan, mengungkap kebenaran yang telah lama tersembunyi dalam keluarga itu.']
                ]
            ],
            7 => [
                'judul' => 'Love Story',
                'pengarang' => 'Jane Austen',
                'penerbit' => 'Vintage Classics',
                'tahun_terbit' => 2023,
                'kategori' => 'Romance',
                'rating' => 4.2,
                'deskripsi' => 'Cerita cinta klasik yang menyentuh hati tentang dua orang dalam perjalanan menuju kebahagiaan sejati.',
                'chapters' => [
                    1 => ['judul' => 'Bab 1: Pertemuan Takdir', 'konten' => 'Elizabeth dan Darcy bertemu dalam keadaan yang tidak menyenangkan, namun takdir memiliki rencana lain untuk mereka.'],
                    2 => ['judul' => 'Bab 2: Perubahan Hati', 'konten' => 'Melalui percakapan dan saling memahami, keduanya menyadari ada sesuatu yang istimewa di antara mereka.'],
                    3 => ['judul' => 'Bab 3: Pilihan Cinta', 'konten' => 'Menghadapi tantangan dari keluarga dan masyarakat, mereka memilih untuk mengikuti hati mereka.'],
                    4 => ['judul' => 'Bab 4: Selamanya Dimulai', 'konten' => 'Perjalanan bersama membawa mereka memahami makna sejati dari cinta dan komitmen seumur hidup.']
                ]
            ],
            8 => [
                'judul' => 'Fantasy Quest',
                'pengarang' => 'J.R.R. Tolkien',
                'penerbit' => 'HarperCollins',
                'tahun_terbit' => 2023,
                'kategori' => 'Fantasy',
                'rating' => 4.6,
                'deskripsi' => 'Petualangan epik dalam dunia fantasi dengan keajaiban, makhluk legendaris, dan pertempuran antara kebaikan dan keburukan.',
                'chapters' => [
                    1 => ['judul' => 'Bab 1: Perlengkapan Prajurit', 'konten' => 'Seorang pemuda desa dipilih oleh takdir untuk perjalanan yang akan mengubah nasib dunia selamanya.'],
                    2 => ['judul' => 'Bab 2: Perhimpunan Pahlawan', 'konten' => 'Mengumpulkan sekutu dari berbagai bangsa dan ras untuk menghadapi ancaman kegelapan yang datang.'],
                    3 => ['judul' => 'Bab 3: Menara Kegelapan', 'konten' => 'Mendaki menara musuh untuk mengambil kembali apa yang dicuri dan menyelamatkan dunia dari kehancuran.'],
                    4 => ['judul' => 'Bab 4: Cahaya Baru', 'konten' => 'Kemenangan diraih dengan pengorbanan, membawa era baru penuh dengan kedamaian dan harapan.']
                ]
            ]
        ];
    }
}
