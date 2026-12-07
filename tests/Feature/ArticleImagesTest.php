<?php

namespace Tests\Feature;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleImagesTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $over = []): Article
    {
        return Article::create(array_merge([
            'title' => 'Green Mission', 'short_description' => 'Short', 'content' => '<p>Body</p>',
            'category' => 'Events', 'status' => 'published', 'published_at' => now(),
        ], $over));
    }

    public function test_article_image_url_uses_storage_or_a_local_placeholder(): void
    {
        $with = $this->article(['featured_image' => 'articles/a.jpg']);
        $without = $this->article(['title' => 'No Image']);

        $this->assertSame(asset('storage/articles/a.jpg'), $with->image_url);
        $this->assertSame(asset('assets/images/article-placeholder.svg'), $without->image_url);
        $this->assertFileExists(public_path('assets/images/article-placeholder.svg'));
    }

    public function test_article_pages_never_hotlink_external_placeholders_and_fall_back_when_an_image_fails(): void
    {
        $a = $this->article(['featured_image' => 'articles/missing.jpg']);

        $list = $this->get('/articles')->assertOk();
        $list->assertDontSee('images.unsplash.com', false)->assertSee('onerror=', false);

        $this->get("/articles/{$a->slug}")->assertOk()->assertSee('article-placeholder.svg', false);
    }

    public function test_home_page_no_longer_ships_the_heavy_scroll_effects(): void
    {
        $layout = file_get_contents(resource_path('views/layouts/app.blade.php'));
        $js = file_get_contents(resource_path('js/app.js'));

        $this->assertStringNotContainsString('mix-blend-overlay', $layout);
        $this->assertStringNotContainsString('backdrop-blur', $layout);
        $this->assertStringNotContainsString('new Lenis', $js);
    }
}
