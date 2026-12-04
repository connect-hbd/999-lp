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
                                 <span class="rounded-full bg-success-50 px-3 py-1 text-xs font-bold text-success-700">
                                     Save ${{ $course['save'] }}
                                 </span>
                             @else
                                 <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-bold text-orange-700">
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
                         <button type="button"
                             data-course="{{ $course['full_title'] }}"
                             @click="selectedCourse = $event.currentTarget.dataset.course; enrollOpen = true"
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

    <x-ui.modal x-model="enrollOpen" :is-open="$errors->any() && old('form_context') === 'enquire_now_modal'" class="max-w-xl p-6 sm:p-8">

            <form action="{{ route('contact.store') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="form_context" value="enquire_now_modal">
                <input type="hidden" name="course" x-model="selectedCourse">

                {{-- Close Button --}} 

                {{-- Form Header --}}
                <div class="mb-6 border-b border-neutral-200 pb-4">
                    <h3 class="text-xl font-extrabold text-secondary-500">
                       Start Your RPL Journey
                    </h3>
                    <p class="mt-1 text-xs font-medium text-brand-600">
                        Fill out the form below and we will reach out within 24 hours.
                    </p>
                </div>

                {{-- Name & Email --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- Full Name --}}
                    <div>
                        <label for="enquire_name"
                            class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="enquire_name" name="name" value="{{ old('name') }}"
                            autocomplete="name" placeholder="John Doe" required
                            class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="enquire_email"
                            class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input type="email" id="enquire_email" name="email" value="{{ old('email') }}"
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
                    <label for="enquire_phone"
                        class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                        Phone Number <span class="text-red-500">*</span>
                    </label>

                    <input type="tel" id="enquire_phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                        placeholder="+880 1978-855506" required
                        class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                    @error('phone')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
           

                {{-- Submit Button --}}
                <button type="submit"
                    class="mt-1 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-secondary-500 via-secondary-400 to-secondary-600 px-6 py-3.5 text-base font-extrabold text-brand-950 shadow-lg shadow-secondary-500/25 transition hover:from-secondary-400 hover:to-secondary-500 focus:ring-4 focus:ring-secondary-400/40 focus:outline-none">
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
