<x-layouts.app>
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-white via-mist to-blue-200">
        <div class="wrap grid items-center gap-8 pt-10 pb-20 lg:grid-cols-[1fr_1.05fr] lg:pt-12">
            <div>
                <p class="eyebrow">Learn • Prepare • Achieve</p>
                <h1 class="mt-4 text-4xl leading-[1.1] sm:text-5xl xl:text-6xl">Your <span class="text-brand">Global</span><br>Education Partner</h1>
                <p class="mt-5 max-w-md text-lg text-navy/80">Expert IELTS &amp; PTE preparation and study abroad consultancy in Gangabu.</p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('courses') }}" class="btn-primary">Explore Courses <x-ui-icon name="arrow" class="size-4" /></a>
                    @if ($site->url('video_url'))
                        <a href="{{ $site->url('video_url') }}" target="_blank" rel="noopener" class="btn-outline"><x-ui-icon name="play" class="size-4" />Watch Video</a>
                    @else
                        <a href="{{ route('book') }}" class="btn-outline">Free Consultation</a>
                    @endif
                </div>
            </div>
            <div class="relative">
                <img src="{{ $site->heroImage() }}" alt="A student holding an IELTS and PTE study book" width="1092" height="687" fetchpriority="high" class="aspect-[16/10] w-full rounded-tl-[5rem] rounded-br-[5rem] rounded-tr-2xl rounded-bl-2xl object-cover shadow-xl shadow-navy/15">
            </div>
        </div>
    </section>

    {{-- Highlights --}}
    <div class="wrap relative z-10 -mt-10">
        <ul class="card grid grid-cols-2 gap-x-3 gap-y-6 !p-5 lg:grid-cols-4 lg:divide-x lg:divide-slate-200">
            @foreach (['cap', 'star', 'globe', 'headset'] as $i => $icon)
                <li class="flex items-center gap-3 lg:justify-center">
                    <x-ui-icon :name="$icon" class="size-7 text-navy sm:size-8" />
                    <span class="min-w-0"><span class="block text-sm font-extrabold text-navy sm:text-base">{{ $site->get('stat_'.($i + 1).'_value') }}</span><span class="block text-xs">{{ $site->get('stat_'.($i + 1).'_label') }}</span></span>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- Courses --}}
    <section class="wrap grid gap-6 py-14 md:grid-cols-2 xl:grid-cols-[0.75fr_1fr_1fr]">
        <div class="md:col-span-2 xl:col-span-1">
            <p class="eyebrow">Our Courses</p>
            <h2 class="h2 sm:!text-4xl">Prepare for<br class="hidden sm:block"> Success</h2>
            <p class="mt-3 max-w-md">Get focused training for IELTS and PTE with our trainers.</p>
            <a href="{{ route('courses') }}" class="btn-primary mt-5">View All Courses <x-ui-icon name="arrow" class="size-4" /></a>
        </div>
        <x-course-card type="ielts" title="IELTS Preparation" summary="Work towards your target band with proven strategies." :features="['Expert guidance', 'Mock tests', 'Personalized learning']" :url="route('ielts')" />
        <x-course-card type="pte" title="PTE Preparation" summary="Aim high in PTE with focused training." :features="['Mock tests', 'Smart techniques', 'Easy tips']" :url="route('pte')" />
    </section>

    {{-- Study abroad --}}
    @if ($destinations->isNotEmpty())
        <section class="wrap grid gap-6 py-6 lg:grid-cols-[0.8fr_2.2fr] lg:items-center">
            <div>
                <p class="eyebrow">Study Abroad</p>
                <h2 class="h2">Study in Top Countries</h2>
                <p class="mt-3">Explore opportunities to study in the world’s leading education destinations.</p>
                <a href="{{ route('study-abroad') }}" class="btn-primary mt-5">Explore Countries <x-ui-icon name="arrow" class="size-4" /></a>
            </div>
            <ul class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                @foreach ($destinations->take(4) as $destination)
                    <li><x-destination-card :$destination /></li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Why choose us --}}
    <section class="wrap grid gap-5 py-10 lg:grid-cols-[3fr_1fr]">
        <div class="grid items-center gap-6 rounded-2xl bg-mist p-6 sm:p-8 md:grid-cols-[1.2fr_2.8fr]">
            <div>
                <p class="eyebrow">Why Choose Us?</p>
                <h2 class="mt-2 text-2xl">Your Success<br>Our Priority</h2>
            </div>
            <ul class="grid grid-cols-2 gap-6 sm:grid-cols-4">
                @foreach (['trophy' => 'Structured Preparation', 'users' => 'Supportive Team', 'shield' => 'Honest Consultancy', 'headset' => 'Friendly Support'] as $icon => $label)
                    <li class="text-center text-sm font-bold text-navy"><x-ui-icon :name="$icon" class="mx-auto mb-2 size-9" />{{ $label }}</li>
                @endforeach
            </ul>
        </div>
        <a href="{{ route('book') }}" class="group flex flex-col justify-between rounded-2xl bg-navy p-6 text-white">
            <span class="text-xl font-extrabold">Let’s Plan Your<br>Study Abroad Journey</span>
            <span class="mt-3 flex items-end justify-between gap-3 text-sm text-blue-100">Get free consultation and personalized guidance.<span class="grid size-10 shrink-0 place-items-center rounded-full bg-white text-navy group-hover:bg-mist"><x-ui-icon name="arrow" class="size-4" /></span></span>
        </a>
    </section>

    {{-- Success stories: appears once a story is approved and published in the admin panel --}}
    @if ($stories->isNotEmpty())
        <section class="wrap grid gap-6 py-8 lg:grid-cols-[1fr_2.6fr]" x-data>
            <div>
                <p class="eyebrow">Success Stories</p>
                <h2 class="h2">Real Students, Real Dreams</h2>
                <p class="mt-3">Hear from students about their study abroad goals.</p>
                <a href="{{ route('stories') }}" class="mt-4 inline-flex items-center gap-1 py-2 font-bold text-brand">View More Stories <x-ui-icon name="arrow" class="size-4" /></a>
                @if ($stories->count() > 1)
                    <div class="mt-3 flex gap-2">
                        <button type="button" class="grid size-11 place-items-center rounded-full border border-slate-300 text-navy" aria-label="Previous story" @click="$refs.track.scrollBy({ left: -$refs.track.clientWidth, behavior: 'smooth' })"><x-ui-icon name="left" class="size-4" /></button>
                        <button type="button" class="grid size-11 place-items-center rounded-full border border-slate-300 text-navy" aria-label="Next story" @click="$refs.track.scrollBy({ left: $refs.track.clientWidth, behavior: 'smooth' })"><x-ui-icon name="arrow" class="size-4" /></button>
                    </div>
                @endif
            </div>
            <ul x-ref="track" class="flex min-w-0 snap-x snap-mandatory gap-4 overflow-x-auto pb-2">
                @foreach ($stories as $story)
                    <li class="w-full shrink-0 snap-start md:w-[calc(50%-0.5rem)]"><x-story-card :$story /></li>
                @endforeach
            </ul>
        </section>
    @endif

    {{-- Resources --}}
    @if ($posts->isNotEmpty())
        <section class="wrap py-8">
            <p class="eyebrow">Resources</p>
            <h2 class="h2">Helpful reading</h2>
            <div class="mt-6 grid gap-5 md:grid-cols-3">
                @foreach ($posts as $post)<x-post-card :$post />@endforeach
            </div>
        </section>
    @endif

    <x-cta />
</x-layouts.app>
