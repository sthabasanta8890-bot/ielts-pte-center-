<?php

namespace App\Http\Requests;

use App\Models\Inquiry;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class InquiryRequest extends FormRequest
{
    public const TIMES = ['Morning', 'Afternoon', 'Evening'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(Inquiry::TYPES))],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9][0-9\s\-()]{6,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'interest' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+1 year'],
            'preferred_time' => ['nullable', Rule::in(self::TIMES)],
            'consent' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'consent.accepted' => 'Please agree so that we can contact you.',
        ];
    }

    /** Spam trap: a hidden field that must stay empty, plus a minimum time to fill the form. */
    public function after(): array
    {
        return [function (Validator $validator) {
            try {
                $openedAt = (int) Crypt::decryptString((string) $this->input('form_token'));
            } catch (DecryptException) {
                $openedAt = 0;
            }

            if ($this->filled('website') || $openedAt === 0 || now()->timestamp - $openedAt < 2) {
                $validator->errors()->add('form', 'We could not send that. Please wait a moment and try again.');
            }
        }];
    }

    /** Return to the form itself (not the top of the page) when something is wrong. */
    protected function getRedirectUrl(): string
    {
        return strtok(parent::getRedirectUrl(), '#').'#inquiry-form';
    }
}
