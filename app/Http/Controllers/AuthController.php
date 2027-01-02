<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        return $request->user()?->role === 'student' ? redirect()->route('portal') : view('auth.login');
    }

    public function showRegister(Request $request): View|RedirectResponse
    {
        return $request->user()?->role === 'student' ? redirect()->route('portal') : view('auth.register');
    }

    /** Public sign-up always creates a student. Staff accounts are made in the admin panel. */
    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => Str::lower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{6,20}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'consent' => ['accepted'],
            'website' => ['prohibited'], // Spam trap: people never see this field.
        ], [
            'email.unique' => 'There is already an account with this email. Please sign in.',
            'phone.regex' => 'Please enter a valid phone number.',
            'consent.accepted' => 'Please agree so that we can create your account.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
            'role' => 'student',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('portal');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);

        $key = Str::lower($data['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }

        if (! Auth::attempt([...$data, 'is_active' => true], $request->boolean('remember'))) {
            RateLimiter::hit($key);
            throw ValidationException::withMessages(['email' => 'The email or password is not correct.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return $request->user()->isStaff() ? redirect('/admin') : redirect()->intended(route('portal'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->input('to') === 'admin' ? redirect('/admin/login') : redirect()->route('home');
    }
}
