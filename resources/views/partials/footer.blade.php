@php
    $mapLink = $site->url('map_url') ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($site->get('name').', '.$site->get('map_query'));

    $quickLinks = [
        ['Home', route('home'), 'home'],
        ['About Us', route('about'), 'users'],
        ['Courses', route('courses'), 'cap'],
        ['Study Abroad', route('study-abroad'), 'globe'],
        ['Services', route('services'), 'shield'],
        ['Blog', route('blog'), 'book'],
        ['FAQ', route('faq'), 'chat'],
        ['Contact', route('contact'), 'mail'],
    ];
    $services = [
        ['IELTS Preparation', route('ielts'), 'book'],
        ['PTE Preparation', route('pte'), 'award'],
        ['Study Abroad Guidance', route('study-abroad'), 'compass'],
        ['Visa Guidance', route('services'), 'passport'],
        ['Application Support', route('services'), 'document'],
    ];
    $brandColours = [
        'facebook' => '#1877f2',
        'youtube' => '#e62117',
        'instagram' => 'linear-gradient(45deg, #f9a03f, #dd2a7b 55%, #8134af)',
        'linkedin' => '#0a66c2',
    ];
    $badge = 'grid size-9 shrink-0 place-items-center rounded-full bg-gold text-ink shadow-premium';
    $heading = 'font-display text-[1.05rem] font-extrabold tracking-wide text-white';
    $link = 'group flex items-center gap-3 py-1.5 text-[0.925rem] transition hover:text-gold';
@endphp
<footer class="relative overflow-hidden bg-ink text-sm text-blue-100">
    <img src="{{ asset('images/footer-skyline.jpg') }}" alt="" loading="lazy" class="pointer-events-none absolute w-full object-cover" style="left: 0; bottom: 0; height: 100%; max-height: 26rem; object-position: center bottom; opacity: 0.5; -webkit-mask-image: linear-gradient(to bottom, transparent, #000 75%); mask-image: linear-gradient(to bottom, transparent, #000 75%);">

    {{-- Curved top edge with a gold line. It takes the colour of the page behind it. --}}
    <svg class="relative block h-8 w-full sm:h-14" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 0H1440V8C1140 62 820 58 520 34 320 18 150 20 0 44Z" style="fill: var(--color-ivory)"/>
        <path d="M1440 8C1140 62 820 58 520 34 320 18 150 20 0 44" fill="none" stroke="#e9b949" stroke-width="4" vector-effect="non-scaling-stroke"/>
    </svg>

    <div class="wrap relative grid gap-10 pt-8 pb-12 sm:grid-cols-2 lg:grid-cols-[1.15fr_0.85fr_1fr_1.15fr] lg:gap-8">
        <div class="flex flex-col items-start lg:border-r lg:border-gold/40 lg:pr-8">
            @if (is_file(public_path('images/logo-light.png')))
                {{-- Optional: a light version of your logo made for the dark footer. --}}
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo-light.png') }}" alt="{{ $site->get('name') }}" class="h-24 w-auto max-w-52 object-contain object-left"></a>
            @else
                <x-logo light />
            @endif
            <p class="mt-4 font-display text-base font-bold tracking-wide text-white">Learn <span class="text-gold">•</span> Prepare <span class="text-gold">•</span> Fly</p>
            <p class="mt-2 max-w-64 leading-relaxed">IELTS and PTE preparation with study-abroad guidance in {{ $site->get('address') }}.</p>
            <ul class="mt-5 flex gap-3" aria-label="Follow us">
                @foreach ($brandColours as $network => $colour)
                    <li>
                        {{-- Links are added in Admin → Site settings. --}}
                        <{{ $site->url($network) ? 'a' : 'span' }} @if ($site->url($network)) href="{{ $site->url($network) }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}" @else title="{{ ucfirst($network) }} link coming soon" @endif class="grid size-10 place-items-center rounded-full text-white shadow-premium ring-1 ring-white/30 transition hover:-translate-y-1" style="background: {{ $colour }}"><x-social-icon :name="$network" class="size-5" /></{{ $site->url($network) ? 'a' : 'span' }}>
                    </li>
                @endforeach
            </ul>
        </div>

        @foreach ([['Quick Links', 'link', $quickLinks], ['Our Services', 'star', $services]] as [$title, $titleIcon, $items])
            <nav aria-label="{{ $title }}">
                <p class="flex items-center gap-3"><span class="{{ $badge }}"><x-ui-icon :name="$titleIcon" class="size-5" /></span><span class="{{ $heading }}">{{ $title }}</span></p>
                <ul class="mt-4">
                    @foreach ($items as [$label, $url, $icon])
                        <li><a href="{{ $url }}" class="{{ $link }}"><x-ui-icon :name="$icon" class="size-4 text-gold transition group-hover:scale-125" />{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach

        <div>
            <p class="flex items-center gap-3"><span class="{{ $badge }}"><x-ui-icon name="headset" class="size-5" /></span><span class="{{ $heading }}">Contact Us</span></p>
            <ul class="mt-4 space-y-3 text-[0.925rem]">
                <li><a href="{{ $site->telLink() }}" class="flex items-center gap-3 hover:text-gold"><span class="grid size-8 shrink-0 place-items-center rounded-full text-white" style="background: #1f6fe0"><x-ui-icon name="phone" class="size-4" /></span>{{ $site->get('phone') }}</a></li>
                <li><a href="mailto:{{ $site->get('email') }}" class="flex items-center gap-3 hover:text-gold"><span class="grid size-8 shrink-0 place-items-center rounded-full text-ink" style="background: #e9b949"><x-ui-icon name="mail" class="size-4" /></span><span class="min-w-0 break-all">{{ $site->get('email') }}</span></a></li>
                <li><a href="{{ $mapLink }}" target="_blank" rel="noopener" class="flex items-center gap-3 hover:text-gold"><span class="grid size-8 shrink-0 place-items-center rounded-full text-white" style="background: #0f8f83"><x-ui-icon name="pin" class="size-4" /></span>{{ $site->get('address') }}</a></li>
                @if ($site->get('hours'))
                    <li class="flex items-center gap-3"><span class="grid size-8 shrink-0 place-items-center rounded-full bg-white/15 text-white"><x-ui-icon name="clock" class="size-4" /></span>{{ $site->get('hours') }}</li>
                @endif
            </ul>
        </div>
    </div>

    <div class="relative border-t border-gold/40" style="background: rgb(6 20 46 / 0.65)">
        <div class="wrap py-4 text-xs">
            <p class="text-[0.7rem] text-blue-200/80">IELTS and PTE are trademarks of their respective owners. This center is an independent preparation provider and does not claim their endorsement.</p>
            {{-- The space on the right and below keeps the WhatsApp button from covering these. --}}
            <div class="mt-3 flex flex-wrap items-center justify-between gap-x-6 gap-y-2 pb-16 sm:pr-16 sm:pb-0">
                <p>© {{ date('Y') }} {{ $site->get('name') }}. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <a href="{{ route('privacy') }}" class="py-1 hover:text-gold">Privacy Policy</a>
                    <a href="{{ route('terms') }}" class="py-1 hover:text-gold">Terms &amp; Conditions</a>
                    <p class="text-[0.65rem] text-blue-200/80">Developed by <a href="https://basantashrestha1.com.np" target="_blank" rel="noopener" class="font-semibold text-gold hover:underline">Basanta Shrestha</a></p>
                    <a href="#" aria-label="Back to top" class="grid size-9 place-items-center rounded-full bg-gold text-ink shadow-premium transition hover:-translate-y-1"><x-ui-icon name="up" class="size-5" /></a>
                </div>
            </div>
        </div>
    </div>
</footer>
