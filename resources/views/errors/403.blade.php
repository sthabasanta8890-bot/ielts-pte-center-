{{-- Most often: a student is signed in on this browser and someone opens /admin. --}}
<x-layouts.app title="Not allowed" noindex>
    <section class="wrap max-w-md py-16">
        <div class="card text-center">
            <h1 class="text-2xl">You can’t open this page</h1>
            @auth
                <p class="mt-3">You are signed in as <strong>{{ auth()->user()->email }}</strong>, and this account doesn’t have access.</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-5">
                    @csrf
                    @if (request()->is('admin', 'admin/*') && ! auth()->user()->isStaff())
                        <input type="hidden" name="to" value="admin">
                        <button class="btn-primary w-full">Sign out and sign in as staff</button>
                    @else
                        <button class="btn-primary w-full">Sign out</button>
                    @endif
                </form>
            @endauth
            <a href="{{ route('home') }}" class="mt-4 inline-block underline">Back to the website</a>
        </div>
    </section>
</x-layouts.app>
