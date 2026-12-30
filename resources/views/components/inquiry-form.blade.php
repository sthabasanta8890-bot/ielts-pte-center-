@props(['type' => 'general', 'interest' => null, 'booking' => false, 'title' => 'Send us a message'])
<form id="inquiry-form" method="POST" action="{{ route('inquiries.store') }}" class="card" x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="form_token" value="{{ Crypt::encryptString((string) now()->timestamp) }}">
    <div class="absolute -left-[9999px]" aria-hidden="true">
        <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <h2 class="text-xl">{{ $title }}</h2>
    <p class="mt-1 text-sm">Fields marked * are required.</p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-xl bg-red-50 p-3 text-sm font-medium text-red-800">{{ $errors->first('form') ?: 'Please check the highlighted fields.' }}</div>
    @endif

    <div class="mt-4 grid gap-4 sm:grid-cols-2">
        <div>
            <label class="label" for="name">Full name *</label>
            <input class="field" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" autocomplete="name">
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="phone">Phone *</label>
            <input class="field" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="98XXXXXXXX">
            @error('phone')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <input class="field" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email">
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="interest">Interested in</label>
            <select class="field" id="interest" name="interest">
                <option value="">Please choose</option>
                @foreach (collect(['IELTS Preparation', 'PTE Preparation', 'Study in Australia', 'Study in United Kingdom', 'Study in United States', 'Study in Canada', 'Something else'])->when($interest, fn ($c) => $c->prepend($interest))->unique() as $option)
                    <option @selected(old('interest', $interest) === $option)>{{ $option }}</option>
                @endforeach
            </select>
            @error('interest')<p class="error">{{ $message }}</p>@enderror
        </div>
        @if ($booking)
            <div>
                <label class="label" for="preferred_date">Preferred date</label>
                <input class="field" id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}">
                @error('preferred_date')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="preferred_time">Preferred time</label>
                <select class="field" id="preferred_time" name="preferred_time">
                    <option value="">Any time</option>
                    @foreach (\App\Http\Requests\InquiryRequest::TIMES as $time)
                        <option @selected(old('preferred_time') === $time)>{{ $time }}</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="sm:col-span-2">
            <label class="label" for="message">Message</label>
            <textarea class="field" id="message" name="message" rows="4" maxlength="2000">{{ old('message') }}</textarea>
            @error('message')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-5 accent-navy" @checked(old('consent'))>
                <span>I agree that {{ $site->get('name') }} may contact me about my inquiry, as described in the <a href="{{ route('privacy') }}" class="text-brand underline">privacy policy</a>. *</span>
            </label>
            @error('consent')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <button type="submit" class="btn-primary mt-5 w-full sm:w-auto" :disabled="sending"><span x-text="sending ? 'Sending…' : '{{ $booking ? 'Request consultation' : 'Send message' }}'">{{ $booking ? 'Request consultation' : 'Send message' }}</span> <x-ui-icon name="arrow" class="size-4" /></button>
</form>
