@php $name = strtoupper($type); @endphp
<x-layouts.app :title="$name.' Preparation'" :description="$name.' preparation classes and mock tests in Gangabu, Kathmandu.'">
    <x-page-head :title="$name.' Preparation'" eyebrow="Courses">{{ $type === 'ielts' ? 'Prepare for Listening, Reading, Writing and Speaking with guided practice.' : 'Prepare for the computer-based PTE Academic test with question-by-question practice.' }}</x-page-head>
    <section class="wrap grid gap-10 py-12 lg:grid-cols-[1.2fr_1fr]">
        <div class="space-y-6">
            @forelse ($courses as $course)
                <x-course-card heading="h2" :type="$course->type" :title="$course->title" :summary="$course->summary" :features="$course->features" :url="route('course', $course)" />
            @empty
                <p>Class details will be listed here soon. Send us a message for current options.</p>
            @endforelse
            @if ($faqs->isNotEmpty())
                <div class="pt-4"><h2 class="h2">Common questions</h2><div class="mt-4">@include('partials.faqs')</div></div>
            @endif
        </div>
        <div class="self-start"><x-inquiry-form type="course" :interest="$name.' Preparation'" title="Ask about classes" /></div>
    </section>
</x-layouts.app>
