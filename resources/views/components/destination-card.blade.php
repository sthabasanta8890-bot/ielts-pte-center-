@props(['destination'])
@php
    // Picture uploaded in the admin panel, otherwise public/images/destinations/{slug}.jpg, .png, .webp or .svg.
    $picture = $destination->image ? Storage::disk('public')->url($destination->image) : null;

    foreach (['jpg', 'jpeg', 'png', 'webp', 'svg'] as $extension) {
        $file = "images/destinations/{$destination->slug}.$extension";

        if (! $picture && is_file(public_path($file))) {
            $picture = asset($file).'?v='.filemtime(public_path($file));
        }
    }
@endphp
<a href="{{ route('destination', $destination) }}" class="elastic group flex h-full flex-col overflow-hidden rounded-3xl border-4 border-white bg-cream shadow-float hover:border-gold">
    <span class="relative block overflow-hidden">
        @if ($picture)
            <img src="{{ $picture }}" alt="" loading="lazy" class="aspect-[16/10] w-full object-cover transition duration-700 group-hover:scale-110">
        @else
            <span class="grid aspect-[16/10] w-full place-items-center bg-gradient-to-br from-ink to-royal text-gold"><x-ui-icon name="globe" class="size-14" /></span>
        @endif
        <span class="absolute inset-x-0 bottom-0 flex items-center gap-2.5 bg-gradient-to-t from-ink/95 via-ink/60 to-transparent px-4 pt-10 pb-3 font-display text-lg font-extrabold text-white">
            <x-flag :slug="$destination->slug" />{{ $destination->name }}
            <x-ui-icon name="arrow" class="ml-auto size-5 text-gold transition group-hover:translate-x-1" />
        </span>
    </span>
    <span class="block flex-1 px-4 py-3.5 text-sm text-ink/85">{{ $destination->summary }}</span>
</a>
