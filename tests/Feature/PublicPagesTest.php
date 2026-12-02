<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ContactEnquiry;
use App\Models\Pooja;
use App\Models\PoojaRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $over = []): Article
    {
        return Article::create(array_merge([
            'title' => 'Green Mission', 'short_description' => 'Short', 'content' => '<p>Body</p>',
            'category' => 'Events', 'status' => 'published', 'published_at' => now(),
        ], $over));
    }

    public function test_public_pages_load(): void
    {
        foreach (['/', '/about', '/gallery', '/articles', '/contact', '/donate', '/poojas', '/sitemap.xml', '/robots.txt', '/up'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_responses_carry_security_headers_and_csp(): void
    {
        $r = $this->get('/');

        $r->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $r->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString("object-src 'none'", $r->headers->get('Content-Security-Policy'));
    }

    public function test_pages_have_canonical_and_structured_data(): void
    {
        $this->get('/about')->assertSee('rel="canonical"', false)->assertSee('application/ld+json', false);
    }

    public function test_published_article_shows_and_draft_is_hidden(): void
    {
        $pub = $this->article();
        $draft = $this->article(['title' => 'Draft One', 'status' => 'draft', 'published_at' => null]);

        $this->get("/articles/{$pub->slug}")->assertOk()->assertSee('Green Mission');
        $this->get("/articles/{$draft->slug}")->assertNotFound();
        $this->get('/sitemap.xml')->assertSee($pub->slug)->assertDontSee($draft->slug);
    }

    public function test_article_html_is_sanitised_when_rendered(): void
    {
        $a = $this->article(['content' => '<p>Safe</p><script>alert(1)</script><img src=x onerror=alert(1)>']);

        $this->get("/articles/{$a->slug}")->assertOk()->assertSee('Safe')
            ->assertDontSee('<script>alert(1)', false)->assertDontSee('onerror', false);
    }

    public function test_contact_form_stores_enquiry_and_survives_mail_failure(): void
    {
        Mail::shouldReceive('to')->andThrow(new \RuntimeException('smtp down'));

        $this->post('/contact', [
            'name' => 'Asha', 'email' => 'a@example.test', 'subject' => 'Hello', 'message' => 'A long enough message.',
        ])->assertSessionHas('success');

        $this->assertSame(1, ContactEnquiry::count());
    }

    public function test_contact_form_validates_and_is_rate_limited(): void
    {
        $this->post('/contact', [])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        for ($i = 0; $i < 6; $i++) {
            $last = $this->post('/contact', ['name' => 'A', 'email' => 'a@example.test', 'subject' => 'S', 'message' => 'Long enough message']);
        }
        $last->assertStatus(429);
    }

    public function test_inactive_pooja_is_hidden_and_cannot_be_booked(): void
    {
        $off = Pooja::create(['name' => 'Off', 'price' => 100, 'status' => 'inactive']);

        $this->get("/poojas/{$off->id}")->assertNotFound();
        $this->post('/poojas', ['pooja_id' => $off->id, 'name' => 'A', 'email' => 'a@example.test', 'phone' => '1'])->assertNotFound();
    }

    public function test_manual_pooja_booking_stores_proof_privately(): void
    {
        config(['services.payment_flow' => 'manual']);
        Storage::fake('local');
        $pooja = Pooja::create(['name' => 'Gau Puja', 'price' => 501, 'status' => 'active']);

        $this->post('/poojas', ['pooja_id' => $pooja->id, 'name' => 'Ravi', 'email' => 'r@example.test', 'phone' => '9999999999'])->assertOk();
        $this->post('/poojas/manual-submit', ['payment_screenshot' => UploadedFile::fake()->image('p.jpg')])->assertRedirect('/poojas/success');

        $reg = PoojaRegistration::firstOrFail();
        $this->assertEquals(501, $reg->amount);
        $this->assertSame('pending', $reg->payment_status);
        Storage::disk('local')->assertExists($reg->payment_screenshot);
    }

    public function test_pooja_callback_with_bad_signature_is_rejected(): void
    {
        config(['services.razorpay.key_id' => 'k', 'services.razorpay.key_secret' => 's']);
        $pooja = Pooja::create(['name' => 'P', 'price' => 10, 'status' => 'active']);
        $reg = PoojaRegistration::create([
            'pooja_id' => $pooja->id, 'participant_name' => 'A', 'participant_email' => 'a@example.test',
            'participant_phone' => '1', 'amount' => 10, 'gateway' => 'razorpay', 'gateway_order_id' => 'order_9',
        ]);

        $this->post('/poojas/callback', ['razorpay_order_id' => 'order_9', 'razorpay_payment_id' => 'pay_9', 'razorpay_signature' => 'forged'])
            ->assertRedirect('/poojas/failed');
        $this->assertSame('pending', $reg->fresh()->payment_status);
    }
}
