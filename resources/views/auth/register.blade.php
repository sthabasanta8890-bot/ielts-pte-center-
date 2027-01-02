<x-layouts.app title="Sign up" noindex>
    <section class="wrap max-w-md py-14">
        <form method="POST" action="{{ route('register') }}" class="card">
            @csrf
            <h1 class="text-2xl">Create your student account</h1>
            <x-google-button />
            <p class="mt-4 text-sm">All fields are required.</p>

            <label class="label mt-5" for="name">Full name</label>
            <input class="field" id="name" name="name" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
            @error('name')<p class="error" role="alert">{{ $message }}</p>@enderror

            <label class="label mt-4" for="email">Email</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email">
            @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror

            <label class="label mt-4" for="phone">Phone</label>
            <input class="field" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel">
            @error('phone')<p class="error" role="alert">{{ $message }}</p>@enderror

            <label class="label mt-4" for="password">Password (at least 8 characters)</label>
            <input class="field" id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            @error('password')<p class="error" role="alert">{{ $message }}</p>@enderror

            <label class="label mt-4" for="password_confirmation">Type the password again</label>
            <input class="field" id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">

            <div class="hidden" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>

            <label class="mt-4 flex items-start gap-2 text-sm">
                <input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-0.5 size-5 shrink-0 accent-navy">
                <span>I agree that {{ $site->get('name') }} may store these details, as described in the <a href="{{ route('privacy') }}" class="underline">privacy policy</a>.</span>
            </label>
            @error('consent')<p class="error" role="alert">{{ $message }}</p>@enderror

            <button class="btn-primary mt-5 w-full">Sign up</button>
            <p class="mt-4 text-center text-sm">Already have an account? <a href="{{ route('login') }}" class="font-bold text-royal underline">Sign in</a></p>
        </form>
    </section>
</x-layouts.app>
