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
            ? asset($this->file_path)
            : asset('storage/'.$this->file_path);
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
