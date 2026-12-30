<x-layouts.app title="Thank you" noindex>
    <section class="wrap max-w-2xl py-20 text-center">
        <span class="mx-auto grid size-16 place-items-center rounded-full bg-green-100 text-green-800"><x-ui-icon name="check" class="size-9" /></span>
        <h1 class="mt-6 text-3xl">Thank you{{ session('inquiry_name') ? ', '.session('inquiry_name') : '' }}!</h1>
        <p class="mt-3 text-lg">We have received your message and will contact you soon. For anything urgent, call <a href="{{ $site->telLink() }}" class="font-bold text-brand">{{ $site->get('phone') }}</a>.</p>
        <a href="{{ route('home') }}" class="btn-primary mt-8">Back to home</a>
    </section>
</x-layouts.app>
