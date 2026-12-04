{{-- Swiper CSS --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<section x-data="{
    reviews: [
    {
        id: 1,
        headline: 'Great experience with my RPL journey',
        text: 'The Certificate IV in Ageing Support was a great step in my professional journey. The process was well guided, and I appreciated the support throughout my learning and assessment.',
        name: 'JUNALYN GRABAU',
        qualification: 'Certificate IV in Ageing Support',
        date: '2026',
        rating: 5
    },
    {
        id: 2,
        headline: 'Pleased with my learning journey',
        text: 'I am pleased with my Diploma of Community Services journey. The guidance and communication made the process much easier to understand. Thank you for the support.',
        name: 'FLORENCE LORA',
        qualification: 'Diploma of Community Services',
        date: '2026',
        rating: 5
    },
    {
        id: 3,
        headline: 'Straightforward enrolment and assessment',
        text: 'The enrolment and assessment process was straightforward. I appreciated the clear instructions and assistance provided along the way.',
        name: 'REDOLF KWAME OSEI',
        qualification: 'Certificate III in Individual Support',
        date: '2026',
        rating: 5
    },
    {
        id: 4,
        headline: 'A positive experience from start to finish',
        text: 'A positive experience from start to finish. The team provided helpful guidance and made sure I understood the steps involved in obtaining my qualification.',
        name: 'CONNER JAMES FREEMAN',
        qualification: 'Certificate III in Individual Support',
        date: '2026',
        rating: 5
    },
    {
        id: 5,
        headline: 'Supportive qualification journey',
        text: 'I appreciated the support throughout my qualification journey. The process helped me demonstrate my existing skills and knowledge in Individual Support.',
        name: 'VAN VIET NGUYEN',
        qualification: 'Certificate III in Individual Support (Ageing & Disability)',
        date: '2026',
        rating: 5
    },
    {
        id: 6,
        headline: 'Helpful and supportive team',
        text: 'The team was helpful and supportive throughout my Diploma of Community Services journey. Communication was clear, and I appreciated the guidance provided.',
        name: 'FIONA MACLIVER',
        qualification: 'Diploma of Community Services',
        date: '2026',
        rating: 5
    },
    {
        id: 7,
        headline: 'Clear guidance throughout the process',
        text: 'I had a positive experience throughout the process. The guidance I received helped me understand the assessment requirements and progress through my qualification.',
        name: 'AMANDA MACKENZIE KLUDAS',
        qualification: 'Diploma of Community Services',
        date: '2026',
        rating: 5
    },
    {
        id: 8,
        headline: 'Happy with my learning experience',
        text: 'I am happy with my learning and assessment experience. The support and clear communication made the process easier to follow.',
        name: 'MARY CABILIN TOMAQUIN',
        qualification: 'Certificate III in Individual Support (Ageing & Disability)',
        date: '2026',
        rating: 5
    },
    {
        id: 9,
        headline: 'Smooth and supportive experience',
        text: 'A smooth and supportive experience. I appreciated having clear guidance at every stage of my Certificate III in Individual Support journey.',
        name: 'KATY VAN PROOJIE',
        qualification: 'Certificate III in Individual Support',
        date: '2026',
        rating: 5
    },
    {
        id: 10,
        headline: 'Informative and well-organised process',
        text: 'The process was informative and well organised. I appreciated the assistance provided and the opportunity to have my existing knowledge and experience assessed.',
        name: 'AKANIMO EZEKIEL EKPO',
        qualification: 'Diploma of Community Services',
        date: '2026',
        rating: 5
    }
],

    swiper: null,

    init() {
        const initSlider = () => {
            if (typeof Swiper === 'undefined') {
                setTimeout(initSlider, 100);
                return;
            }

            this.swiper = new Swiper(this.$refs.reviewSlider, {
                loop: true,
                speed: 5500,
                slidesPerView: 1,
                spaceBetween: 20,

                autoplay: {
                    delay: 0,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true
                },

                grabCursor: true,

                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20
                    },
                    1024: {
                        slidesPerView: 3,
                        spaceBetween: 24
                    }
                }
            });
        };

        this.$nextTick(() => initSlider());
    }
}"
    class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-brand-50 py-12 sm:py-16 md:py-20">
    <div class="pointer-events-none absolute -top-24 left-1/4 h-80 w-80 rounded-full bg-brand-200/30 blur-3xl"></div>

    <div class="pointer-events-none absolute -bottom-24 right-1/4 h-80 w-80 rounded-full bg-brand-200/30 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="mx-auto mb-10 max-w-3xl text-center">

            <span
                class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-brand-700">
                <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                Student Testimonials
            </span>

            <h2 class="my-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-neutral-900 md:text-4xl">
                Loved by Our
                <span class="text-brand-600">Students</span>
            </h2>

            <p class="text-base leading-relaxed text-slate-600 md:text-lg">
                Real stories from people who turned their experience into a
                qualification.
            </p>


        </div>

        {{-- Review Slider --}}
        <div class="overflow-hidden">
            <div x-ref="reviewSlider" class="swiper !overflow-visible">
                <div class="swiper-wrapper">

                    <template x-for="(review, index) in reviews" :key="review.id">

                        <div class="swiper-slide !h-auto">

                            <article
                                class="group flex h-full min-h-[270px] flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl">

                                {{-- Stars --}}
                                <div class="flex items-center justify-between">

                                    <div class="flex items-center gap-1 text-lg text-white">
                                        <template x-for="star in review.rating" :key="star">
                                            <div class="p-0.5 bg-success-500">
                                                <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2l3.09 6.26L22 9.27l-5 4.87L18.18 22 12 18.77 5.82 22 7 14.14l-5-4.87 6.91-1.01L12 2z" />
                                                </svg>
                                            </div>
                                        </template>
                                    </div>

                                    <span
                                        class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">
                                        Verified Review
                                    </span>

                                </div>

                                {{-- Review Content --}}
                                <div class="mt-5 flex-1">

                                    <h3 class="text-lg font-bold leading-snug text-slate-900 transition-colors group-hover:text-brand-600"
                                        x-text="review.headline">
                                    </h3>

                                    <p class="mt-3 text-sm leading-7 text-slate-600" x-text="review.text">
                                    </p>

                                </div>

                                {{-- Student Information --}}
                                <div class="mt-6 flex items-center gap-3 border-t border-slate-100 pt-5">

                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-500 to-brand-600 text-sm font-bold text-white">
                                        <span x-text="review.name.charAt(0)"></span>
                                    </div>

                                    <div class="min-w-0">
                                        <h4 class="truncate text-sm font-bold text-slate-900" x-text="review.name">
                                        </h4>

                                        <p class="mt-1 text-xs text-slate-500">
                                            <span x-text="review.qualification"></span>
                                        </p>
                                    </div>

                                    <div class="ml-auto text-brand-600">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M14.5 17h-4l3-6h-3V5h7v6l-3 6zm-9 0h-4l3-6h-3V5h7v6l-3 6z" />
                                        </svg>
                                    </div>

                                </div>

                            </article>

                        </div>

                    </template>

                </div>
            </div>
        </div>

        {{-- Bottom Note --}}
        <div class="mt-10 flex flex-col items-center text-center">
            <!-- Subtle Social Proof / Eyebrow -->
            <div
                class="mb-3 inline-flex items-center gap-1.5 rounded-full border border-slate-200/80 bg-slate-50/80 px-3 py-1 text-xs font-medium text-slate-600">
                <span class="relative flex h-2 w-2">
                    <span
                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-secondary-400 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-secondary-500"></span>
                </span>
                <span>Your success story could be next</span>
            </div>

            <!-- Primary CTA Button -->
            <button type="button" @click="bookingOpen = true"
                class="group relative inline-flex w-full items-center justify-center gap-2.5 overflow-hidden rounded-xl bg-gradient-to-b from-secondary-400 via-secondary-500 to-secondary-600 px-7 py-3.5 text-sm font-extrabold tracking-tight text-brand-950 shadow-[0_10px_25px_-5px_rgba(var(--color-secondary-500),0.4)] ring-1 ring-inset ring-white/30 transition-all duration-200 hover:-translate-y-0.5 hover:brightness-105 hover:shadow-[0_15px_30px_-5px_rgba(var(--color-secondary-500),0.5)] active:translate-y-0 active:scale-[0.98] focus:outline-none focus:ring-4 focus:ring-secondary-400/40 sm:w-auto sm:px-9 sm:py-4 sm:text-base">

                <span>Enquire &amp; Claim</span>

                <!-- Highlighted Price Pill -->
                <span
                    class="rounded-md bg-brand-950/15 px-2 py-0.5 text-xs font-black tracking-normal text-brand-950 sm:text-sm">
                    $999 Offer
                </span>

                <iconify-icon icon="lucide:arrow-right"
                    class="text-lg transition-transform duration-200 group-hover:translate-x-1">
                </iconify-icon>
            </button>

            <!-- Friction-Reducer Microcopy -->
            <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-slate-400">
                <iconify-icon icon="lucide:shield-check" class="text-sm text-slate-400"></iconify-icon>
                <span>No obligation · Instant availability check</span>
            </p>
        </div>        

    </div>

</section>

{{-- Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
