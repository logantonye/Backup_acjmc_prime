<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="printable-content h-max bg-white shadow md:col-span-2">
            <div class="print-header flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Pre-Sentence Supervision Intake Form Details</h3>
                    <p class="mt-1 text-sm text-gray-600">Created on
                        {{ $report->created_at->format('F j, Y \a\t g:i A') }}</p>
                </div>
            </div>
            <div class="space-y-8 p-4">
                {{-- Officer Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Supervising Officer Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Officer Name</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->officer_name }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Officer Rank/Number</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->officer_rank }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Phone Number</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->officer_phone }}
                                </p>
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
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->defendant_name }}
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Offence/s</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->offences }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Charge Number/s</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->charge_numbers }}
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Date of Arrest</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ $report->arrest_date->format('F j, Y') }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700">Place of Arrest</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->arrest_place }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Personal Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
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
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->age }} years</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Gender</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ ucfirst($report->gender) }}
                                </p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700">Address</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->address }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Location Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Location Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Nationality</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->nationality }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">State of Origin</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->state_origin }}
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Local Government
                                    Area</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->lga }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Town</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->town }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Contact & Employment Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Contact & Employment Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Phone Number</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->phone }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Email Address</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ $report->email ?: 'Not provided' }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Arresting Agency</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ $report->arresting_agency }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Employment Status</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ ucwords(str_replace('_', ' ', $report->employment_status)) }}</p>
                            </div>
                            @if ($report->employer_details)
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Employer Details</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->employer_details }}</p>
                                </div>
                            @endif
                            @if ($report->annual_income)
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Annual Income</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        ₦{{ number_format($report->annual_income, 2) }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Family Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Family Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Marital Status</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ ucfirst($report->marital_status) }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Number of Children</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->children_count }}
                                </p>
                            </div>
                            @if ($report->spouse_name)
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Spouse Name</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->spouse_name }}
                                    </p>
                                </div>
                            @endif
                            @if ($report->spouse_phone)
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Spouse Phone</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->spouse_phone }}</p>
                                </div>
                            @endif
                            @if ($report->spouse_address)
                                <div class="md:col-span-2">
                                    <label class="mb-1 block text-sm font-medium text-gray-700">Spouse Address</label>
                                    <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                        {{ $report->spouse_address }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Next of Kin Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Next of Kin Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Next of Kin Name</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->next_of_kin }}
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Phone Number</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->nok_phone }}</p>
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-sm font-medium text-gray-700">Address</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">{{ $report->nok_address }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Additional Information Section --}}
                <div class="print-section overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 bg-gray-50 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Additional Information</h3>
                    </div>
                    <div class="space-y-6 p-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Previous Conviction</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ ucfirst($report->previous_conviction) }}</p>
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-medium text-gray-700">Supervision Date</label>
                                <p class="rounded-md bg-gray-50 px-3 py-2 text-gray-900">
                                    {{ $report->supervision_date->format('F j, Y') }}</p>
                            </div>
                        </div>

                        @if ($report->conviction_details)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Conviction Details</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->conviction_details }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->previous_sanctions)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Previous Sanctions</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->previous_sanctions }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->health_issues)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Health Issues</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->health_issues }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->mental_health_history)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Mental Health
                                    History</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->mental_health_history }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if ($report->medical_contact)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Medical Contact
                                    Information</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->medical_contact }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->background_info)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Background
                                    Information</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->background_info }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->support_factors)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Support Factors</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->support_factors }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->court_decision)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Court Decision</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->court_decision }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->further_reports)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Further Reports</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->further_reports }}</p>
                                </div>
                            </div>
                        @endif

                        @if ($report->additional_comments)
                            <div>
                                <label class="mb-2 block text-sm font-medium text-gray-700">Additional Comments</label>
                                <div class="rounded-md border bg-gray-50 px-4 py-3">
                                    <p class="whitespace-pre-line text-gray-900">{{ $report->additional_comments }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="h-max bg-white shadow">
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
                   href="{{ route('non-custodial-reports.pre-sentence-supervision-intake-form.list') }}"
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
