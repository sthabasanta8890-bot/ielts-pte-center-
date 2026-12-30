<x-layouts.app title="Contact Us" description="Visit or contact IELTS PTE Center in Gangabu, Kathmandu.">
    <x-page-head title="Contact Us" eyebrow="Get in touch">Call, message or visit us. We are happy to answer your questions.</x-page-head>
    <section class="wrap grid gap-8 py-12 lg:grid-cols-[1fr_1.2fr]">
        <div class="space-y-4">
            <ul class="card space-y-4">
                <li class="flex gap-3"><x-ui-icon name="pin" class="text-brand" /><span><strong class="block text-navy">Address</strong>{{ $site->get('address') }}</span></li>
                <li class="flex gap-3"><x-ui-icon name="phone" class="text-brand" /><span><strong class="block text-navy">Phone</strong><a href="{{ $site->telLink() }}" class="underline">{{ $site->get('phone') }}</a></span></li>
                @if ($site->whatsappLink())<li class="flex gap-3"><x-ui-icon name="whatsapp" class="text-brand" /><span><strong class="block text-navy">WhatsApp</strong><a href="{{ $site->whatsappLink() }}" target="_blank" rel="noopener" class="underline">Start a chat</a></span></li>@endif
                <li class="flex gap-3"><x-ui-icon name="mail" class="text-brand" /><span class="min-w-0"><strong class="block text-navy">Email</strong><a href="mailto:{{ $site->get('email') }}" class="break-all underline">{{ $site->get('email') }}</a></span></li>
                <li class="flex gap-3"><x-ui-icon name="clock" class="text-brand" /><span><strong class="block text-navy">Opening hours</strong>{{ $site->get('hours') ?: 'Please call to confirm' }}</span></li>
            </ul>
            <iframe title="Map showing our location" src="https://maps.google.com/maps?q={{ urlencode($site->get('map_query')) }}&output=embed" class="h-72 w-full rounded-2xl border border-slate-200" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($site->get('map_query')) }}" target="_blank" rel="noopener" class="btn-outline">Get directions</a>
        </div>
        <div class="self-start"><x-inquiry-form /></div>
    </section>
</x-layouts.app>
