@extends('frontend.layouts.app')

@section('content')
<main
    x-data="{
        days: '00',
        hours: '00',
        mins: '00',
        secs: '00',
        submitted: false,
        form: {
            name: '',
            phone: '',
            email: '',
            course: ''
        },
        init() {
            const targetDate = new Date('2026-12-24T23:59:00+11:00').getTime();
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
            setInterval(tick, 1000);
        },
        chooseCourse(courseTitle) {
            this.form.course = courseTitle;
            document.getElementById('enquire').scrollIntoView({ behavior: 'smooth' });
        },
        handleSubmit() {
            this.submitted = true;
        }
    }"
    class="min-h-screen bg-neutral-25 text-neutral-800 antialiased selection:bg-secondary-400 selection:text-brand-950"
>
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-800 via-brand-500 to-blue-light-900 pt-14 pb-20 lg:pt-20 lg:pb-28">
        <!-- Colorful Brand Glows -->
        <div class="pointer-events-none absolute -top-24 -left-24 h-96 w-96 rounded-full bg-secondary-500/15 blur-3xl"></div>
        <div class="pointer-events-none absolute top-1/3 right-0 h-96 w-96 rounded-full bg-blue-light-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-80 w-80 rounded-full bg-orange-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12 lg:gap-10">

                <!-- Left Hero Column -->
                <div class="lg:col-span-7">
                    <!-- Festive Tag Pill -->
                    <div class="inline-flex items-center gap-2 rounded-full border border-secondary-400/40 bg-secondary-500/15 px-4 py-1.5 text-sm font-semibold text-secondary-300 backdrop-blur-sm">
                        <iconify-icon icon="lucide:gift" class="text-base text-secondary-400"></iconify-icon>
                        <span>Christmas Offer &bull; Limited Festive Pricing</span>
                    </div>

                    <h1 class="mt-6 text-3xl font-extrabold tracking-tight text-white sm:text-5xl lg:leading-tight">
                        Turn Your Care Experience Into a
                        <span class="bg-gradient-to-r from-secondary-300 via-secondary-400 to-orange-300 bg-clip-text text-transparent">
                            Qualification
                        </span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-brand-100 sm:text-lg">
                        Empathy meets expertise: gain your nationally recognised Community Services qualification through RPL for just
                        <span class="font-extrabold text-secondary-400">$999</span>.
                    </p>

                    <!-- Price Comparison Strip -->
                    <div class="mt-6 inline-flex flex-wrap items-center gap-3 rounded-xl border border-brand-300/25 bg-brand-900/70 px-4 py-3 text-sm shadow-lg sm:text-base">
                        <span class="text-brand-200">Regular price up to</span>
                        <span class="font-medium text-neutral-400 line-through">$1,500</span>
                        <iconify-icon icon="lucide:arrow-right" class="text-base text-secondary-400"></iconify-icon>
                        <span class="rounded-lg bg-gradient-to-r from-secondary-400 to-secondary-500 px-3 py-1 font-extrabold text-brand-950">
                            $999 each
                        </span>
                    </div>

                    <!-- Countdown Timer -->
                    <div class="mt-8">
                        <div class="grid max-w-md grid-cols-4 gap-3 sm:gap-4" aria-live="off">
                            <div class="flex flex-col items-center rounded-xl border border-secondary-400/25 bg-brand-900/80 px-3 py-3.5 shadow-lg">
                                <span x-text="days" class="text-2xl font-extrabold tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                <span class="mt-1 text-xs font-semibold tracking-wider text-brand-200 uppercase">Days</span>
                            </div>
                            <div class="flex flex-col items-center rounded-xl border border-blue-light-400/25 bg-brand-900/80 px-3 py-3.5 shadow-lg">
                                <span x-text="hours" class="text-2xl font-extrabold tracking-tight text-blue-light-300 sm:text-3xl">00</span>
                                <span class="mt-1 text-xs font-semibold tracking-wider text-brand-200 uppercase">Hours</span>
                            </div>
                            <div class="flex flex-col items-center rounded-xl border border-secondary-400/25 bg-brand-900/80 px-3 py-3.5 shadow-lg">
                                <span x-text="mins" class="text-2xl font-extrabold tracking-tight text-secondary-400 sm:text-3xl">00</span>
                                <span class="mt-1 text-xs font-semibold tracking-wider text-brand-200 uppercase">Mins</span>
                            </div>
                            <div class="flex flex-col items-center rounded-xl border border-orange-400/25 bg-brand-900/80 px-3 py-3.5 shadow-lg">
                                <span x-text="secs" class="text-2xl font-extrabold tracking-tight text-orange-300 sm:text-3xl">00</span>
                                <span class="mt-1 text-xs font-semibold tracking-wider text-brand-200 uppercase">Secs</span>
                            </div>
                        </div>

                        <p class="mt-3 flex items-center gap-2 text-xs font-medium text-brand-200 sm:text-sm">
                            <iconify-icon icon="lucide:calendar" class="text-sm text-secondary-400"></iconify-icon>
                            <span>Offer ends 24 December 2026, 11:59pm AEDT</span>
                        </p>
                    </div>

                   
                </div>

                <!-- Right Enquiry Card -->
                <div id="enquire" class="lg:col-span-5">
                    <div class="relative rounded-2xl border border-neutral-200 bg-white p-6 shadow-2xl sm:p-8">
                        <!-- Top Savings Badge -->
                        <div class="absolute -top-4 right-6 inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-orange-500 to-orange-600 px-4 py-1.5 text-xs font-bold tracking-wide text-white uppercase shadow-md">
                            <iconify-icon icon="lucide:sparkles" class="text-sm"></iconify-icon>
                            <span>Save up to $501</span>
                        </div>

                        <div x-show="!submitted" x-transition>
                            <h2 class="text-2xl font-bold text-neutral-900">
                                Check Your RPL Eligibility
                            </h2>
                            <p class="mt-1.5 text-sm text-neutral-600">
                                Free, no-obligation. We&rsquo;ll call you within one business day.
                            </p>

                            <form @submit.prevent="handleSubmit" class="mt-6 space-y-4">

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                               
                                <div>
                                    <label for="f_name" class="block text-sm font-semibold text-neutral-700">
                                        Full name
                                    </label>
                                    <div class="relative mt-1.5">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                            <iconify-icon icon="lucide:user" class="text-base"></iconify-icon>
                                        </span>
                                        <input
                                            id="f_name"
                                            x-model="form.name"
                                            type="text"
                                            required
                                            autocomplete="name"
                                            placeholder="Your full name"
                                            class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label for="f_phone" class="block text-sm font-semibold text-neutral-700">
                                        Mobile number
                                    </label>
                                    <div class="relative mt-1.5">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                            <iconify-icon icon="lucide:phone" class="text-base"></iconify-icon>
                                        </span>
                                        <input
                                            id="f_phone"
                                            x-model="form.phone"
                                            type="tel"
                                            required
                                            autocomplete="tel"
                                            placeholder="04XX XXX XXX"
                                            class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none"
                                        />
                                    </div>
                                </div>
                                 </div>

                                <div>
                                    <label for="f_email" class="block text-sm font-semibold text-neutral-700">
                                        Email address
                                    </label>
                                    <div class="relative mt-1.5">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                            <iconify-icon icon="lucide:mail" class="text-base"></iconify-icon>
                                        </span>
                                        <input
                                            id="f_email"
                                            x-model="form.email"
                                            type="email"
                                            required
                                            autocomplete="email"
                                            placeholder="you@example.com"
                                            class="block w-full rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-4 pl-10 text-sm text-neutral-900 placeholder-neutral-400 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none"
                                        />
                                    </div>
                                </div>

                                <div>
                                    <label for="f_course" class="block text-sm font-semibold text-neutral-700">
                                        Course of interest
                                    </label>
                                    <div class="relative mt-1.5">
                                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400">
                                            <iconify-icon icon="lucide:graduation-cap" class="text-base"></iconify-icon>
                                        </span>
                                        <select
                                            id="f_course"
                                            x-model="form.course"
                                            required
                                            class="block w-full appearance-none rounded-xl border border-neutral-300 bg-neutral-25 py-2.5 pr-10 pl-10 text-sm text-neutral-900 transition focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-500/20 focus:outline-none"
                                        >
                                            <option value="">Select a course</option>
                                            <option value="CHC33021 Certificate III in Individual Support">
                                                CHC33021 Certificate III in Individual Support
                                            </option>
                                            <option value="CHC43015 Certificate IV in Ageing Support">
                                                CHC43015 Certificate IV in Ageing Support
                                            </option>
                                            <option value="CHC52025 Diploma of Community Services">
                                                CHC52025 Diploma of Community Services
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                <button
                                    type="submit"
                                    class="mt-2 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 via-secondary-400 to-secondary-600 px-6 py-3.5 text-base font-extrabold text-brand-950 shadow-lg shadow-secondary-500/25 transition hover:from-secondary-400 hover:to-secondary-500 focus:ring-4 focus:ring-secondary-400/50 focus:outline-none"
                                >
                                    <span>Claim the $999 Offer</span>
                                    <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                                </button>

                                <p class="text-xs leading-relaxed text-neutral-500">
                                    Eligibility for RPL depends on your evidence of skills and experience. Offer subject to terms and enrolment conditions.
                                </p>
                            </form>
                        </div>

                        <!-- Confirmation View -->
                        <div x-show="submitted" x-cloak x-transition class="py-8 text-center">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-100 text-success-600">
                                <iconify-icon icon="lucide:party-popper" class="text-3xl"></iconify-icon>
                            </div>
                            <h3 class="mt-4 text-2xl font-bold text-neutral-900">
                                Thank you!
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                                We&rsquo;ve received your enquiry. One of our team will contact you shortly to check your RPL eligibility and lock in your
                                <span class="font-bold text-brand-600">$999 offer</span>.
                            </p>
                            <button
                                type="button"
                                @click="submitted = false"
                                class="mt-6 inline-flex cursor-pointer items-center gap-1.5 text-sm font-semibold text-brand-500 hover:text-brand-700"
                            >
                                <iconify-icon icon="lucide:rotate-ccw" class="text-sm"></iconify-icon>
                                <span>Send another enquiry</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Strip -->
    <div class="border-y border-neutral-200 bg-gradient-to-r from-secondary-50 via-blue-light-50 to-secondary-50 py-4">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-3 text-center text-sm font-semibold text-neutral-800 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center justify-center gap-2">
                    <iconify-icon icon="lucide:shield-check" class="text-lg text-success-600"></iconify-icon>
                    <span>Nationally recognised</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <iconify-icon icon="lucide:badge-check" class="text-lg text-brand-500"></iconify-icon>
                    <span>RTO 46049</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <iconify-icon icon="lucide:briefcase" class="text-lg text-secondary-700"></iconify-icon>
                    <span>Convert Experience Into Qualification</span>
                </div>
                <div class="flex items-center justify-center gap-2">
                    <iconify-icon icon="lucide:users" class="text-lg text-blue-light-600"></iconify-icon>
                    <span>Trusted by hundreds of students</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Qualifications Grid -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <!-- Accreditation Logos Banner -->
            <div class="mb-12 flex flex-wrap items-center justify-center gap-8 rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs">
                <img
                    src="https://files.leadconnectorhq.com/file/6a9d3d7ab81a3502a87f21b3/nationallyrecognisedtraininghorz.png"
                    alt="Nationally Recognised Training"
                    class="h-14 w-auto object-contain"
                />
                <div class="hidden h-10 w-px bg-neutral-200 sm:block"></div>
                <img
                    src="https://files.leadconnectorhq.com/file/6af15a904b6e00bd1b5121e3/logo.jpg"
                    alt="Additional accreditation logo"
                    class="h-14 w-auto max-w-[220px] object-contain"
                />
            </div>

            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3.5 py-1 text-xs font-bold tracking-wider text-brand-600 uppercase">
                    <iconify-icon icon="lucide:award" class="text-sm text-secondary-600"></iconify-icon>
                    <span>RPL Qualifications</span>
                </span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-neutral-900 sm:text-4xl">
                    Choose Your Qualification
                </h2>
                <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                    Every course is just $999 this Christmas, with no hidden extras on the assessment price.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Qualification 1 -->
                <div class="flex flex-col justify-between rounded-2xl border border-neutral-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-blue-light-400 hover:shadow-xl">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg bg-blue-light-50 px-3 py-1 text-xs font-bold tracking-wide text-blue-light-700">
                                CHC33021
                            </span>
                            <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-700">
                                Save $251
                            </span>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-neutral-900">
                            Certificate III in Individual Support
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                            The entry-level qualification for aged care, disability and home care.
                        </p>

                        <div class="my-3 border-t border-neutral-100"></div>

                        <ul class="space-y-2 text-sm font-medium text-neutral-700">
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-blue-light-600"></iconify-icon>
                                <span>Aged Care Worker</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-blue-light-600"></iconify-icon>
                                <span>Disability Support Worker</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-blue-light-600"></iconify-icon>
                                <span>Home Care Assistant</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-5 border-t border-neutral-100 pt-6">
                        <div class="flex items-baseline gap-2.5">
                            <span class="text-sm font-medium text-neutral-400 line-through">$1,250</span>
                            <span class="text-3xl font-extrabold text-brand-600">$999</span>
                        </div>
                        <button
                            type="button"
                            @click="chooseCourse('CHC33021 Certificate III in Individual Support')"
                            class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-600"
                        >
                            <span>Enquire Now</span>
                            <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>

                <!-- Qualification 2 -->
                <div class="flex flex-col justify-between rounded-2xl border border-neutral-200 bg-white p-7 shadow-sm transition hover:-translate-y-1 hover:border-brand-400 hover:shadow-xl">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg bg-brand-50 px-3 py-1 text-xs font-bold tracking-wide text-brand-600">
                                CHC43015
                            </span>
                            <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-700">
                                Save $401
                            </span>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-neutral-900">
                            Certificate IV in Ageing Support
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                            Step up to senior carer and team leader roles in aged care.
                        </p>

                        <div class="my-3 border-t border-neutral-100"></div>

                        <ul class="space-y-2 text-sm font-medium text-neutral-700">
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-brand-500"></iconify-icon>
                                <span>Senior Care Worker</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-brand-500"></iconify-icon>
                                <span>Team Leader</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-brand-500"></iconify-icon>
                                <span>Care Coordinator</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-5 border-t border-neutral-100 pt-6">
                        <div class="flex items-baseline gap-2.5">
                            <span class="text-sm font-medium text-neutral-400 line-through">$1,400</span>
                            <span class="text-3xl font-extrabold text-brand-600">$999</span>
                        </div>
                        <button
                            type="button"
                            @click="chooseCourse('CHC43015 Certificate IV in Ageing Support')"
                            class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-brand-500 px-5 py-3 text-sm font-bold text-white transition hover:bg-brand-600"
                        >
                            <span>Enquire Now</span>
                            <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>

                <!-- Qualification 3 (Highlighted Champagne Gold) -->
                <div class="relative flex flex-col justify-between rounded-2xl border-2 border-secondary-500 bg-gradient-to-b from-secondary-25 to-white p-7 shadow-xl transition hover:-translate-y-1">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 rounded-full bg-gradient-to-r from-orange-500 to-secondary-500 px-4 py-1 text-xs font-extrabold tracking-wide text-white uppercase shadow">
                        Save $501
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-lg bg-secondary-100 px-3 py-1 text-xs font-bold tracking-wide text-secondary-900">
                                CHC52025
                            </span>
                            <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">
                                Biggest Saving
                            </span>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-neutral-900">
                            Diploma of Community Services
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                            Our biggest saving. For supervisors, case workers and coordinators.
                        </p>

                        <div class="my-3 border-t border-secondary-200"></div>

                        <ul class="space-y-2 text-sm font-medium text-neutral-700">
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-secondary-700"></iconify-icon>
                                <span>Case Worker</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-secondary-700"></iconify-icon>
                                <span>Support Coordinator</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <iconify-icon icon="lucide:check-circle-2" class="text-base text-secondary-700"></iconify-icon>
                                <span>Community Services Supervisor</span>
                            </li>
                        </ul>
                    </div>

                    <div class="mt-5 border-t border-secondary-200 pt-6">
                        <div class="flex items-baseline gap-2.5">
                            <span class="text-sm font-medium text-neutral-400 line-through">$1,500</span>
                            <span class="text-3xl font-extrabold text-brand-600">$999</span>
                        </div>
                        <button
                            type="button"
                            @click="chooseCourse('CHC52025 Diploma of Community Services')"
                            class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 to-secondary-600 px-5 py-3 text-sm font-extrabold text-brand-950 shadow-md transition hover:from-secondary-400 hover:to-secondary-500"
                        >
                            <span>Enquire Now</span>
                            <iconify-icon icon="lucide:arrow-right" class="text-base"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How RPL Works Section -->
    <section class="border-y border-neutral-200 bg-gradient-to-b from-brand-25 via-blue-light-25 to-brand-25 py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-3xl text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-light-100 px-3.5 py-1 text-xs font-bold tracking-wider text-blue-light-800 uppercase">
                    <iconify-icon icon="lucide:git-commit-horizontal" class="text-sm"></iconify-icon>
                    <span>Step-by-Step Pathway</span>
                </span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-neutral-900 sm:text-4xl">
                    How RPL Works
                </h2>
                <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                    Recognition of Prior Learning gives credit for the skills you already have, so you don&rsquo;t sit through training you don&rsquo;t need.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs transition hover:border-brand-300">
                    <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-500 text-secondary-400">
                        <iconify-icon icon="lucide:send" class="text-xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Enquire</h3>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        Fill in the quick form and tell us about your experience.
                    </p>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs transition hover:border-blue-light-400">
                    <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-600 text-white">
                        <iconify-icon icon="lucide:clipboard-check" class="text-xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Eligibility check</h3>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        We review your background and confirm the best pathway.
                    </p>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs transition hover:border-secondary-500">
                    <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-500 text-brand-950">
                        <iconify-icon icon="lucide:file-check-2" class="text-xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Submit evidence</h3>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        Share references, job history, payslips and work samples.
                    </p>
                </div>

                <div class="rounded-2xl border border-neutral-200 bg-white p-6 shadow-xs transition hover:border-success-400">
                    <div class="flex items-center gap-3">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-success-600 text-white">
                        <iconify-icon icon="lucide:graduation-cap" class="text-xl"></iconify-icon>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900">Get qualified</h3>
                    </div>
                    <p class="mt-2 text-sm leading-relaxed text-neutral-600">
                        Once assessed as competent, you receive your qualification.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Eligibility & What's Included -->
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
                <!-- Left Card -->
                <div class="rounded-2xl border border-neutral-200 bg-white p-8 shadow-sm">
                    <div class="flex items-center gap-3">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-blue-light-50 text-blue-light-700">
                        <iconify-icon icon="lucide:user-check" class="text-2xl"></iconify-icon>
                    </div>
                    <h3 class="text-2xl font-bold text-neutral-900">
                        Is RPL right for you?
                    </h3>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-neutral-700 sm:text-base">
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-blue-light-600"></iconify-icon>
                            <span>You&rsquo;ve worked in aged care, disability or community services</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-blue-light-600"></iconify-icon>
                            <span>You can provide references or an employment history</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-blue-light-600"></iconify-icon>
                            <span>You want a recognised qualification without a long course</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-blue-light-600"></iconify-icon>
                            <span>You&rsquo;re ready to move into a senior or supervisory role</span>
                        </li>
                    </ul>
                </div>

                <!-- Right Card -->
                <div class="rounded-2xl border border-secondary-300 bg-gradient-to-br from-secondary-50 via-white to-secondary-25 p-8 shadow-sm">
                    <div class="flex items-center gap-3">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-secondary-200 text-secondary-900">
                        <iconify-icon icon="lucide:sparkles" class="text-2xl"></iconify-icon>
                    </div>
                    <h3 class="text-2xl font-bold text-neutral-900">
                        What&rsquo;s included in $999
                    </h3>
                    </div>
                    <ul class="mt-6 space-y-4 text-sm text-neutral-700 sm:text-base">
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-success-600"></iconify-icon>
                            <span>RPL assessment for your chosen qualification</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-success-600"></iconify-icon>
                            <span>Guidance from a dedicated assessor</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-success-600"></iconify-icon>
                            <span>Issue of your nationally recognised certificate</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <iconify-icon icon="lucide:check-circle-2" class="mt-0.5 shrink-0 text-xl text-success-600"></iconify-icon>
                            <span>Payment plan options available on request</span>
                        </li>
                    </ul>
                    <p class="mt-6 rounded-xl border border-neutral-200 bg-white p-3.5 text-xs leading-relaxed text-neutral-600">
                        Please confirm any additional costs (such as third-party checks) with our team before enrolling.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Career Pathways -->
    <section class="border-t border-neutral-200 bg-neutral-50 py-16">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="text-3xl font-extrabold tracking-tight text-neutral-900 sm:text-4xl">
                Where This Can Take You
            </h2>
            <p class="mt-3 text-base text-neutral-600 sm:text-lg">
                Aged care and disability support are in high demand across Australia.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3 sm:gap-4">
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:heart-handshake" class="text-base text-brand-500"></iconify-icon>
                    <span>Aged Care Worker</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:accessibility" class="text-base text-blue-light-600"></iconify-icon>
                    <span>Disability Support Worker</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:star" class="text-base text-secondary-700"></iconify-icon>
                    <span>Senior Carer</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:users" class="text-base text-success-600"></iconify-icon>
                    <span>Team Leader</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:briefcase" class="text-base text-orange-600"></iconify-icon>
                    <span>Case Worker</span>
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-neutral-300 bg-white px-5 py-2.5 text-sm font-semibold text-neutral-800 shadow-2xs">
                    <iconify-icon icon="lucide:compass" class="text-base text-brand-700"></iconify-icon>
                    <span>Support Coordinator</span>
                </span>
            </div>
        </div>
    </section>

    <!-- Final Countdown CTA -->
    <section class="relative overflow-hidden bg-gradient-to-r from-brand-800 via-brand-600 to-blue-light-900 py-16 lg:py-20">
        <div class="pointer-events-none absolute -right-20 -bottom-20 h-80 w-80 rounded-full bg-secondary-500/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-secondary-400/30 bg-secondary-500/15 px-4 py-1 text-xs font-bold tracking-wider text-secondary-300 uppercase">
                <iconify-icon icon="lucide:clock" class="text-sm text-secondary-400"></iconify-icon>
                <span>Ending Soon</span>
            </span>

            <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
                Don&rsquo;t Miss Your Christmas Offer
            </h2>
            <p class="mt-3 text-base text-brand-100 sm:text-lg">
                Start the new year with a qualification. $999 per course, ending soon.
            </p>

            <!-- Second Timer Synced via Alpine -->
            <div class="mx-auto mt-8 grid max-w-md grid-cols-4 gap-3 sm:gap-4">
                <div class="flex flex-col items-center rounded-xl border border-secondary-400/25 bg-brand-900/80 px-3 py-3">
                    <span x-text="days" class="text-2xl font-extrabold text-secondary-400 sm:text-3xl">00</span>
                    <span class="mt-1 text-xs font-medium text-brand-200 uppercase">Days</span>
                </div>
                <div class="flex flex-col items-center rounded-xl border border-blue-light-400/25 bg-brand-900/80 px-3 py-3">
                    <span x-text="hours" class="text-2xl font-extrabold text-blue-light-300 sm:text-3xl">00</span>
                    <span class="mt-1 text-xs font-medium text-brand-200 uppercase">Hours</span>
                </div>
                <div class="flex flex-col items-center rounded-xl border border-secondary-400/25 bg-brand-900/80 px-3 py-3">
                    <span x-text="mins" class="text-2xl font-extrabold text-secondary-400 sm:text-3xl">00</span>
                    <span class="mt-1 text-xs font-medium text-brand-200 uppercase">Mins</span>
                </div>
                <div class="flex flex-col items-center rounded-xl border border-orange-400/25 bg-brand-900/80 px-3 py-3">
                    <span x-text="secs" class="text-2xl font-extrabold text-orange-300 sm:text-3xl">00</span>
                    <span class="mt-1 text-xs font-medium text-brand-200 uppercase">Secs</span>
                </div>
            </div>

            <div class="mt-8">
                <a
                    href="#enquire"
                    class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 to-secondary-600 px-8 py-4 text-base font-extrabold text-brand-950 shadow-xl shadow-secondary-500/20 transition hover:from-secondary-400 hover:to-secondary-500"
                >
                    <span>Check Eligibility</span>
                    <iconify-icon icon="lucide:arrow-right" class="text-lg"></iconify-icon>
                </a>
            </div>
        </div>
    </section>
</main>
@endsection