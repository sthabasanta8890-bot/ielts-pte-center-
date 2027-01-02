@props(['name'])
{{-- Solid brand icons from Font Awesome Free (CC BY 4.0), kept in resources/svg/social. --}}
@php
    $file = resource_path('svg/social/'.basename($name).'.svg');
    $svg = is_file($file) ? file_get_contents($file) : '';
    $svg = str_replace('<svg ', '<svg fill="currentColor" aria-hidden="true" class="'.e($attributes->get('class', 'size-5')).'" ', $svg);
@endphp
{!! $svg !!}
