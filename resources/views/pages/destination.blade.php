<x-layouts.app :title="'Study in '.$destination->name" :description="$destination->summary">
    <x-page-head :title="'Study in '.$destination->name" eyebrow="Study Abroad">{{ $destination->summary }}</x-page-head>
    <section class="wrap grid gap-10 py-12 lg:grid-cols-[1.3fr_1fr]">
        <div>
            <div class="prose-site">{!! Str::markdown($destination->overview ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            @if ($destination->requirements)
                <h2 class="h2 mt-8">General requirements</h2>
                <div class="prose-site mt-2 rounded-2xl bg-mist p-6">{!! Str::markdown($destination->requirements, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            @endif
            <p class="mt-4 text-sm"><strong>Disclaimer:</strong> This is general information, not immigration or legal advice.</p>
            @if ($others->isNotEmpty())
                <h2 class="h2 mt-10">Other destinations</h2>
                <ul class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">@foreach ($others as $other)<li><x-destination-card :destination="$other" /></li>@endforeach</ul>
            @endif
        </div>
        <div class="self-start lg:sticky lg:top-24"><x-inquiry-form type="study_abroad" :interest="'Study in '.$destination->name" title="Talk to a counselor" /></div>
    </section>
</x-layouts.app>
