<x-layouts.app title="Study Abroad" description="Study abroad counseling for Australia, the United Kingdom, the United States and Canada.">
    <x-page-head title="Study Abroad" eyebrow="Consultancy">Course selection, applications and visa guidance, explained clearly.</x-page-head>
    <section class="wrap py-12">
        <h2 class="h2">Choose a destination</h2>
        <ul class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($destinations as $destination)
                <li><x-destination-card :$destination /><p class="mt-3 text-sm">{{ $destination->summary }}</p></li>
            @endforeach
        </ul>
    </section>
    <section class="wrap py-6">
        <h2 class="h2">How it works</h2>
        <ol class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([['Counseling', 'Tell us your goals, background and budget.'], ['Shortlist', 'Compare courses, institutions and locations.'], ['Apply', 'Prepare your documents and submit your application.'], ['Visa and departure', 'Understand the visa steps and get ready to travel.']] as [$step, $text])
                <li class="card"><span class="grid size-10 place-items-center rounded-full bg-navy font-bold text-white">{{ $loop->iteration }}</span><h3 class="mt-4">{{ $step }}</h3><p class="mt-1 text-sm">{{ $text }}</p></li>
            @endforeach
        </ol>
        <p class="mt-6 text-sm">Admission and visa decisions are made only by institutions and governments. No consultancy can guarantee them.</p>
    </section>
    <x-cta />
</x-layouts.app>
