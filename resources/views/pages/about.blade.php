<x-layouts.app title="About Us" description="About IELTS PTE Center in Gangabu, Kathmandu.">
    <x-page-head title="About IELTS PTE Center" eyebrow="About">A preparation and study abroad consultancy center in Gangabu, Kathmandu.</x-page-head>
    <section class="wrap grid gap-6 py-12 md:grid-cols-3">
        @foreach ([['compass', 'Our mission', 'Help students prepare well and make informed decisions about studying abroad.'], ['cap', 'How we teach', 'Start from your current level, practise all four skills, and learn from feedback on your work.'], ['shield', 'Our promise', 'Honest guidance. We do not guarantee scores, admission or visas; we help you prepare properly.']] as [$icon, $title, $text])
            <div class="card"><x-ui-icon :name="$icon" class="size-9 text-brand" /><h2 class="mt-4 text-xl">{{ $title }}</h2><p class="mt-2">{{ $text }}</p></div>
        @endforeach
    </section>
    @if ($team->isNotEmpty())
        <section class="wrap py-6">
            <h2 class="h2">Meet the team</h2>
            <ul class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($team as $member)
                    <li class="card text-center">
                        @if ($member->photo)<img src="{{ Storage::disk('public')->url($member->photo) }}" alt="{{ $member->name }}" loading="lazy" class="mx-auto size-28 rounded-full object-cover">@else<span class="mx-auto grid size-28 place-items-center rounded-full bg-mist text-3xl font-bold text-navy">{{ mb_substr($member->name, 0, 1) }}</span>@endif
                        <h3 class="mt-4">{{ $member->name }}</h3><p class="text-sm font-semibold text-brand">{{ $member->position }}</p><p class="mt-2 text-sm">{{ $member->bio }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
    <x-cta />
</x-layouts.app>
