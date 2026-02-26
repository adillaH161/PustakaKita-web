<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Chapter;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use App\Models\Kategori;
use App\Services\FileParserService;
use App\Services\StoryFileParserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function dashboard()
    {
        // Double-check: Hanya admin yang bisa akses
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman admin');
        }
        
        // Use cache untuk stats yang jarang berubah
        $totalUsers = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
        $totalUlasan = Ulasan::count();
        $totalPending = Peminjaman::where('status', 'pending')->count();

        // Limit query - hanya ambil 10 recent dengan eager load
        $recentPeminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers ?? 0,
            'totalPetugas' => $totalPetugas ?? 0,
            'totalBuku' => $totalBuku ?? 0,
            'totalPeminjaman' => $totalPeminjaman ?? 0,
            'totalPengembalian' => $totalPengembalian ?? 0,
            'totalUlasan' => $totalUlasan ?? 0,
            'totalPending' => $totalPending ?? 0,
            'recentPeminjaman' => $recentPeminjaman ?? collect(),
        ]);
    }

    /* ================================
       USER MANAGEMENT
       ================================ */

    public function users()
    {
        $users = User::whereIn('role', ['user', 'petugas'])->paginate(15);
        return view('admin.users.index', ['users' => $users]);
    }

    public function addUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:user,petugas,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', ['user' => $user]);
    }

    public function updateUser(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:user,petugas,admin',
        ]);

        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.users')->with('success', 'Role user berhasil diperbarui');
    }

    public function deleteUser($id)
    {
        try {
            // Convert ID to integer for comparison
            $userId = (int)$id;
            $currentUserId = (int)Auth::id();
            
            // Prevent self-deletion
            if ($userId === $currentUserId) {
                \Log::warning('Delete attempt on own account', [
                    'user_id' => $userId,
                    'current_user_id' => $currentUserId
                ]);
                
                if (request()->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda tidak bisa menghapus akun sendiri'
                    ], 403);
                }
                return redirect()->back()->with('error', 'Anda tidak bisa menghapus akun sendiri');
            }

            // Find user
            $user = User::findOrFail($userId);
            
            \Log::info('Deleting user', [
                'user_id' => $user->id,
                'email' => $user->email,
                'deleted_by' => Auth::id()
            ]);
            
            // Delete user
            $user->delete();

            $message = 'User ' . $user->email . ' berhasil dihapus';

            // Check if request is AJAX/JSON
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ], 200);
            }

            return redirect()->route('admin.users')->with('success', $message);
            
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::warning('Delete user - user not found', ['id' => $id]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }
            return redirect()->back()->with('error', 'User tidak ditemukan');
            
        } catch (\Exception $e) {
            \Log::error('Delete user error', [
                'user_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus user: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    /**
     * Get users data as JSON (untuk auto-sync admin user list)
     * API endpoint untuk fetch SEMUA user dari database
     * Menampilkan semua user yang punya akun (user, petugas, admin)
     */
    public function getUsersData()
    {
        try {
            // Fetch users dengan filter role='user' dan 'petugas' (exclude admin)
            $users = User::whereIn('role', ['user', 'petugas'])
                ->select('id', 'name', 'email', 'role', 'created_at')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($user) {
                    return [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'created_at' => $user->created_at->format('d M Y'),
                        'created_at_timestamp' => $user->created_at->timestamp,
                    ];
                });

            \Log::debug('UserData API called', [
                'count' => $users->count(),
                'timestamp' => now()->timestamp
            ]);

            return response()->json([
                'success' => true,
                'data' => $users,
                'count' => $users->count(),
                'timestamp' => now()->timestamp,
            ]);
        } catch (\Exception $e) {
            \Log::error('UserData API Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'timestamp' => now()->timestamp,
            ], 500);
        }
    }

    /**
     * Diagnostic endpoint untuk testing (tanpa auth requirement)
     * Hanya untuk development - HAPUS di production!
     */
    public function getUsersDataDiagnostic()
    {
        try {
            $users = User::whereIn('role', ['user', 'petugas'])
                ->select('id', 'name', 'email', 'role', 'created_at', 'phone')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'total_users' => User::whereIn('role', ['user', 'petugas'])->count(),
                'data' => $users,
                'timestamp' => now()->timestamp,
                'message' => 'API is working correctly'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'timestamp' => now()->timestamp,
            ], 500);
        }
    }

    /* ================================
       BUKU MANAGEMENT
       ================================ */

    public function bukuList()
    {
        $books = Buku::paginate(15);
        return view('admin.buku.index', compact('books'));
    }

    public function addBuku(Request $request)
    {
        // Detailed logging
        \Log::info('ADD BUKU REQUEST RECEIVED', [
            'method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'all_inputs' => $request->all(),
            'input_keys' => array_keys($request->all()),
            'has_judul' => $request->has('judul'),
            'judul_value' => $request->input('judul', 'NOT PRESENT'),
            'has_cover' => $request->hasFile('cover'),
            'has_story' => $request->hasFile('story_file'),
        ]);

        // Validate request
        try {
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'pengarang' => 'required|string|max:255',
                'penerbit' => 'required|string|max:255',
                'kategori_id' => 'required|integer|exists:kategori,id',
                'deskripsi' => 'nullable|string',
                'stok' => 'required|integer|min:0',
                'cover' => 'nullable|file|image|max:2048',
                'story_file' => 'nullable|file|mimes:txt,docx,pdf|max:10240',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('ADD BUKU VALIDATION ERROR', [
                'errors' => $e->errors(),
                'inputs_received' => $request->all(),
            ]);
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors(),
                ], 422);
            }
            throw $e;
        }

        $data = $validated;
        
        // Log for debug
        \Log::info('ADD BUKU VALIDATED', [
            'has_cover_file' => $request->hasFile('cover'),
            'has_story_file' => $request->hasFile('story_file'),
            'judul' => $data['judul'] ?? 'NO JUDUL',
        ]);

        // Handle file upload for cover
        if ($request->hasFile('cover')) {
            try {
                $file = $request->file('cover');
                
                // Validate file is actually an image
                if (!$file->isValid()) {
                    throw new \Exception('File tidak valid: ' . $file->getErrorMessage());
                }
                
                // Generate filename dengan timestamp + uniqid
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Store file to public disk - buku folder
                $file->storeAs('buku', $filename, 'public');
                $data['cover'] = $filename;
                
                \Log::info('COVER FILE UPLOADED', [
                    'filename' => $filename, 
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize()
                ]);
            } catch (\Exception $e) {
                \Log::error('COVER UPLOAD ERROR', ['error' => $e->getMessage()]);
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal upload cover: ' . $e->getMessage(),
                    ], 422);
                }
                
                return redirect()->back()->withInput()->with('error', 'Gagal upload cover: ' . $e->getMessage());
            }
        } else {
            unset($data['cover']);
        }

        // Create buku first
        $buku = Buku::create($data);
        
        \Log::info('BUKU CREATED', ['id' => $buku->id, 'cover' => $buku->cover ?? 'NULL']);

        // Handle story file upload and parsing
        if ($request->hasFile('story_file')) {
            try {
                $storyFile = $request->file('story_file');
                
                // Validate file
                if (!$storyFile->isValid()) {
                    throw new \Exception('File cerita tidak valid');
                }

                // Store temp file - Laravel akan menyimpan di storage/app/temp/
                $tempPath = $storyFile->store('temp', 'local');
                $fullPath = Storage::disk('local')->path($tempPath);
                
                \Log::info('STORING TEMP FILE FOR ADD', [
                    'temp_path' => $tempPath,
                    'full_path' => $fullPath,
                    'file_exists' => file_exists($fullPath)
                ]);

                if (!file_exists($fullPath)) {
                    throw new \Exception('File tidak ditemukan setelah disimpan: ' . $fullPath);
                }

                // Parse file content
                $content = FileParserService::parseFile($fullPath);
                
                // Split into chapters (by chapter markers first, then by paragraphs if no markers found)
                $chapters = FileParserService::splitByChapterMarkers($content);

                // Save chapters to database
                foreach ($chapters as $pageNumber => $chapterContent) {
                    Chapter::create([
                        'buku_id' => $buku->id,
                        'page_number' => $pageNumber + 1,
                        'content' => $chapterContent,
                    ]);
                }

                // Clean up temp file
                Storage::disk('local')->delete($tempPath);

                \Log::info('STORY FILE PROCESSED', [
                    'buku_id' => $buku->id,
                    'original_name' => $storyFile->getClientOriginalName(),
                    'chapters_created' => count($chapters),
                    'file_size' => $storyFile->getSize(),
                ]);
            } catch (\Exception $e) {
                \Log::error('STORY FILE PROCESSING ERROR', [
                    'buku_id' => $buku->id,
                    'error' => $e->getMessage(),
                ]);

                // Delete created book since story processing failed
                $buku->delete();

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal memproses file cerita: ' . $e->getMessage(),
                    ], 422);
                }

                return redirect()->back()->withInput()->with('error', 'Gagal memproses file cerita: ' . $e->getMessage());
            }
        }
        
        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil ditambahkan',
                'data' => $buku
            ], 201);
        }
        
        // Return redirect for traditional form submission
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil ditambahkan');
    }

    public function updateBuku(Request $request, $id)
    {
        \Log::info('UPDATE BUKU REQUEST START', [
            'buku_id' => $id, 
            'all_inputs' => array_keys($request->all()),
            'has_cover_file' => $request->hasFile('cover'),
            'has_story_file' => $request->hasFile('story_file'),
            'method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'accept_header' => $request->header('Accept')
        ]);

        // Validate request
        try {
            $validated = $request->validate([
                'judul' => 'required|string|max:255',
                'pengarang' => 'required|string|max:255',
                'penerbit' => 'required|string|max:255',
                'kategori_id' => 'required|integer|exists:kategori,id',
                'deskripsi' => 'nullable|string',
                'stok' => 'required|integer|min:0',
                'cover' => 'nullable|file|image|max:2048',
                'story_file' => 'nullable|file|mimes:txt,docx,pdf|max:10240',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('VALIDATION ERROR', [
                'errors' => $e->errors(),
                'buku_id' => $id
            ]);
            
            // Return JSON for AJAX requests
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $e->errors()
                ], 422);
            }
            
            throw $e;
        }

        $buku = Buku::findOrFail($id);
        $data = $validated;
        
        \Log::info('UPDATE BUKU REQUEST', [
            'buku_id' => $id, 
            'has_cover_file' => $request->hasFile('cover'),
            'has_story_file' => $request->hasFile('story_file')
        ]);

        // Handle file upload for cover - hanya jika ada file baru
        if ($request->hasFile('cover')) {
            try {
                $file = $request->file('cover');
                
                if (!$file->isValid()) {
                    throw new \Exception('File tidak valid: ' . $file->getErrorMessage());
                }
                
                // Delete old file if exists
                if ($buku->cover && Storage::exists('public/buku/' . $buku->cover)) {
                    Storage::delete('public/buku/' . $buku->cover);
                    \Log::info('OLD COVER DELETED', ['old_cover' => $buku->cover]);
                }

                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Store file to public disk - buku folder
                // storeAs($path, $name, $disk)
                $file->storeAs('buku', $filename, 'public');
                $data['cover'] = $filename;
                
                \Log::info('NEW COVER UPLOADED', [
                    'filename' => $filename, 
                    'original_name' => $file->getClientOriginalName(),
                    'size' => $file->getSize()
                ]);
            } catch (\Exception $e) {
                \Log::error('FILE UPDATE ERROR', ['error' => $e->getMessage()]);
                
                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal upload cover: ' . $e->getMessage(),
                        'error' => $e->getMessage()
                    ], 422);
                }
                
                return redirect()->back()->withInput()->with('error', 'Gagal upload cover: ' . $e->getMessage());
            }
        } else {
            // Jika tidak ada file baru, jangan update field cover (preserve lama)
            unset($data['cover']);
            \Log::info('NO NEW COVER - PRESERVING OLD ONE', ['preserving_cover' => $buku->cover]);
        }

        // Handle story file upload and replace chapters
        if ($request->hasFile('story_file')) {
            try {
                $storyFile = $request->file('story_file');
                
                // Validate file
                if (!$storyFile->isValid()) {
                    throw new \Exception('File cerita tidak valid');
                }

                // Delete old chapters
                \App\Models\Chapter::where('buku_id', $buku->id)->delete();
                \Log::info('OLD CHAPTERS DELETED', ['buku_id' => $buku->id]);

                // Store temp file - Laravel akan menyimpan di storage/app/temp/
                $tempPath = $storyFile->store('temp', 'local');
                $fullPath = Storage::disk('local')->path($tempPath);
                
                \Log::info('STORING TEMP FILE', [
                    'temp_path' => $tempPath,
                    'full_path' => $fullPath,
                    'file_exists' => file_exists($fullPath)
                ]);

                if (!file_exists($fullPath)) {
                    throw new \Exception('File tidak ditemukan setelah disimpan: ' . $fullPath);
                }

                // Parse file content
                $content = \App\Services\FileParserService::parseFile($fullPath);
                
                // Split into chapters (by chapter markers first, then by paragraphs if no markers found)
                $chapters = \App\Services\FileParserService::splitByChapterMarkers($content);

                // Save chapters to database
                foreach ($chapters as $pageNumber => $chapterContent) {
                    \App\Models\Chapter::create([
                        'buku_id' => $buku->id,
                        'page_number' => $pageNumber + 1,
                        'content' => $chapterContent,
                    ]);
                }

                // Clean up temp file
                Storage::disk('local')->delete($tempPath);

                \Log::info('STORY FILE UPDATED', [
                    'buku_id' => $buku->id,
                    'original_name' => $storyFile->getClientOriginalName(),
                    'chapters_created' => count($chapters),
                    'file_size' => $storyFile->getSize(),
                ]);
            } catch (\Exception $e) {
                \Log::error('STORY FILE UPDATE ERROR', [
                    'buku_id' => $buku->id,
                    'error' => $e->getMessage(),
                ]);

                if ($request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Gagal memproses file cerita: ' . $e->getMessage(),
                    ], 422);
                }

                return redirect()->back()->withInput()->with('error', 'Gagal memproses file cerita: ' . $e->getMessage());
            }
        }

        $buku->update($data);
        
        \Log::info('BUKU UPDATED', ['id' => $id, 'cover' => $buku->cover ?? 'NULL']);
        
        // Return JSON for AJAX requests
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Buku berhasil diperbarui',
                'data' => $buku
            ], 200);
        }
        
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil diperbarui');
    }

    public function deleteBuku($id)
    {
        Buku::findOrFail($id)->delete();
        return redirect()->route('admin.buku')->with('success', 'Buku berhasil dihapus');
    }

    /* ================================
       PETUGAS (STAFF) MANAGEMENT
       ================================ */

    public function petugasList()
    {
        $staff = User::where('role', 'petugas')->paginate(15);
        return view('admin.petugas.index', compact('staff'));
    }

    public function addPetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil ditambahkan');
    }

    public function updatePetugas(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $staff = User::findOrFail($id);
        $staff->name = $request->name;
        $staff->email = $request->email;

        if ($request->filled('password')) {
            $staff->password = Hash::make($request->password);
        }

        $staff->save();
        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil diperbarui');
    }

    public function deletePetugas($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.petugas')->with('success', 'Petugas berhasil dihapus');
    }

    /* ================================
       PENGEMBALIAN (RETURN) MANAGEMENT
       ================================ */

    public function pengembalianList()
    {
        $returns = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.pengembalian.index', compact('returns'));
    }

    public function approvePengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'selesai']);
        
        return redirect()->back()->with('success', 'Pengembalian disetujui');
    }

    /* ================================
       ULASAN (REVIEW) MANAGEMENT
       ================================ */

    public function ulasanList()
    {
        $reviews = Ulasan::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.ulasan.index', compact('reviews'));
    }

    public function deleteUlasan($id)
    {
        Ulasan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus');
    }

    /* ================================
       MANAJEMEN PEMINJAMAN
       ================================ */

    public function peminjamanList(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku']);
        
        // Filter by status if provided
        if ($request->has('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }
        
        $peminjaman = $query->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.peminjaman.list', [
            'peminjaman' => $peminjaman,
        ]);
    }

    public function approvePeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') {
            return response()->json(['success' => false, 'message' => 'Hanya peminjaman menunggu yang bisa disetujui'], 400);
        }

        // Generate kode peminjaman
        $kode = 'PJ-' . strtoupper(uniqid());
        
        $peminjaman->update([
            'status' => 'dipinjam',
            'kode_peminjaman' => $kode,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil disetujui. Kode: ' . $kode,
            'data' => [
                'id' => $peminjaman->id,
                'kode' => $kode,
                'status' => $peminjaman->status,
            ],
            'redirect' => route('admin.peminjaman', ['status' => 'dipinjam'])
        ]);
    }

    public function rejectPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        
        if ($peminjaman->status !== 'menunggu') {
            return response()->json(['success' => false, 'message' => 'Hanya peminjaman menunggu yang bisa ditolak'], 400);
        }

        $peminjaman->update(['status' => 'ditolak']);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman berhasil ditolak',
            'data' => ['id' => $peminjaman->id, 'status' => $peminjaman->status],
            'redirect' => route('admin.peminjaman', ['status' => 'ditolak'])
        ]);
    }

    /* ================================
       LAPORAN & STATISTIK
       ================================ */

    public function laporanStatistik()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Peminjaman::where('status', 'dikembalikan')->count();
        $totalUlasan = Ulasan::count();
        
        $recentPeminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.laporan.statistik', [
            'totalUsers' => $totalUsers,
            'totalBuku' => $totalBuku,
            'totalPeminjaman' => $totalPeminjaman,
            'totalPengembalian' => $totalPengembalian,
            'recentPeminjaman' => $recentPeminjaman,
        ]);
    }

    /* ================================
       KATEGORI MANAGEMENT
       ================================ */

    public function kategoriList()
    {
        $kategori = Kategori::withCount('buku')->paginate(15);
        return view('admin.kategori.index', ['kategori' => $kategori]);
    }

    public function createKategori()
    {
        return view('admin.kategori.create');
    }

    public function storeKategori(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori,nama',
        ]);

        Kategori::create([
            'nama' => $request->nama,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', ['kategori' => $kategori]);
    }

    public function updateKategori(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori,nama,' . $id,
        ]);

        $kategori->update([
            'nama' => $request->nama,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui');
    }

    public function deleteKategori($id)
    {
        $kategori = Kategori::findOrFail($id);

        // Check if kategori has books
        if ($kategori->buku()->count() > 0) {
            return redirect()->route('admin.kategori')->with('error', 'Kategori tidak bisa dihapus karena masih memiliki buku');
        }

        // Delete file if exists
        if ($kategori->foto && Storage::exists('public/kategori/' . $kategori->foto)) {
            Storage::delete('public/kategori/' . $kategori->foto);
        }

        $kategori->delete();

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil dihapus');
    }

    /**
     * Edit Chapter Content
     */
    public function editChapters($bukuId)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses');
        }

        $buku = Buku::with('chapters')->findOrFail($bukuId);
        $maxPageNumber = $buku->chapters->max('page_number') ?? 0;
        $nextPageNumber = $maxPageNumber + 1;

        return view('admin.buku.edit_chapters', [
            'buku' => $buku,
            'maxPageNumber' => $maxPageNumber,
            'nextPageNumber' => $nextPageNumber,
        ]);
    }

    /**
     * Store New Chapter
     */
    public function storeChapter($bukuId, Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses');
        }

        $request->validate([
            'page_number' => 'required|integer|min:1|unique:chapters,page_number,NULL,id,buku_id,' . $bukuId,
            'content' => 'required|string|min:10',
        ]);

        Chapter::create([
            'buku_id' => $bukuId,
            'page_number' => $request->page_number,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.chapter.edit', $bukuId)->with('success', 'Chapter baru berhasil ditambahkan');
    }

    /**
     * Update Chapter
     */
    public function updateChapter($chapterId, Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses');
        }

        $chapter = Chapter::findOrFail($chapterId);

        $request->validate([
            'content' => 'required|string|min:10',
        ]);

        $chapter->update([
            'content' => $request->content,
        ]);

        return redirect()->back()->with('success', 'Chapter berhasil diperbarui');
    }

    /**
     * Delete Chapter
     */
    public function deleteChapter($chapterId)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses');
        }

        $chapter = Chapter::findOrFail($chapterId);
        $bukuId = $chapter->buku_id;

        $chapter->delete();

        return redirect()->route('admin.chapter.edit', $bukuId)->with('success', 'Chapter berhasil dihapus');
    }

    /**
     * Upload Story File (untuk admin/petugas)
     * Upload file cerita dalam format TXT, DOCX, atau PDF
     */
    public function uploadStoryFile($bukuId, Request $request)
    {
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'petugas') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses');
        }

        $request->validate([
            'story_file' => 'required|file|mimes:txt,docx,pdf|max:5120'
        ]);

        try {
            $buku = Buku::findOrFail($bukuId);
            
            // Validate file
            StoryFileParserService::validateFile($request->file('story_file'));
            
            // Parse file
            $chapters = StoryFileParserService::parseFile($request->file('story_file'));
            
            if (empty($chapters)) {
                return redirect()->back()->with('error', 'File tidak memiliki konten chapter yang valid');
            }
            
            // Delete existing chapters
            Chapter::where('buku_id', $bukuId)->delete();
            
            // Insert new chapters from file
            foreach ($chapters as $pageNum => $content) {
                Chapter::create([
                    'buku_id' => $bukuId,
                    'page_number' => $pageNum,
                    'content' => $content,
                ]);
            }
            
            // Store uploaded file
            if ($request->hasFile('story_file')) {
                $file = $request->file('story_file');
                $filename = $bukuId . '_' . time() . '.' . $file->getClientOriginalExtension();
                Storage::put('public/stories/' . $filename, file_get_contents($file->getRealPath()));
            }
            
            return redirect()->route('admin.chapter.edit', $bukuId)->with('success', 'File cerita berhasil diupload! ' . count($chapters) . ' chapter ditemukan');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
