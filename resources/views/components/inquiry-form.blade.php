@props(['type' => 'general', 'interest' => null, 'booking' => false, 'title' => 'Send us a message'])
@php
    $badge = $booking ? 'Consultation booking' : (['course' => 'Course inquiry', 'study_abroad' => 'Study abroad inquiry'][$type] ?? 'General inquiry');
    $icon = 'pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-slate-400';
    $input = 'field !mt-0 !border-slate-300 pl-12 shadow-sm focus:!border-royal';
@endphp
<form id="inquiry-form" method="POST" action="{{ route('inquiries.store') }}" class="rounded-3xl border border-white bg-gradient-to-br from-cream to-[#f8f4ea] p-5 shadow-premium sm:p-8" x-data="{ sending: false }" @submit="sending = true" @pageshow.window="sending = false">
    @csrf
    <input type="hidden" name="type" value="{{ $type }}">
    <input type="hidden" name="form_token" value="{{ Crypt::encryptString((string) now()->timestamp) }}">
    <div class="absolute -left-[9999px]" aria-hidden="true">
        <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
    </div>

    <p class="inline-flex items-center gap-2 rounded-full border border-[#e3d3ae] bg-[#f7efdd] px-4 py-1.5 text-xs font-semibold tracking-wide text-[#7a6030] uppercase"><x-ui-icon name="badge" class="size-4" />{{ $badge }}</p>
    <h2 class="mt-4 text-2xl text-ink sm:text-[1.75rem]">{{ $title }}</h2>
    <p class="mt-1 text-slate-500">Fields marked * are required.</p>

    @if ($errors->any())
        <div role="alert" class="mt-4 rounded-xl bg-red-50 p-3 text-sm font-medium text-red-800">{{ $errors->first('form') ?: 'Please check the highlighted fields.' }}</div>
    @endif

    <div class="mt-6 grid gap-5 sm:grid-cols-2">
        <div>
            <label class="label" for="name">Full name *</label>
            <div class="relative mt-2">
                <x-ui-icon name="user" class="{{ $icon }}" />
                <input class="{{ $input }}" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" autocomplete="name">
            </div>
            @error('name')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="phone">Phone *</label>
            <div class="relative mt-2">
                <x-ui-icon name="phone" class="{{ $icon }}" />
                <input class="{{ $input }}" id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="98XXXXXXXX">
            </div>
            @error('phone')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="email">Email</label>
            <div class="relative mt-2">
                <x-ui-icon name="mail" class="{{ $icon }}" />
                <input class="{{ $input }}" id="email" name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email">
            </div>
            @error('email')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="label" for="interest">Interested in</label>
            <div class="relative mt-2">
                <x-ui-icon name="book" class="{{ $icon }}" />
                <select class="{{ $input }} appearance-none pr-11" id="interest" name="interest">
                <option value="">Please choose</option>
                @foreach (collect(['IELTS Preparation', 'PTE Preparation', 'Study in Australia', 'Study in United Kingdom', 'Study in United States', 'Study in Canada', 'Study in South Korea', 'Something else'])->when($interest, fn ($c) => $c->prepend($interest))->unique() as $option)
                    <option @selected(old('interest', $interest) === $option)>{{ $option }}</option>
                @endforeach
            </select>
                <x-ui-icon name="chevron" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-ink" />
            </div>
            @error('interest')<p class="error">{{ $message }}</p>@enderror
        </div>
        @if ($booking)
            <div>
                <label class="label" for="preferred_date">Preferred date</label>
                <div class="relative mt-2">
                <x-ui-icon name="calendar" class="{{ $icon }}" />
                <input class="{{ $input }}" id="preferred_date" name="preferred_date" type="date" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}">
            </div>
                @error('preferred_date')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="preferred_time">Preferred time</label>
                <div class="relative mt-2">
                <x-ui-icon name="clock" class="{{ $icon }}" />
                <select class="{{ $input }} appearance-none pr-11" id="preferred_time" name="preferred_time">
                    <option value="">Any time</option>
                    @foreach (\App\Http\Requests\InquiryRequest::TIMES as $time)
                        <option @selected(old('preferred_time') === $time)>{{ $time }}</option>
                    @endforeach
                </select>
                <x-ui-icon name="chevron" class="pointer-events-none absolute top-1/2 right-4 -translate-y-1/2 text-ink" />
            </div>
            </div>
        @endif
        <div class="sm:col-span-2">
            <label class="label" for="message">Message</label>
            <textarea class="field !mt-2 !border-slate-300 shadow-sm focus:!border-royal" id="message" name="message" rows="5" maxlength="2000">{{ old('message') }}</textarea>
            @error('message')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="sm:col-span-2">
            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-5 shrink-0 accent-ink" @checked(old('consent'))>
                <span>I agree that {{ $site->get('name') }} may contact me about my inquiry, as described in the <a href="{{ route('privacy') }}" class="text-royal underline">privacy policy</a>. *</span>
            </label>
            @error('consent')<p class="error">{{ $message }}</p>@enderror
        </div>
    </div>
    <button type="submit" class="btn mt-6 w-full !px-8 !py-3.5 !text-base border-2 border-gold/70 bg-gradient-to-r from-ink to-[#20397a] text-white shadow-lift hover:border-gold sm:w-auto" :disabled="sending"><span x-text="sending ? 'Sending…' : '{{ $booking ? 'Request consultation' : 'Send message' }}'">{{ $booking ? 'Request consultation' : 'Send message' }}</span> <x-ui-icon name="arrow" class="size-5 text-gold" /></button>
</form>
