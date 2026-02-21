<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LikeUlasan extends Model
{
    protected $table = 'like_ulasan';

    protected $fillable = [
        'ulasan_id',
        'user_id',
    ];

    public $timestamps = false;

    public function ulasan(): BelongsTo
    {
        return $this->belongsTo(Ulasan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
