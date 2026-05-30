<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()->paginate(9);
        return view('articles', compact('articles'));
    }

    public function show(Article $article)
    {
        if ($article->status !== 'published') {
            abort(404);
        }
        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(3)->get();

        return view('article-show', compact('article', 'related'));
    }
}
