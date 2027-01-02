<x-layouts.app title="Sign in" noindex>
    <section class="wrap max-w-md py-14">
        <form method="POST" action="{{ route('login') }}" class="card">
            @csrf
            <h1 class="text-2xl">Student sign in</h1>
            <p class="mt-1 text-sm">Forgot your password? Ask our staff to reset it.</p>
            <x-google-button />
            <label class="label mt-5" for="email">Email</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<p class="error" role="alert">{{ $message }}</p>@enderror
            <label class="label mt-4" for="password">Password</label>
            <input class="field" id="password" name="password" type="password" required autocomplete="current-password">
            <label class="mt-4 flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1" class="size-5 accent-navy">Keep me signed in</label>
            <button class="btn-primary mt-5 w-full">Sign in</button>
            <p class="mt-4 text-center text-sm">New student? <a href="{{ route('register') }}" class="font-bold text-royal underline">Sign up</a></p>
        </form>
    </section>
</x-layouts.app>
