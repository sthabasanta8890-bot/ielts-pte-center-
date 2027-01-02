{{-- Links are added in Admin → Site settings. Until then the icons are shown without a link. --}}
<ul {{ $attributes->merge(['class' => 'flex items-center gap-2']) }}>
    @foreach (['facebook', 'youtube', 'instagram', 'linkedin'] as $network)
        <li>
            @if ($site->url($network))
                <a href="{{ $site->url($network) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" class="grid size-8 place-items-center rounded-full bg-white/10 hover:bg-white/25"><x-social-icon :name="$network" class="size-4" /></a>
            @else
                <span title="{{ ucfirst($network) }} link coming soon" class="grid size-8 place-items-center rounded-full bg-white/10"><x-social-icon :name="$network" class="size-4" /></span>
            @endif
        </li>
    @endforeach
</ul>
