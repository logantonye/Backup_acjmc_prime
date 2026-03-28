<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <!-- Main Content -->
        <div class="h-max bg-white shadow md:col-span-2">
            <!-- Division Header -->
            <div class="border-b-2 p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-100 text-blue-900">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="h-8 w-8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $division->profile->fullName() }}</h3>
                            <p class="text-gray-600">{{ class_basename($division->profileable_type) }}</p>
                            @if ($division->profile->location)
                                <p class="text-sm text-gray-500">📍 {{ $division->profile->location }}</p>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <span
                              class="{{ $division->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-medium">
                            {{ ucfirst($division->status) }}
                        </span>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-5">
                    @if (isset($this->profileStats['complaints_count']))
                        <a href="{{ route('complaints', ['division' => $division->id]) }}"
                           class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $this->profileStats['complaints_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Complaints</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['reports_count']))
<<<<<<< HEAD
                        <a href="{{ route('reports', ['division' => $division->id, 'tab' => 'sent']) }}"
=======
                        <a href="{{ route('reports', ['division' => $division->id]) }}"
>>>>>>> main
                           class="rounded-lg bg-green-50 p-3 text-center transition hover:bg-green-100">
                            <div class="text-2xl font-bold text-green-600">
                                {{ $this->profileStats['reports_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Reports</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['suspects_count']))
                        <a href="{{ route('suspects', ['division' => $division->id]) }}"
                           class="rounded-lg bg-orange-50 p-3 text-center transition hover:bg-orange-100">
                            <div class="text-2xl font-bold text-orange-600">
                                {{ $this->profileStats['suspects_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Suspects</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['cases_count']))
                        <a href="{{ route('cases', ['division' => $division->id]) }}"
                           class="rounded-lg bg-yellow-50 p-3 text-center transition hover:bg-yellow-100">
                            <div class="text-2xl font-bold text-yellow-600">
                                {{ $this->profileStats['cases_count'] }}
                            </div>
<<<<<<< HEAD
                            <div class="text-sm text-gray-600">Criminal Cases</div>
=======
                            <div class="text-sm text-gray-600">Magistrate Cases</div>
>>>>>>> main
                        </a>
                    @endif
                    @if (isset($this->profileStats['court_cases_count']))
                        <a href="{{ route('cases.court', ['division' => $division->id]) }}"
                           class="rounded-lg bg-indigo-50 p-3 text-center transition hover:bg-indigo-100">
                            <div class="text-2xl font-bold text-indigo-600">
                                {{ $this->profileStats['court_cases_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Court Cases</div>
                        </a>
                    @endif
<<<<<<< HEAD
                    @if (isset($this->profileStats['bail_applications_count']))
                        <a href="{{ route('cases.court', ['division' => $division->id]) }}"
                           class="rounded-lg bg-cyan-50 p-3 text-center transition hover:bg-cyan-100">
                            <div class="text-2xl font-bold text-cyan-600">
                                {{ $this->profileStats['bail_applications_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Bail Applications</div>
                        </a>
                    @endif
=======
>>>>>>> main
                    @if (isset($this->profileStats['convicts_count']))
                        <a href="{{ route('convicts', ['division' => $division->id]) }}"
                           class="rounded-lg bg-purple-50 p-3 text-center transition hover:bg-purple-100">
                            <div class="text-2xl font-bold text-purple-600">
                                {{ $this->profileStats['convicts_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Convicts</div>
                        </a>
                    @endif
<<<<<<< HEAD
                    @if (isset($this->profileStats['sex_offenders_count']))
                        <a href="{{ route('convicts', ['division' => $division->id, 'selectedCategory' => 'Sex Offender']) }}"
                           class="rounded-lg bg-red-50 p-3 text-center transition hover:bg-red-100">
                            <div class="text-2xl font-bold text-red-600">
                                {{ $this->profileStats['sex_offenders_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Sex Offenders</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['juveniles_count']))
                        <a href="{{ route('convicts', ['division' => $division->id, 'selectedCategory' => 'Juvenile']) }}"
                           class="rounded-lg bg-orange-50 p-3 text-center transition hover:bg-orange-100">
                            <div class="text-2xl font-bold text-orange-600">
                                {{ $this->profileStats['juveniles_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Juveniles</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['case_files_count']))
                        <a href="{{ route('case-files', ['type' => 'view', 'division' => $division->id, 'category' => 2]) }}"
                           class="rounded-lg bg-teal-50 p-3 text-center transition hover:bg-teal-100">
                            <div class="text-2xl font-bold text-teal-600">
                                {{ $this->profileStats['case_files_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Remand Applications</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['sent_dpp_case_files_count']))
                        <a href="{{ route('case-files', ['type' => 'sent', 'division' => $division->id]) }}"
                           class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $this->profileStats['sent_dpp_case_files_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Sent DPP Case Files</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['private_complaints_count']))
                        <a href="{{ route('cases', ['division' => $division->id, 'selectedCategory' => 'Private Complaints']) }}"
                           class="rounded-lg bg-indigo-50 p-3 text-center transition hover:bg-indigo-100">
                            <div class="text-2xl font-bold text-indigo-600">
                                {{ $this->profileStats['private_complaints_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Private Complaint</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['continued_detention_count']))
                        <a href="{{ route('cases', ['division' => $division->id, 'selectedCategory' => 'Continued Detention']) }}"
                           class="rounded-lg bg-amber-50 p-3 text-center transition hover:bg-amber-100">
                            <div class="text-2xl font-bold text-amber-600">
                                {{ $this->profileStats['continued_detention_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Continued Detention Applications</div>
=======
                    @if (isset($this->profileStats['parties_count']))
                        <a href="{{ route('parties', ['division' => $division->id]) }}"
                           class="rounded-lg bg-teal-50 p-3 text-center transition hover:bg-teal-100">
                            <div class="text-2xl font-bold text-teal-600">
                                {{ $this->profileStats['parties_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Parties</div>
>>>>>>> main
                        </a>
                    @endif
                    @if (isset($this->profileStats['inmates_count']))
                        <a href="{{ route('inmates', ['division' => $division->id]) }}"
                           class="rounded-lg bg-red-50 p-3 text-center transition hover:bg-red-100">
                            <div class="text-2xl font-bold text-red-600">
                                {{ $this->profileStats['inmates_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Inmates</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['returns_count']))
                        <a href="{{ route('returns', ['division' => $division->id]) }}"
                           class="rounded-lg bg-pink-50 p-3 text-center transition hover:bg-pink-100">
                            <div class="text-2xl font-bold text-pink-600">
                                {{ $this->profileStats['returns_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Returns</div>
                        </a>
                    @endif
<<<<<<< HEAD
                    @if (isset($this->profileStats['old_cases_count']))
                        <a href="{{ route('case-files', ['type' => 'sent', 'division' => $division->id, 'category' => 1]) }}"
                           class="rounded-lg bg-cyan-50 p-3 text-center transition hover:bg-cyan-100">
                            <div class="text-2xl font-bold text-cyan-600">
                                {{ $this->profileStats['old_cases_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Old DPP Cases</div>
=======
                    @if (isset($this->profileStats['case_files_count']))
                        <a href="{{ route('case-files', ['type' => 'view', 'division' => $division->id]) }}"
                           class="rounded-lg bg-cyan-50 p-3 text-center transition hover:bg-cyan-100">
                            <div class="text-2xl font-bold text-cyan-600">
                                {{ $this->profileStats['case_files_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Case Files</div>
>>>>>>> main
                        </a>
                    @endif
                    @if (isset($this->profileStats['legal_advices_count']))
                        <a href="{{ route('legal-advice', ['type' => 'view', 'division' => $division->id]) }}"
                           class="rounded-lg bg-lime-50 p-3 text-center transition hover:bg-lime-100">
                            <div class="text-2xl font-bold text-lime-600">
                                {{ $this->profileStats['legal_advices_count'] }}
                            </div>
<<<<<<< HEAD
                            <div class="text-sm text-gray-600">Received Legal Advices</div>
=======
                            <div class="text-sm text-gray-600">Legal Advices</div>
>>>>>>> main
                        </a>
                    @endif
                    @if (isset($this->profileStats['dpp_case_files_count']))
                        <a href="{{ route('dpp-case-files', ['type' => 'view', 'division' => $division->id]) }}"
                           class="rounded-lg bg-amber-50 p-3 text-center transition hover:bg-amber-100">
                            <div class="text-2xl font-bold text-amber-600">
                                {{ $this->profileStats['dpp_case_files_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">DPP Case Files</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['dpp_legal_advices_count']))
                        <a href="{{ route('dpp-legal-advice', ['type' => 'view', 'division' => $division->id]) }}"
                           class="rounded-lg bg-emerald-50 p-3 text-center transition hover:bg-emerald-100">
                            <div class="text-2xl font-bold text-emerald-600">
                                {{ $this->profileStats['dpp_legal_advices_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">DPP Legal Advices</div>
                        </a>
                    @endif
<<<<<<< HEAD
                    @if (isset($this->profileStats['dpp_information_filed_count']) && class_basename($division->profileable_type) !== 'CentralCriminalRecordRegistry')
=======
                    @if (isset($this->profileStats['information_filed_count']))
                        <a href="{{ route('information-filed', ['division' => $division->id]) }}"
                           class="rounded-lg bg-sky-50 p-3 text-center transition hover:bg-sky-100">
                            <div class="text-2xl font-bold text-sky-600">
                                {{ $this->profileStats['information_filed_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Information Filed</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['dpp_information_filed_count']))
>>>>>>> main
                        <a href="{{ route('dpp-information-filed', ['division' => $division->id]) }}"
                           class="rounded-lg bg-violet-50 p-3 text-center transition hover:bg-violet-100">
                            <div class="text-2xl font-bold text-violet-600">
                                {{ $this->profileStats['dpp_information_filed_count'] }}
                            </div>
<<<<<<< HEAD
                            <div class="text-sm text-gray-600">Information Filed</div>
=======
                            <div class="text-sm text-gray-600">DPP Info Filed</div>
>>>>>>> main
                        </a>
                    @endif
                    @if (isset($this->profileStats['pod_reports_count']))
                        <a href="{{ route('pod-reports', ['division' => $division->id]) }}"
                           class="rounded-lg bg-fuchsia-50 p-3 text-center transition hover:bg-fuchsia-100">
                            <div class="text-2xl font-bold text-fuchsia-600">
                                {{ $this->profileStats['pod_reports_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">POD Reports</div>
                        </a>
                    @endif
<<<<<<< HEAD
=======
                    @if (isset($this->profileStats['old_cases_count']))
                        <a href="{{ route('old-cases', ['division' => $division->id]) }}"
                           class="rounded-lg bg-rose-50 p-3 text-center transition hover:bg-rose-100">
                            <div class="text-2xl font-bold text-rose-600">
                                {{ $this->profileStats['old_cases_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Old DPP Cases</div>
                        </a>
                    @endif
>>>>>>> main
                    @if (isset($this->profileStats['non_custodial_convicts_count']))
                        <a href="{{ route('non-custodial-convicts', ['division' => $division->id]) }}"
                           class="rounded-lg bg-slate-50 p-3 text-center transition hover:bg-slate-100">
                            <div class="text-2xl font-bold text-slate-600">
                                {{ $this->profileStats['non_custodial_convicts_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Non-Custodial</div>
                        </a>
                    @endif
                </div>
            </div>

            <!-- General Information -->
            <div class="p-6">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-gray-900">Contact Information</h4>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     class="h-5 w-5 text-gray-400">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 21.75 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                                <span class="text-gray-700">{{ $division->email }}</span>
                            </div>
                            @if ($division->profile->phone)
                                <div class="flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor"
                                         class="h-5 w-5 text-gray-400">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                    <span class="text-gray-700">{{ $division->profile->phone }}</span>
                                </div>
                            @endif
                            @if ($division->profile->id_number)
                                <div class="flex items-center gap-3">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke-width="1.5"
                                         stroke="currentColor"
                                         class="h-5 w-5 text-gray-400">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Z" />
                                    </svg>
                                    <span class="text-gray-700">ID: {{ $division->profile->id_number }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-gray-900">Division Details</h4>
                        <div class="space-y-3">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     class="h-5 w-5 text-gray-400">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                                <span class="text-gray-700">Created:
                                    {{ $division->created_at->format('F j, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     class="h-5 w-5 text-gray-400">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                <span class="text-gray-700">Last Updated:
                                    {{ $division->updated_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
