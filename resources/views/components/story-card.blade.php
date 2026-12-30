@props(['story'])
<figure class="card flex h-full flex-col">
    <span class="text-5xl leading-none font-extrabold text-brand" aria-hidden="true">“</span>
    <blockquote class="flex-1 text-navy">{{ $story->quote }}</blockquote>
    <figcaption class="mt-5 flex items-center gap-3">
        @if ($story->photo)
            <img src="{{ Storage::disk('public')->url($story->photo) }}" alt="" loading="lazy" class="size-12 rounded-full object-cover">
        @else
            <span class="grid size-12 place-items-center rounded-full bg-mist font-bold text-navy">{{ mb_substr($story->name, 0, 1) }}</span>
        @endif
        <span><span class="block font-bold text-brand">{{ $story->name }}</span><span class="text-sm">{{ $story->detail }}</span></span>
    </figcaption>
</figure>
