
@php
    $tableRowData = $eligibilityApplications->getCollection()
        ->map(function ($application) {
            return [
                'id' => (string) $application->id,
                'name' => trim($application->first_name . ' ' . $application->last_name),
                'email' => $application->email,
                'phone' => $application->phone,
                'industry' => $application->industry,
                'qualification' => $application->qualification,
                'experience_years' => $application->experience_years,
                'experience_location' => $application->experience_location,
                'has_formal_qualification' => (bool) $application->has_formal_qualification,
                'state' => $application->state,
            ];
        })
        ->values();
@endphp

<div
    x-data="{
        tableRowData: {{ Illuminate\Support\Js::from($tableRowData) }},

        selectAll(checked) {
            this.selectedApplicationIds = checked
                ? this.tableRowData.map(row => row.id)
                : [];
        }
    }"
>
    <div class="overflow-hidden rounded-xl border border-neutral-100 dark:border-white/5 bg-white dark:bg-neutral-900">

        <div class="max-w-full overflow-x-auto">
            <table class="w-full text-left border-collapse">

                {{-- Table Header --}}
                <thead class="bg-neutral-50 dark:bg-white/5 border-b border-neutral-100 dark:border-white/5">
                    <tr>
                        <th class="px-5 py-4">
                            <input
                                type="checkbox"
                                aria-label="Select all applications"
                                @change="selectAll($event.target.checked)"
                                class="rounded border-neutral-300 text-brand-600 focus:ring-brand-500"
                            >
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            ID
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Applicant
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Contact
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Industry
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Qualification
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Experience
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            Location
                        </th>

                        <th class="px-5 py-4 text-xs font-medium text-neutral-500 uppercase tracking-wider">
                            State
                        </th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody class="divide-y divide-neutral-100 dark:divide-white/5">

                    <template x-if="tableRowData.length === 0">
                        <tr>
                            <td colspan="9" class="px-5 py-10 text-center text-sm text-neutral-500 dark:text-neutral-400">
                                No eligibility applications found.
                            </td>
                        </tr>
                    </template>

                    <template x-for="row in tableRowData" :key="row.id">
                        <tr class="hover:bg-neutral-50/50 dark:hover:bg-white/5 transition-colors">

                            {{-- Checkbox --}}
                            <td class="px-5 py-4">
                                <input
                                    type="checkbox"
                                    :value="row.id"
                                    x-model="selectedApplicationIds"
                                    :aria-label="'Select ' + row.name"
                                    class="rounded border-neutral-300 text-brand-600 focus:ring-brand-500"
                                >
                            </td>

                            {{-- ID --}}
                            <td class="px-5 py-4">
                                <span class="px-2 py-1 bg-neutral-100 dark:bg-neutral-800 text-neutral-600 dark:text-neutral-400 rounded text-xs font-mono"
                                    x-text="'#' + row.id">
                                </span>
                            </td>

                            {{-- Applicant --}}
                            <td class="px-5 py-4">
                                <div class="text-sm font-medium text-neutral-800 dark:text-neutral-200"
                                    x-text="row.name || '-'">
                                </div>
                            </td>

                            {{-- Contact --}}
                            <td class="px-5 py-4">
                                <div class="text-sm text-neutral-700 dark:text-neutral-300"
                                    x-text="row.email || '-'">
                                </div>

                                <div class="mt-1 text-xs text-neutral-500"
                                    x-text="row.phone || '-'">
                                </div>
                            </td>

                            {{-- Industry --}}
                            <td class="px-5 py-4 text-sm text-neutral-600 dark:text-neutral-300"
                                x-text="row.industry || '-'">
                            </td>

                            {{-- Qualification --}}
                            <td class="px-5 py-4">
                                <div class="text-sm text-neutral-700 dark:text-neutral-300"
                                    x-text="row.qualification || '-'">
                                </div>

                                <span
                                    class="mt-1 inline-flex rounded-md px-2 py-1 text-xs"
                                    :class="row.has_formal_qualification
                                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400'
                                        : 'bg-neutral-100 text-neutral-600 dark:bg-neutral-800 dark:text-neutral-400'"
                                    x-text="row.has_formal_qualification
                                        ? 'Formal qualification'
                                        : 'No formal qualification'">
                                </span>
                            </td>

                            {{-- Experience --}}
                            <td class="px-5 py-4 text-sm text-neutral-600 dark:text-neutral-300">
                                <span x-text="row.experience_years !== null && row.experience_years !== ''
                                    ? row.experience_years + ' years'
                                    : '-'">
                                </span>
                            </td>

                            {{-- Experience Location --}}
                            <td class="px-5 py-4 text-sm text-neutral-600 dark:text-neutral-300"
                                x-text="row.experience_location || '-'">
                            </td>

                            {{-- State --}}
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex rounded-md bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700 dark:bg-brand-500/10 dark:text-brand-400"
                                    x-text="row.state || '-'">
                                </span>
                            </td>

                        </tr>
                    </template>

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($eligibilityApplications instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="px-5 py-4 border-t border-neutral-100 dark:border-white/5">
                {{ $eligibilityApplications->links() }}
            </div>
        @endif

    </div>
</div>
