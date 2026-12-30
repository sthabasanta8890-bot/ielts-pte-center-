@props(['type', 'title', 'summary', 'features' => [], 'url', 'heading' => 'h3'])
<article class="group relative flex overflow-hidden rounded-2xl border border-slate-200 bg-gradient-to-br from-white to-mist shadow-sm transition hover:-translate-y-0.5 hover:shadow-lg">
    <div class="relative z-10 flex-1 p-6">
        <p class="text-4xl font-extrabold tracking-tight {{ $type === 'ielts' ? 'text-red-700' : 'text-brand' }}">{{ strtoupper($type) }}</p>
        <{{ $heading }} class="mt-2 text-lg font-extrabold text-navy"><a href="{{ $url }}" class="after:absolute after:inset-0">{{ $title }}</a></{{ $heading }}>
        <p class="mt-1 text-sm">{{ $summary }}</p>
        <ul class="mt-3 space-y-1.5 text-sm text-navy">
            @foreach (array_slice($features ?? [], 0, 3) as $feature)
                <li class="flex items-center gap-2"><span class="grid size-4 place-items-center rounded-full bg-navy text-white"><x-ui-icon name="check" class="size-3" /></span>{{ $feature }}</li>
            @endforeach
        </ul>
        <span class="mt-4 inline-grid size-9 place-items-center rounded-full bg-navy text-white group-hover:bg-brand"><x-ui-icon name="arrow" class="size-4" /></span>
    </div>
    <img src="{{ asset('images/destinations/'.($type === 'ielts' ? 'united-kingdom' : 'australia').'.svg') }}" alt="" loading="lazy" class="hidden w-2/5 rounded-l-[6rem] object-cover min-[460px]:block">
</article>
