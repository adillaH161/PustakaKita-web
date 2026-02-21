<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ulasan extends Model
{
    protected $table = 'ulasan';

    protected $fillable = [
        'buku_id',
        'user_id',
        'parent_id',
        'rating',
        'teks',
    ];

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Ulasan::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'parent_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(LikeUlasan::class);
    }

    public function getLikesCountAttribute()
    {
        return $this->likes()->count();
    }

    public function isLikedBy($userId)
    {
        return $this->likes()->where('user_id', $userId)->exists();
    }
}
