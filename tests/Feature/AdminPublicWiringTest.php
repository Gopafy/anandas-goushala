<?php

namespace Tests\Feature;

use App\Mail\PoojaBookingConfirmationMail;
use App\Models\Article;
use App\Models\ContactEnquiry;
use App\Models\Donation;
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

/**
 * End-to-end wiring: what an admin does in the dashboard must be reflected on
 * the public website (and what visitors submit must reach the admin).
 */
class AdminPublicWiringTest extends TestCase
{
    use RefreshDatabase;

    private function admin(string $role = 'super_admin'): void
    {
        $u = User::create(['name' => 'Admin', 'email' => "{$role}@example.test", 'password' => Hash::make('Secret-Pass-123'), 'role' => $role]);
        $this->post('/admin/login', ['email' => $u->email, 'password' => 'Secret-Pass-123']);
    }

    public function test_pooja_lifecycle_admin_to_public_including_image(): void
    {
        Storage::fake('public');
        $this->admin();

        $this->post('/admin/poojas', [
            'name' => 'Gau Grasa Seva', 'description' => 'Feed the cows', 'price' => 1500, 'status' => 'active',
            'image' => UploadedFile::fake()->image('p.jpg'),
        ])->assertRedirect('/admin/poojas');
        $pooja = Pooja::firstOrFail();

        $this->get('/poojas')->assertSee('Gau Grasa Seva')->assertSee('storage/'.$pooja->image_path, false);
        $this->get('/')->assertSee('Gau Grasa Seva');
        $this->get("/poojas/{$pooja->id}")->assertOk()->assertSee('1,500');
        $this->get('/storage/'.$pooja->image_path)->assertOk();            // the image URL really resolves

        $this->put("/admin/poojas/{$pooja->id}", ['name' => 'Gau Grasa Seva', 'price' => 1500, 'status' => 'inactive']);
        $this->get('/poojas')->assertDontSee('Gau Grasa Seva');
        $this->get('/')->assertDontSee('Gau Grasa Seva');
        $this->get("/poojas/{$pooja->id}")->assertNotFound();
    }

    public function test_article_lifecycle_and_categories_admin_to_public(): void
    {
        Storage::fake('public');
        $this->admin('admin');

        $this->postJson('/admin/categories', ['name' => 'Festivals'])->assertOk();
        $this->get('/articles')->assertSee('Festivals');

        $this->post('/admin/articles', [
            'title' => 'Diwali at the Goushala', 'short_description' => 'Lamps for Gau Mata', 'content' => '<p>Celebration</p>',
            'category' => 'Festivals', 'status' => 'published', 'featured_image' => UploadedFile::fake()->image('a.jpg'),
        ])->assertRedirect('/admin/articles');
        $a = Article::firstOrFail();

        $this->get('/articles')->assertSee('Diwali at the Goushala')->assertSee('storage/'.$a->featured_image, false);
        $this->get('/articles?category=Festivals')->assertSee('Diwali at the Goushala');
        $this->get('/articles?category=Other')->assertDontSee('Diwali at the Goushala');
        $this->get('/articles?search=Lamps')->assertSee('Diwali at the Goushala');
        $this->get("/articles/{$a->slug}")->assertOk()->assertSee('Celebration');
        $this->get('/sitemap.xml')->assertSee($a->slug);
        $this->get('/storage/'.$a->featured_image)->assertOk();

        $this->put("/admin/articles/{$a->slug}", [
            'title' => 'Diwali at the Goushala', 'short_description' => 'Lamps for Gau Mata', 'content' => '<p>Celebration</p>',
            'category' => 'Festivals', 'status' => 'draft',
        ]);
        $this->get('/articles')->assertDontSee('Diwali at the Goushala');
        $this->get("/articles/{$a->slug}")->assertNotFound();
    }

    public function test_gallery_upload_toggle_album_and_delete_admin_to_public(): void
    {
        GalleryItem::query()->delete(); // ignore the bundled photos added by migration
        Storage::fake('public');
        $this->admin('admin');

        $this->post('/admin/gallery/image', ['image' => UploadedFile::fake()->image('p.jpg'), 'album_select' => 'new', 'new_album' => 'Daily Seva'])
            ->assertRedirect('/admin/gallery');
        $item = GalleryItem::firstOrFail();

        $this->get('/gallery')->assertSee('storage/'.$item->thumbnail, false)->assertSee('Daily Seva');
        $this->get('/')->assertSee('storage/'.$item->thumbnail, false);
        $this->get('/storage/'.$item->file_path)->assertOk();

        $this->patch("/admin/gallery/{$item->id}/toggle");
        $this->get('/gallery')->assertDontSee('storage/'.$item->thumbnail, false);
        $this->get('/')->assertDontSee('storage/'.$item->thumbnail, false);

        $this->patch("/admin/gallery/{$item->id}/toggle");
        $this->get('/gallery')->assertSee('storage/'.$item->thumbnail, false);

        $this->delete("/admin/gallery/{$item->id}");
        $this->get('/gallery')->assertDontSee('storage/'.$item->thumbnail, false);
        $this->get('/storage/'.$item->file_path)->assertNotFound();
    }

    public function test_contact_form_reaches_admin_and_can_be_closed_out(): void
    {
        Mail::fake();
        $this->post('/contact', ['name' => 'Meera', 'email' => 'm@example.test', 'subject' => 'Visit', 'message' => 'Can we visit on Sunday?'])
            ->assertSessionHas('success');

        $this->admin('admin');
        $this->get('/admin/contact')->assertSee('Meera');
        $id = ContactEnquiry::value('id');
        $this->get("/admin/contact/{$id}")->assertOk()->assertSee('Can we visit on Sunday?');
    }

    public function test_manual_donation_flows_public_to_admin_to_receipt_and_homepage_consent(): void
    {
        config(['services.payment_flow' => 'manual']);
        Mail::fake();
        Storage::fake('local');

        foreach ([['Public Priya', 1], ['Hidden Hari', 0]] as [$name, $show]) {
            $this->post('/donate', ['name' => $name, 'email' => strtolower(str_replace(' ', '', $name)).'@example.test', 'phone' => '9999999999', 'amount' => 500, 'show_name' => $show]);
            $this->post('/donate/manual-submit', ['payment_screenshot' => UploadedFile::fake()->image('p.png')]);
        }

        $this->admin('admin');
        $list = $this->get('/admin/donations');
        $list->assertSee('Public Priya')->assertSee('Hidden Hari')->assertSee('Approve');   // buttons are actually offered

        $priya = Donation::where('donor_name', 'Public Priya')->firstOrFail();
        $this->get("/admin/donations/{$priya->id}")->assertOk()->assertSee('Approve');
        $this->post("/admin/donations/{$priya->id}/approve")->assertSessionHas('success');

        $priya->refresh();
        $this->assertSame('approved', $priya->approval_status);
        $this->assertSame('paid', $priya->payment_status);
        Storage::disk('local')->assertExists($priya->receipt_path);
        $this->get("/admin/donations/{$priya->id}/receipt")->assertOk();

        // Public homepage: only the consenting donor, only once paid.
        $this->get('/')->assertSee('Public Priya')->assertDontSee('Hidden Hari');
        $this->get('/admin/dashboard')->assertOk();
    }

    public function test_pooja_booking_flows_public_to_admin_and_confirmation(): void
    {
        config(['services.payment_flow' => 'manual']);
        Mail::fake();
        Storage::fake('local');
        $pooja = Pooja::create(['name' => 'Navagraha Shanti', 'price' => 5000, 'status' => 'active']);

        $this->post('/poojas', ['pooja_id' => $pooja->id, 'name' => 'Ravi', 'email' => 'r@example.test', 'phone' => '9999999999', 'gotra' => 'Kashyapa'])->assertOk();
        $this->post('/poojas/manual-submit', ['payment_screenshot' => UploadedFile::fake()->image('p.jpg')])->assertRedirect('/poojas/success');

        $this->admin('admin');
        $this->get('/admin/pooja-registrations')->assertSee('Ravi')->assertSee('Kashyapa')->assertSee('Navagraha Shanti');
        $reg = PoojaRegistration::firstOrFail();
        $this->get("/admin/pooja-registrations/{$reg->id}/screenshot")->assertOk();

        $this->post("/admin/pooja-registrations/{$reg->id}/approve")->assertSessionHas('success');
        $this->assertSame('paid', $reg->fresh()->payment_status);
        Mail::assertQueued(PoojaBookingConfirmationMail::class);
    }

    public function test_admin_dashboard_counts_reflect_public_activity(): void
    {
        Donation::create(['donor_name' => 'A', 'donor_email' => 'a@example.test', 'donor_phone' => '1', 'amount' => 100, 'gateway' => 'manual', 'payment_screenshot' => 'x.png']);

        $this->admin('admin');
        $this->assertSame(1, $this->get('/admin/dashboard')->viewData('stats')['pending_donations']);
    }
}
