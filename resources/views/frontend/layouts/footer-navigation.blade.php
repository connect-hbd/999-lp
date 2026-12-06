<div x-data="{
    eligibilityOpen: @js($errors->any() && old('form_context') === 'offer_modal'),
    pastHero: false,
    updateScroll() {
        const hero = document.querySelector('#hero, [data-hero]');
        if (hero) {
            const rect = hero.getBoundingClientRect();
            this.pastHero = rect.bottom <= 64;
        } else {
            this.pastHero = window.scrollY > 420;
        }
    }
}" x-init="updateScroll()" @scroll.window.passive="updateScroll()"
    @open-eligibility-modal.window="eligibilityOpen = true" @close-eligibility-modal.window="eligibilityOpen = false">
    <!-- Sticky Bottom Bar (shown after scrolling past hero) -->
    <nav x-cloak x-show="pastHero && !eligibilityOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-full opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-full opacity-0" aria-label="Quick eligibility check"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/90 bg-white/95 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-4 shadow-[0_-8px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/95">
        <div class="mx-auto flex max-w-4xl items-center justify-between gap-4 px-4 sm:px-6">
            <div class="hidden sm:block">
                <p class="text-sm font-semibold text-slate-900 dark:text-white">
                    Not sure which qualification fits?
                </p>
                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Quick 3-step check based on your background and state.
                </p>
            </div>

            <button type="button" @click="eligibilityOpen = true"
                class="relative isolate inline-flex w-full items-center justify-center gap-2 rounded-xl bg-success-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-success-700 focus:outline-none focus:ring-4 focus:ring-brand-500/25 sm:w-auto
                    before:absolute before:-inset-1 before:-z-10 before:rounded-xl before:border-2 before:border-success-400 before:animate-[outline-glow_1.5s_ease-in-out_infinite]">
                <span>Check Your Eligibility in 30 Seconds!</span>

                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Eligibility Modal -->
    <x-ui.modal x-model="eligibilityOpen" :is-open="$errors->any() && old('form_context') === 'offer_modal'" class="max-w-xl p-0 sm:p-0 overflow-hidden rounded-3xl">
        @include('frontend.pages.home.eligibility-form')
    </x-ui.modal>
</div>
<style>
    @keyframes outline-glow {

        0%,
        100% {
            outline: 0 solid rgba(34, 197, 94, 0);
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.2);
        }

        50% {
            outline: 2px solid rgba(34, 197, 94, 0.8);
            box-shadow: 0 0 0 7px rgba(34, 197, 94, 0.15);
        }
    }
</style>
