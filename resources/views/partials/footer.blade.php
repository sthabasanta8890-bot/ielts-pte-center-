<footer class="relative overflow-hidden border-t-4 border-gold bg-ink text-sm text-blue-100">
    <img src="{{ asset('images/footer-skyline.jpg') }}" alt="" loading="lazy" class="pointer-events-none absolute w-full object-cover" style="left: 0; bottom: 0; height: 100%; max-height: 26rem; object-position: center bottom; opacity: 0.5; -webkit-mask-image: linear-gradient(to bottom, transparent, #000 75%); mask-image: linear-gradient(to bottom, transparent, #000 75%);">
    <div class="wrap relative grid gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            @if (is_file(public_path('images/logo-light.png')))
                {{-- Optional: a light version of your logo made for the dark footer. --}}
                <a href="{{ route('home') }}"><img src="{{ asset('images/logo-light.png') }}" alt="{{ $site->get('name') }}" class="h-24 w-auto max-w-52 object-contain object-left"></a>
            @else
                <x-logo light />
            @endif
            <p class="mt-3">Learn • Prepare • Fly</p>
        </div>
        <nav aria-label="Footer">
            <p class="font-bold text-white">Quick Links</p>
            <ul class="mt-3 grid grid-cols-2 gap-x-4">
                @foreach (['home' => 'Home', 'about' => 'About Us', 'courses' => 'Courses', 'study-abroad' => 'Study Abroad', 'services' => 'Services', 'blog' => 'Blog', 'faq' => 'FAQ', 'contact' => 'Contact'] as $route => $label)
                    <li><a href="{{ route($route) }}" class="inline-block py-1.5 hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div>
            <p class="font-bold text-white">Contact Us</p>
            <ul class="mt-3 space-y-2.5">
                <li><a href="{{ $site->telLink() }}" class="flex gap-2 hover:text-white"><x-ui-icon name="phone" class="size-4" />{{ $site->get('phone') }}</a></li>
                <li class="flex gap-2"><x-ui-icon name="pin" class="size-4" />{{ $site->get('address') }}</li>
                <li><a href="mailto:{{ $site->get('email') }}" class="flex gap-2 break-all hover:text-white"><x-ui-icon name="mail" class="size-4" />{{ $site->get('email') }}</a></li>
                @if ($site->get('hours'))<li class="flex gap-2"><x-ui-icon name="clock" class="size-4" />{{ $site->get('hours') }}</li>@endif
            </ul>
        </div>
        <div>
            <p class="font-bold text-white">Follow Us</p>
            <x-socials class="mt-3 text-white" />
        </div>
    </div>
    <div class="relative border-t border-gold/30">
        <div class="wrap space-y-3 py-5 text-xs">
            <p>IELTS and PTE are trademarks of their respective owners. This center is an independent preparation provider and does not claim their endorsement.</p>
            <div class="flex flex-wrap items-center justify-between gap-3 pb-14 sm:pr-16 sm:pb-0">
                <p>© {{ date('Y') }} {{ $site->get('name') }}. All rights reserved.</p>
                <p class="flex gap-4"><a href="{{ route('privacy') }}" class="py-1 hover:text-white">Privacy Policy</a><a href="{{ route('terms') }}" class="py-1 hover:text-white">Terms &amp; Conditions</a></p>
            </div>
        </div>
    </div>
</footer>
