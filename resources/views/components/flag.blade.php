{{-- Small national flags as drawings, because Windows does not show flag emoji. --}}
@props(['slug'])
@php
    $flags = [
        'australia' => '<path fill="#012169" d="M0 0h30v20H0z"/><path d="M0 0l15 10M15 0L0 10" stroke="#fff" stroke-width="2"/><path d="M7.5 0v10M0 5h15" stroke="#fff" stroke-width="3.4"/><path d="M7.5 0v10M0 5h15" stroke="#c8102e" stroke-width="1.8"/><g fill="#fff"><circle cx="7.5" cy="15" r="2"/><circle cx="22" cy="4" r="1.2"/><circle cx="26" cy="8" r="1.2"/><circle cx="19" cy="9" r="1.2"/><circle cx="22" cy="16" r="1.4"/></g>',
        'united-kingdom' => '<path fill="#012169" d="M0 0h30v20H0z"/><path d="M0 0l30 20M30 0L0 20" stroke="#fff" stroke-width="4"/><path d="M0 0l30 20M30 0L0 20" stroke="#c8102e" stroke-width="1.6"/><path d="M15 0v20M0 10h30" stroke="#fff" stroke-width="6"/><path d="M15 0v20M0 10h30" stroke="#c8102e" stroke-width="3.6"/>',
        'united-states' => '<path fill="#b22234" d="M0 0h30v20H0z"/><path d="M0 2.3h30M0 5.4h30M0 8.5h30M0 11.5h30M0 14.6h30M0 17.7h30" stroke="#fff" stroke-width="1.5"/><path fill="#3c3b6e" d="M0 0h13v10.8H0z"/><path d="M2 2h10M3.500 4.500h8M2 7h10M3.500 9h8" stroke="#fff" stroke-width="1" stroke-dasharray="1 2" />',
        'canada' => '<path fill="#fff" d="M0 0h30v20H0z"/><path fill="#d52b1e" d="M0 0h7.5v20H0zM22.5 0H30v20h-7.5zM15 3l1.4 3 1.6-.8-.6 4 2.2-2 .6 1.4 2-.4-1 3 1 .6-3.6 3 .4 1.4-3.5-.6.1 3h-1.2l.1-3-3.500.6.4-1.400-3.600-3 1-.600-1-3 2 .400.600-1.400 2.200 2-.600-4 1.600.800z"/>',
        'south-korea' => '<path fill="#fff" d="M0 0h30v20H0z"/><path fill="#cd2e3a" d="M10 10a5 5 0 0110 0z"/><path fill="#0047a0" d="M10 10a5 5 0 0010 0z"/><circle cx="12.500" cy="10" r="2.500" fill="#cd2e3a"/><circle cx="17.500" cy="10" r="2.500" fill="#0047a0"/><g stroke="#000" stroke-width="1"><path d="M4 6l3-4M5.500 7l3-4M21.500 3l3 4M23 2l3 4M4 14l3 4M5.500 13l3 4M21.500 17l3-4M23 18l3-4"/></g>',
    ];
@endphp
@isset($flags[$slug])
    <svg {{ $attributes->merge(['class' => 'h-3.5 w-[1.3rem] shrink-0 rounded-[2px]']) }} viewBox="0 0 30 20" aria-hidden="true">{!! $flags[$slug] !!}</svg>
@endisset
