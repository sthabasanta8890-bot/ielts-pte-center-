<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Post;
use App\Models\PracticeTest;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * Starting content. Safe to run again: existing records are never overwritten.
 * Fees, durations and timings are left empty on purpose until the institute confirms them.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->courses();
        $this->destinations();
        $this->content();
        $this->practiceTest();
    }

    private function courses(): void
    {
        $courses = [
            ['ielts-academic', 'ielts', 'IELTS Academic', 'For university study and professional registration. Build all four skills with guided practice and mock tests.', ['Expert guidance', 'Mock tests', 'Personalized learning', 'Writing and speaking feedback']],
            ['ielts-general-training', 'ielts', 'IELTS General Training', 'For migration and work. Practise everyday and workplace English in the exam format.', ['Exam strategies', 'Mock tests', 'Letter and essay practice']],
            ['pte-academic', 'pte', 'PTE Academic', 'Computer-based test preparation with focused practice on each question type.', ['Mock tests', 'Smart techniques', 'Easy tips', 'Computer-based practice']],
        ];

        foreach ($courses as $i => [$slug, $type, $title, $summary, $features]) {
            Course::firstOrCreate(['slug' => $slug], [
                'type' => $type, 'title' => $title, 'summary' => $summary, 'features' => $features, 'sort' => $i, 'mode' => 'Classroom in Gangabu',
                'body' => "## What you will work on\n\n- Understanding the test format and how it is scored\n- Listening, reading, writing and speaking practice\n- Timed practice under exam conditions\n- Reviewing mistakes and planning your next steps\n\nAsk us for current class timings, duration and fees.",
            ]);
        }
    }

    private function destinations(): void
    {
        $destinations = [
            ['australia', 'Australia', 'Universities and vocational providers in cities across the country.', 'Student visa'],
            ['united-kingdom', 'United Kingdom', 'A wide choice of universities, with many one-year postgraduate courses.', 'Student visa'],
            ['united-states', 'United States', 'Flexible degree structures and a large range of institutions.', 'F-1 student visa'],
            ['canada', 'Canada', 'Universities and colleges offering academic and career-focused programmes.', 'Study permit'],
        ];

        foreach ($destinations as $i => [$slug, $name, $summary, $visa]) {
            Destination::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'summary' => $summary, 'sort' => $i,
                'overview' => "Studying in $name is a major decision. Our counselors help you compare courses, locations and total costs, and plan your application timeline.\n\n## How we help\n\n- Shortlisting courses that match your background and goals\n- Preparing your application documents\n- Planning your English test\n- Understanding the $visa process",
                'requirements' => "Requirements differ between institutions and programmes. You will usually need:\n\n- A valid passport\n- Academic certificates and transcripts\n- An English test result accepted by your institution\n- Evidence of funds\n- A $visa, applied for after you receive an offer\n\nRules and fees change often. Always confirm the current requirements with the institution and the official government immigration website.",
            ]);
        }
    }

    private function content(): void
    {
        $services = [
            ['Study abroad counseling', 'Talk through your goals, budget and options with a counselor.', 'compass'],
            ['Course and institution selection', 'Compare programmes and build a realistic shortlist.', 'building'],
            ['Application support', 'Organise your documents and keep track of deadlines.', 'document'],
            ['Visa guidance', 'Understand the steps and documents. Visa decisions are made only by the relevant government.', 'passport'],
            ['IELTS and PTE preparation', 'Classes, mock tests and feedback to work towards your target score.', 'cap'],
            ['Pre-departure briefing', 'Get ready for travel, accommodation and your first weeks.', 'plane'],
        ];

        foreach ($services as $i => [$title, $summary, $icon]) {
            Service::firstOrCreate(['title' => $title], ['summary' => $summary, 'icon' => $icon, 'sort' => $i]);
        }

        $faqs = [
            ['Which test should I take, IELTS or PTE?', 'It depends on what your institution and visa category accept. Check those first, then choose the format you are more comfortable with. Our counselors can help you compare.'],
            ['Do I need to be good at English before joining?', 'No. Tell us your current level and target score and we will suggest where to begin.'],
            ['Are your practice scores official?', 'No. Practice results are estimates to help you learn. Official scores come only from the test providers.'],
            ['Can you guarantee a visa or admission?', 'No one can. Institutions and governments make those decisions. We help you prepare a complete, accurate application.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'sort' => $i]);
        }

        $posts = [
            ['ielts-or-pte', 'IELTS or PTE: how to choose', 'Start with what your institution accepts, then think about the test format that suits you.', "## Check acceptance first\n\nLook up which tests your chosen institution and visa category accept, and the minimum score for each.\n\n## Compare the format\n\nPTE Academic is taken entirely on a computer. IELTS is offered on computer and, in some places, on paper, and its speaking test is usually with an examiner.\n\n## Try both styles\n\nA short practice session in each format often makes the choice clear."],
            ['build-a-study-plan', 'Build a study plan you can keep', 'Small daily practice beats a last-minute rush. Here is a simple way to plan your week.', "## Know your starting point\n\nTake a timed practice test before you plan anything.\n\n## Split the week\n\nGive your weakest skill the most time, but touch all four skills every week.\n\n## Review mistakes\n\nKeep a notebook of errors and read it before each practice session."],
            ['study-abroad-checklist', 'A first checklist for studying abroad', 'What to organise before you begin your applications.', "## Documents\n\nPassport, transcripts, certificates and a current CV.\n\n## Money\n\nEstimate tuition, living costs, travel and insurance.\n\n## Timing\n\nWork backwards from the intake you want, leaving time for tests, offers and the visa."],
        ];

        foreach ($posts as $i => [$slug, $title, $excerpt, $body]) {
            Post::firstOrCreate(['slug' => $slug], ['title' => $title, 'excerpt' => $excerpt, 'body' => $body, 'published_at' => now()->subDays($i + 1)]);
        }
    }

    private function practiceTest(): void
    {
        $test = PracticeTest::firstOrCreate(['title' => 'Reading practice: Community gardens'], [
            'type' => 'ielts', 'section' => 'reading', 'duration_minutes' => 10, 'is_published' => true,
            'instructions' => 'Read the passage and answer every question. Your answers are saved as you go.',
            'passage' => "Many cities have begun turning unused land into community gardens. Residents usually share tools and water, while each household looks after its own small plot. Supporters say the gardens provide fresh vegetables, but the benefit most often mentioned by members is meeting their neighbours.\n\nThe gardens are not without difficulties. Some sites are only available for a few years before the land is used for building, so gardeners may be reluctant to plant fruit trees, which take a long time to produce.",
        ]);

        if ($test->questions()->exists()) {
            return;
        }

        $test->questions()->createMany([
            ['sort' => 1, 'kind' => 'choice', 'prompt' => 'What do households usually share?', 'options' => ['Tools and water', 'Their plots', 'The harvest only'], 'answer' => 'Tools and water'],
            ['sort' => 2, 'kind' => 'choice', 'prompt' => 'Which benefit do members mention most often?', 'options' => ['Saving money', 'Meeting neighbours', 'Fresh vegetables'], 'answer' => 'Meeting neighbours'],
            ['sort' => 3, 'kind' => 'choice', 'prompt' => 'Some gardeners avoid fruit trees because the trees take a long time to produce.', 'options' => ['True', 'False', 'Not given'], 'answer' => 'True'],
            ['sort' => 4, 'kind' => 'short', 'prompt' => 'Write ONE word: what may the land later be used for?', 'answer' => 'building|buildings|construction'],
        ]);
    }
}
