<x-layouts.app title="Success Stories" description="Stories shared with permission by our students.">
    <x-page-head title="Success Stories" eyebrow="Students">Shared with our students’ permission.</x-page-head>
    <section class="mx-auto w-full px-4 py-12" style="max-width: 90rem">
        <ul class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">@foreach ($stories as $story)<li><x-story-card :$story /></li>@endforeach</ul>
        @if ($stories->isEmpty())<div class="card text-center"><p>Student stories will appear here soon.</p><a href="{{ route('contact') }}" class="btn-primary mt-4">Contact us</a></div>@endif
        <div class="mt-8">{{ $stories->links() }}</div>
    </section>
    <x-cta />
</x-layouts.app>
