@php
    /*
     * The rating, stars and review count come live from Google. Set up in the .env file:
     * GOOGLE_PLACES_API_KEY and GOOGLE_PLACE_ID.
     * Only change the label below if the claim is true.
     */
    $badge = 'Your Study Abroad Partner';
    $googleReviewsUrl = 'https://www.google.com/maps/search/?api=1&query='.urlencode($site->get('name').' '.$site->get('map_query'));
    $ratingUrl = config('services.google_places.key') && config('services.google_places.place_id') ? route('google-rating') : '';

    // Optional: save Google's official logo as public/images/google.png to show it here.
    $googleLogo = is_file(public_path('images/google.png')) ? asset('images/google.png') : null;

    $star = 'M12 2l3 6.3 6.9.9-5 4.8 1.2 6.8L12 17.500 5.9 20.800 7.100 14l-5-4.8 6.900-.9z';
@endphp

<section class="home-wrap relative z-10 -mt-10" aria-label="Why students choose us">
    <p class="relative z-10 mx-auto -mb-5 flex w-fit items-center gap-2.5 rounded-full border-2 border-gold bg-ink px-6 py-2 font-display text-sm font-extrabold text-white shadow-lift sm:text-base">
        <svg class="size-5 text-gold" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="{{ $star }}"/></svg>
        {{ $badge }}
    </p>

    <ul class="grid gap-y-5 rounded-3xl border-4 border-white bg-[#fdf8ec] px-4 pt-10 pb-6 shadow-lift sm:grid-cols-2 lg:grid-cols-[1.25fr_1fr_1.1fr_1fr] lg:divide-x lg:divide-[#dccfae]">

        {{-- Google reviews --}}
        <li class="lg:px-2" x-data="googleRating(@js($ratingUrl))">
            <a href="{{ $googleReviewsUrl }}" :href="link || $el.getAttribute('href')" target="_blank" rel="noopener" class="flex items-center gap-2 rounded-xl sm:justify-center">
                {{-- Laurel --}}
                <svg class="h-16 w-7 shrink-0 text-gold" viewBox="0 0 28 64" fill="currentColor" aria-hidden="true">
                    <path d="M24 60C10 52 5 36 12 8" fill="none" stroke="currentColor" stroke-width="2"/>
                    @foreach ([[9, 14, -20], [6, 23, -35], [5, 32, -50], [7, 41, -65], [12, 50, -80], [17, 12, 35], [14, 22, 40], [13, 32, 25], [15, 42, 10], [21, 51, -10]] as [$x, $y, $turn])
                        <ellipse cx="{{ $x }}" cy="{{ $y }}" rx="3" ry="6" transform="rotate({{ $turn }} {{ $x }} {{ $y }})"/>
                    @endforeach
                </svg>
                <span class="text-center">
                    <span class="flex items-center justify-center gap-2.5">
                        @if ($googleLogo)
                            <img src="{{ $googleLogo }}" alt="Google" class="size-11 shrink-0 object-contain">
                        @else
                            <span class="grid size-11 shrink-0 place-items-center rounded-full border-2 border-gold bg-white text-xl text-gold" aria-hidden="true">★</span>
                        @endif
                        <template x-if="rating">
                            <span class="text-left">
                                <span class="block font-display text-2xl leading-none font-extrabold text-ink" x-text="rating.toFixed(1) + '/5'"></span>
                                {{-- Gold stars are clipped to match the rating, so 4.5 shows four and a half. --}}
                                <span class="relative mt-1 block w-max" aria-hidden="true">
                                    <span class="flex text-gold/30">@foreach (range(1, 5) as $i)<svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="{{ $star }}"/></svg>@endforeach</span>
                                    <span class="absolute top-0 left-0 flex overflow-hidden text-gold" :style="'width:' + (rating * 20) + '%'">@foreach (range(1, 5) as $i)<svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="currentColor"><path d="{{ $star }}"/></svg>@endforeach</span>
                                </span>
                            </span>
                        </template>
                    </span>
                    <span class="mt-1 block font-display font-extrabold text-ink">Google Reviews</span>
                    <span class="block text-xs text-ink/80" x-text="rating ? count.toLocaleString() + (count === 1 ? ' review' : ' reviews') : 'See what students say'">See what students say</span>
                    {{-- Google requires this credit wherever its data is shown. --}}
                    <span x-show="rating" x-cloak translate="no" class="block text-[11px] whitespace-nowrap text-[#5e5e5e]" style="font-family: Roboto, Arial, sans-serif">Google Maps</span>
                </span>
            </a>
        </li>

        {{-- Expert guidance --}}
        <li class="flex items-center gap-4 sm:justify-center lg:px-3">
            <svg class="size-14 shrink-0 text-ink" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                <path d="M32 9L2 23l30 14 24-11.200V42h4V23z"/>
                <path d="M14 33v13c4 5 10 8 18 8s14-3 18-8V33L32 41.500z"/>
                <path d="M56 40h4l3 13h-10z" fill="#e9b949"/>
            </svg>
            <span><span class="block font-display text-lg leading-tight font-extrabold text-ink">Expert<br>Guidance</span><span class="mt-1 block text-xs text-ink/80">IELTS &amp; PTE Preparation</span></span>
        </li>

        {{-- Global opportunities --}}
        <li class="flex items-center gap-4 sm:justify-center lg:px-3">
            <svg class="size-14 shrink-0" viewBox="0 0 64 64" aria-hidden="true">
                <circle cx="32" cy="32" r="28" fill="#0d234b"/>
                <g fill="none" stroke="#fdf8ec" stroke-width="2.500">
                    <ellipse cx="32" cy="32" rx="12" ry="27"/>
                    <path d="M5 32h54M32 5v54M9 18c12 7 34 7 46 0M9 46c12-7 34-7 46 0"/>
                </g>
            </svg>
            <span><span class="block font-display text-lg leading-tight font-extrabold text-ink">Global<br>Opportunities</span><span class="mt-1 block text-xs text-ink/80">Study Abroad Support</span></span>
        </li>

        {{-- Student support --}}
        <li class="flex items-center gap-4 sm:justify-center lg:px-3">
            <svg class="size-14 shrink-0" viewBox="0 0 64 64" aria-hidden="true">
                <g fill="#0d234b">
                    <circle cx="32" cy="17" r="10"/><path d="M15 48c0-12 7-19 17-19s17 7 17 19z"/>
                    <circle cx="11" cy="24" r="7"/><path d="M0 47c0-9 4-13 11-13 3 0 5 1 7 2-4 3-6 7-6 11z"/>
                    <circle cx="53" cy="24" r="7"/><path d="M64 47c0-9-4-13-11-13-3 0-5 1-7 2 4 3 6 7 6 11z"/>
                </g>
                <circle cx="48" cy="48" r="12" fill="#e9b949" stroke="#fdf8ec" stroke-width="3"/>
                <path d="M48 42v12M42 48h12" stroke="#ffffff" stroke-width="3.500" stroke-linecap="round"/>
            </svg>
            <span><span class="block font-display text-lg leading-tight font-extrabold text-ink">Student<br>Support</span><span class="mt-1 block text-xs text-ink/80">Personalized Assistance</span></span>
        </li>
    </ul>
</section>
