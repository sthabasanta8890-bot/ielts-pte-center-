<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleRatingController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/courses', 'courses')->name('courses');
    Route::get('/courses/{course}', 'course')->name('course');
    Route::get('/ielts-preparation', 'preparation')->defaults('type', 'ielts')->name('ielts');
    Route::get('/pte-preparation', 'preparation')->defaults('type', 'pte')->name('pte');
    Route::get('/study-abroad', 'studyAbroad')->name('study-abroad');
    Route::get('/study-abroad/{destination}', 'destination')->name('destination');
    Route::get('/services', 'services')->name('services');
    Route::get('/success-stories', 'stories')->name('stories');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/blog/{post}', 'post')->name('post');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots');
});

Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/book-consultation', 'pages.book')->name('book');
Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/thank-you', 'pages.thank-you')->name('thank-you');

Route::get('/google-rating', GoogleRatingController::class)->middleware('throttle:10,1')->name('google-rating');

Route::post('/inquiries', [InquiryController::class, 'store'])->middleware('throttle:6,1')->name('inquiries.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::controller(PortalController::class)->prefix('portal')->group(function () {
        Route::get('/', 'dashboard')->name('portal');
        Route::post('/tests/{test}', 'start')->name('test.start');
        Route::get('/attempts/{attempt}', 'attempt')->name('attempt');
        Route::patch('/attempts/{attempt}', 'save')->name('attempt.save');
        Route::post('/attempts/{attempt}', 'submit')->name('attempt.submit');
        Route::get('/resources/{resource}', 'resource')->name('resource.download');
        Route::get('/documents/{document}', 'document')->name('document.download');
    });
});
