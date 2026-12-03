<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContactEnquiry;
use App\Models\GalleryItem;
use App\Models\Pooja;
use App\Models\PoojaRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function loginAs(string $role = 'super_admin'): User
    {
        $u = User::create(['name' => 'Admin', 'email' => "{$role}@example.test", 'password' => Hash::make('Secret-Pass-123'), 'role' => $role]);
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'Secret-Pass-123']);

        return $u;
    }

    public function test_every_admin_page_renders_for_a_super_admin(): void
    {
        $this->loginAs();
        $pooja = Pooja::create(['name' => 'P', 'price' => 10, 'status' => 'active']);
        $gallery = GalleryItem::create(['title' => 'G', 'type' => 'image', 'file_path' => 'gallery/images/a.jpg', 'is_visible' => true]);
        $enquiry = ContactEnquiry::create(['name' => 'A', 'email' => 'a@example.test', 'subject' => 'S', 'message' => 'Long enough message']);

        foreach ([
            '/admin/dashboard', '/admin/donations', '/admin/poojas', '/admin/poojas/create', "/admin/poojas/{$pooja->id}/edit",
            '/admin/pooja-registrations', '/admin/articles', '/admin/articles/create', '/admin/gallery', '/admin/gallery/create',
            "/admin/gallery/{$gallery->id}/edit", '/admin/contact', "/admin/contact/{$enquiry->id}", '/admin/categories',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_plain_admin_cannot_manage_poojas(): void
    {
        $this->loginAs('admin');

        $this->get('/admin/poojas')->assertRedirect('/admin/dashboard');
        $this->post('/admin/poojas', ['name' => 'X', 'price' => 1, 'status' => 'active'])->assertRedirect('/admin/dashboard');
        $this->assertSame(0, Pooja::count());
    }

    public function test_pooja_crud_and_delete_guard(): void
    {
        $this->loginAs();

        $this->post('/admin/poojas', ['name' => 'ಗೋ ಪೂಜೆ', 'price' => 1000, 'status' => 'active'])->assertRedirect('/admin/poojas');
        $pooja = Pooja::firstOrFail();

        $this->put("/admin/poojas/{$pooja->id}", ['name' => 'Renamed', 'price' => 1500, 'status' => 'inactive'])->assertRedirect('/admin/poojas');
        $this->assertSame('Renamed', $pooja->fresh()->name);

        $this->post('/admin/poojas', ['name' => 'Bad', 'price' => -5, 'status' => 'weird'])->assertSessionHasErrors(['price', 'status']);

        PoojaRegistration::create([
            'pooja_id' => $pooja->id, 'participant_name' => 'A', 'participant_email' => 'a@example.test',
            'participant_phone' => '1', 'amount' => 1500, 'gateway' => 'manual',
        ]);
        $this->delete("/admin/poojas/{$pooja->id}")->assertSessionHas('error');
        $this->assertNotNull(Pooja::find($pooja->id));

        PoojaRegistration::query()->delete();
        $this->delete("/admin/poojas/{$pooja->id}")->assertRedirect('/admin/poojas');
        $this->assertNull(Pooja::find($pooja->id));
    }

    public function test_pooja_registration_approve_and_reject(): void
    {
        Mail::fake();
        $this->loginAs('admin');
        $pooja = Pooja::create(['name' => 'P', 'price' => 10, 'status' => 'active']);
        $mk = fn () => PoojaRegistration::create([
            'pooja_id' => $pooja->id, 'participant_name' => 'A', 'participant_email' => 'a@example.test',
            'participant_phone' => '1', 'amount' => 10, 'gateway' => 'manual',
        ]);
        $a = $mk();
        $b = $mk();

        $this->post("/admin/pooja-registrations/{$a->id}/approve")->assertSessionHas('success');
        $this->assertSame('paid', $a->fresh()->payment_status);

        $this->post("/admin/pooja-registrations/{$a->id}/reject")->assertSessionHas('error'); // paid cannot be rejected
        $this->post("/admin/pooja-registrations/{$b->id}/reject", ['reason' => 'no proof'])->assertSessionHas('success');
        $this->assertSame('failed', $b->fresh()->payment_status);
    }

    public function test_article_create_update_sanitises_and_delete_is_soft(): void
    {
        Storage::fake('public');
        $this->loginAs('admin');

        $this->post('/admin/articles', [
            'title' => 'My Story', 'short_description' => 'Short', 'category' => 'Events', 'status' => 'published',
            'content' => '<p>Hello</p><script>alert(1)</script>', 'featured_image' => UploadedFile::fake()->image('a.jpg'),
            'slug' => 'attacker-chosen', 'published_at' => '1999-01-01',
        ])->assertRedirect('/admin/articles');

        $a = Article::firstOrFail();
        $this->assertStringNotContainsString('script', $a->content);
        $this->assertSame('my-story', $a->slug);   // mass-assigned slug ignored
        $this->assertNotEquals('1999', $a->published_at->format('Y'));
        Storage::disk('public')->assertExists($a->featured_image);

        $this->put("/admin/articles/{$a->slug}", [
            'title' => 'My Story v2', 'short_description' => 'Short', 'category' => 'Events', 'status' => 'draft', 'content' => '<p>New</p>',
        ])->assertRedirect('/admin/articles');
        $this->assertSame('My Story v2', $a->fresh()->title);

        $this->delete("/admin/articles/{$a->slug}")->assertSessionHas('success');
        $this->assertSoftDeleted($a);
    }

    public function test_gallery_upload_visibility_toggle_and_delete_removes_file(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        Storage::fake('public');
        $this->loginAs('admin');

        $this->post('/admin/gallery/image', ['image' => UploadedFile::fake()->image('p.jpg'), 'album_select' => 'new', 'new_album' => 'Feeding'])
            ->assertRedirect('/admin/gallery');
        $item = GalleryItem::firstOrFail();
        $this->assertSame('Feeding', $item->album);
        Storage::disk('public')->assertExists($item->file_path);

        $this->patch("/admin/gallery/{$item->id}/toggle");
        $this->assertFalse($item->fresh()->is_visible);

        $this->post('/admin/gallery/youtube', ['youtube_url' => 'https://youtu.be/dQw4w9WgXcQ'])->assertRedirect('/admin/gallery');
        $this->post('/admin/gallery/youtube', ['youtube_url' => 'https://evil.example/not-youtube'])->assertSessionHasErrors('youtube_url');
        $this->post('/admin/gallery/image', ['image' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('image');

        $this->delete("/admin/gallery/{$item->id}")->assertSessionHas('success');
        Storage::disk('public')->assertMissing($item->file_path);
    }

    public function test_category_create_duplicate_and_delete_guard(): void
    {
        $this->loginAs('admin');
        $this->postJson('/admin/categories', ['name' => 'Festivals'])->assertOk()->assertJson(['success' => true]);
        $this->postJson('/admin/categories', ['name' => 'Festivals'])->assertStatus(422);

        Article::create(['title' => 'T', 'short_description' => 's', 'content' => 'c', 'category' => 'Festivals', 'status' => 'draft']);
        $cat = Category::where('name', 'Festivals')->firstOrFail();
        $this->deleteJson("/admin/categories/{$cat->id}")->assertJson(['success' => false]);
    }

    public function test_contact_enquiry_respond_and_delete(): void
    {
        $this->loginAs('admin');
        $e = ContactEnquiry::create(['name' => 'A', 'email' => 'a@example.test', 'subject' => 'S', 'message' => 'Long enough message']);

        $this->post("/admin/contact/{$e->id}/respond", ['admin_notes' => 'Called back'])->assertRedirect();
        $this->assertTrue((bool) $e->fresh()->is_responded);

        $this->delete("/admin/contact/{$e->id}")->assertRedirect();
        $this->assertNull(ContactEnquiry::find($e->id));
    }
}
