@php
    // Small label on each card, chosen by the icon set for the service in the admin panel.
    $tags = ['compass' => 'Expert Guidance', 'building' => 'Tailored Search', 'document' => 'Fast-Track', 'passport' => 'Step by Step', 'cap' => 'Top Results', 'plane' => 'Final Prep'];

    // Line under the cards. Only keep claims you can prove.
    $proof = [
        ['users', 'Trusted by 5,000+ Students'],
        ['award', 'Accredited Centers'],
    ];
@endphp

<x-layouts.app title="Our Services" description="Study abroad counseling, applications, visa guidance and IELTS / PTE preparation.">
    <div class="overflow-x-clip">

        <section class="home-wrap relative pt-12 pb-4 sm:pt-16">
            <img src="{{ asset('images/world-dots.svg') }}" alt="" class="pointer-events-none absolute top-2 right-0 hidden w-[34rem] opacity-40 md:block">
            <div class="relative">
                <p class="flex flex-wrap items-center gap-3 font-display text-xs font-extrabold tracking-[0.14em] text-ink uppercase">Services
                    <span class="flex items-center gap-2 rounded-full border border-[#eadfc6] bg-cream px-3 py-1 tracking-normal normal-case shadow-premium"><span class="size-1.5 rounded-full bg-gold"></span>Support at every step</span>
                </p>
                <h1 class="mt-4 text-4xl tracking-tight text-ink sm:text-5xl">Our Services</h1>
                <p class="mt-4 max-w-xl text-lg text-ink/80">Support from your first question to your departure.</p>
            </div>
        </section>

        <section class="home-wrap py-8">
            <ul class="flex flex-wrap justify-center gap-6">
                @foreach ($services as $service)
                    <li class="floaty pop w-full sm:w-[calc(50%-0.75rem)] lg:w-[calc(33.333%-1rem)]" style="--delay: {{ $loop->index * 120 }}ms">
                        <div class="elastic group relative h-full overflow-hidden rounded-3xl border border-[#eadfc6] bg-gradient-to-br from-white via-cream to-[#fbf3e0] p-6 shadow-float hover:border-gold">
                            <span class="absolute inset-x-0 top-0 h-1.5 origin-left scale-x-0 bg-gradient-to-r from-gold via-[#f6d98b] to-gold transition duration-500 group-hover:scale-x-100" aria-hidden="true"></span>
                            <x-ui-icon :name="$service->icon" class="pointer-events-none absolute -right-5 -bottom-6 size-32 text-gold/10 transition duration-700 group-hover:scale-110 group-hover:-rotate-12" />
                            <div class="relative flex items-start justify-between gap-3">
                                <span class="grid size-16 place-items-center rounded-2xl border-2 border-gold bg-white text-ink shadow-lift transition duration-500 group-hover:-rotate-6 group-hover:bg-ink group-hover:text-gold"><x-ui-icon :name="$service->icon" class="size-8" /></span>
                                @isset($tags[$service->icon])
                                    <span class="rounded-full border border-[#e3d3ae] bg-[#f7efdd] px-3 py-1 font-display text-xs font-bold text-[#6f551f]">{{ $tags[$service->icon] }}</span>
                                @endisset
                            </div>
                            <h2 class="relative mt-6 text-lg text-ink">{{ $service->title }}</h2>
                            <p class="relative mt-2 text-sm leading-relaxed text-ink/80">{{ $service->summary }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <ul class="mt-9 flex flex-wrap justify-center gap-4">
                @foreach ($proof as [$icon, $label])
                    <li class="flex items-center gap-2 rounded-full border border-[#eadfc6] bg-cream px-5 py-2.5 text-sm font-semibold text-ink shadow-premium"><x-ui-icon :name="$icon" class="size-5 text-[#a9771a]" />{{ $label }}</li>
                @endforeach
            </ul>
        </section>

        <x-cta />
    </div>
</x-layouts.app>
