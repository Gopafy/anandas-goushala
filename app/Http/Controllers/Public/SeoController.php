<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\GalleryItem;
use Illuminate\Support\Facades\Response;

class SeoController extends Controller
{
    public function sitemap()
    {
        $articles = Article::published()->get();
        $content  = view('seo.sitemap', compact('articles'))->render();
        return Response::make($content, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $content = view('seo.robots')->render();
        return Response::make($content, 200, ['Content-Type' => 'text/plain']);
    }
}
