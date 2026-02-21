<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Buku;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing chapters
        Chapter::truncate();

        // Lovers By The Sea (ID 1)
        $chapters_1 = [
            1 => 'Ombak pantai malam itu bergulung-gulung dengan lembut, membawa bau garam dan kenangan yang mendalam. Aku duduk di atas pasir putih, mengadahkan wajah ke langit berbintang yang mempesona. Dingin malam membuat aku menggigit bibir, mencoba untuk tetap tegar. Sebelumnya aku tidak pernah percaya pada takdir, namun semua berubah dalam sekejap mata. Suara tawa yang indah dan merdu membuat segalanya berubah selamanya. Seorang gadis dengan rambut panjang berjalan di tepi pantai, membawa lilin dalam genggaman tangan yang halus. Cahaya lilin berkobar-kobar melawan angin malam, menciptakan bayangan yang bergerak-gerak. Dia menghampiriku tanpa mengatakan apapun, hanya duduk di sebelahku dengan tenang. Langit berbintang mencerminkan cahaya matanya yang bercahaya. Dalam keheningan yang indah itu, kami mulai memahami satu sama lain tanpa perlu kata-kata.',
            2 => 'Seminggu telah berlalu sejak aku bertemu Sinta di pantai. Aku terus mencari alasan untuk kembali, berharap bisa bertemu lagi dengan gadis yang telah mengubah hidupku selamanya. Setiap malam aku datang lebih awal ke pantai, menunggu dengan gelisah sambil memandangi horizon yang biru. Pekerjaan di kantor menjadi membosankan, pikiran aku selalu terbang ke pantai itu. Rekan kerjaku mulai menyadari perubahan dalam diriku, namun aku tidak peduli. Yang terpenting hanya satu: apakah aku akan melihatnya lagi? Hari ketujuh tiba dengan gelisah yang tak terbendung. Aku berlari ke pantai ketika matahari mulai tenggelam, denyut jantung berdegup kencang di dalam dada. Dan maka kulihat sosok yang familiar, berdiri sendirian di tepi pantai dengan pakaian putih yang bergerak tertiup angin. Matanya bertemu dengan mataku, dan dalam sekejap kami memahami semuanya tanpa perlu bicara.',
            3 => 'Bulan demi bulan berlalu dalam keindahan yang sempurna. Kami merancang masa depan bersama, bermimpi tentang rumah kecil di tepi pantai yang tenang. Setiap hari adalah petualangan baru bersama orang yang aku cintai. Sinta mengajarkan aku untuk tersenyum lebih, melihat dunia dengan mata yang penuh harapan. Namun kebahagiaan tidak pernah datang tanpa harga. Keluarganya datang suatu hari dengan wajah masam dan niat yang jelas. Mereka tidak menyetujui hubungan kami karena latar belakang yang berbeda. Orang tua Sinta adalah pengusaha kaya yang mengharapkan putri mereka menikah dengan pria dari kalangan yang sama. Sementara aku hanya seorang guru biasa dengan gaji pas-pasan.',
            4 => 'Akhirnya Sinta membuat pilihan yang berani, sebuah keputusan yang akan mengubah hidupnya selamanya. Dia memilih cinta kami daripada kemewahan dan status sosial. Dengan surat terakhir kepada orang tuanya, kami meninggalkan kota bersama dan memulai hidup baru yang sederhana namun penuh makna dan kebahagiaan. Kami pindah ke sebuah desa kecil di tepi pantai, tempat kami pertama kali bertemu.',
        ];

        foreach ($chapters_1 as $pageNum => $content) {
            Chapter::create([
                'buku_id' => 1,
                'page_number' => $pageNum,
                'content' => $content,
            ]);
        }

        // Last Trip (ID 2)
        $chapters_2 = [
            1 => 'Pesawat telah mendarat di bandara yang sama dua puluh tahun yang lalu. Semua kenangan kembali saat aku melangkah keluar dari pintu pesawat. Udara yang aku hirup terasa sama seperti dulu, meski sudah dua dekade berlalu. Bandara ini telah berubah banyak, namun suasana yang kutangkap tetap familiar. Aku mengambil tas kecilku dan berjalan menuju area kedatangan dengan langkah yang berat. Hati aku berdenyut cemas, penuh dengan emosi yang campur aduk. Ini adalah perjalanan terakhir sebelum aku menutup halaman lama kehidupanku dan memulai yang baru di negara yang jauh.',
            2 => 'Rumah tua tempat aku tumbuh besar masih berdiri dengan keindahan yang sama di jalan Merdeka. Cat putihnya mulai pudar, namun desainnya tetap elegan seperti yang aku ingat. Aku berdiri di depan gerbang besi tua, tangan gemetar saat aku menyentuh gagang pintu. Tidak ada yang seperti dulu, namun semuanya masih terasa seperti kemarin. Pohon mangga besar di halaman depan masih tetap kokoh, memberikan keteduhan yang sama. Aku duduk di bawah pohon itu, teringat saat-saat aku bermain sepak bola dengan ayah di halaman ini.',
            3 => 'Aku bertemu dengan teman-teman lama di kafe tempat kami sering berkumpul dulu. Mereka masih mengenalku meski wajah mereka sudah berubah, dibentuk oleh garis-garis kehidupan yang telah berlalu. Rino kini memiliki tiga anak dan menjalankan bisnis konstruksi yang sukses. Sinta sudah menikah dengan seorang dokter dan memiliki dua anak. Budi menjadi manager di perusahaan multinasional. Mereka semua telah memilih jalan mereka, membangun kehidupan mereka sendiri di kota ini.',
            4 => 'Ketika pesawat lepas landas, aku meninggalkan masa lalu dan siap untuk kehidupan yang baru. Aku duduk di kursi kelas bisnis, memandangi tanah kelahiranku yang semakin mengecil di bawah. Hati aku terasa lega dan sedih secara bersamaan. Lega karena aku akhirnya melangkah maju, meninggalkan kenangan yang telah lama membelit hati. Sedih karena aku meninggalkan orang-orang yang aku cintai, rumah yang penuh dengan cerita, dan pohon mangga yang telah melihat aku tumbuh besar.',
        ];

        foreach ($chapters_2 as $pageNum => $content) {
            Chapter::create([
                'buku_id' => 2,
                'page_number' => $pageNum,
                'content' => $content,
            ]);
        }

        // UTBK SNBT 2028 (ID 3)
        $chapters_3 = [
            1 => 'UTBK (Ujian Tulis Berbasis Komputer) adalah ujian standar yang menentukan masa depan calon mahasiswa di Indonesia. Ujian ini dirancang untuk mengukur kemampuan akademik dan potensi mahasiswa dalam menjalani pendidikan tinggi. Memahami struktur dan format UTBK adalah langkah pertama menuju kesuksesan. UTBK terdiri dari beberapa tes: Tes Potensi Skolastik (TPS), Literasi Indonesia, Literasi Inggris, dan Penalaran Matematika. Setiap tes memiliki karakteristik unik dan memerlukan strategi khusus. Dengan pemahaman yang mendalam tentang format ujian, kamu dapat merencanakan persiapan yang lebih efektif dan terarah.',
            2 => 'Persiapan UTBK yang baik memerlukan perencanaan matang dan disiplin tinggi dalam mengeksekusinya. Langkah pertama adalah membuat jadwal belajar yang realistis dan konsisten. Jangan mencoba mempelajari semua materi dalam waktu singkat; sebaliknya, bagi materi menjadi bagian-bagian kecil yang dapat dipelajari secara bertahap. Tentukan target skor harian atau mingguan dan pantau perkembanganmu secara rutin. Manfaatkan berbagai sumber belajar: buku, video tutorial, aplikasi pembelajaran, dan bimbingan dari guru atau tutor.',
            3 => 'Setiap tipe soal dalam UTBK memiliki strategi berbeda untuk penyelesaiannya. Untuk soal Tes Potensi Skolastik, fokus pada membaca soal dengan cermat dan mengidentifikasi pola yang ada. Jangan terburu-buru dalam menjawab; kelak kecepatan akan datang dengan praktik. Untuk soal Literasi Indonesia dan Inggris, pembacaan pemahaman yang mendalam sangat penting. Pelajari teknik skimming dan scanning untuk membaca cepat namun tetap mengerti isi teks. Untuk Penalaran Matematika, pahami konsep dasar dan jangan hanya mengandalkan rumus.',
            4 => 'Kesiapan mental sama pentingnya dengan kesiapan akademik saat menghadapi UTBK. Beberapa hari sebelum ujian, sudah jangan lagi mempelajari materi baru; sebaiknya review materi yang sudah dikuasai dan rest yang cukup. Di hari ujian, bangun lebih awal, sarapan bergizi, dan tiba di lokasi ujian lebih awal. Tetap tenang dan ikuti instruksi pengawas dengan baik. Ingatlah bahwa kegugupan adalah normal dan semua peserta ujian merasakan hal yang sama.',
        ];

        foreach ($chapters_3 as $pageNum => $content) {
            Chapter::create([
                'buku_id' => 3,
                'page_number' => $pageNum,
                'content' => $content,
            ]);
        }

        $this->command->info('✅ Chapter seeder completed! 12 chapters inserted (3 books × 4 chapters each)');
    }
}
