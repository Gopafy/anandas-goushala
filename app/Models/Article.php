<?php

namespace App\Models;

use App\Support\HtmlSanitizer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'short_description', 'content',
        'featured_image', 'category', 'tags',
        'meta_title', 'meta_description', 'og_image',
        'status', 'published_at',
    ];

    protected $casts = [
        'tags' => 'array',
        'published_at' => 'datetime',
    ];

    // Auto-generate slug and meta from title/description
    protected static function boot()
    {
        parent::boot();
        static::saving(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
                // Ensure unique slug
                $original = $article->slug;
                $i = 1;
                while (static::where('slug', $article->slug)->where('id', '!=', $article->id)->exists()) {
                    $article->slug = $original.'-'.$i++;
                }
            }
            if (empty($article->meta_title) || $article->isDirty('title')) {
                $article->meta_title = $article->title.' | Anandas Goushala';
            }
            if (empty($article->meta_description) || $article->isDirty('short_description')) {
                $article->meta_description = Str::limit(strip_tags($article->short_description), 160);
            }
        });
    }

    public function setContentAttribute($value): void
    {
        $this->attributes['content'] = HtmlSanitizer::clean($value);
    }

    /** Public URL of the featured image, or the local placeholder when there is none. */
    public function getImageUrlAttribute(): string
    {
        return $this->featured_image
            ? asset('storage/'.$this->featured_image)
            : asset('assets/images/article-placeholder.svg');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->orderByDesc('published_at');
    }
}
