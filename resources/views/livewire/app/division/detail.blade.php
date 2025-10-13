<div x-data="{ activeTab: 'general' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <!-- Navigation Tabs -->
        <div class="bg-white p-4 shadow">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="activeTab = 'general'"
                        :class="activeTab === 'general' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">General</h4>
                    <span class="text-gray-400">|</span>
                    @if ($division->can('file complaints') && isset($this->profileStats['complaints_count']))
                        <h4 x-on:click="activeTab = 'complaints'"
                            :class="activeTab === 'complaints' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Complaints
                            ({{ $this->profileStats['complaints_count'] ?? 0 }})</h4>
                        <span class="text-gray-400">|</span>
                    @endif
                    @if ($division->can('create report') && isset($this->profileStats['reports_count']))
                        <h4 x-on:click="activeTab = 'reports'"
                            :class="activeTab === 'reports' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Reports
                            ({{ $this->profileStats['reports_count'] ?? 0 }})
                        </h4>
                        <span class="text-gray-400">|</span>
                    @endif
                    @if ($division->can('create case') && isset($this->profileStats['cases_count']))
                        <h4 x-on:click="activeTab = 'cases'"
                            :class="activeTab === 'cases' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Magistrate Cases
                            ({{ $this->profileStats['cases_count'] ?? 0 }})</h4>
                        <span class="text-gray-400">|</span>
                    @endif
                    @if ($division->can('create court case') && isset($this->profileStats['court_cases_count']))
                        <h4 x-on:click="activeTab = 'courtCases'"
                            :class="activeTab === 'courtCases' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Court Cases
                            ({{ $this->profileStats['court_cases_count'] ?? 0 }})</h4>
                        <span class="text-gray-400">|</span>
                    @endif
                    @if ($division->can('create suspect') && isset($this->profileStats['suspects_count']))
                        <h4 x-on:click="activeTab = 'suspects'"
                            :class="activeTab === 'suspects' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Suspects
                            ({{ $this->profileStats['suspects_count'] ?? 0 }})</h4>
                        <span class="text-gray-400">|</span>
                    @endif
                    @if ($division->can('create convict') && isset($this->profileStats['convicts_count']))
                        <h4 x-on:click="activeTab = 'convicts'"
                            :class="activeTab === 'convicts' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Convicts
                            ({{ $this->profileStats['convicts_count'] ?? 0 }})</h4>
                    @endif
                    @if (isset($this->profileStats['parties_count']) && $this->profileStats['parties_count'] > 0)
                        <span class="text-gray-400">|</span>
                        <h4 x-on:click="activeTab = 'parties'"
                            :class="activeTab === 'parties' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Parties
                            ({{ $this->profileStats['parties_count'] }})</h4>
                    @endif
                    @if (isset($this->profileStats['inmates_count']) && $this->profileStats['inmates_count'] > 0)
                        <span class="text-gray-400">|</span>
                        <h4 x-on:click="activeTab = 'inmates'"
                            :class="activeTab === 'inmates' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Inmates
                            ({{ $this->profileStats['inmates_count'] }})
                        </h4>
                    @endif
                    @if (isset($this->profileStats['returns_count']) && $this->profileStats['returns_count'] > 0)
                        <span class="text-gray-400">|</span>
                        <h4 x-on:click="activeTab = 'returns'"
                            :class="activeTab === 'returns' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">Returns
                            ({{ $this->profileStats['returns_count'] }})
                        </h4>
                    @endif
                </div>
            </div>
        </div>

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
                <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-5">
                    @if ($division->can('file complaints') && isset($this->profileStats['complaints_count']))
                        <a href="{{ route('complaints', ['division' => $division->id]) }}"
                           class="rounded-lg bg-blue-50 p-3 text-center transition hover:bg-blue-100">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $this->profileStats['complaints_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Complaints</div>
                        </a>
                    @endif
                    @if ($division->can('create report') && isset($this->profileStats['reports_count']))
                        <a href="{{ route('reports', ['division' => $division->id]) }}"
                           class="rounded-lg bg-green-50 p-3 text-center transition hover:bg-green-100">
                            <div class="text-2xl font-bold text-green-600">
                                {{ $this->profileStats['reports_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Reports</div>
                        </a>
                    @endif
                    @if ($division->can('create suspect') && isset($this->profileStats['suspects_count']))
                        <a href="{{ route('suspects', ['division' => $division->id]) }}"
                           class="rounded-lg bg-orange-50 p-3 text-center transition hover:bg-orange-100">
                            <div class="text-2xl font-bold text-orange-600">
                                {{ $this->profileStats['suspects_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Suspects</div>
                        </a>
                    @endif
                    @if ($division->can('create case') && isset($this->profileStats['cases_count']))
                        <a href="{{ route('cases', ['division' => $division->id]) }}"
                           class="rounded-lg bg-yellow-50 p-3 text-center transition hover:bg-yellow-100">
                            <div class="text-2xl font-bold text-yellow-600">
                                {{ $this->profileStats['cases_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Magistrate Cases</div>
                        </a>
                    @endif
                    @if ($division->can('create court case') && isset($this->profileStats['court_cases_count']))
                        <a href="{{ route('cases.court', ['division' => $division->id]) }}"
                           class="rounded-lg bg-indigo-50 p-3 text-center transition hover:bg-indigo-100">
                            <div class="text-2xl font-bold text-indigo-600">
                                {{ $this->profileStats['court_cases_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Court Cases</div>
                        </a>
                    @endif
                    @if ($division->can('create convict') && isset($this->profileStats['convicts_count']))
                        <a href="{{ route('convicts', ['division' => $division->id]) }}"
                           class="rounded-lg bg-purple-50 p-3 text-center transition hover:bg-purple-100">
                            <div class="text-2xl font-bold text-purple-600">
                                {{ $this->profileStats['convicts_count'] ?? 0 }}
                            </div>
                            <div class="text-sm text-gray-600">Convicts</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['parties_count']) && $this->profileStats['parties_count'] > 0)
                        <a href="{{ route('parties', ['division' => $division->id]) }}"
                           class="rounded-lg bg-teal-50 p-3 text-center transition hover:bg-teal-100">
                            <div class="text-2xl font-bold text-teal-600">
                                {{ $this->profileStats['parties_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Parties</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['inmates_count']) && $this->profileStats['inmates_count'] > 0)
                        <a href="{{ route('inmates', ['division' => $division->id]) }}"
                           class="rounded-lg bg-red-50 p-3 text-center transition hover:bg-red-100">
                            <div class="text-2xl font-bold text-red-600">
                                {{ $this->profileStats['inmates_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Inmates</div>
                        </a>
                    @endif
                    @if (isset($this->profileStats['returns_count']) && $this->profileStats['returns_count'] > 0)
                        <a href="{{ route('returns', ['division' => $division->id]) }}"
                           class="rounded-lg bg-pink-50 p-3 text-center transition hover:bg-pink-100">
                            <div class="text-2xl font-bold text-pink-600">
                                {{ $this->profileStats['returns_count'] }}
                            </div>
                            <div class="text-sm text-gray-600">Returns</div>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                <!-- General Tab -->
                <div x-show="activeTab === 'general'"
                     x-cloak>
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

                <!-- Complaints Tab -->
                <div x-show="activeTab === 'complaints'"
                     x-cloak>
                    <div class="mb-4 flex items-center justify-between">
                        <h4 class="text-lg font-semibold text-gray-900">Recent Complaints</h4>
                        @if (isset($this->profileStats['complaints_count']) && $this->profileStats['complaints_count'] > 5)
                            <a href="{{ route('complaints', ['division' => $division->id]) }}"
                               class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                                View All ({{ $this->profileStats['complaints_count'] }})
                            </a>
                        @endif
                    </div>
                    @if ($this->complaints->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Crime Number</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Title</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Owner</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($this->complaints as $complaint)
                                        <tr wire:navigate
                                            href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                            class="cursor-pointer hover:bg-gray-50">
                                            <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-blue-600">
                                                {{ $complaint->crime_number ?? 'N/A' }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-900">
                                                {{ Str::limit($complaint->title, 40) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm">
                                                <span
                                                      class="{{ $complaint->status->name === 'Open' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }} inline-flex rounded-full px-2 py-1 text-xs font-semibold">
                                                    {{ $complaint->status->name ?? 'Unknown' }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-4 text-sm text-gray-600">
                                                {{ $complaint->owner && method_exists($complaint->owner, 'fullName') ? $complaint->owner->fullName() : $complaint->owner->name ?? 'N/A' }}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500">
                                                {{ $complaint->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-lg bg-gray-50 p-8 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="mx-auto h-12 w-12 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h4.125M8.25 8.25V6.108" />
                            </svg>
                            <p class="mt-2 text-gray-500">No complaints found</p>
                        </div>
                    @endif
                </div>

                <!-- Reports Tab -->
                <div x-show="activeTab === 'reports'"
                     x-cloak>
                    <h4 class="mb-4 text-lg font-semibold text-gray-900">Recent Reports</h4>
                    @if ($this->reports->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        {{-- <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            ID</th> --}}
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Type</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Title</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($this->reports as $report)
                                        <tr wire:navigate
                                            href="{{ route('reports.detail', ['id' => $report->id]) }}"
                                            class="hover:bg-gray-50">
                                            {{-- <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                #{{ $report->id }}</td> --}}
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                {{ $report->type->name ?? 'N/A' }}</td>
                                            <td class="px-4 py-4 text-sm text-gray-900">
                                                <x-read-more :text="$report->title"
                                                             :limit="30" />
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm">
                                                <span
                                                      class="{{ $report->status === 'opened' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex rounded-full px-2 text-xs font-semibold leading-5">
                                                    {{ Str::title(str_replace('_', ' ', $report->status)) }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500">
                                                {{ $report->created_at->format('M j, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-lg bg-gray-50 p-8 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="mx-auto h-12 w-12 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                            </svg>
                            <p class="mt-2 text-gray-500">No reports found</p>
                        </div>
                    @endif
                </div>

                <!-- Cases Tab -->
                <div x-show="activeTab === 'cases'"
                     x-cloak>
                    <h4 class="mb-4 text-lg font-semibold text-gray-900">Recent Cases</h4>
                    @if ($this->cases->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        {{-- <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            ID</th> --}}
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Type</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($this->cases as $case)
                                        <tr wire:navigate
                                            href="{{ str_contains(class_basename($case), 'Court') ? route('case.court.detail', ['id' => $case->id]) : route('case.detail', ['id' => $case->id]) }}"
                                            class="hover:bg-gray-50">
                                            {{-- <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                #{{ $case->id }}</td> --}}
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                {{ class_basename($case) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm">
                                                @if (isset($case->status))
                                                    <span
                                                          class="inline-flex rounded-full bg-blue-100 px-2 text-xs font-semibold leading-5 text-blue-800">
                                                        {{ $case->status->name ?? 'Active' }}
                                                    </span>
                                                @else
                                                    <span
                                                          class="inline-flex rounded-full bg-gray-100 px-2 text-xs font-semibold leading-5 text-gray-800">
                                                        Active
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500">
                                                {{ $case->created_at->format('M j, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-lg bg-gray-50 p-8 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="mx-auto h-12 w-12 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h4.125M8.25 8.25V6.108" />
                            </svg>
                            <p class="mt-2 text-gray-500">No cases found</p>
                        </div>
                    @endif
                </div>

                <!-- Suspects Tab -->
                <div x-show="activeTab === 'suspects'"
                     x-cloak>
                    <h4 class="mb-4 text-lg font-semibold text-gray-900">Recent Suspects</h4>
                    @if ($this->suspects->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        {{-- <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            ID</th> --}}
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Name</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Status</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Arrested</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($this->suspects as $suspect)
                                        <tr wire:navigate
                                            href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                                            class="hover:bg-gray-50">
                                            {{-- <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                #{{ $suspect->id }}</td> --}}
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                {{ $suspect->fullName() }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm">
                                                <span
                                                      class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">
                                                    {{ $suspect->status->name ?? 'In Custody' }}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500">
                                                {{ $suspect->arrested_at ? $suspect->arrested_at->format('M j, Y') : 'N/A' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="rounded-lg bg-gray-50 p-8 text-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 class="mx-auto h-12 w-12 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                            <p class="mt-2 text-gray-500">No suspects found</p>
                        </div>
                    @endif
                </div>

                <!-- Convicts Tab -->
                @if ($this->convicts->count() > 0)
                    <div x-show="activeTab === 'convicts'"
                         x-cloak>
                        <h4 class="mb-4 text-lg font-semibold text-gray-900">Recent Convicts</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        {{-- <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            ID</th> --}}
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Name</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Type</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                            Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    @foreach ($this->convicts as $convict)
                                        <tr wire:navigate
                                            href="{{ route('convicts.detail', ['id' => $convict->id]) }}"
                                            class="hover:bg-gray-50">
                                            {{-- <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                #{{ $convict->id }}</td> --}}
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                {{ $convict->fullName() }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-900">
                                                {{ class_basename($convict) }}</td>
                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-500">
                                                {{ $convict->created_at->format('M j, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
