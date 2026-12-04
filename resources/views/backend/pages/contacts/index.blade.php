@extends('backend.layouts.app')

@section('content')
    <div class="" x-data="{ selectedContactIds: [] }">

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

    <!-- Page Heading -->
    <div>
        <div class="flex items-center gap-2">
            <h3 class="text-xl font-bold tracking-tight text-neutral-900 dark:text-white">
                Enrollment Management
            </h3>
            <span class="rounded-md bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700 dark:bg-brand-900/30 dark:text-brand-400">
                Enrollments
            </span>
        </div>

        <p class="mt-1 text-sm text-neutral-500 dark:text-neutral-400">
            Manage, track and export student enrollment requests.
        </p>
    </div>

    <!-- Actions -->
        <form method="POST" action="{{ route('role.contacts.export', ['role' => request()->route('role')]) }}" class="w-full sm:w-auto">
            @csrf
            <template x-for="contactId in selectedContactIds" :key="contactId">
                <input type="hidden" name="contact_ids[]" :value="contactId">
            </template>
            <button type="submit"
            class="group inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-emerald-700 hover:shadow-md focus:outline-none focus:ring-0 focus:ring-emerald-500 focus:ring-offset-2 sm:w-auto dark:focus:ring-offset-neutral-900">

            <iconify-icon icon="lucide:file-spreadsheet"
                class="text-lg transition-transform duration-200 group-hover:scale-110">
            </iconify-icon>

            <span>Export Excel</span>

            <iconify-icon icon="lucide:download"
                class="ml-1 text-base opacity-80">
            </iconify-icon>
            </button>
        </form>

</div>
       @include('backend.pages.contacts.table', ['items' => $contacts])
    </div>
@endsection
