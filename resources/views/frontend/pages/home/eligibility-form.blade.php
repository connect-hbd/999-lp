    @php
        $industries = json_decode(file_get_contents(resource_path('data/industries.json')), true) ?? [];
        $qualifications = json_decode(file_get_contents(resource_path('data/qualifications.json')), true) ?? [];
        $coursesByIndustry = collect($industries)
            ->mapWithKeys(
                fn($industry) => [
                    $industry['slug'] => collect($qualifications)
                        ->where('category_slug', $industry['slug'])
                        ->map(
                            fn($qualification) => [
                                'code' => $qualification['code'],
                                'name' => $qualification['name'],
                            ],
                        )
                        ->values()
                        ->all(),
                ],
            )
            ->all();

    @endphp

    <div x-data="eligibilityForm()">

        <!-- FORM CARD -->
        <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white/90 shadow-xl backdrop-blur-md">

            <!-- Header -->
            <div class="border-b border-slate-100 bg-slate-50/50 py-4 px-4 sm:px-8">
                <div class="flex items-center justify-center">
                    <!-- Logo -->
                    <a href="/" class="flex items-center shrink-0 group">
                        <img src="{{ asset('images/logo.webp') }}" alt="999 Lia College"
                            class="h-14 sm:h-15 md:h-16 w-auto object-contain transition-transform duration-300 group-hover:scale-[1.02]"
                            width="123" height="114">
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <div>
                        <h2 class="mt-2 text-sm font-bold tracking-tight text-slate-900 sm:text-base">
                            Let's get started
                        </h2>
                    </div>

                    <div class="text-right">
                        <p class="text-sm ms:text-base font-bold text-slate-900" x-text="`${step} of 3`"></p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="mt-3">
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="number in 3" :key="number">
                            <div class="h-1.5 rounded-full transition-all duration-500 ease-out"
                                :class="number <= step ? 'bg-brand-600 shadow-sm shadow-brand-500/30' : 'bg-slate-200/80'">
                            </div>
                        </template>
                    </div>

                    <div class="mt-2.5 flex justify-between text-xs font-medium text-slate-500">
                        <span :class="step >= 1 ? 'text-brand-600 font-semibold' : ''">About you</span>
                        <span :class="step >= 2 ? 'text-brand-600 font-semibold' : ''">Experience</span>
                        <span :class="step >= 3 ? 'text-brand-600 font-semibold' : ''">Confirm</span>
                    </div>
                </div>
            </div>

            <!-- FORM CONTENT -->
            <form class="py-4 px-4 sm:px-8" method="POST" action="{{ route('eligibility.submit') }}"
                @submit.prevent="submitForm">
                @csrf

                <!-- STEP 1-->
                <div x-show="step === 1" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <!-- First Name -->
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                                First Name <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" x-model="formData.first_name" autocomplete="given-name"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                placeholder="John">
                            <template x-if="errors.first_name">
                                <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.first_name[0]"></p>
                            </template>
                        </div>

                        <!-- Last Name -->
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                                Last Name <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" x-model="formData.last_name" autocomplete="family-name"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                placeholder="Doe">
                            <template x-if="errors.last_name">
                                <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.last_name[0]"></p>
                            </template>
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            Email Address <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" x-model="formData.email" autocomplete="email"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            placeholder="john@example.com">
                        <template x-if="errors.email">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.email[0]"></p>
                        </template>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            Phone Number <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" x-model="formData.phone" autocomplete="tel"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                            placeholder="0400 000 000">
                        <template x-if="errors.phone">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.phone[0]"></p>
                        </template>
                    </div>

                </div>

                <!--  STEP 2 -->
                <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">

                    <!-- Industry -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            Which Industry are you interested in? <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select x-model="formData.industry" @change="formData.qualification = ''"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10">
                                <option value="">Select Industry</option>

                                @foreach ($industries as $industry)
                                    <option value="{{ $industry['slug'] }}">
                                        {{ $industry['name'] }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                        <template x-if="errors.industry">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.industry[0]"></p>
                        </template>
                    </div>

                    <!-- Qualification -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            What qualification are you looking for? <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select x-model="formData.qualification" :disabled="!formData.industry"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10 disabled:cursor-not-allowed disabled:bg-slate-100">
                                <option value="">
                                    Select Qualification
                                </option>

                                <template x-for="course in availableCourses" :key="course.code">
                                    <option :value="course.name" x-text="`${course.code} - ${course.name}`"></option>
                                </template>
                            </select>
                        </div>
                        <p x-show="formData.industry && !availableCourses.length" class="mt-1.5 text-xs text-slate-500">
                            No qualifications are currently available for this industry.
                        </p>
                        <template x-if="errors.qualification">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.qualification[0]"></p>
                        </template>
                    </div>

                       
                        <div>
                            <label class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-700">
                                Do you have any formal qualifications? <span class="text-rose-500">*</span>
                            </label>

                            <div class="grid grid-cols-2 gap-3">
                                <!-- Yes -->
                                <label
                                    class="group relative flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-2.5 text-sm font-medium transition-all duration-150"
                                    :class="formData.has_formal_qualification === 1 ?
                                        'border-brand-600 bg-brand-50/70 text-brand-900 ring-2 ring-brand-600/15' :
                                        'border-slate-200 bg-slate-50/60 text-slate-700 hover:border-slate-300 hover:bg-white'">
                                    <input type="radio" name="has_formal_qualification" :value="1"
                                        x-model.number="formData.has_formal_qualification" class="sr-only">
                                    <span class="flex items-center gap-2.5">
                                        <iconify-icon icon="lucide:graduation-cap"
                                            class="h-4 w-4 shrink-0 transition-colors"
                                            :class="formData.has_formal_qualification === 1 ? 'text-brand-600' :
                                                'text-slate-400 group-hover:text-slate-600'"></iconify-icon>
                                        <span>Yes</span>
                                    </span>

                                    <span
                                        class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-all"
                                        :class="formData.has_formal_qualification === 1 ?
                                            'border-brand-600 bg-brand-600 text-white' :
                                            'border-slate-300 bg-white'">
                                        <span x-show="formData.has_formal_qualification === 1"
                                            class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </span>
                                </label>

                                <!-- No -->
                                <label
                                    class="group relative flex cursor-pointer items-center justify-between gap-3 rounded-xl border px-4 py-2.5 text-sm font-medium transition-all duration-150"
                                    :class="formData.has_formal_qualification === 0 ?
                                        'border-brand-600 bg-brand-50/70 text-brand-900 ring-2 ring-brand-600/15' :
                                        'border-slate-200 bg-slate-50/60 text-slate-700 hover:border-slate-300 hover:bg-white'">
                                    <input type="radio" name="has_formal_qualification" :value="0"
                                        x-model.number="formData.has_formal_qualification" class="sr-only">
                                    <span class="flex items-center gap-2.5">
                                        <iconify-icon icon="lucide:x-circle"
                                            class="h-4 w-4 shrink-0 transition-colors"
                                            :class="formData.has_formal_qualification === 0 ? 'text-brand-600' :
                                                'text-slate-400 group-hover:text-slate-600'"></iconify-icon>
                                        <span>No</span>
                                    </span>

                                    <span
                                        class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-all"
                                        :class="formData.has_formal_qualification === 0 ?
                                            'border-brand-600 bg-brand-600 text-white' :
                                            'border-slate-300 bg-white'">
                                        <span x-show="formData.has_formal_qualification === 0"
                                            class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </span>
                                </label>
                            </div>

                            <template x-if="errors.has_formal_qualification">
                                <p class="mt-1.5 text-xs font-medium text-rose-500"
                                    x-text="errors.has_formal_qualification[0]"></p>
                            </template>
                        </div>


                </div>

                <!--  STEP 3 -->
                <div x-show="step === 3" x-cloak x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0" class="space-y-4">

                     <!-- Experience Years -->
                        <div>
                            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                                Years of relevant work experience? <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" min="0" max="50"
                                x-model.number="formData.experience_years"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm font-medium text-slate-900 outline-none transition-all duration-200 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10"
                                placeholder="3">
                            <template x-if="errors.experience_years">
                                <p class="mt-1.5 text-xs font-medium text-rose-500"
                                    x-text="errors.experience_years[0]">
                                </p>
                            </template>
                        </div>

                    <!-- Where is your work experience? -->
                    <div>
                        <label class="mb-2 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            Where is your work experience? <span class="text-rose-500">*</span>
                        </label>

                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                            <!-- Australia -->
                            <label
                                class="group relative flex cursor-pointer items-center justify-between gap-2.5 rounded-xl border px-3.5 py-2.5 text-sm font-medium transition-all duration-150"
                                :class="formData.experience_location === 'Australia' ?
                                    'border-brand-600 bg-brand-50/70 text-brand-900 ring-2 ring-brand-600/15' :
                                    'border-slate-200 bg-slate-50/60 text-slate-700 hover:border-slate-300 hover:bg-white'">
                                <input type="radio" name="experience_location" value="Australia"
                                    x-model="formData.experience_location" class="sr-only">
                                <span class="flex items-center gap-2">
                                    <iconify-icon icon="lucide:map-pin" class="h-4 w-4 shrink-0 transition-colors"
                                        :class="formData.experience_location === 'Australia' ? 'text-brand-600' :
                                            'text-slate-400 group-hover:text-slate-600'"></iconify-icon>
                                    <span>Australia</span>
                                </span>

                                <span
                                    class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-all"
                                    :class="formData.experience_location === 'Australia' ?
                                        'border-brand-600 bg-brand-600 text-white' :
                                        'border-slate-300 bg-white'">
                                    <span x-show="formData.experience_location === 'Australia'"
                                        class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                </span>
                            </label>

                            <!-- Overseas -->
                            <label
                                class="group relative flex cursor-pointer items-center justify-between gap-2.5 rounded-xl border px-3.5 py-2.5 text-sm font-medium transition-all duration-150"
                                :class="formData.experience_location === 'Overseas' ?
                                    'border-brand-600 bg-brand-50/70 text-brand-900 ring-2 ring-brand-600/15' :
                                    'border-slate-200 bg-slate-50/60 text-slate-700 hover:border-slate-300 hover:bg-white'">
                                <input type="radio" name="experience_location" value="Overseas"
                                    x-model="formData.experience_location" class="sr-only">
                                <span class="flex items-center gap-2">
                                    <iconify-icon icon="lucide:globe" class="h-4 w-4 shrink-0 transition-colors"
                                        :class="formData.experience_location === 'Overseas' ? 'text-brand-600' :
                                            'text-slate-400 group-hover:text-slate-600'"></iconify-icon>
                                    <span>Overseas</span>
                                </span>

                                <span
                                    class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-all"
                                    :class="formData.experience_location === 'Overseas' ?
                                        'border-brand-600 bg-brand-600 text-white' :
                                        'border-slate-300 bg-white'">
                                    <span x-show="formData.experience_location === 'Overseas'"
                                        class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                </span>
                            </label>

                            <!-- Both -->
                            <label
                                class="group relative flex cursor-pointer items-center justify-between gap-2.5 rounded-xl border px-3.5 py-2.5 text-sm font-medium transition-all duration-150"
                                :class="formData.experience_location === 'Both' ?
                                    'border-brand-600 bg-brand-50/70 text-brand-900 ring-2 ring-brand-600/15' :
                                    'border-slate-200 bg-slate-50/60 text-slate-700 hover:border-slate-300 hover:bg-white'">
                                <input type="radio" name="experience_location" value="Both"
                                    x-model="formData.experience_location" class="sr-only">
                                <span class="flex items-center gap-2">
                                    <iconify-icon icon="lucide:layers" class="h-4 w-4 shrink-0 transition-colors"
                                        :class="formData.experience_location === 'Both' ? 'text-brand-600' :
                                            'text-slate-400 group-hover:text-slate-600'"></iconify-icon>
                                    <span>Both</span>
                                </span>

                                <span
                                    class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full border transition-all"
                                    :class="formData.experience_location === 'Both' ?
                                        'border-brand-600 bg-brand-600 text-white' :
                                        'border-slate-300 bg-white'">
                                    <span x-show="formData.experience_location === 'Both'"
                                        class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                </span>
                            </label>
                        </div>

                        <template x-if="errors.experience_location">
                            <p class="mt-1.5 text-xs font-medium text-rose-500"
                                x-text="errors.experience_location[0]"></p>
                        </template>
                    </div>

                    <!-- Do you have any formal qualifications? -->


                    <!-- State -->
                    <div>
                        <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-slate-700">
                            What state do you live in? <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select x-model="formData.state"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3 text-sm pr-10 font-medium text-slate-900 outline-none transition-all duration-200 focus:border-brand-500 focus:bg-white focus:ring-4 focus:ring-brand-500/10">
                                <option value="">Select State</option>
                                @foreach (\App\Models\EligibilityApplication::STATES as $code => $stateName)
                                    <option value="{{ $code }}">{{ $stateName }}</option>
                                @endforeach
                            </select>

                        </div>
                        <template x-if="errors.state">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.state[0]"></p>
                        </template>
                    </div>

                    <!-- Terms Checkbox -->
                    <div class="pt-2">
                        <label
                            class="group flex cursor-pointer items-start gap-3 transition-all">
                            <input type="checkbox" x-model="formData.terms_accepted"
                                class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            <span class="text-xs leading-5 text-slate-600 group-hover:text-slate-900">
                                I agree to the privacy policy and consent to being contacted regarding my eligibility
                                assessment.
                            </span>
                        </label>
                        <template x-if="errors.terms_accepted">
                            <p class="mt-1.5 text-xs font-medium text-rose-500" x-text="errors.terms_accepted[0]"></p>
                        </template>
                    </div>

                </div>

                <!-- ACTIONS -->
                <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">

                    <!-- Back Button -->
                    <button type="button" x-show="step > 1" x-cloak @click="previousStep()"
                        class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition-all duration-200 hover:bg-slate-100 hover:text-slate-900">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Back</span>
                    </button>

                    <div x-show="step === 1"></div>

                    <!-- Next / Submit Button -->
                    <button type="button" :disabled="loading" @click="step < 3 ? nextStep() : submitForm()"
                        class="ml-auto inline-flex items-center gap-2 rounded-2xl bg-secondary-600 px-6 py-3 text-sm font-bold text-black shadow-lg shadow-secondary-600/25 transition-all duration-200 hover:bg-secondary-700 hover:shadow-secondary-600/35 focus:outline-none focus:ring-4 focus:ring-secondary-500/20 disabled:cursor-not-allowed disabled:opacity-50">

                        <!-- Spinner -->
                        <svg x-show="loading" class="h-4 w-4 animate-spin text-white" fill="none"
                            viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>

                        <span
                            x-text="loading ? 'Processing...' : (step === 3 ? 'Submit Assessment' : 'Next Step')"></span>

                        <!-- Next Arrow -->
                        <svg x-show="!loading && step < 3" class="h-4 w-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>

                        <!-- Submit Check Icon -->
                        <svg x-show="!loading && step === 3" class="h-4 w-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </button>

                </div>

            </form>


            <!-- Modal Trust Footer -->
            <div class="border-t border-slate-100 bg-slate-50/70 px-3 py-3.5 sm:px-6">
                <div class="flex flex-nowrap items-center justify-center gap-3 sm:gap-6">

                    <!-- Google Rating -->
                    <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                        <span class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.9/5</span>

                        <div class="flex flex-col leading-none">
                            <!-- 5 Stars (Lucide via Iconify) -->
                            <div class="flex items-center gap-0.5 text-amber-400"
                                aria-label="4.9 out of 5 stars on Google">
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current sm:h-3.5 sm:w-3.5"></iconify-icon>
                            </div>

                            <!-- Google Wordmark -->
                            <span class="mt-0.5 text-xs font-bold tracking-tight sm:text-sm">
                                <span class="text-[#4285F4]">G</span><span class="text-[#EA4335]">o</span><span
                                    class="text-[#FBBC05]">o</span><span class="text-[#4285F4]">g</span><span
                                    class="text-[#34A853]">l</span><span class="text-[#EA4335]">e</span>
                            </span>
                        </div>
                    </div>

                    <!-- Vertical Divider -->
                    <div class="h-7 w-px shrink-0 bg-slate-200 sm:h-8" aria-hidden="true"></div>

                    <!-- Trustpilot Rating -->
                    <div class="flex shrink-0 items-center gap-2 sm:gap-2.5">
                        <span class="text-base font-extrabold tracking-tight text-[#182F5A] sm:text-xl">4.7/5</span>

                        <div class="flex flex-col leading-none">
                            <!-- 5 Trustpilot Boxes (Lucide Star via Iconify) -->
                            <div class="flex items-center gap-0.5" aria-label="4.7 out of 5 stars on Trustpilot">
                                <span
                                    class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                    <iconify-icon icon="lucide:star" class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                </span>
                                <span
                                    class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                    <iconify-icon icon="lucide:star" class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                </span>
                                <span
                                    class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                    <iconify-icon icon="lucide:star" class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                </span>
                                <span
                                    class="inline-flex h-3.5 w-3.5 items-center justify-center rounded-[2px] bg-[#00B67A] text-white sm:h-4 sm:w-4">
                                    <iconify-icon icon="lucide:star" class="h-2.5 w-2.5 fill-current"></iconify-icon>
                                </span>
                                <span
                                    class="relative inline-flex h-3.5 w-3.5 items-center justify-center overflow-hidden rounded-[2px] bg-slate-200 text-white sm:h-4 sm:w-4">
                                    <span class="absolute inset-y-0 left-0 w-3/4 bg-[#00B67A]"></span>
                                    <iconify-icon icon="lucide:star"
                                        class="relative z-10 h-2.5 w-2.5 fill-current"></iconify-icon>
                                </span>
                            </div>

                            <!-- Trustpilot Brand -->
                            <span
                                class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-bold tracking-tight text-slate-800 sm:text-xs">
                                <iconify-icon icon="lucide:star"
                                    class="h-3 w-3 fill-current text-[#00B67A] sm:h-3.5 sm:w-3.5"></iconify-icon>
                                <span>Trustpilot</span>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- SUCCESS MODAL -->
        <div x-cloak x-show="successModal" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-md"
            role="dialog" aria-modal="true" aria-labelledby="success-title"
            @keydown.escape.window="closeFormModal()">

            <div x-show="successModal" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                class="w-full max-w-md transform overflow-hidden rounded-3xl bg-white p-8 text-center shadow-2xl transition-all">

                <div
                    class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/50">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <p class="mt-6 text-xs font-bold uppercase tracking-wider text-emerald-600">
                    Application Received
                </p>

                <h3 id="success-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Thank you for getting in touch.
                </h3>

                <p class="mt-3 text-sm leading-relaxed text-slate-600" x-text="successMessage"></p>

                <p class="mt-4 text-xs font-medium text-slate-400">
                    Returning to the first step shortly…
                </p>

                <button type="button" @click="closeFormModal()"
                    class="mt-6 w-full rounded-2xl bg-brand-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-600/25 transition-all duration-200 hover:bg-brand-700">
                    Close
                </button>
            </div>
        </div>

        <!-- ALPINE APPLICATION (UNCHANGED)-->
        <script>
            function eligibilityForm() {
                return {
                    step: 1,
                    loading: false,
                    successModal: false,
                    successMessage: '',
                    errors: {},
                    formError: '',
                    coursesByIndustry: @js($coursesByIndustry),

                    formData: {
                        first_name: '',
                        last_name: '',
                        email: '',
                        phone: '',
                        industry: '',
                        qualification: '',
                        experience_years: '',
                        experience_location: '',
                        has_formal_qualification: null,
                        state: '',
                        terms_accepted: false
                    },

                    get availableCourses() {
                        return this.coursesByIndustry[this.formData.industry] || [];
                    },

                    nextStep() {
                        if (this.validateCurrentStep() && this.step < 3) {
                            this.step++;
                        }
                    },

                    previousStep() {
                        this.errors = {};
                        this.formError = '';

                        if (this.step > 1) {
                            this.step--;
                        }
                    },

                    validateCurrentStep() {
                        this.errors = {};
                        this.formError = '';

                        const required = (field, message) => {
                            if (this.formData[field] === '' || this.formData[field] === null || this.formData[field] ===
                                false) {
                                this.errors[field] = [message];
                            }
                        };

                        if (this.step === 1) {
                            required('first_name', 'Please enter your first name.');
                            required('last_name', 'Please enter your last name.');
                            required('email', 'Please enter your email address.');
                            required('phone', 'Please enter your phone number.');

                            if (this.formData.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.formData.email)) {
                                this.errors.email = ['Please enter a valid email address.'];
                            }
                        }

                        if (this.step === 2) {
                            required('industry', 'Please select an industry.');
                            required('qualification', 'Please select a qualification.');
                            if (this.formData.has_formal_qualification === null) {
                                this.errors.has_formal_qualification = ['Please choose Yes or No.'];
                            }
                        }

                        if (this.step === 3) {
                            required('experience_years', 'Please enter your years of experience.');
                            required('experience_location', 'Please select where you gained your work experience.');

                            if (this.formData.experience_years !== '' &&
                                (!Number.isInteger(Number(this.formData.experience_years)) || Number(this.formData
                                    .experience_years) < 0 || Number(this.formData.experience_years) > 50)) {
                                this.errors.experience_years = ['Enter a whole number between 0 and 50.'];
                            }
                            required('state', 'Please select your state or territory.');
                            if (!this.formData.terms_accepted) {
                                this.errors.terms_accepted = ['You must accept the privacy policy to continue.'];
                            }
                        }

                        if (Object.keys(this.errors).length) {
                            this.formError = 'Please correct the highlighted fields before continuing.';
                            return false;
                        }

                        return true;
                    },

                    async submitForm() {
                        if (!this.validateCurrentStep()) {
                            return;
                        }

                        this.loading = true;

                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

                        try {
                            const response = await fetch(
                                "{{ route('eligibility.submit') }}", {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': csrfToken,
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    credentials: 'same-origin',
                                    body: JSON.stringify(this.formData)
                                }
                            );

                            const isJson = response.headers.get('content-type')?.includes('application/json');
                            const data = isJson ? await response.json() : {};

                            if (response.ok && data.success) {
                                this.successMessage = data.message;
                                this.successModal = true;
                                window.setTimeout(() => {
                                    if (this.successModal) this.closeFormModal();
                                }, 4000);
                                return;
                            }

                            if (response.status === 422) {
                                this.errors = data.errors || {};
                                this.formError = data.message || '';
                                return;
                            }

                            if (response.status === 419) {
                                this.formError =
                                    'Your session has expired. Please refresh the page and try again.';
                                return;
                            }

                            this.formError =
                                data.message ||
                                'Something went wrong. Please try again.';

                        } catch (error) {
                            console.error(error);
                            this.formError =
                                'Unable to connect to the server. Please try again.';
                        } finally {
                            this.loading = false;
                        }
                    },

                    returnToStart() {
                        this.resetForm();
                    },

                    closeFormModal() {
                        this.resetForm();
                        window.dispatchEvent(new CustomEvent('close-eligibility-modal'));
                    },

                    resetForm() {
                        this.step = 1;
                        this.loading = false;
                        this.successModal = false;
                        this.successMessage = '';
                        this.errors = {};
                        this.formError = '';
                        this.formData = {
                            first_name: '',
                            last_name: '',
                            email: '',
                            phone: '',
                            industry: '',
                            qualification: '',
                            experience_years: '',
                            experience_location: '',
                            has_formal_qualification: null,
                            state: '',
                            terms_accepted: false
                        };
                    }
                }
            }
        </script>
    </div>
