@php
    $destinationMenu = \App\Models\Destination::published()->get(['id', 'slug', 'name']);
    $menu = [
        ['Home', route('home'), request()->routeIs('home'), []],
        ['About', route('about'), request()->routeIs('about'), []],
        ['Courses', route('courses'), request()->routeIs('courses', 'course', 'ielts', 'pte'), [['All courses', route('courses')], ['IELTS Preparation', route('ielts')], ['PTE Preparation', route('pte')]]],
        ['Study Abroad', route('study-abroad'), request()->routeIs('study-abroad', 'destination'), [['Overview', route('study-abroad')], ...$destinationMenu->map(fn ($d) => [$d->name, route('destination', $d)])->all()]],
        ['Services', route('services'), request()->routeIs('services'), []],
        ['Success Stories', route('stories'), request()->routeIs('stories'), []],
        ['Blog', route('blog'), request()->routeIs('blog', 'post'), []],
        ['Contact', route('contact'), request()->routeIs('contact'), []],
    ];
@endphp
<div class="bg-ink text-white">
    <div class="wrap flex items-center justify-between gap-3 py-1.5 text-xs">
        <div class="flex min-w-0 items-center gap-5">
            <a href="{{ $site->url('map_url') ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($site->get('name').', '.$site->get('map_query')) }}" target="_blank" rel="noopener" class="hidden items-center gap-1.5 py-1 hover:underline md:flex"><x-ui-icon name="pin" class="size-3.5 text-gold" />{{ $site->get('address') }}</a>
            <a href="{{ $site->telLink() }}" class="flex items-center gap-1.5 py-1 whitespace-nowrap"><x-ui-icon name="phone" class="size-3.5 text-gold" />{{ $site->get('phone') }}</a>
            @if ($site->get('email'))
                <a href="mailto:{{ $site->get('email') }}" class="flex min-w-0 items-center gap-1.5 py-1" aria-label="Email {{ $site->get('email') }}"><x-ui-icon name="mail" class="size-3.5 text-gold max-sm:size-5" /><span class="truncate max-sm:hidden">{{ $site->get('email') }}</span></a>
            @endif
        </div>
        <div class="flex shrink-0 items-center gap-4">
            {{-- Students only. Staff open the admin panel by typing /admin in the browser. --}}
            @if (auth()->user()?->role === 'student')
                <a href="{{ route('portal') }}" class="py-1 font-semibold">My portal</a>
            @else
                <span class="flex items-center gap-2 font-semibold whitespace-nowrap">
                    <a href="{{ route('login') }}" class="py-1">Sign in</a>
                    <span class="text-white/40" aria-hidden="true">|</span>
                    <a href="{{ route('register') }}" class="py-1 text-gold">Sign up</a>
                </span>
            @endif
            <x-socials class="hidden lg:flex" />
        </div>
    </div>
</div>

<header class="sticky top-0 z-40 border-b border-[#eadfc6] bg-cream/95 shadow-sm backdrop-blur" x-data="{ open: false }" @keydown.escape.window="open = false">
    <div class="wrap flex h-18 items-center justify-between gap-4">
        <x-logo />

        <nav aria-label="Main" class="hidden xl:block">
            <ul class="flex items-center gap-6 text-sm font-bold text-ink">
                @foreach ($menu as [$label, $url, $active, $children])
                    <li class="group relative">
                        <a href="{{ $url }}" @if($active) aria-current="page" @endif class="flex items-center gap-1 border-b-2 py-6 whitespace-nowrap {{ $active ? 'border-royal text-royal' : 'border-transparent hover:border-gold hover:text-royal' }}">
                            {{ $label }} @if($children)<x-ui-icon name="chevron" class="size-3.5" />@endif
                        </a>
                        @if ($children)
                            <ul class="invisible absolute top-full left-0 min-w-56 rounded-xl border border-slate-100 bg-white p-2 opacity-0 shadow-xl transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                                @foreach ($children as [$childLabel, $childUrl])
                                    <li><a href="{{ $childUrl }}" class="block rounded-lg px-3 py-2 hover:bg-mist">{{ $childLabel }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('book') }}" class="btn-gold hidden sm:inline-flex">Book Consultation <x-ui-icon name="arrow" class="size-4" /></a>
            <button type="button" class="grid size-11 place-items-center rounded-lg text-navy xl:hidden" @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="Menu">
                <span x-show="!open"><x-ui-icon name="menu" class="size-7" /></span>
                <span x-show="open" x-cloak><x-ui-icon name="close" class="size-7" /></span>
            </button>
        </div>
    </div>

    <nav id="mobile-menu" aria-label="Mobile" x-show="open" x-cloak x-transition.opacity class="absolute inset-x-0 top-full max-h-[calc(100dvh-4.5rem)] overflow-y-auto border-t border-slate-100 bg-white shadow-xl xl:hidden">
        <ul class="wrap py-3 font-semibold text-navy">
            @foreach ($menu as [$label, $url, $active, $children])
                <li x-data="{ sub: false }" class="border-b border-slate-100">
                    <div class="flex items-center justify-between">
                        <a href="{{ $url }}" class="flex-1 py-3 {{ $active ? 'text-brand' : '' }}">{{ $label }}</a>
                        @if ($children)
                            <button type="button" class="grid size-11 place-items-center" @click="sub = !sub" :aria-expanded="sub.toString()" aria-label="Show {{ $label }} pages"><x-ui-icon name="chevron" /></button>
                        @endif
                    </div>
                    @if ($children)
                        <ul x-show="sub" x-cloak class="pb-2 pl-4 font-medium text-slate-600">
                            @foreach ($children as [$childLabel, $childUrl])
                                <li><a href="{{ $childUrl }}" class="block py-2.5">{{ $childLabel }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
            <li class="py-3"><a href="{{ route('book') }}" class="btn-gold w-full">Book Consultation</a></li>
        </ul>
    </nav>
</header>
