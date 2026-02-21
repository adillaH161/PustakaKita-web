<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Store a new peminjaman request
     */
    public function store(Request $request)
    {
        try {
            // Validate request - accept both jam and hari durations
            $validated = $request->validate([
                'buku_id' => 'required|integer|exists:buku,id',
                'durasi' => 'required|integer',
                'durasi_tipe' => 'required|in:jam,hari'
            ]);

            // Get book details
            $buku = Buku::findOrFail($validated['buku_id']);
            
            // Convert durasi to hours and validate minimum 4 hours
            $durasi_jam = (int)$validated['durasi'];
            if ($validated['durasi_tipe'] === 'hari') {
                $durasi_jam = (int)$validated['durasi'] * 24;
            }
            
            // Validate minimum 4 hours
            if ($durasi_jam < 4) {
                return response()->json([
                    'success' => false,
                    'message' => 'Durasi peminjaman minimal 4 jam'
                ], 422);
            }

            // Calculate dates
            $tanggal_pinjam = Carbon::now();
            $tanggal_kembali = Carbon::now()->addHours($durasi_jam);

            // Create peminjaman record
            $peminjaman = Peminjaman::create([
                'user_id' => Auth::id(),
                'buku_id' => $validated['buku_id'],
                'tanggal_pinjam' => $tanggal_pinjam,
                'tanggal_kembali' => $tanggal_kembali,
                'status' => 'menunggu',
                'denda' => 0,
                'durasi_jam' => $durasi_jam
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Permintaan peminjaman berhasil dikirim',
                'data' => [
                    'peminjaman_id' => $peminjaman->id,
                    'buku_judul' => $buku->judul,
                    'buku_pengarang' => $buku->pengarang,
                    'durasi' => $validated['durasi'],
                    'durasi_tipe' => $validated['durasi_tipe'],
                    'durasi_jam' => $durasi_jam,
                    'tanggal_pinjam' => $tanggal_pinjam->format('d M Y H:i'),
                    'tanggal_kembali' => $tanggal_kembali->format('d M Y H:i')
                ]
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal: ' . implode(', ', array_values($e->errors())[0] ?? ['Data tidak valid'])
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve a peminjaman request (Admin)
     */
    public function approve($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Generate kode peminjaman (unique code)
        $kode = 'PJ-' . strtoupper(uniqid());

        $peminjaman->update([
            'status' => 'dipinjam',
            'kode' => $kode
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman disetujui',
            'kode' => $kode
        ]);
    }

    /**
     * Reject a peminjaman request
     */
    public function reject($id, Request $request)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status' => 'ditolak'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman ditolak'
        ]);
    }

    /**
     * Return a borrowed book
     */
    public function return($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Calculate fine if overdue
        $denda = 0;
        if (Carbon::now()->greaterThan($peminjaman->tanggal_kembali)) {
            $daysOverdue = Carbon::now()->diffInDays($peminjaman->tanggal_kembali);
            $denda = $daysOverdue * 5000; // Rp 5000 per day
        }

        $peminjaman->update([
            'status' => 'dikembalikan',
            'denda' => $denda,
            'tanggal_dikembalikan' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Buku berhasil dikembalikan',
            'denda' => $denda
        ]);
    }

    /**
     * Get all peminjaman (Admin View)
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.peminjaman.index', compact('peminjaman'));
    }
}
