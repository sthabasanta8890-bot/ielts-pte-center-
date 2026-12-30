<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_every_public_page_loads(): void
    {
        foreach (['/', '/about', '/courses', '/courses/ielts-academic', '/ielts-preparation', '/pte-preparation', '/study-abroad', '/study-abroad/australia', '/services', '/success-stories', '/blog', '/blog/ielts-or-pte', '/faq', '/contact', '/book-consultation', '/privacy-policy', '/terms', '/thank-you', '/login', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/missing-page')->assertNotFound();
    }

    public function test_unpublished_content_is_hidden(): void
    {
        Course::where('slug', 'pte-academic')->update(['is_published' => false]);
        Post::where('slug', 'ielts-or-pte')->update(['published_at' => now()->addDay()]);
        Testimonial::create(['name' => 'No Permission', 'quote' => 'Hidden quote', 'is_published' => true, 'has_consent' => false]);

        $this->get('/courses/pte-academic')->assertNotFound();
        $this->get('/blog/ielts-or-pte')->assertNotFound();
        $this->get('/success-stories')->assertDontSee('Hidden quote');
        $this->get('/')->assertDontSee('Hidden quote')->assertDontSee('Real Students, Real Dreams');
    }

    public function test_approved_story_appears(): void
    {
        Testimonial::create(['name' => 'Approved Student', 'quote' => 'A real quote', 'is_published' => true, 'has_consent' => true]);

        $this->get('/')->assertSee('A real quote');
    }

    public function test_settings_change_the_site_and_unsafe_links_are_ignored(): void
    {
        Setting::create(['key' => 'phone', 'value' => '+977 1-5550000']);
        Setting::create(['key' => 'facebook', 'value' => 'javascript:alert(1)']);

        $this->get('/')->assertSee('+977 1-5550000')->assertDontSee('javascript:alert', false);
    }

    public function test_logo_file_replaces_the_built_in_logo(): void
    {
        $this->app->usePublicPath($public = sys_get_temp_dir().'/logo-test-'.uniqid());
        mkdir("$public/images", 0777, true);

        $this->get('/')->assertDontSee('images/logo.png', false);

        file_put_contents("$public/images/logo.png", 'x');
        $this->get('/')->assertSee('images/logo.png?v=', false);

        unlink("$public/images/logo.png");
        rmdir("$public/images");
        rmdir($public);
    }

    private function inquiry(array $changes = []): array
    {
        return array_merge([
            'type' => 'consultation', 'name' => 'Sita Sharma', 'phone' => '9801234567', 'email' => 'sita@example.com',
            'consent' => '1', 'preferred_date' => now()->addDay()->toDateString(), 'preferred_time' => 'Morning',
            'form_token' => Crypt::encryptString((string) (now()->timestamp - 10)), 'website' => '',
        ], $changes);
    }

    public function test_valid_inquiry_is_stored_and_server_fields_cannot_be_forged(): void
    {
        $this->post('/inquiries', $this->inquiry(['status' => 'converted', 'assigned_to' => 1]))->assertRedirect('/thank-you');

        $inquiry = Inquiry::sole();
        $this->assertSame('new', $inquiry->status);
        $this->assertNull($inquiry->assigned_to);
        $this->assertNotNull($inquiry->consented_at);
    }

    public function test_invalid_and_spam_inquiries_are_rejected(): void
    {
        $bad = [
            'name' => ['name' => ''],
            'phone' => ['phone' => 'call me'],
            'email' => ['email' => 'nope'],
            'consent' => ['consent' => null],
            'preferred_date' => ['preferred_date' => '2000-01-01'],
        ];

        foreach ($bad as $field => $change) {
            $this->from('/contact')->post('/inquiries', $this->inquiry($change))->assertSessionHasErrors($field)->assertRedirect(url('/contact').'#inquiry-form');
        }

        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        foreach ([['website' => 'spam'], ['form_token' => 'forged'], ['form_token' => Crypt::encryptString((string) now()->timestamp)]] as $change) {
            $this->post('/inquiries', $this->inquiry($change))->assertSessionHasErrors('form');
        }

        $this->assertSame(0, Inquiry::count());
    }

    public function test_inquiry_form_is_rate_limited(): void
    {
        foreach (range(1, 6) as $i) {
            $this->post('/inquiries', $this->inquiry())->assertRedirect();
        }

        $this->post('/inquiries', $this->inquiry())->assertStatus(429);
    }

    public function test_seeding_twice_does_not_duplicate_content(): void
    {
        $this->seed();

        $this->assertSame(3, Course::count());
        $this->assertSame(3, Post::count());
    }
}
