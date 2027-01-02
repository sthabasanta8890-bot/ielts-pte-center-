@props(['name'])
@php
    // Your own picture wins: public/images/icons/{name}.png (or .svg, .webp)
    $own = collect(['png', 'svg', 'webp'])->map(fn ($ext) => "images/icons/$name.$ext")->first(fn ($file) => is_file(public_path($file)));
    $id = "ci-$name";
@endphp
@if ($own)
    <img src="{{ asset($own) }}?v={{ filemtime(public_path($own)) }}" alt="" class="size-12 shrink-0 object-contain">
@else
    <svg class="size-12 shrink-0" viewBox="0 0 48 48" aria-hidden="true" style="filter: drop-shadow(0 3px 3px rgb(13 35 75 / 0.28))">
        @switch($name)
            @case('pin')
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6d9be0"/><stop offset="0.5" stop-color="#2a5599"/><stop offset="1" stop-color="#0d234b"/></linearGradient>
                </defs>
                <ellipse cx="24" cy="41.500" rx="15" ry="5" fill="#2f9d94"/><ellipse cx="24" cy="40.500" rx="10" ry="3" fill="#6fd0c4"/>
                <path fill="url(#{{ $id }})" d="M24 2C15.700 2 9 8.600 9 16.800 9 27 24 41 24 41s15-14 15-24.200C39 8.600 32.300 2 24 2z"/>
                <circle cx="24" cy="17" r="6" fill="#fff"/>
                <path d="M13 16c0-6 4-10 9-11" fill="none" stroke="#fff" stroke-opacity="0.65" stroke-width="2.500" stroke-linecap="round"/>
                @break
            @case('phone')
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6fc3ff"/><stop offset="0.5" stop-color="#1f6fe0"/><stop offset="1" stop-color="#0b3a96"/></linearGradient>
                </defs>
                <path fill="url(#{{ $id }})" d="M9.500 5.500c2-2 5-2 6.500 0l4.500 6.500c1.200 1.800.9 3.800-.6 5.200l-2.600 2.400c2.700 5.200 6.400 9 11.600 11.600l2.400-2.600c1.400-1.500 3.400-1.800 5.200-.6l6.500 4.500c2 1.500 2 4.500 0 6.500l-2.700 2.700c-2 2-5 2.700-8 2C19 40.500 7.500 29 4.300 15.700c-.7-3 0-6 2-8z"/>
                <path d="M8 12c1 10 9 21 21 27" fill="none" stroke="#fff" stroke-opacity="0.35" stroke-width="2" stroke-linecap="round"/>
                <g fill="none" stroke="#e9a72e" stroke-width="3" stroke-linecap="round"><path d="M28 12c4.500.8 7.200 3.500 8 8"/><path d="M29 4c8.500 1 14 6.500 15 15"/></g>
                @break
            @case('mail')
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffd884"/><stop offset="1" stop-color="#df8b1c"/></linearGradient>
                </defs>
                <path fill="#c97812" d="M4 19L24 5l20 14v3H4z"/>
                <rect x="10" y="10" width="28" height="22" rx="2" fill="#fff"/>
                <path d="M17 17h14M17 22h14" stroke="#2a64c4" stroke-width="2.500" stroke-linecap="round"/>
                <path fill="url(#{{ $id }})" d="M4 19l20 14 20-14v21a3 3 0 01-3 3H7a3 3 0 01-3-3z"/>
                <path d="M5 42l15-13M43 42L28 29" stroke="#fff" stroke-opacity="0.6" stroke-width="1.500" stroke-linecap="round"/>
                @break
            @case('clock')
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fbe7ae"/><stop offset="0.45" stop-color="#b98c3c"/><stop offset="0.7" stop-color="#f1d48c"/><stop offset="1" stop-color="#7a5a22"/></linearGradient>
                    <radialGradient id="{{ $id }}-face" cx="0.4" cy="0.35" r="0.75"><stop offset="0.6" stop-color="#fff"/><stop offset="1" stop-color="#dfe4ec"/></radialGradient>
                </defs>
                <circle cx="24" cy="24" r="21" fill="url(#{{ $id }})"/>
                <circle cx="24" cy="24" r="16.500" fill="url(#{{ $id }}-face)"/>
                <path d="M24 10v3M24 35v3M10 24h3M35 24h3" stroke="#475569" stroke-width="1.800" stroke-linecap="round"/>
                <path d="M24 14.500V24l7 4.500" fill="none" stroke="#1f2937" stroke-width="2.800" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="24" cy="24" r="2" fill="#b98c3c"/>
                @break
            @default
                <defs>
                    <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6df29a"/><stop offset="1" stop-color="#0c8f43"/></linearGradient>
                </defs>
                <circle cx="24" cy="24" r="21" fill="url(#{{ $id }})"/>
                <ellipse cx="22" cy="12" rx="13" ry="7" fill="#fff" fill-opacity="0.25"/>
                <g transform="translate(9 9) scale(1.25)" fill="none" stroke="#fff" stroke-width="1.900" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20l1.3-4A8.500 8.500 0 1112 20.500a8.500 8.500 0 01-4-1z"/><path d="M9 8c-.5 3 3.500 7 6.500 7l1-1.500-2.500-1-1 1c-1.500-.5-2.500-1.500-3-3l1-1-1-2.500z"/></g>
        @endswitch
    </svg>
@endif
