<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\RiwayatBaca;
use App\Models\Buku;

class UserController extends Controller
{
    public function bukuSaya()
    {
        // Get current user's reading history (sedang dibaca atau baru dibaca)
        $bukuSaya = RiwayatBaca::where('user_id', Auth::id())
            ->with('buku')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('user.buku-saya', ['bukuSaya' => $bukuSaya]);
    }

    public function riwayatBaca()
    {
        // Get current user's reading history (semua buku yang pernah dibaca)
        $riwayatBaca = RiwayatBaca::where('user_id', Auth::id())
            ->with('buku')
            ->orderBy('created_at', 'desc')
            ->paginate(12);
        
        return view('user.riwayat-baca', ['riwayatBaca' => $riwayatBaca]);
    }
    
    public function deleteRiwayatBaca($id)
    {
        // Delete reading history
        $riwayat = RiwayatBaca::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();
        
        if ($riwayat) {
            $riwayat->delete();
            return response()->json(['success' => true, 'message' => 'Riwayat baca berhasil dihapus']);
        }
        
        return response()->json(['success' => false, 'message' => 'Riwayat tidak ditemukan'], 404);
    }

    public function pengaturan()
    {
        // Get current authenticated user
        $user = Auth::user();
        
        return view('user.pengaturan', ['user' => $user]);
    }

    public function riwayatPeminjaman()
    {
        $query = \App\Models\Peminjaman::where('user_id', Auth::id())
            ->with(['buku']);
        
        // Filter berdasarkan status jika ada
        if (request('status') && request('status') !== 'semua') {
            $query->where('status', request('status'));
        }
        
        $peminjaman = $query->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Hitung jumlah setiap status untuk ditampilkan di stat cards
        $menungguCount = \App\Models\Peminjaman::where('user_id', Auth::id())
            ->where('status', 'menunggu')->count();
        $dipinjamCount = \App\Models\Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dipinjam')->count();
        $dikembalikanCount = \App\Models\Peminjaman::where('user_id', Auth::id())
            ->where('status', 'dikembalikan')->count();
        $ditolakCount = \App\Models\Peminjaman::where('user_id', Auth::id())
            ->where('status', 'ditolak')->count();
        
        return view('peminjaman.user-history', compact(
            'peminjaman',
            'menungguCount',
            'dipinjamCount',
            'dikembalikanCount',
            'ditolakCount'
        ));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20'
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->route('user.pengaturan')->with('success', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required'
        ]);

        $user = Auth::user();

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('user.pengaturan')->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
        }

        // Update password
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('user.pengaturan')->with('success', 'Password berhasil diubah!');
    }

    public function peminjamanBuku()
    {
        // Get all books
        $buku = \App\Models\Buku::with('kategori')->get();
        
        return view('peminjaman.buku-list', compact('buku'));
    }

    public function storePeminjaman(Request $request)
    {
        try {
            // Validate input
            $validated = $request->validate([
                'buku_id' => 'required|exists:buku,id',
                'durasi' => 'required|integer|in:3,7,14,24,30'
            ]);

            // Check user is authenticated
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda harus login terlebih dahulu'
                ], 401);
            }

            // Get buku to verify it exists
            $buku = \App\Models\Buku::find($request->buku_id);
            if (!$buku) {
                return response()->json([
                    'success' => false,
                    'message' => 'Buku tidak ditemukan'
                ], 404);
            }

            // Check if user already borrowed this book
            $alreadyBorrowed = Peminjaman::where('user_id', Auth::id())
                ->where('buku_id', $request->buku_id)
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->first();

            if ($alreadyBorrowed) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah meminjam buku ini atau permintaan masih menunggu persetujuan'
                ], 400);
            }

            // Check max borrows (max 3 books)
            $activeBorrows = Peminjaman::where('user_id', Auth::id())
                ->whereIn('status', ['menunggu', 'dipinjam'])
                ->count();

            if ($activeBorrows >= 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah mencapai batas maksimal peminjaman (3 buku)'
                ], 400);
            }

            // Create borrowing record
            $tanggalPinjam = now();
            $tanggalKembali = $tanggalPinjam->copy()->addDays((int) $request->durasi);

            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $request->buku_id,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_kembali' => $tanggalKembali,
                'status' => 'menunggu',
                'denda' => 0
            ]);

            \Log::info('User ' . Auth::id() . ' requested borrow of book ' . $request->buku_id);

            return response()->json([
                'success' => true,
                'message' => 'Permintaan peminjaman berhasil disimpan',
                'data' => [
                    'id' => $peminjaman->id,
                    'buku_id' => $peminjaman->buku_id,
                    'status' => $peminjaman->status,
                    'tanggal_pinjam' => $peminjaman->tanggal_pinjam->format('d M Y'),
                    'tanggal_kembali' => $peminjaman->tanggal_kembali->format('d M Y')
                ]
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation error in storePeminjaman', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', array_values($e->errors())[0] ?? ['Unknown error']),
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error in storePeminjaman: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function kembalikanBuku($id)
    {
        try {
            $peminjaman = \App\Models\Peminjaman::findOrFail($id);

            // Check jika peminjaman milik user yang login
            if ($peminjaman->user_id !== Auth::id()) {
                return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengembalikan peminjaman ini');
            }

            // Check jika status sudah dipinjam
            if ($peminjaman->status !== 'dipinjam') {
                return redirect()->back()->with('error', 'Buku hanya bisa dikembalikan jika masih berstatus dipinjam');
            }

            // Calculate denda jika terlambat
            $denda = 0;
            if ($peminjaman->isOverdue()) {
                $denda = $peminjaman->calculateDenda();
            }

            // Update status ke dikembalikan
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan_actual' => now(),
                'denda' => $denda
            ]);

            $pesan = 'Buku berhasil dikembalikan';
            if ($denda > 0) {
                $pesan .= '. Denda Anda: Rp ' . number_format($denda, 0, ',', '.');
            }

            return redirect()->back()->with('success', $pesan);
        } catch (\Exception $e) {
            \Log::error('Error in kembalikanBuku: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengembalikan buku');
        }
    }}