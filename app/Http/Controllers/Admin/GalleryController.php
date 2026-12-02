<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Services\GalleryService;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function __construct(private GalleryService $galleryService) {}

    public function index(Request $request)
    {
        $query = GalleryItem::query();
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('album')) {
            $query->where('album', $request->album);
        }

        $items = $query->latest()->paginate(20);
        
        // Fetch unique non-empty album names for filter tabs
        $albums = GalleryItem::distinct()
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->pluck('album');

        return view('admin.gallery.index', compact('items', 'albums'));
    }

    public function create()
    {
        $albums = GalleryItem::distinct()
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->pluck('album');

        return view('admin.gallery.create', compact('albums'));
    }

    public function storeImage(Request $request)
    {
        $request->validate([
            'title'        => 'nullable|string|max:255',
            'image'        => 'required|image|max:5120',
            'album_select' => 'nullable|string',
            'new_album'    => 'nullable|required_if:album_select,new|string|max:100',
        ]);

        $album = $request->album_select === 'new' ? $request->new_album : $request->album_select;

        $data = [
            'title'       => $request->title ?? ($request->hasFile('image') ? pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME) : 'Image Upload'),
            'description' => $request->description,
            'album'       => $album,
        ];

        $this->galleryService->uploadImage($data, $request->file('image'));

        return redirect()->route('admin.gallery.index')->with('success', 'Image uploaded successfully.');
    }

    public function storeVideo(Request $request)
    {
        $request->validate([
            'title'        => 'nullable|string|max:255',
            'video'        => 'required|file|mimes:mp4,mov,avi|max:51200',
            'album_select' => 'nullable|string',
            'new_album'    => 'nullable|required_if:album_select,new|string|max:100',
        ]);

        $album = $request->album_select === 'new' ? $request->new_album : $request->album_select;

        $data = [
            'title'       => $request->title ?? ($request->hasFile('video') ? pathinfo($request->file('video')->getClientOriginalName(), PATHINFO_FILENAME) : 'Video Upload'),
            'description' => $request->description,
            'album'       => $album,
        ];

        $this->galleryService->uploadVideo($data, $request->file('video'));

        return redirect()->route('admin.gallery.index')->with('success', 'Video uploaded successfully.');
    }

    public function storeYoutube(Request $request)
    {
        $request->validate([
            'title'        => 'nullable|string|max:255',
            'youtube_url'  => ['required', 'url:http,https', 'regex:/(youtube\.com|youtu\.be)/i'],
            'album_select' => 'nullable|string',
            'new_album'    => 'nullable|required_if:album_select,new|string|max:100',
        ]);

        $album = $request->album_select === 'new' ? $request->new_album : $request->album_select;

        $data = [
            'title'       => $request->title ?? 'YouTube Embed',
            'description' => $request->description,
            'youtube_url' => $request->youtube_url,
            'album'       => $album,
        ];

        $this->galleryService->addYouTube($data);

        return redirect()->route('admin.gallery.index')->with('success', 'YouTube video added.');
    }

    public function edit(GalleryItem $galleryItem)
    {
        $albums = GalleryItem::distinct()
            ->whereNotNull('album')
            ->where('album', '!=', '')
            ->pluck('album');

        return view('admin.gallery.edit', [
            'item'   => $galleryItem,
            'albums' => $albums,
        ]);
    }

    public function update(Request $request, GalleryItem $galleryItem)
    {
        $rules = [
            'title'        => 'nullable|string|max:255',
            'description'  => 'nullable|string',
            'album_select' => 'nullable|string',
            'new_album'    => 'nullable|required_if:album_select,new|string|max:100',
        ];

        if ($galleryItem->type === 'youtube') {
            $rules['youtube_url'] = ['required', 'url:http,https', 'regex:/(youtube\.com|youtu\.be)/i'];
        }

        $request->validate($rules);

        $album = $request->album_select === 'new' ? $request->new_album : $request->album_select;

        $data = [
            'title'       => $request->title ?? 'Untitled Media',
            'description' => $request->description,
            'album'       => $album,
        ];

        if ($galleryItem->type === 'youtube') {
            $data['youtube_url'] = $request->youtube_url;
            $data['youtube_id'] = GalleryItem::extractYouTubeId($request->youtube_url);
        }

        $galleryItem->update($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Media details updated successfully.');
    }

    public function destroy(GalleryItem $galleryItem)
    {
        $this->galleryService->delete($galleryItem);
        return back()->with('success', 'Media item deleted.');
    }

    public function toggleVisibility(GalleryItem $galleryItem)
    {
        $galleryItem->update(['is_visible' => !$galleryItem->is_visible]);
        return back()->with('success', 'Visibility updated.');
    }
}
