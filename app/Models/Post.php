<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Laravel\Scout\Searchable;

class Post extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'title',
        'subtitle',
        'body',
        'image',
        'slug',
        'is_accepted',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'user_id',
        'category_id',
    ];

    protected $casts = [
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
        'is_accepted' => 'boolean',
        'reviewed_at' => 'datetime',
    ];

    protected $appends = ['reading_time', 'status_label', 'status_badge_class'];

    /* ------------------- Relazioni ------------------- */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Abilita se usi i tag (pivot post_tag)
    public function tags()
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /* --------------- Scout (TNTSearch) --------------- */

    public function searchableAs(): string
    {
        return 'posts_index';
    }

    public function toSearchableArray(): array
    {
        // Evita N+1 durante import
        $this->loadMissing(['user', 'category', 'tags']);

        return [
            'id'        => $this->id,
            'title'     => (string) $this->title,
            'subtitle'  => (string) ($this->subtitle ?? ''),
            'body'      => (string) $this->body,
            'author'    => optional($this->user)->name,
            'category'  => optional($this->category)->name,
            'tags'      => $this->tags?->pluck('name')->implode(' ') ?? '',
            'created_at'=> optional($this->created_at)->toDateTimeString(),
        ];
    }

    /* ---------------- Slug & route binding ------------ */

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Tempo di lettura (200 wpm) es. "3 min" */
    public function getReadingTimeAttribute(): string
    {
        $wpm   = 200;
        $words = str_word_count(strip_tags((string) $this->body));
        $mins  = max(1, (int) ceil($words / $wpm));
        return "{$mins} min";
    }

    public function getStatusLabelAttribute(): string
    {
        return match (true) {
            $this->is_accepted === true  => 'Accettato',
            $this->is_accepted === false => 'Rifiutato',
            default => 'In revisione',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match (true) {
            $this->is_accepted === true  => 'success',
            $this->is_accepted === false => 'danger',
            default => 'warning',
        };
    }

    /* -------------------- Scopes ---------------------- */

    public function scopePublished($q)
    {
        // adatta alla tua logica (se non usi is_accepted, togli)
        return $q->where('is_accepted', true);
    }

    public function scopeSearchable($q, string $term)
    {
        return $q->where(function ($qq) use ($term) {
            $qq->where('title', 'like', "%{$term}%")
               ->orWhere('subtitle', 'like', "%{$term}%")
               ->orWhere('body', 'like', "%{$term}%");
        });
    }

    /* -------------------- Hooks ----------------------- */

    protected static function booted(): void
    {
        // in create: slug se mancante
        static::creating(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = static::uniqueSlug($post->title);
            }
        });

        // in update: aggiorna slug solo se cambia il titolo e non è stato forzato manualmente
        static::updating(function (Post $post) {
            if ($post->isDirty('title') && !$post->isDirty('slug')) {
                $post->slug = static::uniqueSlug($post->title, $post->getKey());
            }
        });
    }

    protected static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $i    = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }
        return $slug;
    }
}
