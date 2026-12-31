@php
    // Uses the first picture that exists in public/, otherwise the last one in the list.
    $picture = function (array $choices) {
        foreach ($choices as $file) {
            if (is_file(public_path($file))) {
                return asset($file);
            }
        }

        return asset(end($choices));
    };

    $courses = [
        ['type' => 'ielts', 'title' => 'IELTS Preparation', 'text' => 'Work towards your target band with proven strategies.', 'features' => ['Expert guidance', 'Mock tests', 'Personalized learning'], 'fallback' => 'united-kingdom', 'colour' => 'text-[#c01f2e]'],
        ['type' => 'pte', 'title' => 'PTE Preparation', 'text' => 'Aim high in PTE with focused training.', 'features' => ['Mock tests', 'Smart techniques', 'Easy tips'], 'fallback' => 'australia', 'colour' => 'text-royal'],
    ];

    $articleIcons = ['document', 'clock', 'passport'];
@endphp

<x-layouts.app>
    <div class="overflow-x-clip bg-ivory">

        {{-- 2. Hero --}}
        <section class="relative">
            <svg class="pointer-events-none absolute bottom-0 left-0 hidden h-64 w-24 min-[1440px]:block" viewBox="0 0 288 160" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 0C20 90 110 140 288 160H0Z" fill="#0d234b" />
                <path d="M0 0C20 90 110 140 288 160" fill="none" stroke="#e9b949" stroke-width="5" />
            </svg>

            <div class="home-wrap relative grid items-center gap-8 pt-10 pb-20 lg:grid-cols-[1fr_1.08fr] lg:pt-8 lg:pb-16">
                <div>
                    <p class="kicker">Learn • Prepare • Achieve</p>
                    <h1 class="mt-4 text-[2.5rem] leading-[1.08] tracking-tight text-ink sm:text-6xl lg:text-[3.25rem] xl:text-6xl">Your <span class="text-royal">Global</span><br>Education Partner</h1>
                    <p class="mt-5 max-w-md text-lg text-ink/85">Expert IELTS &amp; PTE preparation and study abroad consultancy in {{ $site->get('address') }}.</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('courses') }}" class="btn-ink">Explore Courses <x-ui-icon name="arrow" class="size-4" /></a>
                        @if ($site->url('video_url'))
                            <a href="{{ $site->url('video_url') }}" target="_blank" rel="noopener" class="btn-cream"><x-ui-icon name="play" class="size-4" />Watch Video</a>
                        @else
                            <a href="{{ route('book') }}" class="btn-cream">Free Consultation</a>
                        @endif
                    </div>
                </div>

                <div class="relative">
                    <x-ui-icon name="plane" class="absolute -top-6 -left-2 hidden size-9 text-ink lg:block" />
                    <div class="rounded-tl-[7rem] rounded-br-[3rem] rounded-tr-3xl rounded-bl-3xl border-t-[6px] border-l-[6px] border-gold bg-ink pt-1 pl-1 shadow-lift">
                        <img src="{{ $site->heroImage() }}" alt="A student holding an IELTS and PTE study book" width="1092" height="687" fetchpriority="high" class="aspect-[16/10] w-full rounded-tl-[6.4rem] rounded-br-[2.7rem] rounded-tr-2xl rounded-bl-2xl object-cover">
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Trust bar: edit in resources/views/partials/trust-bar.blade.php --}}
        @include('partials.trust-bar')

        {{-- 4. Courses --}}
        <section class="home-wrap grid gap-6 pt-12 pb-6 md:grid-cols-2 lg:grid-cols-[0.72fr_1fr_1fr]">
            <div class="md:col-span-2 lg:col-span-1">
                <p class="kicker">Our Courses</p>
                <h2 class="home-h2 lg:!text-4xl">Prepare for<br class="hidden sm:block"> Success</h2>
                <p class="mt-3 max-w-md">Get focused training for IELTS and PTE with our trainers.</p>
                <a href="{{ route('courses') }}" class="btn-ink mt-5">View All Courses <x-ui-icon name="arrow" class="size-4" /></a>
            </div>
            @foreach ($courses as $course)
                <article class="premium lift group relative flex overflow-hidden">
                    <div class="flex-1 p-5">
                        <p class="font-display text-4xl font-extrabold {{ $course['colour'] }}">{{ strtoupper($course['type']) }}</p>
                        <h3 class="mt-1 text-lg text-ink"><a href="{{ route($course['type']) }}" class="after:absolute after:inset-0">{{ $course['title'] }}</a></h3>
                        <p class="mt-1 text-sm">{{ $course['text'] }}</p>
                        <ul class="mt-3 space-y-1.5 text-sm text-ink">
                            @foreach ($course['features'] as $feature)
                                <li class="flex items-center gap-2"><span class="grid size-4 shrink-0 place-items-center rounded-full bg-ink text-white"><x-ui-icon name="check" class="size-3" /></span>{{ $feature }}</li>
                            @endforeach
                        </ul>
                        <span class="mt-4 grid size-9 place-items-center rounded-full bg-ink text-white transition group-hover:bg-gold group-hover:text-ink"><x-ui-icon name="arrow" class="size-4" /></span>
                    </div>
                    <div class="hidden w-2/5 shrink-0 overflow-hidden rounded-l-[7rem] border-l-4 border-gold min-[420px]:block">
                        <img src="{{ $picture(['images/courses/'.$course['type'].'.jpg', 'images/destinations/'.$course['fallback'].'.jpg', 'images/destinations/'.$course['fallback'].'.svg']) }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                </article>
            @endforeach
        </section>

        {{-- 5. Study abroad --}}
        @if ($destinations->isNotEmpty())
            <section class="home-wrap grid gap-6 py-6 lg:grid-cols-[0.72fr_2fr] lg:items-center">
                <div>
                    <p class="kicker">Study Abroad</p>
                    <h2 class="home-h2">Study in Top Countries</h2>
                    <p class="mt-3 max-w-md">Explore opportunities to study in the world’s leading education destinations.</p>
                    <a href="{{ route('study-abroad') }}" class="btn-ink mt-5">Explore Countries <x-ui-icon name="arrow" class="size-4" /></a>
                </div>
                <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                    @foreach ($destinations->take(4) as $destination)
                        <li>
                            <a href="{{ route('destination', $destination) }}" class="lift group relative block overflow-hidden rounded-2xl border-2 border-cream bg-ink shadow-premium">
                                <img src="{{ $destination->image ? Storage::disk('public')->url($destination->image) : $picture(['images/destinations/'.$destination->slug.'.jpg', 'images/destinations/'.$destination->slug.'.svg', 'images/destinations/canada.svg']) }}" alt="" loading="lazy" class="aspect-[4/4] w-full object-cover transition duration-500 group-hover:scale-105">
                                <span class="absolute inset-x-0 bottom-0 flex min-h-12 items-center justify-between gap-1 bg-ink/85 px-3 py-2 font-display text-sm font-bold text-white">{{ $destination->name }} <x-ui-icon name="arrow" class="size-4 text-gold" /></span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- 6. Why choose us --}}
        <section class="home-wrap grid gap-5 py-6 lg:grid-cols-[3fr_1fr]">
            <div class="premium grid items-center gap-6 p-6 md:grid-cols-[1.1fr_3fr]">
                <div>
                    <p class="font-display text-xs font-extrabold tracking-[0.12em] text-ink uppercase">Why Choose Us?</p>
                    <h2 class="mt-2 text-2xl leading-tight text-ink">Your Success<br>Our Priority</h2>
                </div>
                <ul class="grid grid-cols-2 gap-y-6 sm:grid-cols-4 sm:divide-x sm:divide-[#e4d8bd]">
                    @foreach (['trophy' => 'Structured Preparation', 'users' => 'Supportive Team', 'shield' => 'Honest Consultancy', 'headset' => 'Friendly Support'] as $icon => $label)
                        <li class="px-2 text-center font-display text-sm font-bold text-ink"><x-ui-icon :name="$icon" class="mx-auto mb-2 size-9 text-royal" />{{ $label }}</li>
                    @endforeach
                </ul>
            </div>
            <a href="{{ route('book') }}" class="lift group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-gold/40 bg-ink p-6 text-white shadow-premium">
                <x-ui-icon name="plane" class="absolute -top-2 -right-2 size-24 text-white/10" />
                <span class="relative font-display text-xl font-extrabold">Let’s Plan Your<br>Study Abroad Journey</span>
                <span class="relative mt-3 flex items-end justify-between gap-3 text-sm text-blue-100">Get free consultation and personalized guidance.<span class="grid size-11 shrink-0 place-items-center rounded-full bg-gold text-ink transition group-hover:translate-x-1"><x-ui-icon name="arrow" class="size-4" /></span></span>
            </a>
        </section>

        {{-- 7. Helpful reading --}}
        @if ($posts->isNotEmpty())
            <section class="home-wrap py-6">
                <p class="kicker">Resources</p>
                <h2 class="home-h2">Helpful Reading</h2>
                <div class="mt-4 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $post)
                        <article class="premium lift group relative flex overflow-hidden" style="isolation: isolate">
                            <div class="min-w-0 flex-1 p-4" style="padding-right: 36%">
                                <p class="flex items-center gap-1.5 text-xs"><x-ui-icon name="clock" class="size-3.5 text-royal" />{{ $post->published_at?->format('j M Y') }}</p>
                                <h3 class="mt-2 text-base leading-snug text-ink"><a href="{{ route('post', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a></h3>
                                <p class="mt-1 text-sm">{{ $post->excerpt }}</p>
                                <span class="mt-3 flex items-center gap-1 font-display text-sm font-bold text-royal">Read more <x-ui-icon name="arrow" class="size-4 transition group-hover:translate-x-1" /></span>
                            </div>
                            <div class="pointer-events-none absolute right-0" style="top: 0; bottom: 0; width: 50%; z-index: -1; -webkit-mask-image: linear-gradient(to right, transparent, #000 65%); mask-image: linear-gradient(to right, transparent, #000 65%);">
                                @if ($post->image)
                                    <img src="{{ Storage::disk('public')->url($post->image) }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                                @elseif (is_file(public_path('images/posts/'.$post->slug.'.jpg')))
                                    <img src="{{ asset('images/posts/'.$post->slug.'.jpg') }}" alt="" loading="lazy" class="absolute inset-0 size-full object-cover">
                                @else
                                    <span class="absolute inset-0 grid place-items-center text-royal"><x-ui-icon :name="$articleIcons[$loop->index % 3]" class="size-10" /></span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Success stories: shown only when an approved story is published --}}
        @if ($stories->isNotEmpty())
            <section class="home-wrap py-6">
                <p class="kicker">Success Stories</p>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <h2 class="home-h2">Real Students, Real Dreams</h2>
                    <a href="{{ route('stories') }}" class="inline-flex items-center gap-1 py-2 font-display font-bold text-royal">View More Stories <x-ui-icon name="arrow" class="size-4" /></a>
                </div>
                <ul class="mt-4 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-4">
                    @foreach ($stories as $story)
                        <li class="w-full shrink-0 snap-start md:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-0.7rem)]"><x-story-card :$story /></li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- 8. Final call to action --}}
        <div class="home-wrap pb-12">
            <x-cta flush />
        </div>
    </div>
</x-layouts.app>
