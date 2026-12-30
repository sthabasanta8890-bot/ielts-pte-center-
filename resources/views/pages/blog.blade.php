<x-layouts.app title="Blog and Resources" description="IELTS, PTE and study abroad tips.">
    <x-page-head title="Blog & Resources" eyebrow="Learn">Practical IELTS, PTE and study abroad tips.</x-page-head>
    <section class="wrap py-12">
        <h2 class="sr-only">Articles</h2>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">@foreach ($posts as $post)<x-post-card :$post />@endforeach</div>
        @if ($posts->isEmpty())<p>Articles are coming soon.</p>@endif
        <div class="mt-8">{{ $posts->links() }}</div>
    </section>
    <x-cta />
</x-layouts.app>
