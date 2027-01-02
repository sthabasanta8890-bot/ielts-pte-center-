@php
    $place = $site->get('name').', '.$site->get('map_query');
    $mapUrl = $site->url('map_url') ?? 'https://www.google.com/maps/search/?api=1&query='.urlencode($place);
    $serif = "font-family: 'Playfair Display Variable', Georgia, serif";

    // label, text, link, icon, button text
    $contacts = array_filter([
        ['Address', $site->get('address'), $mapUrl, 'pin', 'View on Google Maps'],
        ['Phone', $site->get('phone'), $site->telLink(), 'phone', 'Call Now'],
        $site->whatsappLink() ? ['WhatsApp', 'Start a Chat', $site->whatsappLink(), 'whatsapp', 'WhatsApp'] : null,
        ['Email', $site->get('email'), 'mailto:'.$site->get('email'), 'mail', null],
        ['Opening Hours', $site->get('hours') ?: 'Please call to confirm', null, 'clock', null],
    ]);
@endphp
<x-layouts.app title="Contact Us" description="Visit or contact IELTS PTE Center in Gangabu, Kathmandu.">
    <div class="relative overflow-hidden" style="isolation: isolate">
        {{-- Soft decorative rings in the top corner --}}
        <div class="pointer-events-none absolute rounded-full border border-gold/20" style="width: 34rem; height: 34rem; top: -14rem; right: -10rem; z-index: -1" aria-hidden="true"></div>
        <div class="pointer-events-none absolute rounded-full border border-gold/20" style="width: 46rem; height: 46rem; top: -20rem; right: -16rem; z-index: -1" aria-hidden="true"></div>

        <section class="home-wrap pt-10 pb-6 sm:pt-14">
            <p class="flex items-center gap-3 text-sm font-bold tracking-[0.12em] uppercase" style="color: #8a6a24"><span class="h-px w-9 bg-gold"></span>Get in touch</p>
            <h1 class="mt-3 text-4xl font-bold text-ink sm:text-5xl" style="{{ $serif }}">Let’s Connect <span class="text-gold">/</span> Contact Us</h1>
            <p class="mt-4 max-w-md text-lg">Have questions about IELTS, PTE, or studying abroad? We’re here to guide you every step of the way.</p>
        </section>

        <section class="home-wrap grid items-start gap-6 pb-14 lg:grid-cols-[1fr_1.2fr]">
            <div class="min-w-0 space-y-3">
                <ul class="space-y-3">
                    @foreach ($contacts as [$label, $text, $link, $icon, $action])
                        <li class="premium lift flex flex-wrap items-center gap-x-4 gap-y-2 px-4 py-3.5">
                            <x-glass-icon :name="$icon" />
                            <span class="min-w-0 flex-1" style="min-width: 10rem">
                                <strong class="block font-display text-ink">{{ $label }}</strong>
                                @if ($link)
                                    <a href="{{ $link }}" class="text-sm break-words hover:text-royal hover:underline" @if (str_starts_with($link, 'http')) target="_blank" rel="noopener" @endif>{{ $text }}</a>
                                @else
                                    <span class="text-sm">{{ $text }}</span>
                                @endif
                            </span>
                            @if ($action)
                                <a href="{{ $link }}" class="inline-flex min-h-9 items-center gap-1.5 rounded-full border border-[#e3d3ae] bg-[#f7efdd] px-3.5 text-xs font-bold text-ink hover:border-gold" @if (str_starts_with($link, 'http')) target="_blank" rel="noopener" @endif><x-ui-icon :name="$icon" class="size-4" />{{ $action }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
                <div class="premium overflow-hidden">
                    <iframe title="Map showing our location" src="https://maps.google.com/maps?q={{ urlencode($place) }}&output=embed" class="block h-72 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="btn-cream w-full">Open in Google Maps <x-ui-icon name="arrow" class="size-4" /></a>
            </div>
            <div class="min-w-0"><x-inquiry-form /></div>
        </section>
    </div>
</x-layouts.app>
