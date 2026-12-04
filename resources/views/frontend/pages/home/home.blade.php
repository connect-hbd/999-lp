@extends('frontend.layouts.app')

@section('content')
    @php
        $courses = [
            [
                'code' => 'CHC33021',
                'title' => 'Certificate III in Individual Support',
                'full_title' => 'CHC33021 Certificate III in Individual Support',
                'description' => 'The entry-level qualification for aged care, disability and home care.',
                'regular_price' => 1250,
                'offer_price' => 999,
                'save' => 251,
                'roles' => ['Aged Care Worker', 'Disability Support Worker', 'Home Care Assistant'],
                'badge_color' => 'blue-light',
                'accent' => 'blue-light',
                'featured' => false,
            ],
            [
                'code' => 'CHC43015',
                'title' => 'Certificate IV in Ageing Support',
                'full_title' => 'CHC43015 Certificate IV in Ageing Support',
                'description' => 'Step up to senior carer and team leader roles in aged care.',
                'regular_price' => 1400,
                'offer_price' => 999,
                'save' => 401,
                'roles' => ['Senior Care Worker', 'Team Leader', 'Care Coordinator'],
                'badge_color' => 'brand',
                'accent' => 'brand',
                'featured' => false,
            ],
            [
                'code' => 'CHC52025',
                'title' => 'Diploma of Community Services',
                'full_title' => 'CHC52025 Diploma of Community Services',
                'description' => 'Our biggest saving. For supervisors, case workers and coordinators.',
                'regular_price' => 1500,
                'offer_price' => 999,
                'save' => 501,
                'roles' => ['Case Worker', 'Support Coordinator', 'Community Services Supervisor'],
                'badge_color' => 'secondary',
                'accent' => 'secondary',
                'featured' => true,
            ],
        ];

        $trustItems = [
            ['icon' => 'shield-check', 'label' => 'Nationally recognised'],
            ['icon' => 'badge-check', 'label' => 'RTO 46049'],
            ['icon' => 'briefcase', 'label' => 'Convert Experience Into Qualification'],
            ['icon' => 'users', 'label' => 'Trusted by hundreds of students'],
        ];

        $rplSteps = [
            [
                'icon' => 'send',
                'title' => 'Enquire',
                'desc' => 'Fill in the quick form and tell us about your experience.',
                'bg' => 'bg-brand-500',
                'icon_color' => 'text-secondary-400',
                'hover' => 'hover:border-brand-300',
            ],
            [
                'icon' => 'clipboard-check',
                'title' => 'Eligibility check',
                'desc' => 'We review your background and confirm the best pathway.',
                'bg' => 'bg-blue-light-600',
                'icon_color' => 'text-white',
                'hover' => 'hover:border-blue-light-400',
            ],
            [
                'icon' => 'file-check-2',
                'title' => 'Submit evidence',
                'desc' => 'Share references, job history, payslips and work samples.',
                'bg' => 'bg-secondary-500',
                'icon_color' => 'text-brand-950',
                'hover' => 'hover:border-secondary-500',
            ],
            [
                'icon' => 'graduation-cap',
                'title' => 'Get qualified',
                'desc' => 'Once assessed as competent, you receive your qualification.',
                'bg' => 'bg-success-600',
                'icon_color' => 'text-white',
                'hover' => 'hover:border-success-400',
            ],
        ];

        $eligibilityPoints = [
            'You’ve worked in aged care, disability or community services',
            'You can provide references or an employment history',
            'You want a recognised qualification without a long course',
            'You’re ready to move into a senior or supervisory role',
        ];

        $includedPoints = [
            'RPL assessment for your chosen qualification',
            'Guidance from a dedicated assessor',
            'Issue of your nationally recognised certificate',
            'Payment plan options available on request',
        ];

        $careerPathways = [
            ['icon' => 'heart-handshake', 'label' => 'Aged Care Worker', 'color' => 'text-brand-500'],
            ['icon' => 'accessibility', 'label' => 'Disability Support Worker', 'color' => 'text-blue-light-600'],
            ['icon' => 'star', 'label' => 'Senior Carer', 'color' => 'text-secondary-700'],
            ['icon' => 'users', 'label' => 'Team Leader', 'color' => 'text-success-600'],
            ['icon' => 'briefcase', 'label' => 'Case Worker', 'color' => 'text-orange-600'],
            ['icon' => 'compass', 'label' => 'Support Coordinator', 'color' => 'text-brand-700'],
        ];
    @endphp

    <main  x-data="{
    bookingOpen: false 
        days: '00',
        hours: '00',
        mins: '00',
        secs: '00',
        selectedCourse: '',
        timer: null,
        chooseCourse(course = '') {
            this.selectedCourse = course;
            document.getElementById('enquire')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => document.getElementById('course')?.focus({ preventScroll: true }), 500);
        },
        init() {
            const targetDate = new Date('2026-12-31T00:00:00+11:00').getTime();
            const tick = () => {
                const diff = targetDate - new Date().getTime();
                if (diff <= 0) {
                    this.days = '00';
                    this.hours = '00';
                    this.mins = '00';
                    this.secs = '00';
                    return;
                }
                this.days = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
                this.hours = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                this.mins = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                this.secs = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
            };
            tick();
            this.timer = setInterval(tick, 1000);
        },
        destroy() {
            if (this.timer) clearInterval(this.timer);
        }
    }"
        class="offer-page overflow-x-hidden bg-neutral-25 text-neutral-800 antialiased selection:bg-secondary-400 selection:text-brand-950">


        {{-- ===================== HERO ===================== --}}
        <section
            class="relative overflow-hidden bg-gradient-to-br from-brand-800 via-brand-600 to-blue-light-900 pt-9 pb-10 sm:pt-14 sm:pb-16 lg:pt-20 lg:pb-24">
            {{-- Soft brand glows --}}
            <div
                class="pointer-events-none absolute -top-32 -left-32 h-[28rem] w-[28rem] rounded-full bg-secondary-500/20 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute top-1/4 -right-20 h-[26rem] w-[26rem] rounded-full bg-blue-light-400/15 blur-3xl">
            </div>
            <div class="pointer-events-none absolute -bottom-28 left-1/3 h-96 w-96 rounded-full bg-orange-500/10 blur-3xl">
            </div>

            <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid min-w-0 grid-cols-1 items-center gap-8 sm:gap-10 lg:grid-cols-12 lg:gap-12 xl:gap-16">

                    {{-- Left content --}}
                    <div
                        class="offer-animate-left lg:col-span-7 flex flex-col items-center lg:items-start text-center lg:text-left">
                        <div
                            class="inline-flex items-center gap-2 rounded-full border border-secondary-400/40 bg-secondary-500/15 px-4 py-1.5 text-sm font-semibold text-secondary-300 backdrop-blur-sm">
                            <iconify-icon icon="lucide:gift" class="text-base text-secondary-400"></iconify-icon>
                            <span>Christmas Offer · Limited Festive Pricing</span>
                        </div>

                        <h1
                            class="mt-5 w-[90%] max-w-3xl text-2xl text-center sm:text-start font-extrabold tracking-tight text-white sm:text-3xl md:text-4xl lg:text-[2.75rem] xl:text-5xl lg:leading-[1.15]">
                            Turn Your Care Experience Into a
                            <span
                                class="bg-gradient-to-r from-secondary-300 via-secondary-400 to-orange-300 bg-clip-text text-transparent">
                                Qualification
                            </span>
                        </h1>

                        <p class="mt-5 max-w-xl text-sm leading-relaxed text-brand-100 sm:text-base md:text-lg">
                            Empathy meets expertise: gain your nationally recognised Community Services qualification
                            through RPL for just
                            <span class="font-extrabold text-secondary-400">$999</span>.
                        </p>

                        {{-- Price Strip --}}
                        <div
                            class="mt-6 w-full max-w-md rounded-2xl border border-brand-300/25 bg-brand-900/70 px-3 py-3 shadow-xl backdrop-blur-sm sm:px-5 sm:py-4">

                            <div class="flex flex-wrap items-center justify-center gap-x-2 gap-y-2 sm:gap-x-3">

                                <span class="text-xs text-brand-200 sm:text-sm">
                                    Regular price up to
                                </span>

                                <span class="text-sm font-medium text-neutral-400 line-through sm:text-base">
                                    $1,500
                                </span>

                                <iconify-icon icon="lucide:arrow-right"
                                    class="text-base text-brand-200 sm:text-lg"></iconify-icon>

                                <div class="flex items-baseline gap-1.5">
                                    <span
                                        class="text-3xl font-extrabold leading-none text-secondary-500 sm:text-4xl md:text-5xl">
                                        $999
                                    </span>

                                    <span class="text-xs font-semibold text-brand-200 sm:text-sm">
                                        each
                                    </span>
                                </div>

                            </div>
                        </div>

                        {{-- Countdown --}}
                        <div class="mt-6 w-full sm:mt-9">

                            {{-- Countdown Timer --}}
                            <div class="grid w-full max-w-md grid-cols-4 gap-1.5 sm:gap-3" aria-live="off">

                                {{-- Days --}}
                                <div
                                    class="offer-timer-cell flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1.5 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                                    <span x-text="days"
                                        class="text-xl font-extrabold leading-none tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                    <span
                                        class="mt-2 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                        Days
                                    </span>
                                </div>

                                {{-- Hours --}}
                                <div
                                    class="offer-timer-cell flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1.5 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                                    <span x-text="hours"
                                        class="text-xl font-extrabold leading-none tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                    <span
                                        class="mt-2 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                        Hours
                                    </span>
                                </div>

                                {{-- Minutes --}}
                                <div
                                    class="offer-timer-cell flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1.5 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                                    <span x-text="mins"
                                        class="text-xl font-extrabold leading-none tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                    <span
                                        class="mt-2 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                        Mins
                                    </span>
                                </div>

                                {{-- Seconds --}}
                                <div
                                    class="offer-timer-cell flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1.5 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                                    <span x-text="secs"
                                        class="text-xl font-extrabold leading-none tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                    <span
                                        class="mt-2 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                        Secs
                                    </span>
                                </div>

                            </div>

                            {{-- Offer Expiry --}}
                            <p
                                class="mt-3 flex flex-wrap items-start gap-2 text-xs font-medium leading-relaxed text-brand-200 sm:mt-3.5 sm:items-center sm:text-sm">
                                <iconify-icon icon="lucide:calendar"
                                    class="mt-0.5 shrink-0 text-sm text-secondary-400 sm:mt-0"></iconify-icon>

                                <span>
                                    Offer ends 31 December 2026, 12:00am AEDT
                                </span>
                            </p>

                        </div>
                    </div>

                    {{-- Right enquiry card --}}
                    <div id="enquire" class="offer-animate-right offer-delay-1 lg:col-span-5">
                        <div class="relative rounded-3xl border border-neutral-200/80 bg-white p-6 shadow-2xl sm:p-8">

                            {{-- Floating Savings Badge --}}
                            <div
                                class="absolute right-4 top-4 z-10 flex h-14 w-14 flex-col items-center justify-center rounded-full bg-gradient-to-br from-[#c95a12] to-[#a9430b] text-center text-white shadow-lg shadow-secondary-600/20 sm:right-6 sm:top-6 sm:h-20 sm:w-20">

                                <span class="text-[8px] font-extrabold leading-tight sm:text-[10px]">
                                    Save up to
                                </span>

                                <span class="text-lg font-extrabold leading-tight tracking-tight sm:text-2xl">
                                    $501
                                </span>

                            </div>

                            <div>

                                <h2
                                    class="max-w-[calc(100%-3.5rem)] pr-1 text-lg font-extrabold leading-tight text-neutral-900 sm:max-w-[280px] sm:text-2xl">
                                    Check Your RPL Eligibility
                                </h2>

                                <p class="mt-2 max-w-sm text-xs leading-relaxed text-neutral-600 sm:text-sm">
                                    Free, no-obligation. We’ll call you within one business day.
                                </p>

                                <form class="mt-6 space-y-4">
                                    <div>
                                        <label for="name" class="block text-sm font-semibold text-neutral-700">Full
                                            name</label>
                                        <div class="relative mt-1.5">
                                            <span
                                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                                <iconify-icon icon="lucide:user" class="text-base"></iconify-icon>
                                            </span>
                                            <input id="name" type="text" required autocomplete="name"
                                                placeholder="Your full name"
                                                class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                        <div>
                                            <label for="phone"
                                                class="block text-sm font-semibold text-neutral-700">Mobile number</label>
                                            <div class="relative mt-1.5">
                                                <span
                                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                                    <iconify-icon icon="lucide:phone" class="text-base"></iconify-icon>
                                                </span>
                                                <input id="phone" type="tel" required autocomplete="tel"
                                                    placeholder="04XX XXX XXX"
                                                    class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none" />
                                            </div>
                                        </div>
                                        <div>
                                            <label for="email" class="block text-sm font-semibold text-neutral-700">Email
                                                address</label>
                                            <div class="relative mt-1.5">
                                                <span
                                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                                    <iconify-icon icon="lucide:mail" class="text-base"></iconify-icon>
                                                </span>
                                                <input id="email" type="email" required autocomplete="email"
                                                    placeholder="you@example.com"
                                                    class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none" />
                                            </div>
                                        </div>
                                    </div>



                                    <div>
                                        <label for="course" class="block text-sm font-semibold text-neutral-700">Course of
                                            interest</label>
                                        <div class="relative mt-1.5">
                                            <span
                                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                                <iconify-icon icon="lucide:graduation-cap" class="text-base"></iconify-icon>
                                            </span>
                                            <select id="course" name="course" x-model="selectedCourse" required
                                                class="block w-full appearance-none rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-10 pl-10 text-sm text-neutral-900 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none">
                                                <option value="">Select a course</option>
                                                @foreach ($courses as $course)
                                                    <option value="{{ $course['full_title'] }}">{{ $course['full_title'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <button type="submit"
                                        class="mt-1 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 via-secondary-400 to-secondary-600 px-6 py-3.5 text-base font-extrabold text-brand-950 shadow-lg shadow-secondary-500/25 transition hover:from-secondary-400 hover:to-secondary-500 focus:ring-4 focus:ring-secondary-400/40 focus:outline-none">
                                        <span>Claim the $999 Offer</span>
                                        <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                                    </button>

                                    <p class="text-xs text-center sm:text-start leading-relaxed text-neutral-500">
                                        Eligibility for RPL depends on your evidence of skills and experience. Offer subject
                                        to terms and enrolment conditions.
                                    </p>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================== TRUST MARQUEE ===================== --}}
        <div class="offer-animate-down offer-marquee-wrap border-y border-neutral-100 bg-gradient-to-r from-secondary-50 via-blue-light-50 to-secondary-50 py-3.5"
            aria-label="Institute highlights">
            <div class="offer-marquee">
                @for ($copy = 0; $copy < 2; $copy++)
                    <div class="flex shrink-0 items-center gap-8 px-4 sm:gap-12 sm:px-6">
                        @foreach ($trustItems as $item)
                            <div
                                class="flex items-center gap-2.5 whitespace-nowrap text-sm font-semibold text-neutral-800">
                                <iconify-icon icon="lucide:{{ $item['icon'] }}"
                                    class="text-lg text-brand-500"></iconify-icon>
                                <span>{{ $item['label'] }}</span>
                            </div>
                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-secondary-500"></span>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>

        <section class="pt-10 sm:pt-16 lg:pt-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                {{-- Accreditation logos --}}
                <div class="flex flex-wrap items-center justify-center gap-6   sm:gap-8">
                    <img src="{{ asset('images/nationally-recognised-training.png') }}"
                        alt="Nationally Recognised Training" class="h-16 w-auto object-contain sm:h-20" />
                    <div class="hidden h-10 w-px bg-neutral-200 sm:block"></div>
                    <img src="{{ asset('images/additional-accreditation-logo.png') }}" alt="Additional accreditation logo"
                        class="h-16 w-auto max-w-[200px] object-contain sm:h-20 sm:max-w-[220px]" />
                </div>
            </div>
        </section>

        {{-- ===================== QUALIFICATIONS ===================== --}}
        <section class="py-12 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

                <div class="mx-auto max-w-3xl text-center">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3.5 py-1 text-xs font-bold tracking-wider text-brand-600 uppercase">
                        <iconify-icon icon="lucide:award" class="text-sm text-secondary-600"></iconify-icon>
                        <span>RPL Qualifications</span>
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900 md:text-4xl">
                        Choose Your Qualification
                    </h2>
                    <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                        Every course is just $999 this Christmas, with no hidden extras on the assessment price.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 sm:grid-cols-2 lg:grid-cols-3 lg:gap-7">
                    @foreach ($courses as $index => $course)
                        <div class="offer-animate-up offer-card-hover relative flex min-w-0 flex-col justify-between rounded-2xl border bg-white p-4 shadow-sm sm:p-6 lg:p-7
                        {{ $course['featured']
                            ? 'border-2 border-secondary-500 bg-gradient-to-b from-secondary-25 to-white shadow-xl'
                            : 'border-neutral-200 hover:border-' . $course['accent'] . '-400 hover:shadow-xl' }}"
                            style="animation-delay: {{ 0.1 + $index * 0.1 }}s">
                            @if ($course['featured'])
                                <div
                                    class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-orange-500 to-secondary-500 px-4 py-1 text-xs font-extrabold tracking-wide text-white uppercase shadow">
                                    Save ${{ $course['save'] }}
                                </div>
                            @endif

                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span
                                        class="rounded-lg bg-{{ $course['badge_color'] }}-50 px-3 py-1 text-xs font-bold tracking-wide text-{{ $course['badge_color'] }}-700
                                    {{ $course['featured'] ? 'bg-secondary-100 text-secondary-900' : '' }}">
                                        {{ $course['code'] }}
                                    </span>
                                    @if (!$course['featured'])
                                        <span
                                            class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-700">
                                            Save ${{ $course['save'] }}
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">
                                            Biggest Saving
                                        </span>
                                    @endif
                                </div>

                                <h3 class="mt-4 text-lg font-bold text-neutral-900 sm:text-xl">
                                    {{ $course['title'] }}
                                </h3>
                                <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                                    {{ $course['description'] }}
                                </p>

                                <div
                                    class="my-4 border-t {{ $course['featured'] ? 'border-secondary-200' : 'border-neutral-100' }}">
                                </div>

                                <ul class="space-y-2.5 text-sm font-medium text-neutral-700">
                                    @foreach ($course['roles'] as $role)
                                        <li class="flex items-center gap-2.5">
                                            <iconify-icon icon="lucide:check-circle-2"
                                                class="text-base {{ $course['featured'] ? 'text-secondary-700' : 'text-' . $course['accent'] . '-600' }}"></iconify-icon>
                                            <span>{{ $role }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div
                                class="mt-6 border-t {{ $course['featured'] ? 'border-secondary-200' : 'border-neutral-100' }} pt-6">
                                <div class="flex items-baseline gap-2.5">
                                    <span
                                        class="text-sm font-medium text-neutral-400 line-through">${{ number_format($course['regular_price']) }}</span>
                                    <span
                                        class="text-3xl font-extrabold text-brand-600">${{ number_format($course['offer_price']) }}</span>
                                </div>
                                <button type="button" @click="chooseCourse(@js($course['full_title']))"
                                    class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-bold transition
                                {{ $course['featured']
                                    ? 'bg-gradient-to-r from-secondary-500 to-secondary-600 text-brand-950 shadow-md hover:from-secondary-400 hover:to-secondary-500'
                                    : 'bg-brand-500 text-white hover:bg-brand-600' }}">
                                    <span>Enquire Now</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- @include('frontend.pages.home.review') --}}

        {{-- ===================== HOW RPL WORKS ===================== --}}
        <section
            class="offer-animate-up bg-gradient-to-b from-brand-25 via-blue-light-25 to-brand-25 py-12 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-3xl text-center">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-light-100 px-3.5 py-1 text-xs font-bold tracking-wider text-blue-light-800 uppercase">
                        <iconify-icon icon="lucide:git-commit-horizontal" class="text-sm"></iconify-icon>
                        <span>Step-by-Step Pathway</span>
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900 md:text-4xl">
                        How RPL Works
                    </h2>
                    <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                        Recognition of Prior Learning gives credit for the skills you already have, so you don’t sit through
                        training you don’t need.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-4 sm:mt-12 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                    @foreach ($rplSteps as $index => $step)
                        <div class="offer-animate-up rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs transition {{ $step['hover'] }}"
                            style="animation-delay: {{ 0.1 + $index * 0.08 }}s">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $step['bg'] }} {{ $step['icon_color'] }}">
                                    <iconify-icon icon="lucide:{{ $step['icon'] }}" class="text-xl"></iconify-icon>
                                </div>
                                <h3 class="text-lg font-bold text-neutral-900">{{ $step['title'] }}</h3>
                            </div>
                            <p class="mt-3 text-sm leading-relaxed text-neutral-600">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================== ELIGIBILITY & INCLUDED ===================== --}}
        <section class="py-12 sm:py-16 lg:py-20">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2 lg:gap-8">
                    {{-- Eligibility --}}
                    <div class="rounded-2xl border border-neutral-200 bg-white p-5 shadow-sm sm:p-7 md:p-8">
                        <div class="flex items-center gap-3">
                            <div
                                class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 text-blue-light-700">
                                <iconify-icon icon="lucide:user-check" class="text-2xl"></iconify-icon>
                            </div>
                            <h3 class="text-xl font-bold text-neutral-900 sm:text-2xl">
                                Is RPL right for you?
                            </h3>
                        </div>
                        <ul class="mt-6 space-y-4 text-sm text-neutral-700 sm:text-base">
                            @foreach ($eligibilityPoints as $point)
                                <li class="flex items-start gap-3">
                                    <iconify-icon icon="lucide:check-circle-2"
                                        class="mt-0.5 shrink-0 text-xl text-blue-light-600"></iconify-icon>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- What's included --}}
                    <div
                        class="rounded-2xl border border-secondary-300 bg-gradient-to-br from-secondary-50 via-white to-secondary-25 p-5 shadow-sm sm:p-7 md:p-8">
                        <div class="flex items-center gap-3">
                            <div
                                class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-200 text-secondary-900">
                                <iconify-icon icon="lucide:sparkles" class="text-2xl"></iconify-icon>
                            </div>
                            <h3 class="text-xl font-bold text-neutral-900 sm:text-2xl">
                                What’s included in $999
                            </h3>
                        </div>
                        <ul class="mt-6 space-y-4 text-sm text-neutral-700 sm:text-base">
                            @foreach ($includedPoints as $point)
                                <li class="flex items-start gap-3">
                                    <iconify-icon icon="lucide:check-circle-2"
                                        class="mt-0.5 shrink-0 text-xl text-success-600"></iconify-icon>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <p
                            class="mt-6 rounded-xl border border-neutral-200 bg-white p-3.5 text-xs leading-relaxed text-neutral-600">
                            Please confirm any additional costs (such as third-party checks) with our team before enrolling.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===================== CAREER PATHWAYS ===================== --}}
        <section class="bg-neutral-50 py-12 sm:py-16">
            <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900 md:text-4xl">
                    Where This Can Take You
                </h2>
                <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                    Aged care and disability support are in high demand across Australia.
                </p>

                <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3.5">
                    @foreach ($careerPathways as $path)
                        <span
                            class="inline-flex max-w-full items-center gap-2 rounded-full border border-neutral-300 bg-white px-3.5 py-2 text-left text-sm font-semibold text-neutral-800 shadow-2xs transition hover:border-brand-300 hover:shadow-sm sm:px-5 sm:py-2.5">
                            <iconify-icon icon="lucide:{{ $path['icon'] }}"
                                class="shrink-0 text-base {{ $path['color'] }}"></iconify-icon>
                            <span class="min-w-0 break-words leading-snug">{{ $path['label'] }}</span>
                        </span>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ===================== FINAL CTA ===================== --}}
        <section
            class="offer-animate-up relative overflow-hidden bg-gradient-to-r from-brand-800 via-brand-600 to-blue-light-900 py-12 sm:py-16 lg:py-20">
            <div
                class="pointer-events-none absolute -right-24 -bottom-24 h-96 w-96 rounded-full bg-secondary-500/20 blur-3xl">
            </div>
            <div
                class="pointer-events-none absolute -left-16 top-1/2 h-72 w-72 -translate-y-1/2 rounded-full bg-blue-light-400/10 blur-3xl">
            </div>

            <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <span
                    class="inline-flex items-center gap-1.5 rounded-full border border-secondary-400/30 bg-secondary-500/15 px-4 py-1.5 text-xs font-bold tracking-wider text-secondary-300 uppercase">
                    <iconify-icon icon="lucide:clock" class="text-sm text-secondary-400"></iconify-icon>
                    <span>Ending Soon</span>
                </span>

                <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-white md:text-4xl">
                    Don’t Miss Your Christmas Offer
                </h2>
                <p class="mt-3 text-sm sm:text-base text-brand-100 md:text-lg">
                    Start the new year with a qualification. $999 per course, ending 31 December 2026 at 12:00am AEDT.
                </p>


                <div class="mx-auto mt-6 w-full max-w-md sm:mt-9">

                    <div class="grid grid-cols-4 gap-2 sm:gap-3">

                        {{-- Days --}}
                        <div
                            class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                            <span x-text="days"
                                class="text-xl font-extrabold tabular-nums text-secondary-400 sm:text-3xl md:text-4xl">
                                00
                            </span>
                            <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                Days
                            </span>
                        </div>

                        {{-- Hours --}}
                        <div
                            class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-blue-light-400/30 bg-brand-900/80 px-1 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                            <span x-text="hours"
                                class="text-xl font-extrabold tabular-nums text-blue-light-300 sm:text-3xl md:text-4xl">
                                00
                            </span>
                            <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                Hours
                            </span>
                        </div>

                        {{-- Minutes --}}
                        <div
                            class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                            <span x-text="mins"
                                class="text-xl font-extrabold tabular-nums text-secondary-400 sm:text-3xl md:text-4xl">
                                00
                            </span>
                            <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                Mins
                            </span>
                        </div>

                        {{-- Seconds --}}
                        <div
                            class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-orange-400/30 bg-brand-900/80 px-1 py-3 shadow-lg sm:rounded-2xl sm:px-3 sm:py-4">
                            <span x-text="secs"
                                class="text-xl font-extrabold tabular-nums text-orange-300 sm:text-3xl md:text-4xl">
                                00
                            </span>
                            <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
                                Secs
                            </span>
                        </div>

                    </div>
                </div>

                <div class="mt-9">
                    <button type="button" @click="bookingOpen = true"
                        class="inline-flex w-full justify-center items-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 to-secondary-600 px-6 py-3.5 text-sm font-extrabold text-brand-950 shadow-xl sm:w-auto sm:px-8 sm:py-4 sm:text-base shadow-secondary-500/25 transition hover:from-secondary-400 hover:to-secondary-500 focus:ring-4 focus:ring-secondary-400/40 focus:outline-none">
                        <span>Enquire & Claim $999 Offer</span>
                        <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                    </button>
                </div>
            </div>
        </section>

  <x-ui.modal x-model="bookingOpen" :is-open="$errors->any()" class="max-w-xl p-6 sm:p-8">

        <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Form Header --}}
            <div class="mb-6 border-b border-neutral-200 pb-4">
                <h3 class="text-xl font-extrabold text-secondary-500">
                    Begin Your IELTS &amp; PTE Success Journey
                </h3>
                <p class="mt-1 text-xs font-medium text-brand-600">
                    Fill out the form below and we will reach out within 24 hours.
                </p>
            </div>

            {{-- Name & Email --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                {{-- Full Name --}}
                <div>
                    <label for="name"
                        class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        autocomplete="name" placeholder="John Doe" required
                        class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                    @error('name')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email"
                        class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                        Email Address <span class="text-red-500">*</span>
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        autocomplete="email" autocorrect="off" autocapitalize="none" spellcheck="false"
                        placeholder="john@example.com" required
                        class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                    @error('email')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Phone Number --}}
            <div>
                <label for="phone"
                    class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                    Phone Number <span class="text-red-500">*</span>
                </label>

                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                    placeholder="+880 1978-855506" required
                    class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                @error('phone')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Course Selection --}}
            <div>
                <label for="course"
                    class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                    Select Program
                </label>

                <select id="course" name="course"
                    class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">
                    <option value="" disabled {{ old('course') ? '' : 'selected' }}>
                        Select your course interest
                    </option>

                    <option value="ielts" @selected(old('course') === 'ielts')>
                        IELTS Preparation
                    </option>

                    <option value="pte" @selected(old('course') === 'pte')>
                        PTE Preparation
                    </option>

                    <option value="speaking" @selected(old('course') === 'speaking')>
                        Speaking English
                    </option>

                    <option value="writing_grammar" @selected(old('course') === 'writing_grammar')>
                        Writing &amp; Grammar
                    </option>
                </select>

                @error('course')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit Button --}}
            <button type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-brand-600 to-accent-two-600 px-5 py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-brand-600/25 transition-all duration-200 hover:from-brand-700 hover:to-accent-two-700 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/30 active:scale-[0.99]">
                Start Your Journey
            </button>

            {{-- Security Notice --}}
            <p class="flex items-center justify-center gap-1.5 text-center text-xs text-neutral-500">
                <span class="material-symbols-outlined !text-sm text-accent-one-600">
                    lock
                </span>
                Your information is 100% secure with us.
            </p>
        </form>
    </x-ui.modal>
    </main>
@endsection
