@php
    $text = fn (string $key) => $site->get('about_'.$key);
    $image = fn (string $path) => Storage::disk('public')->url($path);
    $logos = json_decode($text('logos') ?: '[]', true) ?: [];

    $stats = [
        ['10+', 'Years Experience', 'calendar'],
        ['5000+', 'Students Guided', 'users'],
        ['98%', 'Success Rate', 'award'],
        ['8.0+ / 79+', 'Top IELTS & PTE Scores', 'trophy'],
        ['150+', 'Top IELTS/PTE Center', 'bank'],
    ];

    // Until team members are added in the admin panel, four blank cards keep the layout.
    $members = $team->isNotEmpty() ? $team : collect(range(1, 4))->map(fn () => new \App\Models\TeamMember(['name' => 'Faculty name', 'position' => 'Position']));

    // Position of each picture in the collage: left, top, width, height.
    $collage = [
        1 => 'left:0; top:0; width:55%; height:58%',
        2 => 'left:59%; top:0; width:29%; height:42%',
        3 => 'left:16%; top:63%; width:29%; height:37%',
        4 => 'left:48%; top:46%; width:52%; height:54%',
    ];
@endphp

<x-layouts.app title="About Us" description="About IELTS PTE Center in Gangabu, Kathmandu.">
    <div class="overflow-x-clip bg-ivory">

        {{-- Top --}}
        <section class="home-wrap grid items-center gap-10 py-10 lg:grid-cols-[1fr_1.05fr] lg:py-12">
            <div>
                <p class="kicker">Learn • Prepare • Achieve</p>
                <h1 class="mt-4 text-[2.4rem] leading-[1.1] tracking-tight text-ink sm:text-5xl">Empowering Students to Study Worldwide</h1>
                <p class="mt-5 max-w-md text-lg text-ink/85">Your Trusted Guide for IELTS, PTE, and Global Education Consultancy in Kathmandu.</p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="#mission" class="btn-ink">Our Mission</a>
                    <a href="#team" class="btn-cream">Meet the Team</a>
                </div>
            </div>
            <div class="relative mx-auto aspect-[3/2] w-full max-w-xl">
                <span class="absolute top-[30%] left-[6%] h-[55%] w-[30%] rounded-bl-full border-b border-l border-gold/60" aria-hidden="true"></span>
                <span class="absolute top-[8%] right-[2%] h-[40%] w-[20%] rounded-tr-full border-t border-r border-gold/60" aria-hidden="true"></span>
                @foreach ($collage as $number => $place)
                    <div class="absolute rounded-2xl {{ $number % 2 ? 'rounded-bl-3xl border-b-4 border-l-4' : 'rounded-tr-3xl border-t-4 border-r-4' }} border-gold bg-cream shadow-premium" style="{{ $place }}">
                        @if ($text("photo_$number"))
                            <img src="{{ $image($text("photo_$number")) }}" alt="Life at {{ $site->get('name') }}" class="size-full rounded-[inherit] object-cover">
                        @else
                            <span class="grid size-full place-items-center rounded-[inherit] bg-gradient-to-br from-ink to-royal text-gold"><x-ui-icon name="cap" class="size-10" /></span>
                        @endif
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Mission, vision, values --}}
        <section id="mission" class="scroll-mt-24 py-6">
            <div class="home-wrap">
                <h2 class="home-h2 mt-0 text-center">Our Vision, Mission &amp; Values</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-3">
                    @foreach ([['target', 'Our Mission', 'Empower students to achieve their dream scores and university admissions.'], ['eye', 'Our Vision', 'Become the leading global education bridge in Nepal.']] as [$icon, $title, $body])
                        <div class="premium p-5">
                            <h3 class="flex items-center gap-2 text-lg text-ink"><x-ui-icon :name="$icon" class="size-5 text-gold" />{{ $title }}</h3>
                            <p class="mt-3 text-sm text-ink/85">{{ $body }}</p>
                        </div>
                    @endforeach
                    <div class="premium p-5">
                        <h3 class="flex items-center gap-2 text-lg text-ink"><x-ui-icon name="shield" class="size-5 text-gold" />Our Core Values</h3>
                        <ul class="mt-3 grid grid-cols-2 gap-x-3 gap-y-2 text-sm text-ink/85">
                            @foreach (['Integrity', 'Student-First', 'Excellence', 'Global Standards'] as $value)
                                <li class="flex items-center gap-2"><x-ui-icon name="check" class="size-4 text-gold" />{{ $value }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Story --}}
        <section class="home-wrap grid items-center gap-8 py-12 lg:grid-cols-[1fr_1fr]">
            {{-- With a photo, the frame takes the photo's own shape, so nothing is cut off. --}}
            <div class="rounded-3xl rounded-bl-[3rem] rounded-tr-[3rem] border-t-4 border-r-4 border-gold shadow-lift" @if ($text('story_photo')) style="width: fit-content; max-width: 100%; justify-self: center" @endif>
                @if ($text('story_photo'))
                    <img src="{{ $image($text('story_photo')) }}" alt="Our team at {{ $site->get('name') }}" loading="lazy" class="rounded-[inherit]" style="display: block; width: auto; height: auto; max-width: 100%; max-height: 40rem">
                @else
                    <span class="grid aspect-[16/10] w-full place-items-center rounded-[inherit] bg-gradient-to-br from-ink to-royal text-gold"><x-ui-icon name="building" class="size-16" /></span>
                @endif
            </div>
            <div>
                <p class="font-display text-xs font-extrabold tracking-[0.12em] text-[#a9771a] uppercase">Company Introduction</p>
                <h2 class="home-h2">Who We Are &amp; Our Story</h2>
                <p class="mt-1 font-display text-lg font-bold text-ink">Your Trusted Gateway to Global Education</p>
                <p class="mt-3 text-sm leading-relaxed text-ink/85">Founded with a mission to bridge the gap between ambitious students in Kathmandu and world-class international universities, we are a leading IELTS, PTE, and study abroad education consultancy. For over a decade, we have provided comprehensive test preparation, honest counseling, and seamless university placement services.</p>
                <p class="mt-3 text-sm leading-relaxed text-ink/85">With certified trainers, experienced academic mentors, and a student-centric approach, we empower thousands of Nepali students to achieve their target scores and secure admissions at top global destinations across Australia, the United Kingdom, USA, Canada, and beyond.</p>
                <blockquote class="mt-5 w-fit rounded-r-xl border-l-4 border-gold bg-[#f6ead0] px-4 py-2.5 font-display text-sm font-bold text-ink">“Every student’s dream is our shared responsibility.”</blockquote>
            </div>
        </section>

        {{-- Milestones --}}
            <section class="home-wrap pb-10">
                <div class="grid items-center gap-6 rounded-2xl rounded-tr-[3rem] border-t-4 border-r-4 border-gold bg-ink px-6 py-6 text-white shadow-lift lg:grid-cols-[13rem_1fr]">
                    <div>
                        <p class="font-display text-xs font-extrabold text-gold">Why Choose Us</p>
                        <h2 class="mt-1 text-2xl text-white">Our Milestones</h2>
                    </div>
                    <ul class="flex flex-wrap justify-center gap-y-5">
                        @foreach ($stats as [$number, $label, $icon])
                            <li class="flex basis-1/2 flex-col items-center px-2 text-center sm:basis-1/3 lg:flex-1 lg:basis-0 lg:border-l lg:border-white/15">
                                <x-ui-icon :name="$icon" class="size-7 text-gold" />
                                <span class="mt-2 font-display text-xl font-extrabold text-gold">{{ $number }}</span>
                                <span class="text-xs text-blue-100">{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

        {{-- Team --}}
            <section id="team" class="home-wrap grid scroll-mt-24 items-center gap-6 pb-12 lg:grid-cols-[14rem_1fr]">
                <div>
                    <p class="font-display text-xs font-extrabold text-[#a9771a]">Our Dedicated Team</p>
                    <h2 class="home-h2">Experienced Faculty</h2>
                    <p class="mt-3 text-sm text-ink/80">Certified trainers, experienced counselors, and student support specialists.</p>
                </div>
                <ul class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ($members as $member)
                        <li class="premium lift flex flex-col p-1.5">
                            <div class="rounded-xl rounded-tr-3xl border-t-4 border-r-4 border-gold">
                                @if ($member->photo)
                                    <img src="{{ $image($member->photo) }}" alt="{{ $member->name }}" loading="lazy" class="aspect-[5/4] w-full rounded-[inherit] object-cover object-top">
                                @else
                                    <span class="grid aspect-[5/4] w-full place-items-center rounded-[inherit] bg-[#f1e9d8] font-display text-4xl font-extrabold text-ink">{{ mb_substr($member->name, 0, 1) }}</span>
                                @endif
                            </div>
                            <div class="flex flex-1 flex-col px-1.5 pt-2.5 pb-1">
                                <h3 class="text-sm text-ink">{{ $member->name }}</h3>
                                <p class="text-xs text-ink/70">{{ $member->position }}</p>
                                <div class="mt-auto flex gap-2 pt-2">
                                    @foreach (['linkedin' => 'LinkedIn', 'facebook' => 'Facebook', 'instagram' => 'Instagram'] as $network => $label)
                                        @if (preg_match('#^https?://#i', (string) $member->$network))
                                            <a href="{{ $member->$network }}" target="_blank" rel="noopener" aria-label="{{ $member->name }} on {{ $label }}" class="text-ink hover:text-royal"><x-ui-icon :name="$network" class="size-4.5" /></a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>

        {{-- Logos --}}
        <section class="home-wrap flex flex-col items-center gap-5 py-6 lg:flex-row">
            <h2 class="max-w-56 text-center text-lg text-ink lg:text-left">Trusted &amp; Accredited Worldwide</h2>
            <ul class="flex flex-1 flex-wrap items-center justify-center gap-3 lg:justify-end">
                @forelse ($logos as $logo)
                    <li class="premium grid h-14 min-w-14 place-items-center rounded-lg px-3"><img src="{{ $image($logo) }}" alt="Partner logo" loading="lazy" class="max-h-10 max-w-28 object-contain"></li>
                @empty
                    @foreach (range(1, 6) as $slot)
                        <li class="premium grid h-14 w-24 place-items-center rounded-lg text-ink/30" aria-hidden="true"><x-ui-icon name="bank" class="size-6" /></li>
                    @endforeach
                @endforelse
            </ul>
        </section>

        {{-- Call to action: design is in components/cta.blade.php --}}
        <div class="home-wrap py-8">
            <x-cta flush title="Ready to Begin Your International Journey?" text="Connect with our expert counselors and take the first step toward your global education." button="Book a Free Consultation" />
        </div>
    </div>
</x-layouts.app>
