@props(['destination'])
<a href="{{ route('destination', $destination) }}" class="group relative block overflow-hidden rounded-2xl bg-mist shadow-sm">
    <img src="{{ $destination->image ? Storage::disk('public')->url($destination->image) : asset('images/destinations/'.(file_exists(public_path('images/destinations/'.$destination->slug.'.svg')) ? $destination->slug : 'canada').'.svg') }}" alt="" loading="lazy" class="aspect-[4/3.4] w-full object-cover transition duration-300 group-hover:scale-105">
    <span class="absolute inset-x-0 bottom-0 flex items-center justify-between gap-2 bg-gradient-to-t from-navy/95 to-transparent px-3 pt-10 pb-3 text-sm font-bold text-white sm:px-4 sm:text-base">{{ $destination->name }} <x-ui-icon name="arrow" class="size-4" /></span>
</a>
