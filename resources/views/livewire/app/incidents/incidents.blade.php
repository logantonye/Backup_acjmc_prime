<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="relative h-max bg-white shadow">
                <div class="border-b-2 border-gray-300 p-4">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-blue-950">Incident Reports</h3>
                            <p class="text-sm text-gray-500">Monitor submitted incident reports and follow up with the
                                reporter.</p>
                        </div>
                        <div class="flex flex-col gap-3 md:flex-row md:items-center">
                            <div class="relative w-full md:w-64">
                                <input type="text"
                                       wire:model.live="search"
                                       placeholder="Search reporter, email, location..."
                                       class="w-full rounded border-2 border-gray-200 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="absolute right-3 top-2.5 h-5 w-5 text-gray-400"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="1.5"
                                          d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" />
                                </svg>
                            </div>
                            <div class="flex gap-2">
                                <button type="button"
                                        wire:click="$set('statusFilter', 'all')"
                                        class="{{ $statusFilter === 'all' ? 'bg-blue-950 text-white' : 'bg-gray-200 text-gray-700' }} rounded px-4 py-2 text-sm font-semibold">
                                    All
                                </button>
                                <button type="button"
                                        wire:click="$set('statusFilter', 'pending')"
                                        class="{{ $statusFilter === 'pending' ? 'bg-blue-950 text-white' : 'bg-gray-200 text-gray-700' }} rounded px-4 py-2 text-sm font-semibold">
                                    Pending
                                </button>
                                <button type="button"
                                        wire:click="$set('statusFilter', 'responded')"
                                        class="{{ $statusFilter === 'responded' ? 'bg-blue-950 text-white' : 'bg-gray-200 text-gray-700' }} rounded px-4 py-2 text-sm font-semibold">
                                    Responded
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b-2 border-gray-200 bg-gray-50">
                            <tr>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Reporter</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Email</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Location</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Reported</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($incidents as $incident)
                                <tr wire:key="incident-{{ $incident->id }}"
                                    class="{{ $selectedIncident?->id === $incident->id ? 'bg-blue-50' : 'bg-white' }} border-b border-gray-100">
                                    <td class="p-4">
                                        <div class="font-medium text-gray-900">
                                            {{ trim(($incident->first_name ?? '') . ' ' . ($incident->last_name ?? '')) ?: 'Unknown' }}
                                        </div>
                                        <div class="text-xs text-gray-500">#{{ $incident->id }}</div>
                                    </td>
                                    <td class="p-4 text-sm text-gray-700">{{ $incident->email ?? '—' }}</td>
                                    <td class="p-4 text-sm text-gray-700">{{ $incident->location ?? '—' }}</td>
                                    <td class="p-4">
                                        <span
                                              class="{{ $incident->responded_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">
                                            {{ $incident->responded_at ? 'Responded' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-700">{{ $incident->created_at?->diffForHumans() }}
                                    </td>
                                    <td class="p-4">
                                        <button type="button"
                                                wire:click="selectIncident({{ $incident->id }})"
                                                class="rounded border border-blue-200 px-3 py-1 text-sm font-semibold text-blue-950 hover:bg-blue-50">
                                            View
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="p-8 text-center text-sm text-gray-500">
                                        No incident reports found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($incidents->hasPages())
                    <div class="border-t border-gray-200 bg-white p-4">
                        {{ $incidents->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div class="h-full rounded border border-gray-200 bg-white shadow">
                <div class="border-b border-gray-200 p-4">
                    <h4 class="text-lg font-semibold text-blue-950">Incident Details</h4>
                </div>

                @if ($selectedIncident)
                    <div class="space-y-6 p-6">
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900">
                                        {{ trim(($selectedIncident->first_name ?? '') . ' ' . ($selectedIncident->last_name ?? '')) ?: 'Unknown reporter' }}
                                    </p>
                                    <p class="text-xs text-gray-500">Reported
                                        {{ $selectedIncident->created_at?->diffForHumans() }}</p>
                                </div>
                                <span
                                      class="{{ $selectedIncident->responded_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $selectedIncident->responded_at ? 'Responded' : 'Pending' }}
                                </span>
                            </div>
                            <div class="grid gap-2 text-xs text-gray-600">
                                <p><span class="font-semibold text-gray-800">Email:</span>
                                    {{ $selectedIncident->email ?? '—' }}</p>
                                <p><span class="font-semibold text-gray-800">Phone:</span>
                                    {{ $selectedIncident->phone ?? '—' }}</p>
                                <p><span class="font-semibold text-gray-800">Location:</span>
                                    {{ $selectedIncident->location ?? '—' }}</p>
                                <p><span class="font-semibold text-gray-800">Occurred:</span>
                                    {{ $selectedIncident->happened_at?->format('F j, Y g:i A') ?? '—' }}</p>
                                @if ($selectedIncident->responded_at)
                                    <p>
                                        <span class="font-semibold text-gray-800">Responded:</span>
                                        {{ $selectedIncident->responded_at->diffForHumans() }}
                                        @if ($selectedIncident->responder)
                                            by
                                            {{ $selectedIncident->responder->profile->name ?? $selectedIncident->responder->email }}
                                        @endif
                                    </p>
                                @endif
                                @if ($selectedIncident->other)
                                    <p><span class="font-semibold text-gray-800">Other Details:</span>
                                        {{ $selectedIncident->other }}</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h5 class="text-sm font-semibold text-blue-950">Incident description</h5>
                            <p class="mt-2 rounded border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
                                {{ $selectedIncident->description }}</p>
                        </div>

                        @if ($selectedIncident->files && $selectedIncident->files->count() > 0)
                            <div>
                                <h5 class="text-sm font-semibold text-blue-950">Attached Files</h5>
                                <div class="mt-2 space-y-2">
                                    @foreach ($selectedIncident->files as $file)
                                        <a href="{{ asset('storage/' . $file->path) }}"
                                           target="_blank"
                                           class="flex items-center gap-2 rounded border border-gray-200 bg-gray-50 p-3 text-sm text-blue-600 hover:bg-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 class="h-5 w-5"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke="currentColor">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            <span>{{ basename($file->path) }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <form wire:submit.prevent="sendResponse"
                              class="space-y-4">
                            @if (!$selectedIncident->email)
                                <div class="rounded border border-yellow-200 bg-yellow-50 p-3 text-xs text-yellow-800">
                                    This report does not include an email address. Add one to the record before
                                    attempting to send a response.
                                </div>
                            @endif

                            <div>
                                <label for="incident-response"
                                       class="mb-2 block text-sm font-semibold text-gray-800">
                                    Response
                                </label>
                                <textarea id="incident-response"
                                          wire:model.defer="responseMessage"
                                          rows="6"
                                          class="w-full rounded border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                          placeholder="Share updates or next steps"></textarea>
                                @error('responseMessage')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex justify-end gap-3">
                                <button type="button"
                                        wire:click="clearSelection"
                                        class="rounded border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-100">
                                    Clear
                                </button>
                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900 disabled:opacity-50"
                                        wire:loading.attr="disabled"
                                        wire:target="sendResponse"
                                        @disabled(!$selectedIncident->email)>
                                    <svg wire:loading
                                         wire:target="sendResponse"
                                         class="h-4 w-4 animate-spin text-white"
                                         xmlns="http://www.w3.org/2000/svg"
                                         fill="none"
                                         viewBox="0 0 24 24">
                                        <circle class="opacity-25"
                                                cx="12"
                                                cy="12"
                                                r="10"
                                                stroke="currentColor"
                                                stroke-width="4"></circle>
                                        <path class="opacity-75"
                                              fill="currentColor"
                                              d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                    </svg>
                                    <span wire:loading.remove
                                          wire:target="sendResponse">Send response</span>
                                    <span wire:loading
                                          wire:target="sendResponse">Sending...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="flex h-full items-center justify-center p-6">
                        <p class="text-sm text-gray-500">Select an incident report to review the details and craft a
                            response.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
