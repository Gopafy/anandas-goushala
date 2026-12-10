<?php

namespace App\Services;

use App\Models\GalleryItem;
use App\Support\ImageWebp;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryService
{
    public function uploadImage(array $data, UploadedFile $file): GalleryItem
    {
        // Every gallery photo is stored as compressed WebP (plus a small thumbnail).
        $name = Str::random(40).'.webp';
        $path = 'gallery/images/'.$name;
        $thumb = 'gallery/thumbs/'.$name;

        Storage::disk('public')->put($path, ImageWebp::encode($file->getRealPath()));
        Storage::disk('public')->put($thumb, ImageWebp::thumbnail($file->getRealPath()));

        return GalleryItem::create(array_merge($data, [
            'type' => 'image',
            'file_path' => $path,
            'thumbnail' => $thumb,
        ]));
    }

    public function uploadVideo(array $data, UploadedFile $file): GalleryItem
    {
        $path = $file->store('gallery/videos', 'public');

        return GalleryItem::create(array_merge($data, [
            'type' => 'video',
            'file_path' => $path,
        ]));
    }

    public function addYouTube(array $data): GalleryItem
    {
        $youtubeId = GalleryItem::extractYouTubeId($data['youtube_url']);

        return GalleryItem::create(array_merge($data, [
            'type' => 'youtube',
            'youtube_id' => $youtubeId,
        ]));
    }

    public function delete(GalleryItem $item): void
    {
        if ($item->file_path) {
            Storage::disk('public')->delete($item->file_path);
        }
        if ($item->thumbnail) {
            Storage::disk('public')->delete($item->thumbnail);
        }
        $item->delete();
    }
}
