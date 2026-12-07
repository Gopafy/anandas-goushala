<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;

class GalleryController extends Controller
{
    public function index()
    {
        $items = GalleryItem::visible()->paginate(20);
        $albums = GalleryItem::visible()->distinct()->pluck('album')->filter()->values();

        return view('gallery', compact('items', 'albums'));
    }
}
