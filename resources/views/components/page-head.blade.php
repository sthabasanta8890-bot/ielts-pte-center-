@props(['title', 'eyebrow' => null])
<section class="bg-gradient-to-br from-mist via-white to-blue-100">
    <div class="wrap py-12 sm:py-16">
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h1 class="mt-2 max-w-3xl text-3xl leading-tight sm:text-5xl">{{ $title }}</h1>
        @if (trim($slot))<p class="mt-4 max-w-2xl text-lg">{{ $slot }}</p>@endif
    </div>
</section>
