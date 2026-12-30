<x-layouts.app :title="$course->title" :description="$course->summary">
    <x-page-head :title="$course->title" :eyebrow="strtoupper($course->type).' Preparation'">{{ $course->summary }}</x-page-head>
    <section class="wrap grid gap-10 py-12 lg:grid-cols-[1.3fr_1fr]">
        <div>
            <dl class="grid gap-3 sm:grid-cols-2">
                @foreach (['Duration' => $course->duration, 'Schedule' => $course->schedule, 'Class format' => $course->mode, 'Fee' => $course->fee] as $label => $value)
                    <div class="rounded-xl bg-mist p-4"><dt class="text-xs font-bold uppercase tracking-wider text-brand">{{ $label }}</dt><dd class="mt-1 font-semibold text-navy">{{ $value ?: 'Ask us' }}</dd></div>
                @endforeach
            </dl>
            @if ($course->features)
                <h2 class="h2 mt-8">What’s included</h2>
                <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                    @foreach ($course->features as $feature)<li class="flex gap-2"><x-ui-icon name="check" class="text-brand" />{{ $feature }}</li>@endforeach
                </ul>
            @endif
            <div class="prose-site mt-6">{!! Str::markdown($course->body ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        </div>
        <div class="self-start lg:sticky lg:top-24"><x-inquiry-form type="course" :interest="$course->title" title="Ask about this course" /></div>
    </section>
</x-layouts.app>
