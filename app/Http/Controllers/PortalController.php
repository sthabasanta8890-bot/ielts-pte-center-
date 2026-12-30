<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use App\Models\Document;
use App\Models\PracticeTest;
use App\Models\Resource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PortalController extends Controller
{
    /** Seconds allowed after the deadline for a slow connection to deliver the final answers. */
    private const GRACE = 30;

    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('portal.dashboard', [
            'enrollments' => $user->enrollments()->with('batch.course.resources')->latest()->get(),
            'applications' => $user->applications()->with(['destination', 'counselor', 'documents' => fn ($q) => $q->where('visible_to_student', true)])->latest()->get(),
            'tests' => PracticeTest::where('is_published', true)->has('questions')->withCount('questions')->get(),
            'attempts' => $user->attempts()->with('practiceTest')->latest()->take(10)->get(),
        ]);
    }

    public function start(Request $request, PracticeTest $test): RedirectResponse
    {
        abort_unless($test->is_published && $test->questions()->exists(), 404);

        $attempt = $request->user()->attempts()
            ->where('practice_test_id', $test->id)
            ->whereNull('submitted_at')
            ->where('expires_at', '>', now())
            ->first();

        $attempt ??= $request->user()->attempts()->create([
            'practice_test_id' => $test->id,
            'started_at' => now(),
            'expires_at' => now()->addMinutes($test->duration_minutes),
            'answers' => [],
        ]);

        return redirect()->route('attempt', $attempt);
    }

    public function attempt(Request $request, Attempt $attempt): View
    {
        $this->own($request, $attempt);

        if (! $attempt->submitted_at && now()->gt($attempt->expires_at)) {
            $this->grade($attempt, []);
            $attempt->refresh();
        }

        $attempt->load('practiceTest.questions');

        return view($attempt->submitted_at ? 'portal.result' : 'portal.attempt', ['attempt' => $attempt]);
    }

    public function save(Request $request, Attempt $attempt): JsonResponse
    {
        $this->own($request, $attempt);

        if ($attempt->submitted_at || now()->gt($attempt->expires_at->addSeconds(self::GRACE))) {
            return response()->json(['saved' => false], 409);
        }

        $attempt->update(['answers' => $this->answers($request)]);

        return response()->json(['saved' => true]);
    }

    public function submit(Request $request, Attempt $attempt): RedirectResponse
    {
        $this->own($request, $attempt);

        // Late submissions are marked on the answers that were auto-saved in time.
        $onTime = now()->lte($attempt->expires_at->addSeconds(self::GRACE));
        $this->grade($attempt, $onTime ? $this->answers($request) : []);

        return redirect()->route('attempt', $attempt);
    }

    public function resource(Request $request, Resource $resource): StreamedResponse
    {
        $enrolled = $request->user()->enrollments()
            ->where('status', '!=', 'dropped')
            ->whereHas('batch', fn ($q) => $q->where('course_id', $resource->course_id))
            ->exists();

        abort_unless($enrolled || $request->user()->hasRole('admin', 'teacher'), 403);

        return $this->download($resource->path, $resource->title);
    }

    public function document(Request $request, Document $document): StreamedResponse
    {
        $owns = $document->visible_to_student && $document->application->user_id === $request->user()->id;

        abort_unless($owns || $request->user()->hasRole('admin', 'counselor'), 403);

        return $this->download($document->path, $document->title);
    }

    private function download(string $path, string $title): StreamedResponse
    {
        abort_unless(Storage::disk('local')->exists($path), 404);

        $name = trim(preg_replace('/[^A-Za-z0-9 _\-]+/', '', $title)) ?: 'file';

        return Storage::disk('local')->download($path, $name.'.'.pathinfo($path, PATHINFO_EXTENSION));
    }

    private function own(Request $request, Attempt $attempt): void
    {
        abort_unless($attempt->user_id === $request->user()->id, 403);
    }

    /** @return array<int, string> */
    private function answers(Request $request): array
    {
        $input = $request->input('answers', []);

        return collect(is_array($input) ? $input : [])
            ->filter(fn ($v) => is_string($v))
            ->map(fn (string $v) => mb_substr($v, 0, 255))
            ->all();
    }

    /** @param array<int, string> $posted */
    private function grade(Attempt $attempt, array $posted): void
    {
        DB::transaction(function () use ($attempt, $posted) {
            $locked = Attempt::lockForUpdate()->findOrFail($attempt->id);

            if ($locked->submitted_at) {
                return;
            }

            $answers = array_replace($locked->answers ?? [], $posted);
            $results = [];

            foreach ($locked->practiceTest->questions as $question) {
                $given = $answers[$question->id] ?? '';
                // A snapshot, so later edits to the test do not rewrite old results.
                $results[] = ['prompt' => $question->prompt, 'given' => $given, 'answer' => str_replace('|', ' or ', $question->answer), 'correct' => $question->isCorrect($given)];
            }

            $locked->update([
                'answers' => $answers,
                'results' => $results,
                'score' => count(array_filter(array_column($results, 'correct'))),
                'total' => count($results),
                'submitted_at' => now(),
            ]);
        });
    }
}
