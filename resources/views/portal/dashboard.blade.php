<x-layouts.app title="My portal" noindex>
    <div class="wrap py-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div><p class="eyebrow">Student portal</p><h1 class="mt-1 text-2xl sm:text-3xl">Hello, {{ auth()->user()->name }}</h1></div>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-outline">Sign out</button></form>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <section class="card">
                <h2 class="text-lg">My courses</h2>
                @forelse ($enrollments as $enrollment)
                    <div class="mt-4 rounded-xl bg-mist p-4">
                        <h3>{{ $enrollment->batch->course->title }}</h3>
                        <p class="text-sm">{{ $enrollment->batch->name }} · {{ $enrollment->batch->schedule ?: 'Schedule to be confirmed' }} · {{ \App\Models\Enrollment::STATUSES[$enrollment->status] ?? $enrollment->status }}</p>
                        @if ($enrollment->status !== 'dropped')
                            <ul class="mt-2">@foreach ($enrollment->batch->course->resources as $resource)<li><a href="{{ route('resource.download', $resource) }}" class="inline-flex items-center gap-2 py-1.5 text-sm font-semibold text-brand"><x-ui-icon name="document" class="size-4" />{{ $resource->title }}</a></li>@endforeach</ul>
                        @endif
                    </div>
                @empty
                    <p class="mt-3 text-sm">You are not enrolled in a course yet.</p>
                @endforelse
            </section>

            <section class="card">
                <h2 class="text-lg">My applications</h2>
                @forelse ($applications as $application)
                    <div class="mt-4 rounded-xl bg-mist p-4">
                        <h3>{{ $application->destination?->name ?? 'Destination to be decided' }}</h3>
                        <p class="text-sm">{{ collect([$application->institution, $application->program])->filter()->join(' · ') }}</p>
                        <p class="mt-2 inline-block rounded-full bg-navy px-3 py-1 text-xs font-bold text-white">{{ \App\Models\Application::STAGES[$application->stage] ?? $application->stage }}</p>
                        @if ($application->counselor)<p class="mt-2 text-sm">Counselor: {{ $application->counselor->name }}</p>@endif
                        @if ($application->student_note)<p class="mt-2 text-sm whitespace-pre-line">{{ $application->student_note }}</p>@endif
                        <ul>@foreach ($application->documents as $document)<li><a href="{{ route('document.download', $document) }}" class="inline-flex items-center gap-2 py-1.5 text-sm font-semibold text-brand"><x-ui-icon name="document" class="size-4" />{{ $document->title }}</a></li>@endforeach</ul>
                    </div>
                @empty
                    <p class="mt-3 text-sm">No applications yet.</p>
                @endforelse
            </section>

            <section class="card">
                <h2 class="text-lg">Practice tests</h2>
                <p class="text-sm">Results are for practice only and are not official scores.</p>
                @forelse ($tests as $test)
                    <form method="POST" action="{{ route('test.start', $test) }}" class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl bg-mist p-4">
                        @csrf
                        <div><h3 class="text-base">{{ $test->title }}</h3><p class="text-sm">{{ strtoupper($test->type) }} · {{ $test->questions_count }} questions · {{ $test->duration_minutes }} minutes</p></div>
                        <button class="btn-primary">Start</button>
                    </form>
                @empty
                    <p class="mt-3 text-sm">No tests are available yet.</p>
                @endforelse
            </section>

            <section class="card">
                <h2 class="text-lg">Recent results</h2>
                <ul class="mt-2 divide-y divide-slate-100">
                    @forelse ($attempts as $attempt)
                        <li><a href="{{ route('attempt', $attempt) }}" class="flex items-center justify-between gap-3 py-3"><span><span class="block font-semibold text-navy">{{ $attempt->practiceTest->title }}</span><span class="text-xs">{{ $attempt->started_at->format('j M Y, g:i a') }}</span></span><span class="font-bold text-brand">{{ $attempt->submitted_at ? $attempt->score.' / '.$attempt->total : 'Continue' }}</span></a></li>
                    @empty
                        <li class="py-2 text-sm">No attempts yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-layouts.app>
