@props(['title' => null, 'description' => null, 'image' => null, 'noindex' => false])
@php
    $pageTitle = $title
        ? $title . ' | ' . $site->get('name')
        : $site->get('name') . ' | IELTS, PTE and Study Abroad in Gangabu, Kathmandu';
    $pageDescription =
        $description ?? 'Expert IELTS and PTE preparation and study abroad consultancy in Gangabu, Kathmandu.';
    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'EducationalOrganization',
        'name' => $site->get('name'),
        'url' => route('home'),
        'telephone' => $site->get('phone'),
        'email' => $site->get('email'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => $site->get('address'), 'addressCountry' => 'NP'],
    ]);
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if ($noindex)
        <meta name="robots" content="noindex">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $image ?? $site->heroImage() }}">
    <meta name="theme-color" content="#0a1f47">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">

    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">

    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('android-chrome-512x512.png') }}">

    <script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        div:has(> img[alt^="Our team at"]) {
            width: fit-content;
            max-width: 100%;
            justify-self: center;
        }

        img[alt^="Our team at"] {
            display: block;
            aspect-ratio: auto;
            width: auto;
            height: auto;
            max-width: 100%;
            max-height: 40rem;
        }
    </style>
</head>

<body>
    <a href="#main"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Skip
        to content</a>
    @include('partials.header')
    <main id="main">{{ $slot }}</main>
    @include('partials.footer')
    @if ($site->whatsappLink())
        <a href="{{ $site->whatsappLink() }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp"
            class="fixed right-4 bottom-4 z-30 grid size-13 place-items-center rounded-full bg-[#1f9d55] text-white shadow-lg hover:scale-105"><x-ui-icon
                name="whatsapp" class="size-7" /></a>
    @endif
</body>

</html>
