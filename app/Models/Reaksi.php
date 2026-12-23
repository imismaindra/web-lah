<?php

namespace App\Models;

use App\Support\PublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reaksi extends Model
{
    use HasFactory;

    protected $fillable = ['artikel_id', 'user_id', 'tipe'];

    protected static function booted(): void
    {
        static::saved(fn () => PublicCache::bump());
        static::deleted(fn () => PublicCache::bump());
    }

    public function artikel(): BelongsTo
    {
        return $this->belongsTo(Artikel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
