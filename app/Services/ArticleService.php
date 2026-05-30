<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleService
{
    public function create(array $data, ?UploadedFile $image = null): Article
    {
        if ($image) {
            $data['featured_image'] = $image->store('articles', 'public');
        }

        // Auto-generate slug ensuring uniqueness
        $slug = Str::slug($data['title']);
        $data['slug'] = $this->makeUniqueSlug($slug);

        // Auto-generate meta if not provided
        $data['meta_title'] = $data['meta_title'] ?? $data['title'] . ' | Anandas Goushala';
        $data['meta_description'] = $data['meta_description'] ?? Str::limit(strip_tags($data['short_description']), 160);

        if (isset($data['status']) && $data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return Article::create($data);
    }

    public function update(Article $article, array $data, ?UploadedFile $image = null): Article
    {
        if ($image) {
            // Delete old image
            if ($article->featured_image) {
                Storage::disk('public')->delete($article->featured_image);
            }
            $data['featured_image'] = $image->store('articles', 'public');
        }

        if (isset($data['status']) && $data['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        }

        $article->update($data);
        return $article->fresh();
    }

    public function delete(Article $article): void
    {
        $article->delete(); // soft delete
    }

    private function makeUniqueSlug(string $slug): string
    {
        $original = $slug;
        $i = 1;
        while (Article::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }
        return $slug;
    }
}
