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
        if ($request->filled('search')) {
            $search = addcslashes((string) $request->search, "%_\\");
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('short_description', 'like', "%$search%");
            });
        }
        $articles = $query->latest()->paginate(15);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.articles.index', compact('articles', 'categories'));
    }

    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'content'           => 'required|string',
            'category'          => 'required|string|max:100',
            'featured_image'    => 'nullable|image|max:5120',
            'status'            => 'required|in:draft,published',
        ]);

        $this->articleService->create(collect($data)->except("featured_image")->all(), $request->file('featured_image'));
        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(Article $article)
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'short_description' => 'required|string|max:500',
            'content'           => 'required|string',
            'category'          => 'required|string|max:100',
            'featured_image'    => 'nullable|image|max:5120',
            'status'            => 'required|in:draft,published',
        ]);

        $this->articleService->update($article, collect($data)->except("featured_image")->all(), $request->file('featured_image'));
        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(Article $article)
    {
        $this->articleService->delete($article);
        return back()->with('success', 'Article deleted (soft).');
    }
}
