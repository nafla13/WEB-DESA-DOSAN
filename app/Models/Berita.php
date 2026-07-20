<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'beritas';

    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Auto-generate slug when judul is set.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul) . '-' . time();
            }
        });

        static::updating(function ($berita) {
            if ($berita->isDirty('judul')) {
                $berita->slug = Str::slug($berita->judul) . '-' . time();
            }
        });
    }

    /**
     * Relationship: Berita belongs to a User (author).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope: Only published news.
     */
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Accessor: Get thumbnail URL (full public path or placeholder).
     */
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail) {
            return asset('storage/' . $this->thumbnail);
        }
        return asset('images/placeholder-news.jpg');
    }

    /**
     * Accessor: Return a short excerpt from konten.
     */
    public function getExcerptAttribute(): string
    {
        return Str::limit(strip_tags($this->konten), 150);
    }
}
