<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * "Continue with Google" for students (OAuth 2.0 authorization code flow).
 * Staff accounts can never be opened this way.
 */
class GoogleAuthController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        abort_unless(self::enabled(), 404);

        $state = Str::random(40);
        $request->session()->put('google_state', $state);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => route('google.callback'),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
        ]));
    }

    public function callback(Request $request): RedirectResponse
    {
        abort_unless(self::enabled(), 404);

        $state = (string) $request->session()->pull('google_state');
        $code = $request->query('code');

        // The state value proves this visit started on our own sign-in button.
        if ($state === '' || ! hash_equals($state, (string) $request->query('state')) || ! is_string($code)) {
            return $this->fail('Google sign-in was cancelled or expired. Please try again.');
        }

        try {
            $token = Http::asForm()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'code' => $code,
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => route('google.callback'),
                'grant_type' => 'authorization_code',
            ])->throw()->json('access_token');

            $profile = Http::withToken($token)->timeout(10)->get('https://openidconnect.googleapis.com/v1/userinfo')->throw()->json();
        } catch (Throwable $e) {
            report($e);

            return $this->fail('We could not reach Google. Please try again, or use your email and password.');
        }

        $id = (string) ($profile['sub'] ?? '');
        $email = Str::lower((string) ($profile['email'] ?? ''));

        if ($id === '' || $email === '' || ($profile['email_verified'] ?? false) !== true) {
            return $this->fail('Google has not confirmed that email address, so we cannot use it.');
        }

        $user = User::where('google_id', $id)->first() ?? User::where('email', $email)->first();

        if ($user && $user->role !== 'student') {
            return $this->fail('This account cannot use Google sign-in.');
        }

        if ($user && ! $user->is_active) {
            return $this->fail('This account is switched off. Please contact the center.');
        }

        $isNew = ! $user;
        $user ??= new User(['name' => mb_substr((string) ($profile['name'] ?? $email), 0, 100), 'email' => $email, 'password' => Str::random(40), 'role' => 'student', 'is_active' => true]);

        if ($user->google_id !== $id) {
            // First Google sign-in for an existing account whose email was never checked: someone else
            // may have chosen its password, so that password and any open sessions stop working.
            if ($user->exists && ! $user->email_verified_at) {
                $user->password = Str::random(40);
                $user->setRememberToken(Str::random(60));

                if (config('session.driver') === 'database') {
                    DB::table(config('session.table'))->where('user_id', $user->id)->delete();
                }
            }

            $user->forceFill(['google_id' => $id, 'email_verified_at' => $user->email_verified_at ?? now()])->save();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $isNew || blank($user->phone) ? redirect()->route('phone') : redirect()->intended(route('portal'));
    }

    /** Google does not share phone numbers, so new students are asked for one. */
    public function phone(): View
    {
        return view('auth.phone');
    }

    public function savePhone(Request $request): RedirectResponse
    {
        $data = $request->validate(['phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{6,20}$/']], ['phone.regex' => 'Please enter a valid phone number.']);

        $request->user()->update($data);

        return redirect()->route('portal');
    }

    public static function enabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    private function fail(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
