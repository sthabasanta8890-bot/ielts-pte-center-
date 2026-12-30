@props(['post'])
<article class="card relative flex flex-col transition hover:shadow-lg">
    @if ($post->image)<img src="{{ Storage::disk('public')->url($post->image) }}" alt="" loading="lazy" class="mb-4 aspect-video w-full rounded-xl object-cover">@endif
    <p class="text-xs font-semibold text-slate-500">{{ $post->published_at?->format('j M Y') }}</p>
    <h3 class="mt-2 text-lg"><a href="{{ route('post', $post) }}" class="after:absolute after:inset-0">{{ $post->title }}</a></h3>
    <p class="mt-2 flex-1 text-sm">{{ $post->excerpt }}</p>
    <span class="mt-4 flex items-center gap-1 text-sm font-bold text-brand">Read more <x-ui-icon name="arrow" class="size-4" /></span>
</article>
