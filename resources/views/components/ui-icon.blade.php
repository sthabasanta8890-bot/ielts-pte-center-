@props(['name'])
@php
    $paths = [
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6L6 18"/>',
        'chevron' => '<path d="M6 9l6 6 6-6"/>',
        'pin' => '<path d="M12 21s7-6.2 7-11a7 7 0 10-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A15 15 0 013 6a2 2 0 012-2z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M4 7l8 6 8-6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'cap' => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11.5V16c3.5 3 8.500 3 12 0v-4.500M22 9v6"/>',
        'star' => '<path d="M12 3l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2 7.500 14 3 9.600l6.2-.9z"/>',
        'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c5 5 5 13 0 18M12 3c-5 5-5 13 0 18"/>',
        'headset' => '<path d="M4 14v-2a8 8 0 0116 0v2"/><rect x="3" y="13" width="4" height="6" rx="1.500"/><rect x="17" y="13" width="4" height="6" rx="1.500"/><path d="M19 19c0 1.500-2 2.500-5 2.500"/>',
        'trophy' => '<path d="M8 4h8v6a4 4 0 01-8 0zM8 6H4c0 3 2 5 4 5M16 6h4c0 3-2 5-4 5M12 14v4M8 21h8M10 18h4"/>',
        'users' => '<circle cx="9" cy="8" r="3.500"/><path d="M3 20c0-4 2.500-6 6-6s6 2 6 6M16 5a3.500 3.500 0 010 6.500M17 14c2.500.5 4 2.500 4 6"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.500 8-8 9-4.500-1-8-4-8-9V6z"/><path d="M8.500 12l2.500 2.500 4.500-5"/>',
        'compass' => '<circle cx="12" cy="12" r="9"/><path d="M15.500 8.500l-2 5-5 2 2-5z"/>',
        'building' => '<path d="M4 21V5l8-2v18M12 9l8 2v10M2 21h20M7 8h2M7 12h2M7 16h2M15 14h2M15 17h2"/>',
        'document' => '<path d="M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 16h6"/>',
        'passport' => '<rect x="5" y="3" width="14" height="18" rx="2"/><circle cx="12" cy="10" r="3.500"/><path d="M9 17h6"/>',
        'plane' => '<path d="M21 3L3 10.500l7 3 3 7z"/><path d="M10 13.500L21 3"/>',
        'play' => '<path d="M8 5l11 7-11 7z"/>',
        'whatsapp' => '<path d="M4 20l1.3-4A8.500 8.500 0 1112 20.500a8.500 8.500 0 01-4-1z"/><path d="M9 8c-.5 3 3.500 7 6.500 7l1-1.500-2.500-1-1 1c-1.500-.5-2.500-1.500-3-3l1-1-1-2.500z"/>',
        'facebook' => '<path d="M14 21v-8h3l.5-3.500H14V7.500c0-1 .5-1.800 2-1.800h1.700V2.800C17 2.700 16 2.600 15 2.600c-2.800 0-4.500 1.700-4.500 4.700v2.200H7.500V13h3v8"/>',
        'youtube' => '<rect x="2.500" y="6" width="19" height="12" rx="4"/><path d="M10 9.500l5 2.500-5 2.500z"/>',
        'instagram' => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.800"/><path d="M16.800 7.200h.01"/>',
        'linkedin' => '<rect x="3.500" y="3.500" width="17" height="17" rx="3"/><path d="M8 10.500V16.500M8 7.500h.01M12 16.500v-6M12 13c.5-3 4.500-3.500 4.500 0v3.500"/>',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? $paths['check'] !!}</svg>
