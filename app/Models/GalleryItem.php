<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title', 'description', 'type', 'file_path', 'thumbnail',
        'youtube_url', 'youtube_id', 'album', 'category',
        'is_visible', 'sort_order',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeVisible($query)
    {
        // Public pages only show items that can actually be displayed:
        // an uploaded file, or a YouTube embed. Rows with a missing file
        // would render as blank placeholder cards.
        return $query->where('is_visible', true)
            ->where(function ($q) {
                $q->whereNotNull('file_path')->orWhere('type', 'youtube');
            })
            ->orderBy('sort_order');
    }

    public function scopeImages($query)
    {
        return $query->where('type', 'image');
    }

    public function scopeVideos($query)
    {
        return $query->whereIn('type', ['video', 'youtube']);
    }

    // Extract YouTube video ID from URL
    public static function extractYouTubeId(string $url): ?string
    {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);

        return $matches[1] ?? null;
    }

    /**
     * Public URL of the uploaded file. Photos bundled with the code live under
     * public/assets/; admin uploads live on the public storage disk.
     */
    public function getMediaUrlAttribute(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        return str_starts_with($this->file_path, 'assets/')
            ? asset(self::existingBundledPath($this->file_path))
            : asset('storage/'.$this->file_path);
    }

    /**
     * Small (720px) version for grids and carousels so the browser does not
     * download and decode full-size photos for 350px cards. Falls back to the
     * full image when no thumbnail exists.
     */
    public function getThumbUrlAttribute(): ?string
    {
        if ($this->file_path && str_starts_with($this->file_path, 'assets/gallery/')) {
            $thumb = self::existingBundledPath('assets/gallery/thumbs/'.basename($this->file_path), true);

            if (is_file(public_path($thumb))) {
                return asset($thumb);
            }
        }

        if ($this->type === 'image' && $this->thumbnail) {
            return asset('storage/'.$this->thumbnail);
        }

        return $this->media_url;
    }

    /**
     * Bundled photos are WebP. A row that still says .jpg/.png (before the
     * migration renames it) resolves to its .webp twin when that is what ships.
     */
    private static function existingBundledPath(string $path, bool $preferWebp = false): string
    {
        $webp = preg_replace('/\.(jpe?g|png)$/i', '.webp', $path);

        if ($webp !== $path && is_file(public_path($webp)) && ($preferWebp || ! is_file(public_path($path)))) {
            return $webp;
        }

        return $path;
    }

    // Get thumbnail URL (YouTube or local)
    public function getThumbnailUrlAttribute(): string
    {
        if ($this->type === 'youtube' && $this->youtube_id) {
            return "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg";
        }

        return $this->thumbnail ? asset('storage/'.$this->thumbnail) : asset('images/placeholder.jpg');
    }
}
