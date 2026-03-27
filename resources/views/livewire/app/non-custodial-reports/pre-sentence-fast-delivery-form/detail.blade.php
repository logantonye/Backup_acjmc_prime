<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="printable-content h-max bg-white shadow md:col-span-2">
            <div class="print-header flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Pre-Sentence Fast Delivery Form Details</h3>
                </div>
            </div>
            <div class="p-4">
                {{-- Detail content will be added here --}}
                <div class="space-y-8">
                    {{-- Court and Officer Information Section --}}
                    <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Court and Officer Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Name of Court</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->court_name }}
                                    </p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Name of Non-Custodial
                                        Officer</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->officer_name }}
                                    </p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Rank & Official
                                        Number</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->officer_rank }}
                                    </p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Office Address</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->office_address }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Source/s of information
                                        for this report</label>
                                    <div class="rounded-md border bg-gray-50 px-4 py-3">
                                        <p class="whitespace-pre-line text-gray-900">{{ $report->information_sources }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Defendant Information Section --}}
                    <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Defendant Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Defendant's Name</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->defendant_name }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Residential
                                        Address</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->residential_address }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Personal and Case Information Section --}}
                    <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Personal and Case Information</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Date of Birth</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->date_of_birth->format('F j, Y') }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Age</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->age }} years
                                    </p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Gender</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucfirst($report->gender) }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Charge Number</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->charge_number }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Arresting Agency</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->arresting_agency }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Previous
                                        conviction/s?</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $report->previous_conviction)) }}</p>
                                </div>
                                @if ($report->conviction_details)
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Conviction
                                            Details</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">
                                                {{ $report->conviction_details }}</p>
                                        </div>
                                    </div>
                                @endif
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Accepts responsibility
                                        for current offence/s?</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucfirst($report->accepts_responsibility) }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Brief summary of
                                        defendant's view of current offence/s</label>
                                    <div class="rounded-md border bg-gray-50 px-4 py-3">
                                        <p class="whitespace-pre-line text-gray-900">{{ $report->offence_summary }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Analysis and Recommendations Section --}}
                    <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                            <h3 class="text-lg font-semibold text-gray-900">Analysis and Recommendations</h3>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Any identifiable pattern
                                        of offending behaviour and related risk issues?</label>
                                    <div class="rounded-md border bg-gray-50 px-4 py-3">
                                        <p class="whitespace-pre-line text-gray-900">{{ $report->offending_pattern }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Is the defendant
                                        motivated to comply with a non-custodial sentence?</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucfirst($report->motivated_to_comply) }}</p>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Any victim-related
                                        issues, including defendant's understanding/appreciation of these?</label>
                                    <div class="rounded-md border bg-gray-50 px-4 py-3">
                                        <p class="whitespace-pre-line text-gray-900">{{ $report->victim_issues }}</p>
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Non-Custodial Officer's
                                        analysis of current (and any previous) offending behaviour</label>
                                    <div class="rounded-md border bg-gray-50 px-4 py-3">
                                        <p class="whitespace-pre-line text-gray-900">{{ $report->offending_analysis }}
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Employment
                                        Status</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $report->employment_status)) }}</p>
                                </div>
                                @if ($report->employment_details)
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Employment
                                            Details</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">
                                                {{ $report->employment_details }}</p>
                                        </div>
                                    </div>
                                @endif
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Marital Status</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ ucfirst($report->marital_status) }}</p>
                                </div>
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Number of
                                        Children</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->children_count }}</p>
                                </div>
                                @if ($report->background_info)
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Other relevant
                                            background information</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">{{ $report->background_info }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                                @if ($report->support_factors)
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Factors that may
                                            support the defendant in avoiding further offending behaviour</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">{{ $report->support_factors }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                                @if ($report->officer_conclusion)
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Non-Custodial
                                            Officer's conclusion and proposal to the Court</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">
                                                {{ $report->officer_conclusion }}</p>
                                        </div>
                                    </div>
                                @endif
                                @if ($report->adjournment_details)
                                    <div class="md:col-span-2">
                                        <label class="mb-1 block text-sm font-medium text-gray-700">If further
                                            adjournment is requested, give details of proposal</label>
                                        <div class="rounded-md border bg-gray-50 px-4 py-3">
                                            <p class="whitespace-pre-line text-gray-900">
                                                {{ $report->adjournment_details }}</p>
                                        </div>
                                    </div>
                                @endif
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Date of
                                        submission</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->submission_date->format('F j, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden-print h-max bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3 class="text-lg font-semibold text-blue-950">Actions</h3>
            </div>
            <div class="space-y-3 p-4">
                <button type="button"
                        onclick="window.print()"
                        class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="-ml-1 mr-2 h-4 w-4"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="1.5"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.32 0h.229m-11.32 0h-.229M12 7.5h3m-6.75 0h3.75m-3.75 0V5.625c0-.621.504-1.125 1.125-1.125h9c.621 0 1.125.504 1.125 1.125v1.875m-9 0h9m-9 0v3.75a.75.75 0 00.75.75h6.5a.75.75 0 00.75-.75V9.75m-9 0V8.25" />
                    </svg>
                    Print Report
                </button>

                <a wire:navigate
                   href="{{ route('non-custodial-reports.pre-sentence-fast-delivery-form.list') }}"
                   class="inline-flex w-full items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="-ml-1 mr-2 h-4 w-4"
                         xmlns="http://www.w3.org/2000/svg"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke-width="1.5"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                    </svg>
                    Back to List
                </a>

                <div class="mt-3 border-t pt-3">
                    <p class="mb-2 text-xs text-gray-500">Report ID: {{ $report->id }}</p>
                    <p class="text-xs text-gray-500">Last updated: {{ $report->updated_at->format('M j, Y g:i A') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
