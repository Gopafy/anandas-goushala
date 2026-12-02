<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
        ]);

        $category = Category::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'category' => $category,
        ]);
    }

    public function destroy(Category $category)
    {
        $hasArticles = Article::where('category', $category->name)->exists();
        if ($hasArticles) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete category '{$category->name}' because it contains active articles. Please reassign or delete the articles first.",
            ]);
        }

        $category->delete();

        return response()->json(['success' => true]);
    }
}
