<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $fillable = ['user_id', 'buku_id', 'tanggal_pinjam', 'tanggal_kembali', 'denda', 'status', 'kode_peminjaman', 'tanggal_kembali_aktual', 'durasi_jam'];
    protected $table = 'peminjaman';
    protected $casts = [
        'tanggal_pinjam' => 'datetime',
        'tanggal_kembali' => 'datetime',
        'tanggal_kembali_aktual' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id', 'id');
    }

    /**
     * Calculate late fees (Rp 5000 per day)
     */
    public function calculateDenda()
    {
        if ($this->status !== 'dipinjam' && $this->status !== 'dikembalikan') {
            return 0;
        }

        $returnDate = $this->tanggal_kembali_aktual ?? now();
        $daysLate = $returnDate->diffInDays($this->tanggal_kembali);

        if ($daysLate <= 0) {
            return 0;
        }

        return $daysLate * 5000; // Rp 5000 per day
    }

    /**
     * Get days left before return date
     */
    public function getDaysLeft()
    {
        return now()->diffInDays($this->tanggal_kembali, false);
    }

    /**
     * Check if overdue
     */
    public function isOverdue()
    {
        return $this->getDaysLeft() < 0;
    }
}
