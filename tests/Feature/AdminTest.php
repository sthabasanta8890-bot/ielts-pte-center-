<?php

namespace Tests\Feature;

use App\Filament\Pages\SiteSettings;
use App\Filament\Resources as R;
use App\Models;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const RESOURCES = [R\InquiryResource::class, R\AppointmentResource::class, R\BatchResource::class, R\EnrollmentResource::class, R\ApplicationResource::class, R\PracticeTestResource::class, R\CourseResource::class, R\DestinationResource::class, R\ServiceResource::class, R\TestimonialResource::class, R\PostResource::class, R\FaqResource::class, R\TeamMemberResource::class, R\UserResource::class];

    public function test_who_can_open_the_panel(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->actingAs($this->userWithRole('student'))->get('/admin')->assertForbidden();
        $this->actingAs($this->userWithRole('admin', ['is_active' => false]))->get('/admin')->assertForbidden();
        $this->actingAs($this->userWithRole('counselor'))->get('/admin')->assertOk();
    }

    public function test_every_admin_screen_opens_for_an_administrator(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $records = $this->sampleRecords($admin);

        $this->get('/admin')->assertOk();
        $this->get(SiteSettings::getUrl())->assertOk();

        foreach (self::RESOURCES as $resource) {
            $this->get($resource::getUrl('index'))->assertOk();
            $this->get($resource::getUrl('create'))->assertOk();
            $this->get($resource::getUrl('edit', ['record' => $records[$resource::getModel()]]))->assertOk();
        }
    }

    public function test_roles_only_reach_their_own_areas(): void
    {
        $this->actingAs($this->userWithRole('counselor'));
        $this->get(R\InquiryResource::getUrl())->assertOk();
        $this->get(R\UserResource::getUrl())->assertForbidden();
        $this->get(R\CourseResource::getUrl())->assertForbidden();
        $this->get(SiteSettings::getUrl())->assertForbidden();

        $this->actingAs($this->userWithRole('teacher'));
        $this->get(R\CourseResource::getUrl())->assertOk();
        $this->get(R\PracticeTestResource::getUrl())->assertOk();
        $this->get(R\InquiryResource::getUrl())->assertForbidden();
        $this->get(R\ApplicationResource::getUrl())->assertForbidden();
    }

    public function test_staff_can_create_records_through_the_forms(): void
    {
        Storage::fake('local');
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $student = $this->userWithRole('student');
        $course = Models\Course::firstOrFail();
        $records = $this->sampleRecords($admin);

        $cases = [
            [R\InquiryResource\Pages\CreateInquiry::class, ['name' => 'Walk In', 'phone' => '9800000000'], Models\Inquiry::class],
            [R\AppointmentResource\Pages\CreateAppointment::class, ['name' => 'A', 'phone' => '9800000000', 'scheduled_at' => now()->addDay()], Models\Appointment::class],
            [R\BatchResource\Pages\CreateBatch::class, ['course_id' => $course->id, 'name' => 'Evening'], Models\Batch::class],
            [R\EnrollmentResource\Pages\CreateEnrollment::class, ['user_id' => $student->id, 'batch_id' => $records[Models\Batch::class]->id], Models\Enrollment::class],
            [R\ApplicationResource\Pages\CreateApplication::class, ['user_id' => $student->id], Models\Application::class],
            [R\PracticeTestResource\Pages\CreatePracticeTest::class, ['title' => 'New test'], Models\PracticeTest::class],
            [R\CourseResource\Pages\CreateCourse::class, ['title' => 'New course', 'slug' => 'new-course', 'summary' => 'S'], Models\Course::class],
            [R\DestinationResource\Pages\CreateDestination::class, ['name' => 'Japan', 'slug' => 'japan', 'summary' => 'S'], Models\Destination::class],
            [R\ServiceResource\Pages\CreateService::class, ['title' => 'New service', 'summary' => 'S'], Models\Service::class],
            [R\TestimonialResource\Pages\CreateTestimonial::class, ['name' => 'N', 'quote' => 'Q', 'has_consent' => true, 'is_published' => true], Models\Testimonial::class],
            [R\PostResource\Pages\CreatePost::class, ['title' => 'T', 'slug' => 't', 'excerpt' => 'E', 'body' => 'B'], Models\Post::class],
            [R\FaqResource\Pages\CreateFaq::class, ['question' => 'Q?', 'answer' => 'A'], Models\Faq::class],
            [R\TeamMemberResource\Pages\CreateTeamMember::class, ['name' => 'N', 'position' => 'P'], Models\TeamMember::class],
            [R\UserResource\Pages\CreateUser::class, ['name' => 'New', 'email' => 'new@example.com', 'password' => 'long-password-1', 'role' => 'student'], Models\User::class],
        ];

        foreach ($cases as [$page, $data, $model]) {
            $before = $model::count();
            Livewire::test($page)->fillForm($data)->call('create')->assertHasNoFormErrors();
            $this->assertSame($before + 1, $model::count(), $page);
        }

        // The same student cannot be added to a batch twice.
        Livewire::test(R\EnrollmentResource\Pages\CreateEnrollment::class)
            ->fillForm(['user_id' => $student->id, 'batch_id' => $records[Models\Batch::class]->id])
            ->call('create')->assertHasFormErrors(['user_id']);
    }

    public function test_follow_ups_and_questions_can_be_added(): void
    {
        $admin = $this->userWithRole('admin');
        $this->actingAs($admin);
        $records = $this->sampleRecords($admin);

        Livewire::test(R\InquiryResource\RelationManagers\FollowUpsRelationManager::class, ['ownerRecord' => $records[Models\Inquiry::class], 'pageClass' => R\InquiryResource\Pages\EditInquiry::class])
            ->callAction(TestAction::make('create')->table(), ['note' => 'Called back'])
            ->assertHasNoFormErrors();
        $this->assertSame($admin->id, $records[Models\Inquiry::class]->followUps()->sole()->user_id);

        $test = $records[Models\PracticeTest::class];
        $manager = ['ownerRecord' => $test, 'pageClass' => R\PracticeTestResource\Pages\EditPracticeTest::class];
        $data = ['prompt' => 'Pick B', 'kind' => 'choice', 'options' => ['A', 'B'], 'answer' => 'C', 'sort' => 9];

        Livewire::test(R\PracticeTestResource\RelationManagers\QuestionsRelationManager::class, $manager)
            ->callAction(TestAction::make('create')->table(), $data)->assertHasFormErrors(['answer']);
        Livewire::test(R\PracticeTestResource\RelationManagers\QuestionsRelationManager::class, $manager)
            ->callAction(TestAction::make('create')->table(), [...$data, 'answer' => 'B'])->assertHasNoFormErrors();
        $this->assertTrue($test->questions()->where('prompt', 'Pick B')->exists());
    }

    public function test_settings_can_be_saved(): void
    {
        $this->actingAs($this->userWithRole('admin'));

        Livewire::test(SiteSettings::class)->fillForm(['phone' => '+977 1-4444444', 'facebook' => 'https://facebook.com/example'])->call('save')->assertHasNoFormErrors();
        $this->get('/')->assertSee('+977 1-4444444')->assertSee('https://facebook.com/example', false);

        Livewire::test(SiteSettings::class)->fillForm(['facebook' => 'javascript:alert(1)'])->call('save')->assertHasFormErrors(['facebook']);
    }

    public function test_google_reviews_can_be_typed_in_the_panel(): void
    {
        $this->actingAs($this->userWithRole('admin'));

        Livewire::test(SiteSettings::class)->fillForm(['google_rating' => 6, 'google_review_count' => 10])->call('save')->assertHasFormErrors(['google_rating']);
        Livewire::test(SiteSettings::class)->fillForm(['google_rating' => 4.9, 'google_review_count' => null])->call('save')->assertHasFormErrors(['google_review_count']);
        Livewire::test(SiteSettings::class)->fillForm(['google_rating' => 4.9, 'google_review_count' => 543])->call('save')->assertHasNoFormErrors();

        app(\App\Support\Site::class)->forget();
        $this->get('/')->assertSee('rating: 4.9, count: 543', false);
    }

    public function test_about_page_is_managed_in_the_panel(): void
    {
        Storage::fake('public');
        $this->actingAs($this->userWithRole('admin'));

        $this->get('/about')->assertSee('Faculty name')->assertSee('5000+');

        Livewire::test(\App\Filament\Pages\AboutPage::class)
            ->fillForm(['about_photo_1' => \Illuminate\Http\UploadedFile::fake()->image('one.jpg'), 'about_logos' => [\Illuminate\Http\UploadedFile::fake()->image('logo.png')]])
            ->call('save')->assertHasNoFormErrors();
        \App\Models\TeamMember::create(['name' => 'Sample Person', 'position' => 'Sample Role', 'is_published' => true]);

        app(\App\Support\Site::class)->forget();
        $this->get('/about')->assertSee('/storage/about/')->assertSee('Partner logo')->assertSee('Sample Person')->assertSee('Sample Role')->assertDontSee('Faculty name');

        Livewire::test(\App\Filament\Pages\AboutPage::class)->call('save')->assertHasNoFormErrors();
        $this->assertCount(1, json_decode(\App\Models\Setting::where('key', 'about_logos')->value('value'), true));
    }

    public function test_success_story_scores_are_shown_on_the_card(): void
    {
        $this->actingAs($this->userWithRole('admin'));
        $story = ['name' => 'Sample Student', 'quote' => 'Sample quote', 'has_consent' => true, 'is_published' => true, 'destination' => 'Sampleland', 'detail' => 'Sample Visa'];

        Livewire::test(R\TestimonialResource\Pages\CreateTestimonial::class)->fillForm($story + ['test_type' => 'IELTS', 'overall' => 12])->call('create')->assertHasFormErrors(['overall']);
        Livewire::test(R\TestimonialResource\Pages\CreateTestimonial::class)->fillForm($story + ['overall' => 7.5])->call('create')->assertHasFormErrors(['test_type']);
        Livewire::test(R\TestimonialResource\Pages\CreateTestimonial::class)->fillForm($story + ['test_type' => 'PTE', 'overall' => 72, 'listening' => 80])->call('create')->assertHasNoFormErrors();

        $this->get('/success-stories')->assertSee('Sample Student')->assertSee('PTE Overall: 72')->assertSee('Sampleland')->assertSee('Listening')->assertDontSee('Writing:');
    }

    public function test_visa_and_score_are_each_optional_on_a_success_story(): void
    {
        $this->actingAs($this->userWithRole('admin'));
        $base = ['quote' => 'Q', 'has_consent' => true, 'is_published' => true];

        Livewire::test(R\TestimonialResource\Pages\CreateTestimonial::class)->fillForm($base + ['name' => 'Visa Only', 'detail' => 'Sample Visa'])->call('create')->assertHasNoFormErrors();
        $this->get('/success-stories')->assertSee('Sample Visa')->assertDontSee('Overall')->assertDontSee('Listening:');

        Models\Testimonial::query()->delete();
        Livewire::test(R\TestimonialResource\Pages\CreateTestimonial::class)->fillForm($base + ['name' => 'Score Only', 'test_type' => 'IELTS', 'overall' => 7])->call('create')->assertHasNoFormErrors();
        $this->get('/success-stories')->assertSee('IELTS Overall: 7')->assertDontSee('Sample Visa')->assertDontSee('Destination:');
    }

    public function test_admin_can_see_and_download_student_contacts(): void
    {
        $this->actingAs($this->userWithRole('admin'));
        $student = Models\User::factory()->create(['name' => '=HYPERLINK("x")', 'email' => 'contact@example.com', 'phone' => '+977 9801234567', 'role' => 'student']);

        $page = Livewire::test(R\StudentResource\Pages\ListStudents::class)->assertSee('contact@example.com')->assertDontSee(auth()->user()->email)->assertSee('+977 9801234567')->callAction('downloadStudents')->assertFileDownloaded('students-'.now()->format('Y-m-d').'.csv');
        $csv = base64_decode(data_get($page->effects, 'download.content'));

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString('+977 9801234567', $csv);
        $this->assertStringNotContainsString(auth()->user()->email, $csv);
    }

    public function test_students_list_is_limited_to_admins_and_counselors(): void
    {
        $this->actingAs($this->userWithRole('counselor'))->get('/admin/students')->assertOk()->assertDontSee('Download students');
        $this->actingAs($this->userWithRole('teacher'))->get('/admin/students')->assertForbidden();
    }

    public function test_make_admin_command(): void
    {
        $this->artisan('app:make-admin', ['--name' => 'Boss', '--email' => 'boss@example.com', '--password' => 'short'])->assertFailed();
        $this->artisan('app:make-admin', ['--name' => 'Boss', '--email' => 'boss@example.com', '--password' => 'a-long-password'])->assertSuccessful();
        $this->assertSame('admin', Models\User::where('email', 'boss@example.com')->value('role'));
    }

    /** @return array<class-string, \Illuminate\Database\Eloquent\Model> */
    private function sampleRecords(Models\User $admin): array
    {
        $course = Models\Course::firstOrFail();
        $batch = Models\Batch::create(['course_id' => $course->id, 'name' => 'Morning']);
        $student = $this->userWithRole('student');
        $inquiry = Models\Inquiry::create(['name' => 'Lead', 'phone' => '9811111111', 'consented_at' => now()]);
        $application = Models\Application::create(['user_id' => $student->id]);
        $application->documents()->create(['title' => 'Passport', 'path' => 'documents/p.pdf']);

        return [
            Models\Inquiry::class => $inquiry,
            Models\Appointment::class => Models\Appointment::create(['name' => 'Lead', 'phone' => '9811111111', 'scheduled_at' => now()->addDay()]),
            Models\Batch::class => $batch,
            Models\Enrollment::class => $student->enrollments()->create(['batch_id' => $batch->id]),
            Models\Application::class => $application,
            Models\PracticeTest::class => Models\PracticeTest::firstOrFail(),
            Models\Course::class => $course,
            Models\Destination::class => Models\Destination::firstOrFail(),
            Models\Service::class => Models\Service::firstOrFail(),
            Models\Testimonial::class => Models\Testimonial::create(['name' => 'S', 'quote' => 'Q']),
            Models\Post::class => Models\Post::firstOrFail(),
            Models\Faq::class => Models\Faq::firstOrFail(),
            Models\TeamMember::class => Models\TeamMember::create(['name' => 'T', 'position' => 'P']),
            Models\User::class => $admin,
        ];
    }
}
