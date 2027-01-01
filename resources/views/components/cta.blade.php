{{-- The "Ready to…" card used on every page. Change the design or picture here. --}}
@props([
    'flush' => false,
    'title' => 'Ready to Start Your Journey?',
    'text' => 'Book a free consultation today and take the first step towards your global dream.',
    'button' => 'Book Now',
])
<section class="{{ $flush ? 'pt-4' : 'wrap py-10' }}">
    <div class="relative overflow-hidden rounded-2xl border border-gold/50 bg-ink text-white shadow-lift">
        {{-- Background picture: public/images/cta-skyline.jpg --}}
        <img src="{{ asset('images/cta-skyline.jpg') }}" alt="" loading="lazy" class="pointer-events-none absolute" style="top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; object-position: center 72%">
        {{-- Navy layer keeps the text readable. Lower the last number (0.35) to show more of the picture on the right. --}}
        <div class="pointer-events-none absolute" style="top: 0; right: 0; bottom: 0; left: 0; background: linear-gradient(90deg, rgba(13,35,75,0.92) 0%, rgba(13,35,75,0.8) 55%, rgba(13,35,75,0.35) 100%)" aria-hidden="true"></div>
        <div class="relative flex flex-col items-start gap-5 px-6 py-8 sm:px-10 md:flex-row md:items-center">
            <x-ui-icon name="plane" class="hidden size-12 text-gold md:block" />
            <div class="flex-1">
                <h2 class="text-2xl text-white">{{ $title }}</h2>
                <p class="mt-1 text-white">{{ $text }}</p>
            </div>
            <a href="{{ route('book') }}" class="btn-gold">{{ $button }} <x-ui-icon name="arrow" class="size-4" /></a>
        </div>
    </div>
</section>
