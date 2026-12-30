<x-layouts.app title="Your result" noindex>
    <div class="wrap max-w-3xl py-10">
        <p class="eyebrow">Practice result</p>
        <h1 class="mt-1 text-2xl">{{ $attempt->practiceTest->title }}</h1>
        <p class="mt-4 text-4xl font-extrabold text-brand">{{ $attempt->score }} / {{ $attempt->total }}</p>
        <p class="text-sm">This is a practice score, not an official IELTS or PTE result.</p>
        <ol class="mt-6 space-y-3">
            @foreach ($attempt->results ?? [] as $result)
                <li class="card">
                    <p class="font-bold text-navy">{{ $loop->iteration }}. {{ $result['prompt'] }}</p>
                    <p class="mt-2 font-semibold {{ $result['correct'] ? 'text-green-800' : 'text-red-700' }}">{{ $result['correct'] ? 'Correct' : 'Not correct' }} · Your answer: {{ $result['given'] !== '' ? $result['given'] : 'No answer' }}</p>
                    @unless ($result['correct'])<p>Correct answer: {{ $result['answer'] }}</p>@endunless
                </li>
            @endforeach
        </ol>
        <a href="{{ route('portal') }}" class="btn-primary mt-6">Back to my portal</a>
    </div>
</x-layouts.app>
