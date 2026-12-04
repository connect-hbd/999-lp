  @php
      $faqs = [
        [
            'question' => 'Is this qualification nationally recognised?',
            'answer' => 'Yes. These are nationally recognised qualifications issued by a Registered Training Organisation.',
        ],
        [
            'question' => 'How long does RPL take?',
            'answer' => 'It depends on how quickly you provide your evidence. Our team will give you an estimate during your eligibility check.',
        ],
        [
            'question' => 'What if I don’t qualify for RPL?',
            'answer' => 'If there are gaps in your experience, we’ll talk through your options, which may include some gap training.',
        ],
        [
            'question' => 'Do I need a previous qualification?',
            'answer' => 'Not necessarily. Relevant work experience is the key requirement.',
        ],
        [
            'question' => 'Is the $999 offer for each course?',
            'answer' => 'Yes. Each of the three qualifications is $999 until the offer ends.',
        ],
        [
            'question' => 'Can I study while working?',
            'answer' => 'Yes. RPL is designed to fit around your job and your schedule.',
        ],
    ];
  @endphp

<section id="faq" class="bg-slate-50 py-16 sm:py-20 lg:py-24">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- HEADER --}}
        <div class="mx-auto max-w-3xl text-center">

            <span class="text-xs font-black uppercase tracking-[0.18em] text-brand-600">
                Frequently Asked Questions
            </span>

            <h2 class="mt-5 text-3xl font-black leading-tight tracking-tight text-brand-950 sm:text-4xl">
                Everything You Need
                <span class="text-secondary-600">To Know</span>
            </h2>

            <p class="mt-4 text-sm leading-6 text-slate-500 sm:text-base">
                Quick answers to the most common questions.
            </p>

        </div>

        {{-- CONTENT --}}
        <div class="mt-12 grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-10">

            {{-- LEFT SIDE --}}
            <div class="lg:col-span-4 lg:self-stretch">

                <div class="lg:sticky lg:top-28">

                    {{-- CONTACT CARD --}}
                    <div class="rounded-2xl border border-brand-100 bg-white p-6 shadow-sm sm:p-7">

                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-100 text-brand-500">
                            <iconify-icon icon="lucide:messages-square" class="text-xl"></iconify-icon>
                        </div>

                        <h3 class="mt-5 text-xl font-medium text-brand-950">
                            Have more questions?
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-slate-500">
                            Our specialist team can help you understand the RPL process and next steps.
                        </p>

                        <a href="mailto:admission@gmail.com"
                            class="group mt-6 flex items-center justify-between rounded-xl border border-brand-100 bg-brand-50 p-3.5 transition hover:border-brand-200 hover:bg-brand-100">

                            <span class="flex items-center gap-3">

                                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white text-secondary-600">
                                    <iconify-icon icon="lucide:mail" class="text-lg"></iconify-icon>
                                </span>

                                <span>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                        Email Us
                                    </span>

                                    <span class="mt-0.5 block text-sm font-medium text-brand-900">
                                        Our Admission Team
                                    </span>
                                </span>

                            </span>

                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-brand-600 transition group-hover:translate-x-0.5">
                                <iconify-icon icon="lucide:arrow-up-right" class="text-sm"></iconify-icon>
                            </span>

                        </a>

                    </div>

                    {{-- HELP CARD --}}
                    <div class="mt-4 rounded-2xl bg-brand-900 p-6 text-white">

                        <div class="flex items-start gap-3">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-secondary-500/15">
                                <iconify-icon icon="lucide:headphones" class="text-lg text-secondary-400"></iconify-icon>
                            </div>

                            <div>

                                <p class="text-sm font-medium">
                                    Need personal guidance?
                                </p>

                                <p class="mt-1 text-xs leading-5 text-brand-200">
                                    Speak with our team about your experience and eligibility.
                                </p>

                                <a href="tel:0468092898"
                                    class="mt-2 inline-flex items-center gap-2 text-lg font-medium tracking-wider text-secondary-400 transition hover:text-secondary-300">
                                    0468 092 898
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- DYNAMIC FAQ LIST --}}
            <div class="lg:col-span-8"
                x-data="{ active: 0 }">

                <div class="space-y-3">

                    @forelse ($faqs as $index => $faq)

                        <div class="overflow-hidden rounded-2xl border bg-white transition duration-200"
                            :class="active === {{ $index }}
                                ? 'border-secondary-300 shadow-sm'
                                : 'border-slate-200 hover:border-brand-200'">

                            {{-- QUESTION --}}
                            <button type="button"
                                @click="active = active === {{ $index }} ? null : {{ $index }}"
                                :aria-expanded="active === {{ $index }}"
                                class="flex w-full items-center gap-4 p-5 text-left sm:p-6">

                                {{-- ICON --}}
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition"
                                    :class="active === {{ $index }}
                                        ? 'bg-secondary-500 text-white'
                                        : 'bg-brand-50 text-brand-500'">

                                    <iconify-icon icon="lucide:help-circle" class="text-xl"></iconify-icon>

                                </div>

                                {{-- QUESTION TEXT --}}
                                <div class="min-w-0 flex-1">

                                    <span class="mb-1 block text-[10px] font-medium uppercase tracking-[0.16em]"
                                        :class="active === {{ $index }}
                                            ? 'text-secondary-600'
                                            : 'text-slate-400'">

                                        Question {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}

                                    </span>

                                    <span class="block text-sm font-medium leading-6 text-brand-950 sm:text-base">
                                        {{ $faq['question'] }}
                                    </span>

                                </div>

                                {{-- ARROW --}}
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border transition duration-200"
                                    :class="active === {{ $index }}
                                        ? 'rotate-180 border-secondary-300 bg-secondary-50 text-secondary-600'
                                        : 'border-slate-200 bg-white text-slate-500'">

                                    <iconify-icon icon="lucide:chevron-down" class="text-lg"></iconify-icon>

                                </span>

                            </button>

                            {{-- ANSWER --}}
                            <div x-cloak
                                x-show="active === {{ $index }}"
                                x-transition>

                                <div class="border-t border-slate-100 px-5 pb-6 pt-5 sm:px-6">

                                    <div class="flex gap-4">

                                        <div class="hidden h-8 w-1 shrink-0 rounded-full bg-secondary-400 sm:block"></div>

                                        <p class="text-sm leading-7 text-slate-600 sm:text-[15px]">
                                            {{ $faq['answer'] }}
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">

                            <iconify-icon icon="lucide:message-circle-question"
                                class="text-3xl text-slate-400"></iconify-icon>

                            <p class="mt-3 text-sm font-medium text-slate-600">
                                No frequently asked questions available.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>

        </div>

    </div>

</section>

