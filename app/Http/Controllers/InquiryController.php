<?php

namespace App\Http\Controllers;

use App\Http\Requests\InquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class InquiryController extends Controller
{
    public function store(InquiryRequest $request): RedirectResponse
    {
        $inquiry = Inquiry::create([
            ...$request->safe()->except('consent'),
            'consented_at' => now(),
            'source' => mb_substr((string) parse_url((string) url()->previous(), PHP_URL_PATH), 0, 200) ?: '/',
            'status' => 'new',
        ]);

        $this->notifyStaff($inquiry);

        return redirect()->route('thank-you')->with('inquiry_name', $inquiry->name);
    }

    private function notifyStaff(Inquiry $inquiry): void
    {
        if (! $to = config('site.notify_email')) {
            return;
        }

        try {
            Mail::raw(
                "New {$inquiry->type} inquiry from {$inquiry->name}.\nPhone: {$inquiry->phone}\n\nOpen the admin panel to respond: ".url('/admin/inquiries'),
                fn ($mail) => $mail->to($to)->subject('New website inquiry'),
            );
        } catch (Throwable $e) {
            // The inquiry is already saved; a mail problem must not show the visitor an error.
            report($e);
        }
    }
}
