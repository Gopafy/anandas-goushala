<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;

class ArticleController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Article::published();
        
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        if ($request->filled('search')) {
            $search = addcslashes((string) $request->search, "%_\\");
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('short_description', 'like', "%$search%");
            });
        }
        
        $articles = $query->paginate(9);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('articles', compact('articles', 'categories'));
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
