<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleSignInTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google.client_id' => 'test-id', 'services.google.client_secret' => 'test-secret']);
    }

    private function google(array $profile = [], string $state = 'abc')
    {
        // A fresh fake each time, so an earlier reply is never reused.
        Http::swap(new Factory);
        Http::fake([
            'oauth2.googleapis.com/*' => Http::response(['access_token' => 'token']),
            'openidconnect.googleapis.com/*' => Http::response($profile + ['sub' => '123', 'email' => 'Sample@Example.com', 'email_verified' => true, 'name' => 'Sample Student']),
        ]);

        return $this->withSession(['google_state' => 'abc'])->get('/auth/google/callback?code=c&state='.$state);
    }

    public function test_button_is_hidden_until_configured(): void
    {
        $this->get('/register')->assertSee('Continue with Google');
        $this->get('/auth/google')->assertRedirectContains('accounts.google.com');

        config(['services.google.client_id' => null]);
        $this->get('/register')->assertDontSee('Continue with Google');
        $this->get('/auth/google')->assertNotFound();
    }

    public function test_new_student_signs_up_with_google_and_adds_a_phone(): void
    {
        $this->google()->assertRedirect('/phone');

        $user = User::firstOrFail();
        $this->assertSame(['student', 'sample@example.com', '123'], [$user->role, $user->email, $user->google_id]);
        $this->assertAuthenticatedAs($user);
        $this->post('/phone', ['phone' => '9801234567'])->assertRedirect('/portal');
        $this->assertSame('9801234567', $user->fresh()->phone);
    }

    public function test_unsafe_sign_ins_are_refused(): void
    {
        $this->google(state: 'wrong')->assertRedirect('/login');
        $this->google(['email_verified' => false])->assertRedirect('/login');
        $this->assertDatabaseCount('users', 0);

        User::factory()->create(['email' => 'sample@example.com', 'role' => 'admin']);
        $this->google()->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_linking_an_unchecked_account_cancels_its_old_password(): void
    {
        $user = User::factory()->create(['email' => 'sample@example.com', 'role' => 'student', 'phone' => '9801234567', 'password' => 'chosen-by-someone', 'email_verified_at' => null]);

        $this->google()->assertRedirect('/portal');

        $this->assertDatabaseCount('users', 1);
        $this->assertFalse(Hash::check('chosen-by-someone', $user->fresh()->password));
    }
}
