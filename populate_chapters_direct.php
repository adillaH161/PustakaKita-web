<?php
// Direct database insertion dari BookStories data
$conn = new mysqli('127.0.0.1', 'root', '', 'perpus_db');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

echo "╔════════════════════════════════════════════════════════╗\n";
echo "║  POPULATE CHAPTERS DARI BOOK STORIES                  ║\n";
echo "╚════════════════════════════════════════════════════════╝\n\n";

$storiesData = [
    1 => [
        'judul' => 'Lovers by the Sea',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Pertemuan', 'konten' => 'Pada suatu sore yang indah di tepi pantai, aku bertemu dengannya. Sinta adalah seorang gadis cantik dengan senyum yang mempesona. Kami tiba-tiba saling berpandangan, dan seakan-akan waktu berhenti sejenak. Dia memiliki mata yang begitu dalam dan jiwa yang terasa familiar, seolah-olah kami pernah bertemu di suatu tempat sebelum kehidupan ini. Kami duduk bersama di sebuah bangku tua yang menghadap ke laut, dan mulai berbicara tentang impian, kekhawatiran, dan harapan. Malam semakin larut, namun kami tetap bersama, tidak ingin saat itu berakhir.'],
            2 => ['judul' => 'Bab 2: Cinta yang Tumbuh', 'konten' => 'Hari demi hari berlalu, dan perasaanku semakin kuat. Aku tidak bisa berhenti memikirkan Sinta, tentang caranya tertawa, tentang cara dia berbicara dengan penuh empati tentang orang-orang yang menderita. Kami mulai menghabiskan waktu bersama setiap hari, dan setiap momen bersama dirinya terasa seperti sebuah hadiah. Kami berbagi buku favorit, berbagi makanan, berbagi mimpi. Aku tahu bahwa aku jatuh cinta, dan dari tatapannya, aku tahu bahwa dia juga merasakan hal yang sama. Cinta itu tumbuh dalam diam-diam, namun berkembang dengan kuat, seperti pohon yang akarnya semakin dalam ke dalam tanah.'],
            3 => ['judul' => 'Bab 3: Tantangan Cinta', 'konten' => 'Kebahagiaan kami berlangsung beberapa bulan, membawa banyak harapan. Namun kebahagiaan tidak pernah datang tanpa harga. Keluarganya datang suatu hari dengan wajah masam dan niat yang jelas. Mereka tidak menyetujui hubungan kami karena latar belakang yang berbeda. Orang tua Sinta adalah pengusaha kaya yang mengharapkan putri mereka menikah dengan pria dari kalangan yang sama. Sementara aku hanya seorang guru biasa dengan gaji pas-pasan. Mereka bahkan ingin menikahkan Sinta dengan seorang pebisnis muda yang mereka kenal. Sinta menangis di pelukanku, bercerita tentang ultimatum yang diberikan orang tuanya. Aku terdiam, merasa tidak berdaya menghadapi kekuatan keluarga yang begitu besar.'],
            4 => ['judul' => 'Bab 4: Penyelesaian', 'konten' => 'Malam yang gelap itu, kami memutuskan untuk mengikuti hati kami. Kami tahu bahwa jalan yang akan kami ambil akan sulit dan penuh dengan hambatan. Namun cinta adalah satu-satunya kenyataan yang kami percayai. Dengan keberanian yang kami temukan dalam satu sama lain, kami memutuskan untuk meninggalkan kota ini bersama. Kami tahu bahwa orang tua Sinta akan marah, namun kami berharap bahwa suatu hari nanti, mereka akan memahami bahwa cinta sejati tidak mengenal kelas atau status. Kami pergi menuju sebuah kota kecil di utara, tempat kami bisa memulai kehidupan baru, membangun rumah bersama, dan menulis cerita cinta kami sendiri.'],
        ]
    ],
    2 => [
        'judul' => 'Last Trip',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Perjalanan Pulang', 'konten' => 'Kembali ke kampung halaman setelah bertahun-tahun merantau adalah keputusan yang telah lama aku pikirkan. Rumah kecil tempatku tumbuh besar masih tetap kokoh, menunggu kedatanganku. Pohon mangga besar di halaman depan masih tetap kokoh, memberikan keteduhan yang sama. Aku duduk di bawah pohon itu, teringat saat-saat aku bermain sepak bola dengan ayah di halaman ini. Ayah sudah meninggal lima tahun yang lalu, meninggalkan kekosongan yang tidak pernah benar-benar hilang. Ibu masih tinggal di rumah ini, meski rumah terasa sepi tanpa suara tawa ayah yang hangat. Aku memasuki rumah dan menemukan ibu sedang menunggu dengan teh panas di tangan. Wajahnya bercahaya melihat aku, meski matanya bercerita tentang kesepian panjang.'],
            2 => ['judul' => 'Bab 2: Kenangan Indah', 'konten' => 'Kami duduk bersama, tidak banyak berbicara, hanya menikmati kebersamaan yang mungkin terakhir kali dalam waktu yang panjang. Ibu bercerita tentang tetangga-tetangga lama, tentang perubahan-perubahan kecil di kampung yang aku kenal. Dia juga bercerita tentang mimpi-mimpi kecilnya, tentang impiannya untuk melihat cucu sebelum dia menutup mata untuk selamanya. Aku mendengarkan dengan sepenuh hati, menyadari bahwa ini adalah salah satu hadiah terbesar, menghabiskan waktu dengan seseorang yang aku sayangi, mendengarkan cerita-cerita hidupnya. Malam turun, dan kami tetap duduk di kursi beranda, menatap bintang-bintang yang bersinar terang di timur.'],
            3 => ['judul' => 'Bab 3: Keputusan Sulit', 'konten' => 'Namun masa libur tidak bertahan lama. Pekerjaanku menunggu di kota yang jauh, dan peluang karir yang besar menghampiri. Aku harus membuat keputusan antara tinggal bersama ibu atau mengejar impian profesionalku. Ibu tahu aku harus pergi, namun matanya menunjukkan bahwa hatinya patah. Aku mencoba menjelaskan bahwa ini untuk masa depan kita, untuk keamanan finansial keluarga, namun semua kata-kata itu terasa hampa di depan kenyataan sedih ibuku. Kami menghabiskan sisa waktu bersama dengan penuh kesadaran, menyadari bahwa ini mungkin kali terakhir kita berada bersama dalam waktu yang lama.'],
            4 => ['judul' => 'Bab 4: Awal Baru', 'konten' => 'Ketika pesawat lepas landas, aku meninggalkan masa lalu dan siap untuk kehidupan yang baru. Aku duduk di kursi kelas bisnis, memandangi tanah kelahiranku yang semakin mengecil di bawah. Hati aku terasa lega dan sedih secara bersamaan. Lega karena aku akhirnya melangkah maju, meninggalkan kenangan yang telah lama membelit hati. Sedih karena aku meninggalkan orang-orang yang aku cintai, rumah yang penuh dengan cerita, dan pohon mangga yang telah melihat aku tumbuh besar. Namun aku tahu ini adalah keputusan yang tepat. Aku memerlukan ruang baru untuk tumbuh, tantangan baru untuk mengatasi diri sendiri. Di Sydney, aku akan memulai pekerjaan baru di firma arsitektur terkemuka. Aku akan tinggal di sebuah apartemen kecil dengan pemandangan opera house yang menakjubkan. Hidup akan terasa asing di awal, namun aku tahu bahwa dalam waktu, ia akan terasa seperti rumah. Saat pesawat menembus awan, aku tersenyum, memikirkan masa depan yang penuh kemungkinan. Ini bukan akhir dari cerita kami, hanya saja kami akan menulis bab berikutnya di tempat yang berbeda.'],
        ]
    ],
    3 => [
        'judul' => 'The Adventure',
        'chapters' => [
            1 => ['judul' => 'Bab 1: Petualangan Dimulai', 'konten' => 'Aku adalah seorang petualang muda yang selalu mencari adrenalin dan pengalaman baru. Dengan peta tua di tangan dan tas yang sudah lusuh di punggung, aku memulai perjalanan untuk mencari harta karun legendaris yang katanya tersembunyi di sebuah pulau tropis yang jauh. Cerita tentang harta ini telah beredar selama berabad-abad, hanya sedikit orang yang percaya bahwa itu benar-benar ada. Namun aku tidak peduli dengan skeptisisme orang lain. Keinginanku untuk menemukan harta karun itu lebih kuat dari rasa takut akan kegagalan. Aku memiliki tiga teman setia yang juga siap menghadapi segala tantangan bersama aku.'],
            2 => ['judul' => 'Bab 2: Bahaya dan Misteri', 'konten' => 'Perjalanan kami penuh dengan tantangan yang tidak terduga. Kami menghadapi badai yang ganas, lautan yang bergejolak, dan pulau-pulau penuh misteri yang menakutkan. Salah satu temanku hampir membuat kami tewas ketika dia terpeleset di tepi tebing yang curam. Kami juga bertemu dengan orang-orang aneh yang mungkin tidak bersahabat, yang misterius tentang alasan mereka berada di pulau-pulau terpencil ini. Namun kami terus maju, didorong oleh keinginan untuk mengetahui kebenaran. Setiap hari membawa pengalaman dan pembelajaran baru yang mengubah cara kami melihat dunia.'],
            3 => ['judul' => 'Bab 3: Penemuan Besar', 'konten' => 'Setelah berbulan-bulan pencarian, kami akhirnya menemukan gua yang tersembunyi di balik air terjun yang spektakuler. Di dalam gua itu, kami menemukan harta karun yang kami cari selama ini. Namun, harta karun itu tidak hanya emas dan permata. Kami juga menemukan dokumen-dokumen kuno yang menceritakan kisah peradaban yang hilang, seni yang indah, dan pengetahuan yang telah terlupakan. Ini lebih berharga daripada emas. Kami menyadari bahwa petualangan kami tidak hanya tentang mencari kekayaan materi, tetapi juga tentang menemukan pengetahuan dan pemahaman yang lebih dalam tentang dunia.'],
            4 => ['judul' => 'Bab 4: Warisan Abadi', 'konten' => 'Kami kembali dari petualangan kami dengan cerita yang luar biasa dan koleksi artefak bersejarah yang penting. Dokumen-dokumen itu kami serahkan kepada museum untuk diteliti dan dipelajari oleh generasi mendatang. Tidak semua orang dapat mengerti atau menghargai apa yang kami lakukan, tetapi kami tidak peduli. Kami tahu dalam hati kami bahwa kami telah membuat perbedaan, bahwa kami telah menyelamatkan bagian dari sejarah manusia yang hampir hilang selamanya. Petualangan kami telah mengubah kami, membuat kami lebih bijak, lebih berani, dan lebih menghargai kehidupan. Aku tahu bahwa ini tidak akan menjadi petualangan terakhir. Dunia masih penuh dengan misteri dan keajaiban yang menunggu untuk ditemukan.'],
        ]
    ],
];

// Delete existing chapters first
$conn->query("DELETE FROM chapters");

echo "📚 Inserting book chapters...\n\n";

$totalInserted = 0;
foreach ($storiesData as $bookId => $storyData) {
    $pageNumber = 1;
    foreach ($storyData['chapters'] as $chapNumber => $chapter) {
        $content = $conn->real_escape_string($chapter['konten']);
        
        $sql = "INSERT INTO chapters (buku_id, page_number, content, created_at, updated_at) 
                VALUES ($bookId, $pageNumber, '$content', NOW(), NOW())";
        
        if ($conn->query($sql)) {
            $totalInserted++;
        } else {
            echo "❌ Error inserting chapter: " . $conn->error . "\n";
        }
        $pageNumber++;
    }
    
    echo "✅ Buku ID $bookId: " . $storyData['judul'] . " (" . count($storyData['chapters']) . " chapters)\n";
}

echo "\n" . str_repeat("═", 56) . "\n";
echo "✅ Total chapters inserted: $totalInserted\n";

// Verify
$result = $conn->query("SELECT COUNT(*) as total FROM chapters");
$row = $result->fetch_assoc();
echo "✅ Database chapters count: " . $row['total'] . "\n";

echo "\n✅ CERITA SIAP DITAMPILKAN SAAT USER MEMBACA BUKU!\n";
echo "✅ Hard Refresh browser untuk melihat cerita\n";

$conn->close();
