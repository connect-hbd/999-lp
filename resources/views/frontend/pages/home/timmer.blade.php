<div class="grid grid-cols-4 gap-2 sm:gap-3 mr-auto w-full sm:max-w-[80%]">

    {{-- Days --}}
    <div
        class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1 py-2.5 shadow-lg sm:rounded-2xl sm:px-2.5 sm:py-3">
        <span x-text="days" class="text-xl font-extrabold tabular-nums text-secondary-400 sm:text-3xl md:text-4xl">
            00
        </span>
        <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
            Days
        </span>
    </div>

    {{-- Hours --}}
    <div
        class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-blue-light-400/30 bg-brand-900/80 px-1 py-2.5 shadow-lg sm:rounded-2xl sm:px-2.5 sm:py-3">
        <span x-text="hours" class="text-xl font-extrabold tabular-nums text-blue-light-300 sm:text-3xl md:text-4xl">
            00
        </span>
        <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
            Hours
        </span>
    </div>

    {{-- Minutes --}}
    <div
        class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-secondary-400/30 bg-brand-900/80 px-1 py-2.5 shadow-lg sm:rounded-2xl sm:px-2.5 sm:py-3">
        <span x-text="mins" class="text-xl font-extrabold tabular-nums text-secondary-400 sm:text-3xl md:text-4xl">
            00
        </span>
        <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
            Mins
        </span>
    </div>

    {{-- Seconds --}}
    <div
        class="flex min-w-0 flex-col items-center justify-center rounded-xl border border-orange-400/30 bg-brand-900/80 px-1 py-2.5 shadow-lg sm:rounded-2xl sm:px-2.5 sm:py-3">
        <span x-text="secs" class="text-xl font-extrabold tabular-nums text-orange-300 sm:text-3xl md:text-4xl">
            00
        </span>
        <span class="mt-1 text-[9px] font-semibold uppercase tracking-wider text-brand-200 sm:text-xs">
            Secs
        </span>
    </div>

</div>
