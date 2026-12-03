@extends('frontend.layouts.app')

@section('content')
<main
    x-data="{
        days: '00', hours: '00', mins: '00', secs: '00',
        modalOpen: false, submitted: false,
        form: { name: '', phone: '', email: '', course: '' },
        courses: [
            'CHC33021 Certificate III in Individual Support',
            'CHC43015 Certificate IV in Ageing Support',
            'CHC52025 Diploma of Community Services'
        ],
        init() {
            // Offer closes at midnight at the beginning of 31 December 2026 (AEDT).
            const targetDate = new Date('2026-12-31T00:00:00+11:00').getTime();
            const tick = () => {
                const diff = Math.max(0, targetDate - Date.now());
                this.days = String(Math.floor(diff / 86400000)).padStart(2, '0');
                this.hours = String(Math.floor((diff % 86400000) / 3600000)).padStart(2, '0');
                this.mins = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                this.secs = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
            };
            tick();
            setInterval(tick, 1000);
        },
        openEnquiry(course = '') {
            this.form.course = course;
            this.submitted = false;
            this.modalOpen = true;
            document.body.classList.add('overflow-hidden');
            this.$nextTick(() => this.$refs.nameInput?.focus());
        },
        closeEnquiry() {
            this.modalOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        handleSubmit() {
            // Connect this handler to your Laravel form endpoint / CRM before going live.
            this.submitted = true;
        }
    }"
    @keydown.escape.window="closeEnquiry()"
    class="min-h-screen overflow-hidden bg-[#fbfaf7] text-slate-800 antialiased"
>
    <style>
        [x-cloak] { display: none !important; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeLeft { from { opacity: 0; transform: translateX(-34px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes fadeRight { from { opacity: 0; transform: translateX(34px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes softFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
        @keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .animate-up { animation: fadeUp .8s cubic-bezier(.2,.7,.2,1) both; }
        .animate-left { animation: fadeLeft .8s cubic-bezier(.2,.7,.2,1) both; }
        .animate-right { animation: fadeRight .8s cubic-bezier(.2,.7,.2,1) both; }
        .delay-1 { animation-delay: .12s; } .delay-2 { animation-delay: .24s; } .delay-3 { animation-delay: .36s; }
        .float-soft { animation: softFloat 5s ease-in-out infinite; }
        .trust-track { display:flex; width:max-content; animation: marquee 32s linear infinite; }
        .trust-marquee:hover .trust-track { animation-play-state: paused; }
        .trust-marquee { overflow:hidden; -webkit-mask-image:linear-gradient(to right,transparent,black 7%,black 93%,transparent); mask-image:linear-gradient(to right,transparent,black 7%,black 93%,transparent); }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation-duration:.01ms !important; animation-iteration-count:1 !important; scroll-behavior:auto !important; }
        }
    </style>

    <!-- HERO -->
    <section class="relative isolate overflow-hidden bg-[#101d3b]">
        <div class="pointer-events-none absolute -left-32 -top-32 h-80 w-80 rounded-full bg-amber-400/20 blur-[100px]"></div>
        <div class="pointer-events-none absolute -right-24 top-1/3 h-96 w-96 rounded-full bg-cyan-400/20 blur-[110px]"></div>
        <div class="pointer-events-none absolute bottom-0 left-1/3 h-72 w-72 rounded-full bg-fuchsia-500/10 blur-[100px]"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-10 px-4 pb-14 pt-8 sm:px-6 sm:pb-20 sm:pt-12 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">
            <div class="animate-left text-center lg:text-left">
                <img src="{{ asset('frontend/images/leadership-institute-logo.webp') }}"
                     alt="Leadership Institute Australia"
                     class="mx-auto mb-7 h-24 w-auto object-contain drop-shadow-xl sm:h-28 lg:mx-0">
                <div class="inline-flex items-center gap-2 rounded-full bg-amber-300/15 px-4 py-2 text-xs font-bold tracking-wide text-amber-200 ring-1 ring-amber-300/30 sm:text-sm">
                    <iconify-icon icon="lucide:gift" class="text-base"></iconify-icon>
                    CHRISTMAS OFFER · LIMITED-TIME PRICING
                </div>

                <h1 class="mt-6 text-3xl font-black leading-tight tracking-tight text-white sm:text-5xl lg:text-[3.6rem]">
                    Turn Your Care Experience Into a
                    <span class="bg-gradient-to-r from-amber-200 via-yellow-400 to-orange-300 bg-clip-text text-transparent">Qualification</span>
                </h1>
                <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg lg:mx-0">
                    Empathy meets expertise. Gain a nationally recognised Community Services qualification through RPL for just
                    <strong class="text-2xl font-extrabold text-amber-300">$999</strong>.
                </p>

                <div class="mt-6 flex flex-wrap items-center justify-center gap-3 lg:justify-start">
                    <span class="text-sm text-slate-300">Regular price up to</span>
                    <span class="text-lg text-slate-400 line-through">$1,500</span>
                    <span class="rounded-full bg-gradient-to-r from-amber-300 to-yellow-500 px-5 py-2 text-sm font-black text-[#17213c] shadow-lg shadow-amber-500/20">$999 per course</span>
                </div>

                <div class="mt-8">
                    <p class="mb-3 text-xs font-bold uppercase tracking-[.2em] text-slate-300">Christmas offer ends in</p>
                    <div class="mx-auto grid max-w-md grid-cols-4 gap-2.5 sm:gap-3 lg:mx-0">
                        <template x-for="unit in [{v:days,l:'Days'},{v:hours,l:'Hours'},{v:mins,l:'Minutes'},{v:secs,l:'Seconds'}]" :key="unit.l">
                            <div class="rounded-2xl bg-white/10 px-2 py-3 text-center shadow-lg ring-1 ring-white/10 backdrop-blur">
                                <div x-text="unit.v" class="text-2xl font-black tabular-nums text-amber-300 sm:text-3xl"></div>
                                <div x-text="unit.l" class="mt-1 text-[10px] font-semibold uppercase tracking-wider text-slate-300 sm:text-xs"></div>
                            </div>
                        </template>
                    </div>
                    <p class="mt-3 text-xs text-slate-300 sm:text-sm">
                        <iconify-icon icon="lucide:calendar-clock" class="mr-1 text-amber-300"></iconify-icon>
                        Offer ends 31 December 2026 at 12:00 AM AEDT.
                    </p>
                </div>

                <button type="button" @click="openEnquiry()" class="mt-8 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-300 to-yellow-500 px-7 py-4 text-base font-extrabold text-[#17213c] shadow-xl shadow-amber-500/20 transition hover:-translate-y-1 hover:shadow-2xl sm:w-auto">
                    Claim Your Christmas Offer <iconify-icon icon="lucide:arrow-up-right" class="text-xl"></iconify-icon>
                </button>
                <p class="mt-3 text-xs text-slate-400">Free eligibility check · No obligation</p>
            </div>

            <div class="animate-right delay-2 relative mx-auto w-full max-w-lg">
                <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-amber-400/30 via-cyan-400/20 to-fuchsia-500/20 blur-2xl"></div>
                <div class="float-soft relative rounded-[1.75rem] bg-white p-5 shadow-2xl sm:p-8">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[.18em] text-amber-600">Your next step</p>
                            <h2 class="mt-1 text-2xl font-black text-slate-900">Check Your RPL Eligibility</h2>
                        </div>
                        <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-amber-100 text-amber-700">
                            <iconify-icon icon="lucide:graduation-cap" class="text-2xl"></iconify-icon>
                        </div>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Choose your qualification and our team will help you understand your Recognition of Prior Learning pathway.</p>
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                            <span class="grid h-9 w-9 place-items-center rounded-lg bg-blue-100 text-blue-700"><iconify-icon icon="lucide:clipboard-check"></iconify-icon></span>
                            <div><p class="text-sm font-bold text-slate-800">Free eligibility check</p><p class="text-xs text-slate-500">Understand your experience pathway</p></div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                            <span class="grid h-9 w-9 place-items-center rounded-lg bg-emerald-100 text-emerald-700"><iconify-icon icon="lucide:users"></iconify-icon></span>
                            <div><p class="text-sm font-bold text-slate-800">Personal guidance</p><p class="text-xs text-slate-500">Support from our team</p></div>
                        </div>
                        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">
                            <span class="grid h-9 w-9 place-items-center rounded-lg bg-fuchsia-100 text-fuchsia-700"><iconify-icon icon="lucide:badge-check"></iconify-icon></span>
                            <div><p class="text-sm font-bold text-slate-800">Nationally recognised training</p><p class="text-xs text-slate-500">RTO 46049</p></div>
                        </div>
                    </div>
                    <button type="button" @click="openEnquiry()" class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#172b55] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#223c70]">
                        Enquire Now <iconify-icon icon="lucide:arrow-right"></iconify-icon>
                    </button>
                    <p class="mt-3 text-center text-[11px] leading-5 text-slate-500">Eligibility for RPL depends on your skills, experience and supporting evidence.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTINUOUS, SEAMLESS TRUST STRIP -->
    <section class="trust-marquee bg-gradient-to-r from-amber-100 via-sky-100 to-violet-100 py-4" aria-label="Institute highlights">
        <div class="trust-track">
            @for ($i = 0; $i < 2; $i++)
                <div class="flex shrink-0 items-center gap-8 px-4 sm:gap-12 sm:px-6">
                    @foreach ([
                        ['shield-check','Nationally recognised'],
                        ['badge-check','RTO 46049'],
                        ['briefcase-business','Turn experience into qualification'],
                        ['users','Trusted by students'],
                        ['graduation-cap','RPL pathway'],
                        ['sparkles','Christmas offer · $999']
                    ] as $item)
                        <span class="flex items-center gap-2 whitespace-nowrap text-xs font-extrabold text-slate-800 sm:text-sm">
                            <iconify-icon icon="lucide:{{ $item[0] }}" class="text-lg text-indigo-700"></iconify-icon>
                            {{ $item[1] }}
                        </span>
                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    @endforeach
                </div>
            @endfor
        </div>
    </section>

    <!-- QUALIFICATIONS -->
    <section class="py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="animate-up mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-indigo-700"><iconify-icon icon="lucide:award"></iconify-icon> RPL Qualifications</span>
                <h2 class="mt-4 text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Choose Your Qualification</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">Every course is just $999 this Christmas, with no hidden extras on the assessment price.</p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-6">
                    <img src="https://files.leadconnectorhq.com/file/6a9d3d7ab81a3502a87f21b3/nationallyrecognisedtraininghorz.png" alt="Nationally Recognised Training" class="h-12 w-auto object-contain">
                    <img src="https://files.leadconnectorhq.com/file/6af15a904b6e00bd1b5121e3/logo.jpg" alt="Training accreditation" class="h-12 max-w-[190px] object-contain">
                </div>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @php
                    $qualificationCards = [
                        ['code'=>'CHC33021','title'=>'Certificate III in Individual Support','desc'=>'The entry-level qualification for aged care, disability and home care.','old'=>'$1,250','saving'=>'Save $251','roles'=>['Aged Care Worker','Disability Support Worker','Home Care Assistant'],'course'=>'CHC33021 Certificate III in Individual Support','tag'=>'bg-sky-50 text-sky-700','rule'=>'from-sky-200'],
                        ['code'=>'CHC43015','title'=>'Certificate IV in Ageing Support','desc'=>'Step up to senior carer and team leader roles in aged care.','old'=>'$1,400','saving'=>'Save $401','roles'=>['Senior Care Worker','Team Leader','Care Coordinator'],'course'=>'CHC43015 Certificate IV in Ageing Support','tag'=>'bg-violet-50 text-violet-700','rule'=>'from-violet-200'],
                        ['code'=>'CHC52025','title'=>'Diploma of Community Services','desc'=>'For supervisors, case workers and coordinators ready for the next step.','old'=>'$1,500','saving'=>'Save $501','roles'=>['Case Worker','Support Coordinator','Community Services Supervisor'],'course'=>'CHC52025 Diploma of Community Services','tag'=>'bg-amber-50 text-amber-800','rule'=>'from-amber-200']
                    ];
                @endphp
                @foreach ($qualificationCards as $index => $card)
                    <article class="animate-up {{ $index === 1 ? 'delay-1' : ($index === 2 ? 'delay-2' : '') }} group relative flex flex-col rounded-3xl bg-white p-6 shadow-[0_12px_45px_rgba(15,23,42,.07)] transition duration-300 hover:-translate-y-2 hover:shadow-[0_22px_55px_rgba(15,23,42,.13)] sm:p-7">
                        @if ($index === 2)
                            <span class="absolute -top-3 left-6 rounded-full bg-gradient-to-r from-orange-500 to-amber-400 px-4 py-1.5 text-[11px] font-black uppercase tracking-wide text-white shadow-lg">Biggest saving</span>
                        @endif
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg {{ $card['tag'] }} px-3 py-1.5 text-xs font-black tracking-wide">{{ $card['code'] }}</span>
                            <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">{{ $card['saving'] }}</span>
                        </div>
                        <h3 class="mt-5 text-xl font-extrabold leading-snug text-slate-900">{{ $card['title'] }}</h3>
                        <p class="mt-2 min-h-[48px] text-sm leading-6 text-slate-600">{{ $card['desc'] }}</p>
                        <div class="my-5 h-px bg-gradient-to-r {{ $card['rule'] }} via-slate-100 to-transparent"></div>
                        <ul class="space-y-3 text-sm font-medium text-slate-700">
                            @foreach ($card['roles'] as $role)
                                <li class="flex items-center gap-2.5"><iconify-icon icon="lucide:check-circle-2" class="text-lg text-emerald-600"></iconify-icon>{{ $role }}</li>
                            @endforeach
                        </ul>
                        <div class="mt-auto pt-7">
                            <div class="flex items-end gap-3"><span class="pb-1 text-sm text-slate-400 line-through">{{ $card['old'] }}</span><span class="text-4xl font-black tracking-tight text-indigo-800">$999</span><span class="pb-1 text-xs font-semibold text-slate-500">AUD</span></div>
                            <button type="button" @click="openEnquiry('{{ $card['course'] }}')" class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#172b55] to-indigo-700 px-5 py-3.5 text-sm font-extrabold text-white shadow-lg shadow-indigo-900/10 transition hover:from-indigo-700 hover:to-violet-700">
                                Enrol Now <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- HOW RPL WORKS -->
    <section class="bg-gradient-to-br from-[#edf3ff] via-[#f8f7ff] to-[#fff5e8] py-14 sm:py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="rounded-full bg-white/80 px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-indigo-700 shadow-sm">Your pathway</span>
                <h2 class="mt-4 text-3xl font-black text-slate-900 sm:text-4xl">How RPL Works</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">Recognition of Prior Learning gives credit for the skills you already have, so you don't repeat training you may not need.</p>
            </div>
            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['send','Enquire','Tell us about your experience.','bg-indigo-100 text-indigo-700'],
                    ['clipboard-check','Eligibility check','We review your background and confirm a suitable pathway.','bg-sky-100 text-sky-700'],
                    ['file-check-2','Submit evidence','Share references, job history, payslips and work samples.','bg-amber-100 text-amber-700'],
                    ['graduation-cap','Get qualified','Receive your qualification once assessed as competent.','bg-emerald-100 text-emerald-700']
                ] as $step)
                    <div class="rounded-2xl bg-white/90 p-6 shadow-[0_8px_30px_rgba(15,23,42,.05)] transition hover:-translate-y-1">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl {{ $step[3] }}"><iconify-icon icon="lucide:{{ $step[0] }}" class="text-2xl"></iconify-icon></span>
                        <h3 class="mt-4 text-lg font-extrabold text-slate-900">{{ $step[1] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $step[2] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ELIGIBILITY + INCLUDED -->
    <section class="py-14 sm:py-20">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div class="rounded-3xl bg-white p-6 shadow-[0_12px_45px_rgba(15,23,42,.06)] sm:p-8">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-sky-100 text-sky-700"><iconify-icon icon="lucide:user-check" class="text-2xl"></iconify-icon></span>
                <h2 class="mt-4 text-2xl font-black text-slate-900">Is RPL right for you?</h2>
                <ul class="mt-6 space-y-4 text-sm leading-6 text-slate-700 sm:text-base">
                    @foreach (['You have worked in aged care, disability or community services','You can provide references or an employment history','You want a recognised qualification without repeating training unnecessarily','You are ready to move into a senior or supervisory role'] as $line)
                        <li class="flex items-start gap-3"><iconify-icon icon="lucide:check-circle-2" class="mt-1 shrink-0 text-xl text-sky-600"></iconify-icon><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-gradient-to-br from-amber-50 via-white to-orange-50 p-6 shadow-[0_12px_45px_rgba(15,23,42,.06)] sm:p-8">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-amber-100 text-amber-700"><iconify-icon icon="lucide:sparkles" class="text-2xl"></iconify-icon></span>
                <h2 class="mt-4 text-2xl font-black text-slate-900">What's included in $999?</h2>
                <ul class="mt-6 space-y-4 text-sm leading-6 text-slate-700 sm:text-base">
                    @foreach (['RPL assessment for your chosen qualification','Guidance from a dedicated assessor','Issue of your nationally recognised certificate, if assessed as competent','Payment plan options available on request'] as $line)
                        <li class="flex items-start gap-3"><iconify-icon icon="lucide:check-circle-2" class="mt-1 shrink-0 text-xl text-emerald-600"></iconify-icon><span>{{ $line }}</span></li>
                    @endforeach
                </ul>
                <p class="mt-6 rounded-xl bg-white/80 p-4 text-xs leading-5 text-slate-500">Please confirm any additional costs, such as third-party checks, with our team before enrolling.</p>
            </div>
        </div>
    </section>

    <!-- CAREER PATHWAYS -->
    <section class="bg-[#111f40] py-14 text-white sm:py-18">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <span class="text-xs font-extrabold uppercase tracking-[.2em] text-amber-300">Build your future</span>
            <h2 class="mt-3 text-3xl font-black sm:text-4xl">Where This Can Take You</h2>
            <p class="mt-3 text-sm leading-6 text-slate-300 sm:text-base">Explore career pathways across aged care, disability support and community services.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                @foreach (['Aged Care Worker','Disability Support Worker','Senior Carer','Team Leader','Case Worker','Support Coordinator'] as $role)
                    <span class="rounded-full bg-white/10 px-5 py-2.5 text-sm font-semibold text-white ring-1 ring-white/10">{{ $role }}</span>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="relative overflow-hidden bg-gradient-to-r from-indigo-800 via-[#243e75] to-[#0e5268] py-14 sm:py-20">
        <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-amber-300/20 blur-[90px]"></div>
        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-xs font-extrabold uppercase tracking-wider text-amber-200 ring-1 ring-white/15"><iconify-icon icon="lucide:clock"></iconify-icon> Christmas offer</span>
            <h2 class="mt-5 text-3xl font-black text-white sm:text-4xl">Make Your Experience Count</h2>
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-200 sm:text-lg">Take the next step towards a recognised qualification. Enquire before the offer ends on 31 December 2026 at 12:00 AM AEDT.</p>
            <div class="mx-auto mt-7 grid max-w-md grid-cols-4 gap-2.5">
                <template x-for="unit in [{v:days,l:'Days'},{v:hours,l:'Hours'},{v:mins,l:'Mins'},{v:secs,l:'Secs'}]" :key="unit.l">
                    <div class="rounded-xl bg-white/10 px-2 py-3 ring-1 ring-white/10"><div x-text="unit.v" class="text-2xl font-black tabular-nums text-amber-300"></div><div x-text="unit.l" class="mt-1 text-[10px] font-bold uppercase text-slate-300"></div></div>
                </template>
            </div>
            <button type="button" @click="openEnquiry()" class="mt-8 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-300 to-yellow-500 px-8 py-4 text-sm font-black text-[#17213c] shadow-xl transition hover:-translate-y-1 sm:w-auto sm:text-base">Enquire & Claim $999 Offer <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon></button>
        </div>
    </section>

    <!-- COURSE-SPECIFIC ENQUIRY MODAL -->
    <div x-cloak x-show="modalOpen" x-transition.opacity class="fixed inset-0 z-[100] flex items-end justify-center bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-5" @click.self="closeEnquiry()">
        <div x-show="modalOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-8 opacity-0 sm:scale-95" x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-8 opacity-0" role="dialog" aria-modal="true" aria-labelledby="enquiry-modal-title" class="relative max-h-[92dvh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white p-5 shadow-2xl sm:rounded-3xl sm:p-8">
            <button type="button" @click="closeEnquiry()" aria-label="Close enquiry form" class="absolute right-4 top-4 grid h-10 w-10 place-items-center rounded-full bg-slate-100 text-slate-600 transition hover:bg-slate-200"><iconify-icon icon="lucide:x" class="text-xl"></iconify-icon></button>

            <div x-show="!submitted">
                <span class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-extrabold uppercase tracking-wide text-amber-700"><iconify-icon icon="lucide:gift"></iconify-icon> Christmas offer · $999</span>
                <h2 id="enquiry-modal-title" class="mt-4 pr-10 text-2xl font-black text-slate-900">Start Your Enquiry</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Share your details and our team will contact you about your RPL eligibility.</p>

                <form @submit.prevent="handleSubmit()" class="mt-6 space-y-4">
                    <div>
                        <label for="enquiry-name" class="mb-1.5 block text-sm font-bold text-slate-700">Full name</label>
                        <input x-ref="nameInput" id="enquiry-name" x-model.trim="form.name" type="text" required autocomplete="name" placeholder="Enter your full name" class="w-full rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none ring-1 ring-slate-200 transition placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="enquiry-phone" class="mb-1.5 block text-sm font-bold text-slate-700">Mobile number</label>
                            <input id="enquiry-phone" x-model.trim="form.phone" type="tel" required autocomplete="tel" placeholder="04XX XXX XXX" class="w-full rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none ring-1 ring-slate-200 transition placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="enquiry-email" class="mb-1.5 block text-sm font-bold text-slate-700">Email address</label>
                            <input id="enquiry-email" x-model.trim="form.email" type="email" required autocomplete="email" placeholder="you@example.com" class="w-full rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none ring-1 ring-slate-200 transition placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-indigo-500">
                        </div>
                    </div>
                    <div>
                        <label for="enquiry-course" class="mb-1.5 block text-sm font-bold text-slate-700">Course of interest</label>
                        <select id="enquiry-course" x-model="form.course" required class="w-full appearance-none rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none ring-1 ring-slate-200 transition focus:bg-white focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select a course</option>
                            <template x-for="course in courses" :key="course"><option :value="course" x-text="course"></option></template>
                        </select>
                    </div>
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-amber-400 to-yellow-500 px-5 py-3.5 text-sm font-black text-slate-900 shadow-lg shadow-amber-500/20 transition hover:brightness-105">Submit Enquiry <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon></button>
                    <p class="text-center text-[11px] leading-5 text-slate-500">By submitting, you agree to be contacted about your enquiry. RPL eligibility is subject to assessment and evidence.</p>
                </form>
            </div>

            <div x-cloak x-show="submitted" x-transition class="py-8 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-100 text-emerald-700"><iconify-icon icon="lucide:check" class="text-3xl"></iconify-icon></span>
                <h3 class="mt-5 text-2xl font-black text-slate-900">Thank you!</h3>
                <p class="mt-2 text-sm leading-6 text-slate-600">Your enquiry has been captured in this page's current demo flow. Connect the form to your Laravel endpoint or CRM to store and process submissions.</p>
                <button type="button" @click="closeEnquiry()" class="mt-6 rounded-xl bg-[#172b55] px-6 py-3 text-sm font-bold text-white">Close</button>
            </div>
        </div>
    </div>
</main>
@endsection
