<x-layouts.app :title="$attempt->practiceTest->title" noindex>
    @php $test = $attempt->practiceTest; @endphp
    <div class="wrap py-6" x-data="testTimer({{ max(0, (int) now()->diffInSeconds($attempt->expires_at)) }}, @js(route('attempt.save', $attempt)), @js(csrf_token()))">
        <div class="sticky top-18 z-20 flex items-center justify-between gap-3 rounded-xl bg-navy px-4 py-3 text-white">
            <p class="font-bold">Time left: <span x-text="clock" role="timer">--:--</span></p>
            <p class="text-sm" role="status" x-text="status"></p>
        </div>
        <h1 class="mt-6 text-2xl">{{ $test->title }}</h1>
        <p class="mt-2">{{ $test->instructions }}</p>
        <div class="mt-6 grid gap-6 {{ $test->passage ? 'lg:grid-cols-2' : '' }}">
            @if ($test->passage)<article class="card self-start whitespace-pre-line leading-relaxed">{{ $test->passage }}</article>@endif
            <form x-ref="form" method="POST" action="{{ route('attempt.submit', $attempt) }}" @change="queueSave()" @input="queueSave()" class="space-y-4">
                @csrf
                @foreach ($test->questions as $question)
                    <fieldset class="card">
                        <legend class="sr-only">Question {{ $loop->iteration }}</legend>
                        <p class="font-bold text-navy" id="q{{ $question->id }}">{{ $loop->iteration }}. {{ $question->prompt }}</p>
                        @if ($question->kind === 'choice')
                            @foreach ($question->options ?? [] as $option)
                                <label class="mt-2 flex items-center gap-3 rounded-lg border border-slate-200 p-3 has-checked:border-brand has-checked:bg-mist">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}" class="size-5 accent-navy" @checked(($attempt->answers[$question->id] ?? null) === $option)>{{ $option }}
                                </label>
                            @endforeach
                        @else
                            <input class="field" name="answers[{{ $question->id }}]" value="{{ $attempt->answers[$question->id] ?? '' }}" maxlength="255" autocomplete="off" aria-labelledby="q{{ $question->id }}">
                        @endif
                    </fieldset>
                @endforeach
                <button class="btn-primary w-full">Submit answers</button>
            </form>
        </div>
    </div>
</x-layouts.app>
