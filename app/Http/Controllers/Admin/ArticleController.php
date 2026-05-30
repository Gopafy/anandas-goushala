<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(private ArticleService $articleService) {}

    public function index(Request $request)
    {
        $query = Article::withTrashed();
        if ($request->filled('status')) {
            $query->where('status', $request->status)->withoutTrashed();
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $articles = $query->latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'content'           => 'required|string',
            'category'          => 'required|string|max:100',
            'featured_image'    => 'nullable|image|max:5120',
            'status'            => 'required|in:draft,published',
        ]);

        $this->articleService->create($request->all(), $request->file('featured_image'));
        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'content'           => 'required|string',
            'category'          => 'required|string|max:100',
            'featured_image'    => 'nullable|image|max:5120',
            'status'            => 'required|in:draft,published',
        ]);

        $this->articleService->update($article, $request->all(), $request->file('featured_image'));
        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $this->articleService->delete($article);
        return back()->with('success', 'Article deleted (soft).');
    }
}
