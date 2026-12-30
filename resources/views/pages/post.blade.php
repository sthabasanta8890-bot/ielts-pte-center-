<x-layouts.app :title="$post->title" :description="$post->excerpt">
    <x-page-head :title="$post->title" :eyebrow="$post->published_at->format('j M Y')">{{ $post->excerpt }}</x-page-head>
    <article class="wrap max-w-3xl py-10">
        @if ($post->image)<img src="{{ Storage::disk('public')->url($post->image) }}" alt="" class="mb-6 w-full rounded-2xl">@endif
        <div class="prose-site">{!! Str::markdown($post->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        <a href="{{ route('blog') }}" class="btn-outline mt-8"><x-ui-icon name="left" class="size-4" />All articles</a>
    </article>
    @if ($recent->isNotEmpty())
        <section class="wrap py-6"><h2 class="h2">More reading</h2><div class="mt-5 grid gap-5 md:grid-cols-3">@foreach ($recent as $item)<x-post-card :post="$item" />@endforeach</div></section>
    @endif
    <x-cta />
</x-layouts.app>
