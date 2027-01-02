<x-layouts.app title="Your phone number" noindex>
    <section class="wrap max-w-md py-14">
        <form method="POST" action="{{ route('phone') }}" class="card">
            @csrf
            <h1 class="text-2xl">One last step</h1>
            <p class="mt-1 text-sm">Add your phone number so our counselors can reach you.</p>
            <label class="label mt-5" for="phone">Phone</label>
            <input class="field" id="phone" name="phone" type="tel" value="{{ old('phone', auth()->user()->phone) }}" required maxlength="30" autocomplete="tel">
            @error('phone')<p class="error" role="alert">{{ $message }}</p>@enderror
            <button class="btn-primary mt-5 w-full">Save and continue</button>
            <p class="mt-4 text-center text-sm"><a href="{{ route('portal') }}" class="underline">Skip for now</a></p>
        </form>
    </section>
</x-layouts.app>
