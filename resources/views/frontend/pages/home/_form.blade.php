    {{-- Name & Email --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    {{-- Full Name --}}
                    <div>
                        <label for="offer_name"
                            class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                            Full Name <span class="text-red-500">*</span>
                        </label>

                        <input type="text" id="offer_name" name="name" value="{{ old('name') }}"
                            autocomplete="name" placeholder="John Doe" required
                            class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="offer_email"
                            class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                            Email Address <span class="text-red-500">*</span>
                        </label>

                        <input type="email" id="offer_email" name="email" value="{{ old('email') }}"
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
                    <label for="offer_phone"
                        class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-neutral-800">
                        Phone Number <span class="text-red-500">*</span>
                    </label>

                    <input type="tel" inputmode="numeric" id="offer_phone" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                        placeholder="+0468 xxx xxx" required
                        class="w-full rounded-xl border border-neutral-300 bg-neutral-25 px-4 py-2.5 text-sm text-neutral-900 placeholder-neutral-400 transition focus-visible:border-brand-500 focus-visible:bg-white focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-brand-500/15">

                    @error('phone')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
