<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'destinations' => Destination::published()->get(),
            'stories' => Testimonial::published()->take(6)->get(),
            'posts' => Post::published()->take(3)->get(),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', ['team' => TeamMember::published()->get()]);
    }

    public function courses(): View
    {
        return view('pages.courses', ['courses' => Course::published()->get()]);
    }

    public function preparation(string $type): View
    {
        return view('pages.preparation', [
            'type' => $type,
            'courses' => Course::published()->where('type', $type)->get(),
            'faqs' => Faq::published()->take(4)->get(),
        ]);
    }

    public function course(Course $course): View
    {
        abort_unless($course->is_published, 404);

        return view('pages.course', ['course' => $course]);
    }

    public function studyAbroad(): View
    {
        return view('pages.study-abroad', ['destinations' => Destination::published()->get()]);
    }

    public function destination(Destination $destination): View
    {
        abort_unless($destination->is_published, 404);

        return view('pages.destination', [
            'destination' => $destination,
            'others' => Destination::published()->whereKeyNot($destination->id)->get(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', ['services' => Service::published()->get()]);
    }

    public function stories(): View
    {
        return view('pages.stories', ['stories' => Testimonial::published()->paginate(12)]);
    }

    public function blog(): View
    {
        return view('pages.blog', ['posts' => Post::published()->paginate(9)]);
    }

    public function post(Post $post): View
    {
        abort_unless($post->published_at?->isPast(), 404);

        return view('pages.post', ['post' => $post, 'recent' => Post::published()->whereKeyNot($post->id)->take(3)->get()]);
    }

    public function faq(): View
    {
        return view('pages.faq', ['faqs' => Faq::published()->get()]);
    }

    public function sitemap(): Response
    {
        $urls = collect(['home', 'about', 'courses', 'ielts', 'pte', 'study-abroad', 'services', 'stories', 'blog', 'faq', 'contact', 'book', 'privacy', 'terms'])
            ->map(fn (string $name) => route($name))
            ->concat(Course::published()->get()->map(fn ($c) => route('course', $c)))
            ->concat(Destination::published()->get()->map(fn ($d) => route('destination', $d)))
            ->concat(Post::published()->get()->map(fn ($p) => route('post', $p)));

        return response()->view('sitemap', ['urls' => $urls])->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /portal\nSitemap: ".route('sitemap')."\n")
            ->header('Content-Type', 'text/plain');
    }
}
