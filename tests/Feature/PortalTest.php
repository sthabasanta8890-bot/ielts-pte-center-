<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Batch;
use App\Models\Course;
use App\Models\PracticeTest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_guests_are_sent_to_sign_in(): void
    {
        $this->get('/portal')->assertRedirect('/login');
    }

    public function test_sign_in_rules(): void
    {
        $student = $this->userWithRole('student', ['password' => 'correct-horse-1']);
        $blocked = $this->userWithRole('student', ['password' => 'correct-horse-1', 'is_active' => false]);

        $this->post('/login', ['email' => $student->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $blocked->email, 'password' => 'correct-horse-1'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => $student->email, 'password' => 'correct-horse-1'])->assertRedirect(route('portal'));
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_sign_in_is_rate_limited(): void
    {
        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'x@example.com', 'password' => 'wrong']);
        }

        $this->followingRedirects()->from('/login')->post('/login', ['email' => 'x@example.com', 'password' => 'wrong'])->assertSee('Too many attempts');
    }

    public function test_practice_test_is_saved_and_marked(): void
    {
        $student = $this->userWithRole('student');
        $test = PracticeTest::with('questions')->firstOrFail();
        [$q1, $q2, $q3, $q4] = $test->questions;

        $this->actingAs($student)->post("/portal/tests/{$test->id}");
        $attempt = $student->attempts()->sole();

        // Starting again resumes the same attempt.
        $this->post("/portal/tests/{$test->id}");
        $this->assertSame(1, $student->attempts()->count());

        $this->get("/portal/attempts/{$attempt->id}")->assertOk()->assertSee($q1->prompt)->assertDontSee('construction');
        $this->patchJson("/portal/attempts/{$attempt->id}", ['answers' => [$q1->id => $q1->answer]])->assertOk();

        $this->post("/portal/attempts/{$attempt->id}", ['answers' => [$q1->id => $q1->answer, $q2->id => 'Saving money', $q4->id => '  Buildings ']])->assertRedirect();

        $attempt->refresh();
        $this->assertSame(2, $attempt->score);
        $this->assertSame(4, $attempt->total);
        $this->get("/portal/attempts/{$attempt->id}")->assertOk()->assertSee('2 / 4');

        // Cannot change answers after submitting.
        $this->post("/portal/attempts/{$attempt->id}", ['answers' => [$q2->id => $q2->answer]]);
        $this->assertSame(2, $attempt->refresh()->score);
        $this->get('/portal')->assertOk()->assertSee('2 / 4');
    }

    public function test_late_answers_are_not_counted(): void
    {
        $student = $this->userWithRole('student');
        $test = PracticeTest::with('questions')->firstOrFail();
        $q = $test->questions->first();

        $this->actingAs($student)->post("/portal/tests/{$test->id}");
        $attempt = $student->attempts()->sole();

        $this->travel($test->duration_minutes + 2)->minutes();
        $this->patchJson("/portal/attempts/{$attempt->id}", ['answers' => [$q->id => $q->answer]])->assertStatus(409);
        $this->post("/portal/attempts/{$attempt->id}", ['answers' => [$q->id => $q->answer]]);

        $this->assertSame(0, $attempt->refresh()->score);
    }

    public function test_students_cannot_see_each_others_records(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/offer.pdf', 'pdf');
        Storage::disk('local')->put('resources/notes.pdf', 'pdf');

        [$owner, $other] = [$this->userWithRole('student'), $this->userWithRole('student')];
        $application = Application::create(['user_id' => $owner->id, 'internal_notes' => 'SECRET-NOTE', 'student_note' => 'Send your transcript']);
        $document = $application->documents()->create(['title' => 'Offer letter', 'path' => 'documents/offer.pdf', 'visible_to_student' => true]);
        $hidden = $application->documents()->create(['title' => 'Staff copy', 'path' => 'documents/offer.pdf']);

        $course = Course::firstOrFail();
        $resource = $course->resources()->create(['title' => 'Class notes', 'path' => 'resources/notes.pdf']);
        $batch = Batch::create(['course_id' => $course->id, 'name' => 'Morning']);
        $owner->enrollments()->create(['batch_id' => $batch->id]);

        $test = PracticeTest::firstOrFail();
        $attempt = $owner->attempts()->create(['practice_test_id' => $test->id, 'started_at' => now(), 'expires_at' => now()->addHour()]);

        $this->actingAs($owner)->get('/portal')->assertOk()->assertSee('Offer letter')->assertSee('Class notes')->assertSee('Send your transcript')->assertDontSee('SECRET-NOTE')->assertDontSee('Staff copy');
        $this->get("/portal/documents/{$document->id}")->assertOk()->assertDownload('Offer letter.pdf');
        $this->get("/portal/documents/{$hidden->id}")->assertForbidden();
        $this->get("/portal/resources/{$resource->id}")->assertOk();

        $this->actingAs($other)->get("/portal/documents/{$document->id}")->assertForbidden();
        $this->get("/portal/resources/{$resource->id}")->assertForbidden();
        $this->get("/portal/attempts/{$attempt->id}")->assertForbidden();
        $this->post("/portal/attempts/{$attempt->id}")->assertForbidden();
        $this->patchJson("/portal/attempts/{$attempt->id}")->assertForbidden();
    }
}
