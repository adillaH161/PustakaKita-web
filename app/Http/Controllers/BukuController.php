<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Ulasan;
use App\Models\LikeUlasan;
use App\Models\Peminjaman;
use App\Models\RiwayatBaca;
use App\Data\BookStories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    // Data buku dummy
    private $bukuData = [
        1 => [
            'id' => 1,
            'judul' => 'Lovers By The Sea',
            'penulis' => 'Adillazhi',
            'rating' => 4.5,
            'views' => 2100,
            'image' => 'images/buku2.jpeg',
            'cover' => 'buku2.jpeg',
            'sinopsis' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
            'deskripsi' => 'Sebuah cerita romantis yang mengisahkan dua orang yang bertemu di tepi pantai. Mereka saling jatuh cinta namun memiliki latar belakang yang berbeda. Kisah ini mengeksplorasi tentang cinta sejati, pengorbanan, dan pilihan hidup yang sulit.',
            'kategori' => 'Romance'
        ],
        2 => [
            'id' => 2,
            'judul' => 'Last Trip',
            'penulis' => 'Anthony',
            'rating' => 5.0,
            'views' => 3500,
            'image' => 'images/buku3.jpeg',
            'cover' => 'buku3.jpeg',
            'sinopsis' => 'Perjalanan terakhir seorang pria sebelum memulai kehidupan baru. Dia mengunjungi tempat-tempat kenangan untuk mengatasi masa lalunya. Dalam perjalanan ini, dia menemukan makna hidup yang sebenarnya dan kesadaran akan pentingnya keluarga.',
            'deskripsi' => 'Perjalanan terakhir seorang pria sebelum memulai kehidupan baru. Dia mengunjungi tempat-tempat kenangan untuk mengatasi masa lalunya. Dalam perjalanan ini, dia menemukan makna hidup yang sebenarnya dan kesadaran akan pentingnya keluarga.',
            'kategori' => 'Adventure'
        ],
        3 => [
            'id' => 3,
            'judul' => 'UTBK SNBT 2028',
            'penulis' => 'Hendra B',
            'rating' => 3.5,
            'views' => 1800,
            'image' => 'images/buku4.jpeg',
            'cover' => 'buku4.jpeg',
            'sinopsis' => 'Panduan lengkap persiapan UTBK SNBT 2028. Buku ini berisi strategi belajar yang efektif, kumpulan soal, dan pembahasan lengkap. Cocok untuk siswa yang ingin meraih skor maksimal dalam ujian masuk perguruan tinggi.',
            'deskripsi' => 'Panduan lengkap persiapan UTBK SNBT 2028. Buku ini berisi strategi belajar yang efektif, kumpulan soal, dan pembahasan lengkap. Cocok untuk siswa yang ingin meraih skor maksimal dalam ujian masuk perguruan tinggi.',
            'kategori' => 'Education'
        ],
        4 => [
            'id' => 4,
            'judul' => 'The Adventure',
            'penulis' => 'Sarah King',
            'rating' => 4.5,
            'views' => 5200,
            'image' => 'images/buku4.jpeg',
            'cover' => 'buku4.jpeg',
            'sinopsis' => 'Petualangan seorang pemuda yang mencari harta karun tersembunyi di pulau-pulau eksotis. Dengan teman-temannya, dia menghadapi berbagai rintangan dan rahasia gelap. Cerita penuh aksi, misteri, dan persahabatan sejati.',
            'deskripsi' => 'Petualangan seorang pemuda yang mencari harta karun tersembunyi di pulau-pulau eksotis. Dengan teman-temannya, dia menghadapi berbagai rintangan dan rahasia gelap. Cerita penuh aksi, misteri, dan persahabatan sejati.',
            'kategori' => 'Adventure'
        ],
        5 => [
            'id' => 5,
            'judul' => 'Horror Stories',
            'penulis' => 'Mystery Writer',
            'rating' => 4.0,
            'views' => 2300,
            'image' => 'images/buku1.jpeg',
            'cover' => 'buku1.jpeg',
            'sinopsis' => 'Kumpulan cerita horor yang menggugah jiwa dan pikiran. Setiap cerita menghadirkan ketakutan yang berbeda dan ending yang tidak terduga. Sempurna untuk para pecinta genre horor yang mencari pengalaman mendebarkan.',
            'deskripsi' => 'Kumpulan cerita horor yang menggugah jiwa dan pikiran. Setiap cerita menghadirkan ketakutan yang berbeda dan ending yang tidak terduga. Sempurna untuk para pecinta genre horor yang mencari pengalaman mendebarkan.',
            'kategori' => 'Horror'
        ],
        6 => [
            'id' => 6,
            'judul' => 'Mystery Novel',
            'penulis' => 'Emma Watson',
            'rating' => 4.8,
            'views' => 4100,
            'image' => 'images/buku1.jpeg',
            'cover' => 'buku1.jpeg',
            'sinopsis' => 'Sebuah novel misteri yang menarik dengan karakter yang mendalam dan plot yang penuh kejutan. Pembaca akan dibawa dalam petualangan pemecahan misteri yang kompleks dan mendebarkan.',
            'deskripsi' => 'Sebuah novel misteri yang menarik dengan karakter yang mendalam dan plot yang penuh kejutan. Pembaca akan dibawa dalam petualangan pemecahan misteri yang kompleks dan mendebarkan.',
            'kategori' => 'Mystery'
        ],
        7 => [
            'id' => 7,
            'judul' => 'Love Story',
            'penulis' => 'Jane Austen',
            'rating' => 4.2,
            'views' => 1950,
            'image' => 'images/buku2.jpeg',
            'cover' => 'buku2.jpeg',
            'sinopsis' => 'Sebuah cerita cinta klasik yang menyentuh hati. Kisah tentang perjalanan dua orang menuju kebahagiaan yang penuh dengan tantangan dan pembelajaran tentang cinta sejati.',
            'deskripsi' => 'Sebuah cerita cinta klasik yang menyentuh hati. Kisah tentang perjalanan dua orang menuju kebahagiaan yang penuh dengan tantangan dan pembelajaran tentang cinta sejati.',
            'kategori' => 'Romance'
        ],
        8 => [
            'id' => 8,
            'judul' => 'Fantasy Quest',
            'penulis' => 'J.R.R. Tolkien',
            'rating' => 4.6,
            'views' => 3200,
            'image' => 'images/buku3.jpeg',
            'cover' => 'buku3.jpeg',
            'sinopsis' => 'Petualangan epik dalam dunia fantasi yang penuh keajaiban, makhluk legendaris, dan pertempuran antara kebaikan dan keburukan. Sebuah perjalanan yang akan mengubah nasib dunia.',
            'deskripsi' => 'Petualangan epik dalam dunia fantasi yang penuh keajaiban, makhluk legendaris, dan pertempuran antara kebaikan dan keburukan. Sebuah perjalanan yang akan mengubah nasib dunia.',
            'kategori' => 'Fantasy'
        ]
    ];

    public function detail($id)
    {
        $stories = BookStories::getStories();
        
        // PRIORITY 1: Try to fetch from database FIRST (for real books)
        if ($bukuModel = Buku::with('kategori')->find($id)) {
            // Convert Eloquent model to array
            $coverImage = $bukuModel->cover ? asset('storage/buku/' . $bukuModel->cover) : asset('images/default-book.jpg');
            
            // Calculate average rating from reviews
            $averageRating = Ulasan::where('buku_id', $id)
                ->where('parent_id', null)
                ->whereHas('user', function($query) {
                    $query->where('role', 'user');
                })
                ->avg('rating') ?? 0;
            $averageRating = round($averageRating, 1);
            
            $buku = [
                'id' => $bukuModel->id,
                'judul' => $bukuModel->judul,
                'penulis' => $bukuModel->pengarang,
                'pengarang' => $bukuModel->pengarang,
                'penerbit' => $bukuModel->penerbit ?? '-',
                'tahun_terbit' => $bukuModel->tahun_terbit ?? date('Y'),
                'kategori' => $bukuModel->kategori->nama ?? 'Uncategorized',
                'sinopsis' => $bukuModel->deskripsi ?? '',
                'deskripsi' => $bukuModel->deskripsi ?? '',
                'rating' => $averageRating,
                'views' => 1500,
                'pembaca' => 342,
                'cover' => $bukuModel->cover ?? 'default-book.jpg',
                'image' => $coverImage
            ];
        }
        // PRIORITY 2: Check dummy data (for favorit, for you, etc)
        elseif (isset($this->bukuData[$id])) {
            $bookData = $this->bukuData[$id];
            $buku = [
                'id' => $bookData['id'],
                'judul' => $bookData['judul'],
                'penulis' => $bookData['penulis'],
                'pengarang' => $bookData['penulis'],
                'penerbit' => $bookData['penerbit'] ?? '-',
                'tahun_terbit' => $bookData['tahun_terbit'] ?? date('Y'),
                'kategori' => $bookData['kategori'] ?? 'Uncategorized',
                'sinopsis' => $bookData['sinopsis'] ?? $bookData['deskripsi'] ?? '',
                'deskripsi' => $bookData['deskripsi'] ?? $bookData['sinopsis'] ?? '',
                'rating' => $bookData['rating'] ?? 4.5,
                'views' => $bookData['views'] ?? 2000,
                'pembaca' => 500,
                'cover' => $bookData['cover'] ?? 'default-book.jpg',
                'image' => asset($bookData['image'] ?? 'images/default-book.jpg')
            ];
        } 
        // PRIORITY 3: Fall back to story data
        elseif (isset($stories[$id])) {
            // Fall back to story data
            $storyData = $stories[$id];
            $coverImage = asset('images/buku' . $id . '.jpeg');
            $buku = [
                'id' => $id,
                'judul' => $storyData['judul'],
                'penulis' => $storyData['pengarang'],
                'pengarang' => $storyData['pengarang'],
                'penerbit' => $storyData['penerbit'] ?? '-',
                'tahun_terbit' => $storyData['tahun_terbit'] ?? date('Y'),
                'kategori' => $storyData['kategori'] ?? 'Uncategorized',
                'sinopsis' => $storyData['deskripsi'],
                'deskripsi' => $storyData['deskripsi'],
                'rating' => $storyData['rating'] ?? 4.5,
                'views' => 2000,
                'pembaca' => 500,
                'cover' => 'buku' . $id . '.jpeg',
                'image' => $coverImage
            ];
        } else {
            abort(404, 'Buku tidak ditemukan');
        }
        
        // Get only main reviews (parent_id = null) from regular users
        $ulasan = Ulasan::where('buku_id', $id)
            ->where('parent_id', null)
            ->with('user', 'likes', 'replies.user', 'replies.likes')
            ->whereHas('user', function($query) {
                $query->where('role', 'user');
            })
            ->latest()
            ->get()
            ->map(function($u) {
                return [
                    'id' => $u->id,
                    'nama' => $u->user->name ?? 'Anonymous',
                    'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($u->user->name ?? 'Anonymous'),
                    'rating' => $u->rating,
                    'teks' => $u->teks,
                    'tanggal' => $u->created_at->diffForHumans(),
                    'likes' => $u->likes->count(),
                    'is_liked' => Auth::check() && $u->isLikedBy(Auth::id()),
                    'user_id' => $u->user_id,
                    'replies' => $u->replies->map(function($reply) {
                        return [
                            'id' => $reply->id,
                            'nama' => $reply->user->name ?? 'Anonymous',
                            'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($reply->user->name ?? 'Anonymous'),
                            'teks' => $reply->teks,
                            'tanggal' => $reply->created_at->diffForHumans(),
                            'likes' => $reply->likes->count(),
                            'is_liked' => Auth::check() && $reply->isLikedBy(Auth::id()),
                            'user_id' => $reply->user_id,
                        ];
                    })->toArray(),
                ];
            });

        // Get total count of main reviews (parent_id = null) from regular users
        $totalUlasan = Ulasan::where('buku_id', $id)
            ->where('parent_id', null)
            ->whereHas('user', function($query) {
                $query->where('role', 'user');
            })
            ->count();

        return view('buku.detail', [
            'buku' => $buku,
            'ulasan' => $ulasan,
            'totalUlasan' => $totalUlasan
        ]);
    }

    public function read($id)
    {
        $page = request('page', 1);  // Get page from query parameter
        $stories = BookStories::getStories();
        // Ensure defaults so view always receives these variables
        $chapters = [];
        $chapter = 1;
        $chapterTitle = 'Halaman 1';
        $chapterContent = '';
        $nextPages = [];
        $pageContents = [];
        $totalPages = 1;
        $totalChapters = 0;
        $buku = null;
        
        // PRIORITY 1: Check if book exists in database
        $bukuModel = Buku::with('kategori', 'chapters')->find($id);
        
        \Log::info('READ BOOK REQUEST', [
            'book_id' => $id,
            'buku_exists' => $bukuModel ? true : false,
            'chapters_count' => $bukuModel ? $bukuModel->chapters->count() : 0
        ]);
        
        if ($bukuModel && $bukuModel->chapters->count() > 0) {
            // Book has chapters in database - use those
            $buku = [
                'id' => $bukuModel->id,
                'judul' => $bukuModel->judul,
                'penulis' => $bukuModel->pengarang,
                'pengarang' => $bukuModel->pengarang,
                'penerbit' => $bukuModel->penerbit ?? '-',
                'tahun_terbit' => $bukuModel->tahun_terbit ?? date('Y'),
                'sinopsis' => $bukuModel->deskripsi ?? '',
                'deskripsi' => $bukuModel->deskripsi ?? '',
                'cover' => $bukuModel->cover ?? 'default-book.jpg',
                'image' => $bukuModel->cover ? asset('storage/buku/' . $bukuModel->cover) : asset('images/default-book.jpg'),
                'kategori' => $bukuModel->kategori->nama ?? 'Uncategorized',
            ];
            
            // Get chapters from database with proper ordering
            $chaptersCollection = $bukuModel->chapters()->orderBy('page_number', 'asc')->get();
            $totalPages = $chaptersCollection->count();
            $totalChapters = $chaptersCollection->count();
            
            // Format chapters for view
            $chapters = [];
            foreach ($chaptersCollection as $idx => $ch) {
                $chapters[$ch->page_number] = [
                    'judul' => 'Halaman ' . $ch->page_number,
                    'konten' => $ch->content
                ];
            }
            
            // Validate page number
            if ($page < 1) $page = 1;
            if ($page > $totalPages) $page = $totalPages;
            
            // Get current page content
            $currentChapter = $chaptersCollection->firstWhere('page_number', $page);
            $chapterContent = $currentChapter ? $currentChapter->content : '';
            $chapterTitle = 'Halaman ' . $page;
            $chapter = $page;
            
            // Get next pages for preloading
            $nextPages = [];
            for ($i = 0; $i < 2; $i++) {
                $nextPageNum = $page + 1 + $i;
                if ($nextPageNum <= $totalPages) {
                    $nextChapter = $chaptersCollection->firstWhere('page_number', $nextPageNum);
                    if ($nextChapter) {
                        $nextPages[$nextPageNum] = $nextChapter->content;
                    }
                }
            }
            // Build pageContents for view
            $pageContents = array_merge([$page => $chapterContent], $nextPages);
        }
        // PRIORITY 1b: Book exists in DB but has no chapters yet
        elseif ($bukuModel) {
            $coverImage = $bukuModel->cover ? asset('storage/buku/' . $bukuModel->cover) : asset('images/default-book.jpg');
            
            $buku = [
                'id' => $bukuModel->id,
                'judul' => $bukuModel->judul,
                'penulis' => $bukuModel->pengarang,
                'pengarang' => $bukuModel->pengarang,
                'penerbit' => $bukuModel->penerbit ?? '-',
                'tahun_terbit' => $bukuModel->tahun_terbit ?? date('Y'),
                'sinopsis' => $bukuModel->deskripsi ?? '',
                'deskripsi' => $bukuModel->deskripsi ?? '',
                'cover' => $bukuModel->cover ?? 'default-book.jpg',
                'image' => $coverImage,
                'kategori' => $bukuModel->kategori->nama ?? 'Uncategorized',
            ];
            
            $chapters = [];
            $totalPages = 1;
            $totalChapters = 0;
            $chapterContent = 'File cerita belum diunggah untuk buku ini. Silakan hubungi admin.';
            $chapterTitle = 'File Cerita Belum Tersedia';
            $pageContents = [1 => $chapterContent];
        }
        // PRIORITY 2: Check dummy data first (for favorit, for you, etc)
        elseif (isset($this->bukuData[$id])) {
            // Fall back to dummy data (for favorit, for you, etc)
            $bookData = $this->bukuData[$id];
            $buku = [
                'id' => $bookData['id'],
                'judul' => $bookData['judul'],
                'penulis' => $bookData['penulis'],
                'pengarang' => $bookData['penulis'],
                'penerbit' => $bookData['penerbit'] ?? '-',
                'tahun_terbit' => $bookData['tahun_terbit'] ?? date('Y'),
                'sinopsis' => $bookData['sinopsis'] ?? $bookData['deskripsi'] ?? '',
                'deskripsi' => $bookData['deskripsi'] ?? $bookData['sinopsis'] ?? '',
                'cover' => $bookData['cover'] ?? 'default-book.jpg',
                'image' => asset($bookData['image'] ?? 'images/default-book.jpg'),
                'kategori' => $bookData['kategori'] ?? 'Uncategorized',
            ];
            
            $chapters = isset($stories[$id]) ? $stories[$id]['chapters'] : [];
            $totalPages = count($chapters);
            $totalChapters = count($chapters);
            
            // For dummy data, use the old chapter system
            $chapter = request('chapter', 1);
            $chapterContent = '';
            $chapterTitle = 'Bab 1';
            
            if ($totalPages > 0) {
                if (isset($chapters[$chapter])) {
                    $chapterTitle = $chapters[$chapter]['judul'];
                    $chapterContent = $chapters[$chapter]['konten'];
                } else {
                    $chapter = 1;
                    $chapterTitle = $chapters[1]['judul'] ?? 'Bab 1';
                    $chapterContent = $chapters[1]['konten'] ?? '';
                }
            }
            
            // Split content into pages (500 words per page) for dummy data
            $wordsPerPage = 500;
            $words = str_word_count(strip_tags($chapterContent), 1);
            $totalPages = max(1, ceil(count($words) / $wordsPerPage));
            
            // Validate page number
            if ($page < 1) $page = 1;
            if ($page > $totalPages) $page = $totalPages;
            $nextPages = [];
            $pageContents = [$page => $chapterContent];
        }
        // PRIORITY 3: Fall back to story data
        elseif (isset($stories[$id])) {
            // Fall back to story data
            $storyData = $stories[$id];
            $coverImage = asset('images/buku' . $id . '.jpeg');
            $buku = [
                'id' => $id,
                'judul' => $storyData['judul'],
                'penulis' => $storyData['pengarang'],
                'pengarang' => $storyData['pengarang'],
                'penerbit' => $storyData['penerbit'] ?? '-',
                'tahun_terbit' => $storyData['tahun_terbit'] ?? date('Y'),
                'sinopsis' => $storyData['deskripsi'],
                'deskripsi' => $storyData['deskripsi'],
                'cover' => 'buku' . $id . '.jpeg',
                'image' => $coverImage,
                'kategori' => $storyData['kategori'] ?? 'Uncategorized',
            ];
            
            $chapters = $storyData['chapters'] ?? [];
            $totalPages = count($chapters);
            $totalChapters = count($chapters);
            
            $chapter = request('chapter', 1);
            $chapterContent = '';
            $chapterTitle = 'Bab 1';
            
            if ($totalPages > 0) {
                if (isset($chapters[$chapter])) {
                    $chapterTitle = $chapters[$chapter]['judul'];
                    $chapterContent = $chapters[$chapter]['konten'];
                } else {
                    $chapter = 1;
                    $chapterTitle = $chapters[1]['judul'] ?? 'Bab 1';
                    $chapterContent = $chapters[1]['konten'] ?? '';
                }
            }
            
            // Split content into pages (500 words per page)
            $wordsPerPage = 500;
            $words = str_word_count(strip_tags($chapterContent), 1);
            $totalPages = max(1, ceil(count($words) / $wordsPerPage));
            
            // Validate page number
            if ($page < 1) $page = 1;
            if ($page > $totalPages) $page = $totalPages;
            
            $nextPages = [];
            $pageContents = [$page => $chapterContent];
        } else {
            abort(404, 'Buku tidak ditemukan');
        }
        
        // Save reading history if user is logged in
        if (Auth::check()) {
            RiwayatBaca::updateOrCreate(
                [
                    'user_id' => Auth::id(),
                    'buku_id' => $id
                ],
                [
                    'page' => $page
                ]
            );
        }
        
        return view('buku.baca', [
            'buku' => $buku,
            'id' => $id,
            'chapter' => $chapter,
            'chapterTitle' => $chapterTitle,
            'chapterContent' => $chapterContent,
            'totalChapters' => $totalChapters,
            'chapters' => $chapters,
            'page' => $page,
            'totalPages' => $totalPages,
            'pageContents' => $pageContents,
            'bookId' => $id,
            'pagesPerChapter' => $totalPages ?? 15,
            'progress' => !empty($totalPages) ? round(($page / $totalPages) * 100) : 0,
            'readingTime' => '2h 30m',
            'totalReadingTime' => '12h 45m',
            'chapterInfo' => 'Bab ' . $chapter . ' - Halaman ' . $page . '-' . ($page + 1)
        ]);
    }

    public function getChapterContent($id, $pageNumber)
    {
        $bukuModel = Buku::with('chapters')->find($id);
        
        if (!$bukuModel || !$bukuModel->chapters()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Buku atau chapter tidak ditemukan'
            ], 404);
        }
        
        // Get chapter by page number (page_number = chapter pagination)
        $chapter = $bukuModel->chapters()->where('page_number', $pageNumber)->first();
        
        if (!$chapter) {
            return response()->json([
                'success' => false,
                'message' => 'Chapter tidak ditemukan'
            ], 404);
        }
        
        // Format content with proper HTML
        $formattedContent = nl2br(htmlspecialchars($chapter->content, ENT_QUOTES, 'UTF-8'));
        
        return response()->json([
            'success' => true,
            'title' => 'Halaman ' . $pageNumber,
            'content' => $formattedContent,
            'pageNumber' => $pageNumber,
            'totalPages' => $bukuModel->chapters()->count()
        ]);
    }

    public function toggleLike(Request $request)
    {
        $bukuId = $request->input('buku_id');
        $action = $request->input('action');
        
        // Get current favorites from session
        $favoriteBooks = session('favorite_books', []);
        
        if ($action === 'like') {
            // Add to favorites
            if (!in_array($bukuId, $favoriteBooks)) {
                $favoriteBooks[] = $bukuId;
            }
        } else if ($action === 'unlike') {
            // Remove from favorites
            $favoriteBooks = array_filter($favoriteBooks, function($id) use ($bukuId) {
                return $id !== $bukuId;
            });
            $favoriteBooks = array_values($favoriteBooks);
        }
        
        // Save to session
        session(['favorite_books' => $favoriteBooks]);
        
        return response()->json([
            'success' => true,
            'message' => $action === 'like' ? 'Buku ditambahkan ke favorit' : 'Buku dihapus dari favorit'
        ]);
    }

    public function favorit()
    {
        $favoriteIds = session('favorite_books', []);
        $bukuFavorit = [];
        
        foreach ($favoriteIds as $id) {
            if (isset($this->bukuData[$id])) {
                $bukuFavorit[] = $this->bukuData[$id];
            }
        }

        return view('buku.favorit', [
            'bukuFavorit' => $bukuFavorit
        ]);
    }

    public function getFavorites()
    {
        $favorites = session('favorite_books', []);
        return response()->json([
            'success' => true,
            'data' => [
                'favorites' => $favorites,
                'count' => count($favorites)
            ]
        ]);
    }

    public function tambahUlasan(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login untuk memberikan ulasan'
            ], 401);
        }

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'teks' => 'required|string|max:500'
        ]);

        $ulasan = Ulasan::create([
            'buku_id' => $id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'teks' => $request->teks,
        ]);
        
        // Load relationship
        $ulasan->load('user', 'likes');
        
        // Debug log
        \Log::info('Ulasan created', [
            'id' => $ulasan->id,
            'rating_raw' => $request->rating,
            'rating_saved' => $ulasan->rating,
            'rating_type' => gettype($ulasan->rating)
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil ditambahkan!',
            'ulasan' => [
                'id' => $ulasan->id,
                'nama' => $ulasan->user->name ?? 'Anonymous',
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($ulasan->user->name ?? 'Anonymous'),
                'rating' => (int)$ulasan->rating,
                'teks' => $ulasan->teks,
                'tanggal' => $ulasan->created_at->diffForHumans(),
                'likes' => $ulasan->likes->count(),
                'is_liked' => false,
                'user_id' => $ulasan->user_id,
                'replies' => [],
            ]
        ]);
    }

    public function toggleLikeUlasan(Request $request, $ulasanId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login'
            ], 401);
        }

        $ulasan = Ulasan::find($ulasanId);
        if (!$ulasan) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan tidak ditemukan'
            ], 404);
        }

        $like = LikeUlasan::where('ulasan_id', $ulasanId)
            ->where('user_id', Auth::id())
            ->first();

        if ($like) {
            $like->delete();
            $action = 'unlike';
        } else {
            LikeUlasan::create([
                'ulasan_id' => $ulasanId,
                'user_id' => Auth::id(),
            ]);
            $action = 'like';
        }

        return response()->json([
            'success' => true,
            'action' => $action,
            'likes' => $ulasan->likes()->count()
        ]);
    }

    public function pinjam(Request $request, $id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login untuk meminjam buku'
                ], 401);
            }

            // Check buku from database
            $buku = Buku::find($id);
            if (!$buku) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buku tidak ditemukan'
                ], 404);
            }

            // Get durasi from request
            $durasi = (int) $request->input('durasi', 7);
            
            // Validate durasi
            if (!is_numeric($durasi) || $durasi < 1 || $durasi > 90) {
                return response()->json([
                    'success' => false,
                    'message' => 'Durasi peminjaman harus antara 1-90 hari'
                ], 400);
            }

            // Check if user already has borrowed this book
            $existingPinjam = Peminjaman::where('user_id', Auth::id())
                ->where('buku_id', $id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->first();

            if ($existingPinjam) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah meminjam buku ini atau permintaan masih menunggu persetujuan'
                ], 400);
            }

            // Check max 3 books
            $activeBorrows = Peminjaman::where('user_id', Auth::id())
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->count();

            if ($activeBorrows >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah mencapai batas maksimal peminjaman (3 buku)'
                ], 400);
            }

            // Create new peminjaman record
            $tanggalPinjam = now();
            $tanggalKembali = $tanggalPinjam->copy()->addDays($durasi);

            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $id,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'status' => 'menunggu',
                'denda' => 0
            ]);

            \Log::info('User ' . Auth::id() . ' requested borrow of book ' . $id);

            // Return JSON response
            return response()->json([
                'success' => true,
                'message' => 'Permintaan peminjaman buku berhasil! Tunggu persetujuan admin.',
                'bukti_peminjaman' => [
                    'no_peminjaman' => 'PEM-' . str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT),
                    'judul_buku' => $buku->judul,
                    'penulis' => $buku->pengarang ?? $buku->penulis ?? '-',
                    'tanggal_pinjam' => $tanggalPinjam->format('Y-m-d'),
                    'durasi' => $durasi
                ],
                'peminjaman_id' => $peminjaman->id,
                'buku_judul' => $buku->judul,
                'tanggal_pinjam' => $tanggalPinjam->format('d M Y'),
                'tanggal_kembali' => $tanggalKembali->format('d M Y'),
                'durasi' => $durasi
            ], 201);
        } catch (\Exception $e) {
            \Log::error('Error in pinjam method: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function replyUlasan(Request $request, $ulasanId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login untuk membalas ulasan'
            ], 401);
        }

        $request->validate([
            'teks' => 'required|string|min:5|max:500'
        ]);

        $parentUlasan = Ulasan::findOrFail($ulasanId);

        $reply = Ulasan::create([
            'buku_id' => $parentUlasan->buku_id,
            'user_id' => Auth::id(),
            'parent_id' => $ulasanId,
            'rating' => 0,
            'teks' => $request->teks
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Balasan berhasil ditambahkan',
            'reply' => [
                'id' => $reply->id,
                'nama' => Auth::user()->name,
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name),
                'teks' => $reply->teks,
                'tanggal' => $reply->created_at->diffForHumans(),
                'likes' => 0,
                'is_liked' => false,
            ]
        ]);
    }

    public function editUlasan(Request $request, $ulasanId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login'
            ], 401);
        }

        $ulasan = Ulasan::find($ulasanId);
        if (!$ulasan) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan tidak ditemukan'
            ], 404);
        }

        // Check if user is the owner
        if ($ulasan->user_id != Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengedit ulasan ini'
            ], 403);
        }

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'teks' => 'required|string|max:500'
        ]);

        $ulasan->update([
            'rating' => $request->rating,
            'teks' => $request->teks,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil diperbarui!',
            'ulasan' => [
                'id' => $ulasan->id,
                'rating' => $ulasan->rating,
                'teks' => $ulasan->teks,
                'tanggal' => $ulasan->updated_at->diffForHumans(),
            ]
        ]);
    }

    public function deleteUlasan(Request $request, $ulasanId)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Anda harus login'
            ], 401);
        }

        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya admin yang dapat menghapus ulasan'
            ], 403);
        }

        $ulasan = Ulasan::find($ulasanId);
        if (!$ulasan) {
            return response()->json([
                'success' => false,
                'message' => 'Ulasan tidak ditemukan'
            ], 404);
        }

        $ulasan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Ulasan berhasil dihapus!'
        ]);
    }

    /**
     * Search books dari database
     */
    public function searchBooks(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['books' => []]);
        }

        $books = Buku::where('judul', 'LIKE', "%{$query}%")
                    ->orWhere('pengarang', 'LIKE', "%{$query}%")
                    ->with('kategori')
                    ->limit(20)
                    ->get();

        $results = $books->map(function ($book) {
            return [
                'id' => $book->id,
                'judul' => $book->judul,
                'pengarang' => $book->pengarang,
                'kategori' => $book->kategori->nama ?? 'Uncategorized',
                'image' => asset('images/default-book.jpg'),
                'url' => route('buku.detail', $book->id)
            ];
        });

        return response()->json(['books' => $results]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            $books = Buku::with('kategori')->paginate(12);
            return view('buku.search', ['books' => $books, 'query' => '']);
        }

        $books = Buku::where('judul', 'LIKE', "%{$query}%")
                    ->orWhere('pengarang', 'LIKE', "%{$query}%")
                    ->with('kategori')
                    ->paginate(12);

        return view('buku.search', ['books' => $books, 'query' => $query]);
    }
}
