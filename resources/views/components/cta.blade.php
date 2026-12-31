@props(['flush' => false])
<section class="{{ $flush ? 'pt-4' : 'wrap py-10' }}">
    <div class="relative overflow-hidden rounded-2xl border border-gold/50 bg-ink text-white shadow-lift">
        <img src="{{ asset('images/skyline.svg') }}" alt="" loading="lazy" class="pointer-events-none absolute right-0 bottom-0 h-full w-full object-cover object-bottom opacity-10 md:w-3/4">
        <div class="relative flex flex-col items-start gap-5 px-6 py-8 sm:px-10 md:flex-row md:items-center">
            <x-ui-icon name="plane" class="hidden size-12 text-gold md:block" />
            <div class="flex-1">
                <h2 class="text-2xl text-white">Ready to Start Your Journey?</h2>
                <p class="mt-1 text-blue-100">Book a free consultation today and take the first step towards your global dream.</p>
            </div>
            <a href="{{ route('book') }}" class="btn-gold">Book Now <x-ui-icon name="arrow" class="size-4" /></a>
        </div>
    </div>
</section>
