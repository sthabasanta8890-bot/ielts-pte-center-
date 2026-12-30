<x-layouts.app title="Courses" description="IELTS and PTE preparation courses in Gangabu, Kathmandu.">
    <x-page-head title="Our Courses" eyebrow="IELTS & PTE">Choose the course that matches your goal. Not sure? We can help you decide.</x-page-head>
    <section class="wrap grid gap-6 py-12 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <x-course-card heading="h2" :type="$course->type" :title="$course->title" :summary="$course->summary" :features="$course->features" :url="route('course', $course)" />
        @empty
            <p>Courses will be listed here soon.</p>
        @endforelse
    </section>
    <x-cta />
</x-layouts.app>
