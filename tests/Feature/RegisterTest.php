<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = ['name' => 'Sample Student', 'email' => 'Sample@Example.com', 'phone' => '9801234567', 'password' => 'long-password', 'password_confirmation' => 'long-password', 'consent' => '1'];

    public function test_a_student_can_sign_up_and_can_never_become_staff(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create your student account');
        $this->post('/register', self::DATA + ['role' => 'admin'])->assertRedirect('/portal');

        $user = User::firstOrFail();
        $this->assertSame(['student', 'sample@example.com'], [$user->role, $user->email]);
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertForbidden();
        $this->get('/')->assertSee('My portal')->assertDontSee('Sign up');
    }

    public function test_bad_sign_ups_are_rejected(): void
    {
        User::factory()->create(['email' => 'sample@example.com']);

        $this->post('/register', self::DATA)->assertSessionHasErrors('email');
        $this->post('/register', ['email' => 'new@example.com', 'password_confirmation' => 'different'] + self::DATA)->assertSessionHasErrors('password');
        $this->post('/register', ['email' => 'new@example.com', 'website' => 'spam'] + self::DATA)->assertSessionHasErrors('website');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_the_website_never_links_to_the_staff_panel(): void
    {
        $this->get('/')->assertSee('Sign in')->assertSee('Sign up');

        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->get('/')->assertDontSee('Staff panel')->assertDontSee('/admin')->assertSee('Sign up');
        $this->get('/register')->assertOk();
    }

    public function test_a_signed_in_student_can_switch_to_the_staff_sign_in(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'student']));

        $this->get('/admin')->assertForbidden()->assertSee('Sign out and sign in as staff');
        $this->post('/logout', ['to' => 'admin'])->assertRedirect('/admin/login');
        $this->assertGuest();
        $this->get('/admin/login')->assertOk();
    }
}
