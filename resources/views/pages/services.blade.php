<x-layouts.app title="Services" description="Counseling, application support, visa guidance and test preparation.">
    <x-page-head title="Our Services" eyebrow="Services">Support from your first question to your departure.</x-page-head>
    <section class="wrap grid gap-5 py-12 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as $service)
            <div class="card"><span class="grid size-14 place-items-center rounded-2xl bg-mist text-brand"><x-ui-icon :name="$service->icon" class="size-7" /></span><h2 class="mt-4 text-lg">{{ $service->title }}</h2><p class="mt-2 text-sm">{{ $service->summary }}</p></div>
        @endforeach
    </section>
    <x-cta />
</x-layouts.app>
