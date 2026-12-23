<?php

namespace App\Models;

use App\Services\ContentClusterService;
use App\Services\ExtractBase64Images;
use App\Services\ImageOptimizer;
use App\Services\IndexNowService;
use App\Services\SlugService;
use App\Support\PublicCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Schema;

class Artikel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'kategori_id',
        'era_id',
        'user_id',
        'pillar_id',
        'is_pillar',
        'judul',
        'meta_title',
        'meta_description',
        'focus_keyword',
        'meta_keywords',
        'canonical_url',
        'noindex',
        'slug',
        'ringkasan',
        'konten',
        'reading_time',
        'faq',
        'references',
        'gambar',
        'cover_alt',
        'cover_caption',
        'og_image',
        'status',
        'published_at',
        'content_updated_at',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'views' => 'integer',
            'reading_time' => 'integer',
            'is_pillar' => 'boolean',
            'noindex' => 'boolean',
            'faq' => 'array',
            'references' => 'array',
            'published_at' => 'datetime',
            'content_updated_at' => 'datetime',
        ];
    }

    public static function calculateReadingTime(?string $konten): int
    {
        $cleanText = trim(strip_tags($konten ?? ''));
        if ($cleanText === '') {
            return 1;
        }

        $wordCount = str_word_count($cleanText);

        return (int) max(1, ceil($wordCount / 200));
    }

    protected static function booted(): void
    {
        static::saving(function (Artikel $artikel) {
            if ($artikel->isDirty(['judul', 'konten', 'meta_title', 'meta_description', 'meta_keywords', 'ringkasan', 'faq', 'references'])) {
                $artikel->content_updated_at = now();
            }

            if ($artikel->isDirty('konten') && str_contains((string) $artikel->konten, 'data:image/')) {
                $artikel->konten = app(ExtractBase64Images::class)->handle((string) $artikel->konten);
            }
        });

        static::creating(function (Artikel $artikel) {
            $artikel->slug = SlugService::generateUnique(
                self::class,
                $artikel->slug,
                $artikel->judul ?? ''
            );
            $artikel->user_id = $artikel->user_id ?? auth()->id();

            if ($artikel->status === 'published' && is_null($artikel->published_at)) {
                $artikel->published_at = now();
            }

            if (is_null($artikel->reading_time)) {
                $artikel->reading_time = self::calculateReadingTime($artikel->konten);
            }
        });

        static::updating(function (Artikel $artikel) {
            if ($artikel->isDirty('slug')) {
                $oldSlug = $artikel->getOriginal('slug');
                $artikel->slug = SlugService::generateUnique(
                    self::class,
                    $artikel->slug,
                    $artikel->judul ?? '',
                    $artikel->id
                );

                if ($oldSlug && $oldSlug !== $artikel->slug) {
                    UrlRedirect::record('artikel/'.$oldSlug, 'artikel/'.$artikel->slug, 301);
                }
            } elseif (empty($artikel->slug) && ! empty($artikel->judul)) {
                $artikel->slug = SlugService::generateUnique(
                    self::class,
                    null,
                    $artikel->judul,
                    $artikel->id
                );
            }

            if ($artikel->isDirty('konten') || is_null($artikel->reading_time)) {
                $artikel->reading_time = self::calculateReadingTime($artikel->konten);
            }

            if ($artikel->status === 'published' && is_null($artikel->published_at)) {
                $artikel->published_at = now();
            }
        });

        static::saved(function (Artikel $artikel) {
            PublicCache::bump();

            if (Schema::hasTable('artikel_links')) {
                app(ContentClusterService::class)->syncInternalLinks($artikel);
            }

            if (
                $artikel->isPublished()
                && ! $artikel->noindex
                && ($artikel->wasRecentlyCreated || $artikel->wasChanged([
                    'status',
                    'published_at',
                    'slug',
                    'judul',
                    'konten',
                    'meta_title',
                    'meta_description',
                    'faq',
                    'references',
                ]))
            ) {
                $indexNow = app(IndexNowService::class);
                if ($indexNow->isEnabled()) {
                    if (app()->runningInConsole()) {
                        $indexNow->submitArtikel($artikel);
                    } else {
                        dispatch(fn () => app(IndexNowService::class)->submitArtikel($artikel))->afterResponse();
                    }
                }
            }
        });

        static::deleted(fn () => PublicCache::bump());
        static::restored(fn () => PublicCache::bump());
    }

    public function pillar(): BelongsTo
    {
        return $this->belongsTo(self::class, 'pillar_id');
    }

    public function supportingArticles(): HasMany
    {
        return $this->hasMany(self::class, 'pillar_id');
    }

    public function outgoingLinks(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'artikel_links', 'source_artikel_id', 'target_artikel_id')->withTimestamps();
    }

    public function incomingLinks(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'artikel_links', 'target_artikel_id', 'source_artikel_id')->withTimestamps();
    }

    public function isPillar(): bool
    {
        return (bool) $this->is_pillar;
    }

    public function isSupporting(): bool
    {
        return ! is_null($this->pillar_id);
    }

    public function hasPillarBacklink(): bool
    {
        return app(ContentClusterService::class)->hasPillarBacklink($this);
    }

    public function scopePillars($query)
    {
        return $query->where('is_pillar', true);
    }

    public function scopeSupporting($query)
    {
        return $query->whereNotNull('pillar_id');
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function era(): BelongsTo
    {
        return $this->belongsTo(Era::class);
    }

    public function topiks(): BelongsToMany
    {
        return $this->belongsToMany(Topik::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(Komentar::class);
    }

    public function reaksis(): HasMany
    {
        return $this->hasMany(Reaksi::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function pageviews(): HasMany
    {
        return $this->hasMany(Pageview::class);
    }

    public function isPublished(): bool
    {
        if ($this->status === 'published') {
            return is_null($this->published_at) || $this->published_at->lte(now());
        }

        if ($this->status === 'scheduled') {
            return ! is_null($this->published_at) && $this->published_at->lte(now());
        }

        return false;
    }

    public function isScheduled(): bool
    {
        return $this->status === 'scheduled' && ! is_null($this->published_at) && $this->published_at->gt(now());
    }

    public function scopePublished($query)
    {
        return $query->where(function ($q) {
            $q->where(function ($published) {
                $published->where('status', 'published')
                    ->where(function ($sub) {
                        $sub->whereNull('published_at')
                            ->orWhere('published_at', '<=', now());
                    });
            })->orWhere(function ($scheduled) {
                $scheduled->where('status', 'scheduled')
                    ->whereNotNull('published_at')
                    ->where('published_at', '<=', now());
            });
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getSrcsetAttribute(): ?string
    {
        return ImageOptimizer::getSrcset($this->gambar);
    }

    public function resolveRouteBinding($value, $field = null): ?Model
    {
        $artikel = $this->where($field ?? $this->getRouteKeyName(), $value)->first();

        if ($artikel) {
            return $artikel;
        }

        $redirect = UrlRedirect::findRedirect('artikel/'.$value);
        if ($redirect) {
            $redirect->increment('hits');
            $targetUrl = str_starts_with($redirect->target_path, 'http')
                ? $redirect->target_path
                : url($redirect->target_path);

            throw new HttpResponseException(
                redirect()->to($targetUrl, $redirect->status_code ?? 301)
            );
        }

        return null;
    }
}
