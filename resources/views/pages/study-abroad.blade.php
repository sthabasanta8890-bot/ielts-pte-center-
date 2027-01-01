@php
    $steps = [
        ['chat', 'Counseling', 'Tell us your goals, background and budget.'],
        ['bookmark', 'Shortlist', 'Compare courses, institutions and locations.'],
        ['document', 'Apply', 'Prepare your documents and submit your application.'],
        ['plane', 'Visa and departure', 'Understand the visa steps and get ready to travel.'],
    ];
@endphp

<x-layouts.app title="Study Abroad" description="Study abroad counseling for {{ $destinations->pluck('name')->join(', ', ' and ') }}.">
    <div class="relative overflow-x-clip" style="isolation: isolate">
        {{-- World map behind the whole page. Raise or lower "opacity" to make it stronger or fainter. --}}
        <div class="pointer-events-none absolute" aria-hidden="true" style="top: 0; right: 0; bottom: 0; left: 0; z-index: -1; opacity: 0.09; background: url('{{ asset('images/world-map.png') }}') center 1rem / max(100%, 900px) auto no-repeat"></div>

        <section class="home-wrap relative pt-12 pb-4 sm:pt-16">
            <div class="relative">
                <p class="flex items-center gap-2 font-display text-xs font-extrabold tracking-[0.14em] text-[#a9771a] uppercase"><span class="h-0.5 w-5 bg-gold"></span>Consultancy</p>
                <h1 class="mt-3 text-4xl tracking-tight text-ink sm:text-5xl">Study Abroad</h1>
                <p class="mt-4 max-w-xl text-lg text-ink/80">Course selection, applications and visa guidance, explained clearly.</p>
                <ul class="mt-6 flex flex-wrap gap-3">
                    @foreach ([$destinations->count().' Study Destinations', 'Free Counseling', 'Comprehensive Visa Support'] as $chip)
                        <li class="flex items-center gap-2 rounded-full border border-[#eadfc6] bg-cream px-4 py-2 text-xs font-semibold text-ink shadow-premium"><span class="size-1.5 rounded-full bg-gold"></span>{{ $chip }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="home-wrap py-8">
            <h2 class="home-h2">Choose a destination</h2>
            <p class="mt-2 text-ink/75">Universities and colleges in some of the world’s leading study destinations.</p>
            {{-- Flex with centring keeps a short last row in the middle. --}}
            <ul class="mt-7 flex flex-wrap justify-center gap-6">
                @foreach ($destinations as $destination)
                    <li class="floaty pop w-full sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)]" style="--delay: {{ $loop->index * 120 }}ms"><x-destination-card :$destination /></li>
                @endforeach
            </ul>
        </section>

        <section class="home-wrap py-8">
            <h2 class="home-h2">How it works</h2>
            <p class="mt-2 text-ink/75">Four simple steps to your global study goal.</p>
            <div class="relative mt-8">
                <span class="absolute top-1/2 right-0 left-0 hidden border-t-2 border-dashed border-gold/60 lg:block" aria-hidden="true"></span>
                <ol class="relative grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($steps as [$icon, $step, $text])
                        <li class="floaty pop" style="--delay: {{ $loop->index * 150 }}ms">
                            <div class="elastic group relative h-full overflow-hidden rounded-3xl border border-[#eadfc6] bg-gradient-to-br from-white via-cream to-[#fbf1da] p-6 shadow-float hover:border-gold">
                                <span class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-gold via-[#f6d98b] to-gold" aria-hidden="true"></span>
                                <span class="pointer-events-none absolute -right-2 -bottom-5 font-display text-8xl font-extrabold text-gold/15" aria-hidden="true">{{ $loop->iteration }}</span>
                                <div class="relative flex items-center gap-3">
                                    <span class="grid size-14 place-items-center rounded-2xl bg-gradient-to-br from-ink to-royal text-gold shadow-lift transition duration-500 group-hover:scale-110 group-hover:-rotate-6"><x-ui-icon :name="$icon" class="size-7" /></span>
                                    <span class="rounded-full bg-[#f6e7c1] px-3 py-1 font-display text-[11px] font-extrabold tracking-wide text-[#7a5a12]">STEP 0{{ $loop->iteration }}</span>
                                </div>
                                <h3 class="relative mt-5 text-lg text-ink">{{ $step }}</h3>
                                <p class="relative mt-1.5 text-sm text-ink/80">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
            <p class="mt-8 flex items-start gap-3 rounded-2xl border border-[#eadfc6] border-l-4 border-l-gold bg-[#f8efd9] px-5 py-3.5 text-sm text-ink shadow-premium"><x-ui-icon name="shield" class="size-5 text-[#a9771a]" />Admission and visa decisions are made only by institutions and governments. No consultancy can guarantee them.</p>
        </section>

        <x-cta />
    </div>
</x-layouts.app>
