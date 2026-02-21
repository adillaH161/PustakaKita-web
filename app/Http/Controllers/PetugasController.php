<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    /**
     * Petugas Dashboard
     */
    public function dashboard()
    {
        // Verify user is petugas or admin
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        $totalPending = Peminjaman::where('status', 'menunggu')->count();
        $totalBorrowings = Peminjaman::count();
        $totalReturned = Peminjaman::where('status', 'dikembalikan')->count();
        $totalRejected = Peminjaman::where('status', 'ditolak')->count();

        $recentBorrowings = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('petugas.dashboard', [
            'totalPending' => $totalPending,
            'totalBorrowings' => $totalBorrowings,
            'totalReturned' => $totalReturned,
            'totalRejected' => $totalRejected,
            'recentBorrowings' => $recentBorrowings,
        ]);
    }

    /**
     * Petugas Peminjaman List
     */
    public function peminjaman()
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.peminjaman', compact('peminjaman'));
    }

    /**
     * Petugas Pengembalian List
     */
    public function pengembalian()
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        $pengembalian = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['dipinjam', 'dikembalikan'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('petugas.pengembalian', compact('pengembalian'));
    }

    /**
     * Petugas Kelola User List
     */
    public function users(Request $request)
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        $query = User::where('role', 'user');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_identitas', 'like', "%{$search}%");
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('petugas.users', compact('users'));
    }

    /**
     * Petugas Upload Buku - Show form
     */
    public function uploadBuku()
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        $kategoris = Kategori::orderBy('nama')->get();
        $bukus = Buku::orderBy('created_at', 'desc')->get();
        return view('petugas.upload-buku', compact('kategoris', 'bukus'));
    }

    /**
     * Petugas Upload Buku - Process upload
     */
    public function storeBuku(Request $request)
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return redirect()->route('index')->with('error', 'Anda tidak memiliki akses ke halaman petugas');
        }

        // Validate request
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'kategori_id' => 'required|integer|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'cover' => 'nullable|file|image|max:2048',
        ]);

        $data = $validated;

        // Handle file upload for cover
        if ($request->hasFile('cover')) {
            try {
                $file = $request->file('cover');
                
                if (!$file->isValid()) {
                    throw new \Exception('File tidak valid: ' . $file->getErrorMessage());
                }
                
                // Generate filename dengan timestamp + uniqid
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                
                // Store file to public disk - buku folder
                $file->storeAs('buku', $filename, 'public');
                $data['cover'] = $filename;
                
                \Log::info('FILE UPLOADED BY PETUGAS', [
                    'filename' => $filename, 
                    'original_name' => $file->getClientOriginalName(),
                    'petugas' => Auth::user()->name
                ]);
            } catch (\Exception $e) {
                \Log::error('FILE UPLOAD ERROR BY PETUGAS', ['error' => $e->getMessage()]);
                return redirect()->back()->withInput()->with('error', 'Gagal upload cover: ' . $e->getMessage());
            }
        } else {
            unset($data['cover']);
        }

        $buku = Buku::create($data);
        
        return redirect()->route('petugas.upload-buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Upload Cover Buku
     */
    public function uploadCover(Request $request, $bukuId)
    {
        if (Auth::user()->role !== 'petugas' && Auth::user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Tidak memiliki akses'], 403);
        }

        try {
            // Validate
            $validated = $request->validate([
                'cover' => 'required|image|max:2048'
            ]);

            $buku = Buku::find($bukuId);
            if (!$buku) {
                return response()->json(['success' => false, 'message' => 'Buku tidak ditemukan'], 404);
            }

            // Delete old cover if exists
            if ($buku->cover) {
                $oldFile = storage_path('app/public/buku/' . $buku->cover);
                if (file_exists($oldFile)) {
                    unlink($oldFile);
                }
            }

            // Upload new cover
            if ($request->hasFile('cover')) {
                $file = $request->file('cover');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('buku', $filename, 'public');
                
                $buku->update(['cover' => $filename]);
                
                \Log::info('COVER UPDATED BY PETUGAS', [
                    'buku_id' => $bukuId,
                    'filename' => $filename,
                    'petugas' => Auth::user()->name
                ]);

                return response()->json(['success' => true, 'message' => 'Cover berhasil diperbarui']);
            }

            return response()->json(['success' => false, 'message' => 'Tidak ada file yang diupload'], 400);
        } catch (\Exception $e) {
            \Log::error('COVER UPLOAD ERROR', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
