<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatBaca extends Model
{
    protected $table = 'riwayat_bacas';
    protected $fillable = ['user_id', 'buku_id', 'page'];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
