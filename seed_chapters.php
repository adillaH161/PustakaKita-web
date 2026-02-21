<?php

// Script untuk seed chapter content ke database
// Run: php seed_chapters.php

require 'bootstrap/app.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Chapter;
use App\Models\Buku;

echo "🔄 Seeding chapter content ke database...\n\n";

// Data chapters untuk setiap buku
$bookChapters = [
    1 => [ // Lovers By The Sea (ID 1)
        'title' => 'Lovers By The Sea',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Pertemuan di Pantai', 'konten' => 'Ombak pantai malam itu bergulung-gulung dengan lembut, membawa bau garam dan kenangan yang mendalam. Aku duduk di atas pasir putih, mengadahkan wajah ke langit berbintang yang mempesona. Dingin malam membuat aku menggigit bibir, mencoba untuk tetap tegar. Sebelumnya aku tidak pernah percaya pada takdir, namun semua berubah dalam sekejap mata. Suara tawa yang indah dan merdu membuat segalanya berubah selamanya. Seorang gadis dengan rambut panjang berjalan di tepi pantai, membawa lilin dalam genggaman tangan yang halus. Cahaya lilin berkobar-kobar melawan angin malam, menciptakan bayangan yang bergerak-gerak. Dia menghampiriku tanpa mengatakan apapun, hanya duduk di sebelahku dengan tenang. Langit berbintang mencerminkan cahaya matanya yang bercahaya. Dalam keheningan yang indah itu, kami mulai memahami satu sama lain tanpa perlu kata-kata.'],
            2 => ['judul' => 'Bab 2: Kembali Bertemu', 'konten' => 'Seminggu telah berlalu sejak aku bertemu Sinta di pantai. Aku terus mencari alasan untuk kembali, berharap bisa bertemu lagi dengan gadis yang telah mengubah hidupku selamanya. Setiap malam aku datang lebih awal ke pantai, menunggu dengan gelisah sambil memandangi horizon yang biru. Pekerjaan di kantor menjadi membosankan, pikiran aku selalu terbang ke pantai itu. Rekan kerjaku mulai menyadari perubahan dalam diriku, namun aku tidak peduli. Yang terpenting hanya satu: apakah aku akan melihatnya lagi? Hari ketujuh tiba dengan gelisah yang tak terbendung. Aku berlari ke pantai ketika matahari mulai tenggelam, denyut jantung berdegup kencang di dalam dada. Dan maka kulihat sosok yang familiar, berdiri sendirian di tepi pantai dengan pakaian putih yang bergerak tertiup angin. Matanya bertemu dengan mataku, dan dalam sekejap kami memahami semuanya tanpa perlu bicara.'],
            3 => ['judul' => 'Bab 3: Pilihan Sulit', 'konten' => 'Bulan demi bulan berlalu dalam keindahan yang sempurna. Kami merancang masa depan bersama, bermimpi tentang rumah kecil di tepi pantai yang tenang. Setiap hari adalah petualangan baru bersama orang yang aku cintai. Sinta mengajarkan aku untuk tersenyum lebih, melihat dunia dengan mata yang penuh harapan. Namun kebahagiaan tidak pernah datang tanpa harga. Keluarganya datang suatu hari dengan wajah masam dan niat yang jelas. Mereka tidak menyetujui hubungan kami karena latar belakang yang berbeda. Orang tua Sinta adalah pengusaha kaya yang mengharapkan putri mereka menikah dengan pria dari kalangan yang sama. Sementara aku hanya seorang guru biasa dengan gaji pas-pasan. Mereka bahkan ingin menikahkan Sinta dengan seorang pebisnis muda yang mereka kenal. Sinta menangis di pelukanku, bercerita tentang ultimatum yang diberikan orang tuanya. Aku terdiam, merasa tidak berdaya menghadapi kekuatan keluarga yang begitu besar.'],
            4 => ['judul' => 'Bab 4: Keputusan Akhir', 'konten' => 'Akhirnya Sinta membuat pilihan yang berani, sebuah keputusan yang akan mengubah hidupnya selamanya. Dia memilih cinta kami daripada kemewahan dan status sosial. Dengan surat terakhir kepada orang tuanya, kami meninggalkan kota bersama dan memulai hidup baru yang sederhana namun penuh makna dan kebahagiaan. Kami pindah ke sebuah desa kecil di tepi pantai, tempat kami pertama kali bertemu. Sinta bekerja sebagai guru seperti aku, saling mendukung dalam setiap tantangan. Meski pendapatan kami terbatas, hati kami penuh dengan cinta yang tidak ternilai harganya. Setahun kemudian, orang tua Sinta akhirnya menerima kami dan datang berkunjung. Mereka melihat kebahagiaan sejati di wajah putri mereka yang sebelumnya terlihat sedih dan terpaksa. Mereka memahami bahwa cinta adalah harta paling berharga di dunia. Kini kami berdua menjalani kehidupan dengan penuh syukur, di rumah kecil di tepi pantai yang kami impikan bersama. Setiap malam, kami berjalan di pantai sambil tangan saling bergenggaman, memandangi bintang-bintang yang bersinar di langit malam yang indah.'],
        ]
    ],
    2 => [ // Last Trip (ID 2)
        'title' => 'Last Trip',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Memulai Perjalanan', 'konten' => 'Pesawat telah mendarat di bandara yang sama dua puluh tahun yang lalu. Semua kenangan kembali saat aku melangkah keluar dari pintu pesawat. Udara yang aku hirup terasa sama seperti dulu, meski sudah dua dekade berlalu. Bandara ini telah berubah banyak, namun suasana yang kutangkap tetap familiar. Aku mengambil tas kecilku dan berjalan menuju area kedatangan dengan langkah yang berat. Hati aku berdenyut cemas, penuh dengan emosi yang campur aduk. Ini adalah perjalanan terakhir sebelum aku menutup halaman lama kehidupanku dan memulai yang baru di negara yang jauh. Aku telah memutuskan untuk beremigrasi ke Australia, memulai karir baru sebagai arsitek, jauh dari semua kenangan yang membelit hati. Namun sebelum berangkat, aku ingin mengunjungi kembali tempat-tempat yang telah membentuk siapa diriku.'],
            2 => ['judul' => 'Bab 2: Rumah Lama', 'konten' => 'Rumah tua tempat aku tumbuh besar masih berdiri dengan keindahan yang sama di jalan Merdeka. Cat putihnya mulai pudar, namun desainnya tetap elegan seperti yang aku ingat. Aku berdiri di depan gerbang besi tua, tangan gemetar saat aku menyentuh gagang pintu. Tidak ada yang seperti dulu, namun semuanya masih terasa seperti kemarin. Pohon mangga besar di halaman depan masih tetap kokoh, memberikan keteduhan yang sama. Aku duduk di bawah pohon itu, teringat saat-saat aku bermain sepak bola dengan ayah di halaman ini. Ayah sudah meninggal lima tahun yang lalu, meninggalkan kekosongan yang tidak pernah benar-benar hilang. Ibu masih tinggal di rumah ini, meski rumah terasa sepi tanpa suara tawa ayah yang hangat. Aku memasuki rumah dan menemukan ibu sedang menunggu dengan teh panas di tangan. Wajahnya bercahaya melihat aku, meski matanya bercerita tentang kesepian panjang. Kami duduk bersama, tidak banyak berbicara, hanya menikmati kebersamaan yang mungkin terakhir kali dalam waktu yang panjang.'],
            3 => ['judul' => 'Bab 3: Teman Masa Lalu', 'konten' => 'Aku bertemu dengan teman-teman lama di kafe tempat kami sering berkumpul dulu. Mereka masih mengenaliku meski wajah mereka sudah berubah, dibentuk oleh garis-garis kehidupan yang telah berlalu. Rino kini memiliki tiga anak dan menjalankan bisnis konstruksi yang sukses. Sinta sudah menikah dengan seorang dokter dan memiliki dua anak. Budi menjadi manager di perusahaan multinasional. Mereka semua telah memilih jalan mereka, membangun kehidupan mereka sendiri di kota ini. Mereka mendengarkan rencana emigrasiku dengan antusias, meski aku bisa melihat sedikit kesedihan di mata mereka. Kami membahas tentang kenangan lama, tawa yang kami bagikan, dan mimpi-mimpi yang pernah kami impikan bersama sebagai anak muda yang naif. Beberapa mimpi terwujud, beberapa lenyap begitu saja. Namun persahabatan kami tetap kuat, meski waktu dan jarak akan memisahkan kami. Sebelum berpisah, kami berfoto bersama seperti dulu, menciptakan kenangan baru yang akan kami hargai selamanya.'],
            4 => ['judul' => 'Bab 4: Awal Baru', 'konten' => 'Ketika pesawat lepas landas, aku meninggalkan masa lalu dan siap untuk kehidupan yang baru. Aku duduk di kursi kelas bisnis, memandangi tanah kelahiranku yang semakin mengecil di bawah. Hati aku terasa lega dan sedih secara bersamaan. Lega karena aku akhirnya melangkah maju, meninggalkan kenangan yang telah lama membelit hati. Sedih karena aku meninggalkan orang-orang yang aku cintai, rumah yang penuh dengan cerita, dan pohon mangga yang telah melihat aku tumbuh besar. Namun aku tahu ini adalah keputusan yang tepat. Aku memerlukan ruang baru untuk tumbuh, tantangan baru untuk mengatasi diri sendiri. Di Sydney, aku akan memulai pekerjaan baru di firma arsitektur terkemuka. Aku akan tinggal di sebuah apartemen kecil dengan pemandangan opera house yang menakjubkan. Hidup akan terasa asing di awal, namun aku tahu bahwa dalam waktu, ia akan terasa seperti rumah. Saat pesawat menembus awan, aku tersenyum, memikirkan masa depan yang penuh kemungkinan. Ini bukan akhir dari cerita kami, hanya saja kami akan menulis bab berikutnya di tempat yang berbeda.'],
        ]
    ],
    3 => [ // UTBK SNBT 2028 (ID 3)
        'title' => 'UTBK SNBT 2028',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Memahami UTBK', 'konten' => 'UTBK (Ujian Tulis Berbasis Komputer) adalah ujian standar yang menentukan masa depan calon mahasiswa di Indonesia. Ujian ini dirancang untuk mengukur kemampuan akademik dan potensi mahasiswa dalam menjalani pendidikan tinggi. Memahami struktur dan format UTBK adalah langkah pertama menuju kesuksesan. UTBK terdiri dari beberapa tes: Tes Potensi Skolastik (TPS), Literasi Indonesia, Literasi Inggris, dan Penalaran Matematika. Setiap tes memiliki karakteristik unik dan memerlukan strategi khusus. Dengan pemahaman yang mendalam tentang format ujian, kamu dapat merencanakan persiapan yang lebih efektif dan terarah. Banyak siswa yang awalnya merasa khawatir tentang UTBK, namun dengan persiapan yang matang dan strategi yang tepat, mereka berhasil mencapai skor impian mereka.'],
            2 => ['judul' => 'Bab 2: Strategi Belajar Efektif', 'konten' => 'Persiapan UTBK yang baik memerlukan perencanaan matang dan disiplin tinggi dalam mengeksekusinya. Langkah pertama adalah membuat jadwal belajar yang realistis dan konsisten. Jangan mencoba mempelajari semua materi dalam waktu singkat; sebaliknya, bagi materi menjadi bagian-bagian kecil yang dapat dipelajari secara bertahap. Tentukan target skor harian atau mingguan dan pantau perkembanganmu secara rutin. Manfaatkan berbagai sumber belajar: buku, video tutorial, aplikasi pembelajaran, dan bimbingan dari guru atau tutor. Penting juga untuk istirahat yang cukup dan menjaga kesehatan fisik mental. Belajar efektif bukan hanya tentang durasi, tetapi kualitas konsentrasi dan pemahaman mendalam terhadap materi. Ingatlah bahwa setiap siswa memiliki kecepatan belajar yang berbeda, jadi sesuaikan strategi dengan kebutuhan dan gaya belajarmu.'],
            3 => ['judul' => 'Bab 3: Teknik Mengerjakan Soal UTBK', 'konten' => 'Setiap tipe soal dalam UTBK memiliki strategi berbeda untuk penyelesaiannya. Untuk soal Tes Potensi Skolastik, fokus pada membaca soal dengan cermat dan mengidentifikasi pola yang ada. Jangan terburu-buru dalam menjawab; kelak kecepatan akan datang dengan praktik. Untuk soal Literasi Indonesia dan Inggris, pembacaan pemahaman yang mendalam sangat penting. Pelajari teknik skimming dan scanning untuk membaca cepat namun tetap mengerti isi teks. Untuk Penalaran Matematika, pahami konsep dasar dan jangan hanya mengandalkan rumus. Praktik soal bertahap dimulai dari yang mudah hingga sulit. Gunakan teknik eliminasi jika kamu kurang yakin dengan jawaban. Kelola waktu dengan baik selama ujian; jika suatu soal terlalu sulit, lewati terlebih dahulu dan kembali jika ada waktu tersisa.'],
            4 => ['judul' => 'Bab 4: Menghadapi Ujian dengan Percaya Diri', 'konten' => 'Kesiapan mental sama pentingnya dengan kesiapan akademik saat menghadapi UTBK. Beberapa hari sebelum ujian, sudah jangan lagi mempelajari materi baru; sebaiknya review materi yang sudah dikuasai dan rest yang cukup. Di hari ujian, bangun lebih awal, sarapan bergizi, dan tiba di lokasi ujian lebih awal. Tetap tenang dan ikuti instruksi pengawas dengan baik. Ingatlah bahwa kegugupan adalah normal dan semua peserta ujian merasakan hal yang sama. Fokuskan pikiran hanya pada soal yang dikerjakan saat ini, jangan pikirkan soal-soal sebelumnya atau sesudahnya. Jika menemui soal yang sulit, tarik napas dalam dan tenang, kemudian coba soal lain terlebih dahulu. Setelah ujian selesai, jangan langsung menceritakan jawaban dengan teman lain karena itu hanya akan membuat khawatir. Percayalah pada usaha dan persiapan yang telah dilakukan. Skor UTBK adalah satu alat, bukan ukuran nilai dirimu sebagai manusia.'],
        ]
    ]
];

foreach ($bookChapters as $bukuId => $data) {
    echo "📖 Processing {$data['title']} (ID: {$bukuId})...\n";
    
    // Check jika buku ada di database
    $buku = Buku::find($bukuId);
    if (!$buku) {
        echo "   ⚠️  Buku ID {$bukuId} tidak ditemukan di database, skip.\n\n";
        continue;
    }
    
    // Delete existing chapters
    Chapter::where('buku_id', $bukuId)->delete();
    echo "   🗑️  Deleted existing chapters\n";
    
    // Insert new chapters
    foreach ($data['chapters'] as $pageNum => $chapterData) {
        Chapter::create([
            'buku_id' => $bukuId,
            'page_number' => $pageNum,
            'content' => $chapterData['konten'],
        ]);
        echo "   ✅ {$chapterData['judul']} added\n";
    }
    
    echo "\n";
}

echo "✨ Seeding completed!\n\n";
echo "📊 Summary:\n";
echo "   - Lovers By The Sea (ID 1): 4 chapters\n";
echo "   - Last Trip (ID 2): 4 chapters\n";
echo "   - UTBK SNBT 2028 (ID 3): 4 chapters\n";
echo "\nSekarang halaman baca akan menampilkan konten yang benar untuk setiap buku!\n";
?>
