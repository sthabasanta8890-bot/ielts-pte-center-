@props(['light' => false])
<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'flex min-w-0 items-center gap-2.5']) }}>
    @if ($site->logo())
        {{-- On the dark footer the logo sits on a white panel, so dark logos stay visible. --}}
        {{-- Change the logo size here. --}}
        <img style="height: 80px; max-width: 220px" src="{{ $site->logo() }}" alt="{{ $site->get('name') }}"
            class="w-auto object-contain object-left {{ $light ? 'box-content rounded-xl bg-white p-2' : '' }}">
    @else
        <svg class="h-10 w-11 shrink-0 {{ $light ? 'text-white' : 'text-navy' }}" viewBox="0 0 48 44" fill="currentColor"
            aria-hidden="true">
            <path d="M24 2L3 11l21 9 17-7.3V23h3V11z" />
            <path d="M12 18v7c3 3 7 4.5 12 4.5S33 28 36 25v-7l-12 5z" />
            <path d="M4 29c7-2 14 0 19 5v8c-6-5-12-6-19-5zM44 29c-7-2-14 0-19 5v8c6-5 12-6 19-5z" />
        </svg>
        <span class="text-base font-extrabold leading-tight {{ $light ? 'text-white' : 'text-navy' }}">IELTS
            PTE<br>Center</span>
    @endif
</a>
