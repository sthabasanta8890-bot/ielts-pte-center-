@props(['story'])
@php
    $test = $story->test_type;
    $skills = array_filter(
        ['Listening' => $story->listening, 'Reading' => $story->reading, 'Writing' => $story->writing, 'Speaking' => $story->speaking],
        fn ($score) => filled($score),
    );
    $overall = filled($story->overall) ? $story->overall : null;
    $domain = \Illuminate\Support\Str::after((string) $site->get('email'), '@');
@endphp

{{-- Photo on the left, details on the right. The list stretches every card to the same height. --}}
<div class="@container">
    {{-- Every card has the same fixed height. --}}
    <figure style="height: 21rem" class="flex overflow-hidden rounded-2xl bg-cream shadow-float">
        <div class="relative w-[40%] shrink-0 border-r-4 border-gold bg-ink">
            @if ($story->photo)
                <img src="{{ Storage::disk('public')->url($story->photo) }}" alt="{{ $story->name }}" loading="lazy" class="absolute top-0 left-0 size-full object-cover object-top">
            @else
                <span class="absolute top-0 left-0 grid size-full place-items-center font-display text-5xl font-extrabold text-gold">{{ mb_substr($story->name, 0, 1) }}</span>
            @endif
            <span class="pointer-events-none absolute rounded-xl border border-gold/80" style="top: 0.4rem; right: 0.4rem; bottom: 0.4rem; left: 0.4rem" aria-hidden="true"></span>
            <span class="absolute top-3 left-3 rounded-full bg-cream px-2 py-0.5 font-display text-[9px] font-extrabold text-ink uppercase shadow-premium">Success Story</span>
        </div>

        <figcaption class="flex min-h-0 min-w-0 flex-1 flex-col items-center gap-1.5 overflow-hidden px-3 py-2 text-center">
            @if ($site->logo())
                <img src="{{ $site->logo() }}" alt="{{ $site->get('name') }}" loading="lazy" class="max-w-40 object-contain" style="height: 3.25rem; flex-shrink: 0">
            @else
                <span class="font-display text-[11px] font-extrabold text-ink uppercase">{{ $site->get('name') }}</span>
            @endif

            <h3 class="line-clamp-2 shrink-0 text-base leading-tight font-bold break-words text-ink uppercase" style="font-family: Georgia, 'Times New Roman', serif">{{ $story->name }}</h3>

            @if (filled($story->detail))
                <p class="shrink-0 rounded-full bg-gold px-3 py-1 font-display text-[11px] font-extrabold text-ink">{{ $story->detail }}</p>
            @endif

            @if (filled($story->destination))
                <p class="shrink-0 text-[11px] text-ink">Destination: <strong>{{ $story->destination }}</strong></p>
            @endif

            @if (filled($test))
                {{-- Score card: overall in the gold circle, the four sections beside it. --}}
                <div class="flex w-full shrink-0 items-center gap-2 rounded-xl border border-gold bg-gradient-to-br from-ink to-[#1c3a70] p-1.5 text-white shadow-lift">
                    <p class="grid size-12 shrink-0 place-content-center rounded-full border-2 border-[#f6d98b] bg-gradient-to-br from-[#f6d98b] to-gold text-center text-ink">
                        <span class="sr-only">{{ $overall ? "$test Overall: $overall" : $test }}</span>
                        @if ($overall)
                            <span class="font-display text-base leading-none font-extrabold @sm:text-lg" aria-hidden="true">{{ $overall }}</span>
                        @endif
                        <span class="font-display text-[9px] leading-tight font-extrabold uppercase" aria-hidden="true">{{ $test }}</span>
                    </p>
                    @if ($skills)
                        <ul class="grid min-w-0 flex-1 grid-cols-2 gap-1">
                            @foreach ($skills as $skill => $score)
                                <li class="flex items-center justify-between gap-1 rounded-md bg-white/10 px-1.5 py-1 text-[11px] leading-none whitespace-nowrap" aria-label="{{ $skill }}: {{ $score }}">
                                    {{-- Narrow cards show the first letter only: L, R, W, S. --}}
                                    <span class="text-blue-100 @sm:hidden" aria-hidden="true">{{ $skill[0] }}</span><span class="hidden text-blue-100 @sm:inline">{{ $skill }}</span>
                                    <strong class="font-display text-xs text-[#f6d98b]">{{ $score }}</strong>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="flex-1 text-left font-display text-sm font-extrabold uppercase" aria-hidden="true">{{ $overall ? 'Overall score' : 'Achievement' }}</p>
                    @endif
                </div>
            @endif

            <div class="min-h-0 w-full flex-1 overflow-hidden">
                <blockquote class="{{ filled($test) ? 'line-clamp-1 @sm:line-clamp-2' : 'line-clamp-4' }} text-xs leading-relaxed break-words text-ink">
                    <span class="font-display text-base font-extrabold text-gold" aria-hidden="true">“</span>{{ $story->quote }}<span class="font-display text-base font-extrabold text-gold" aria-hidden="true">”</span>
                </blockquote>
            </div>

            <div class="w-full shrink-0 border-t border-gold pt-1 text-left">
                <p class="font-display text-[10px] font-extrabold text-ink uppercase">{{ $site->get('name') }}</p>
                @if ($domain)<p class="text-[10px] break-all text-ink/70">www.{{ $domain }}</p>@endif
            </div>
        </figcaption>
    </figure>
</div>
