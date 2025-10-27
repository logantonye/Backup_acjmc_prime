<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="relative h-max bg-white shadow">
                <div class="border-b-2 border-gray-300 p-4">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h3 class="text-lg font-semibold text-blue-950">Contact Messages</h3>
                            <p class="text-sm text-gray-500">Review messages submitted through the public contact form.
                            </p>
                        </div>
                        <div class="flex flex-col gap-3 md:flex-row md:items-center">
                            <div class="relative w-full md:w-64">
                                <input type="text"
                                       wire:model.live="search"
                                       placeholder="Search name, email, phone..."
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
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Name</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Email</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Phone</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Received</th>
                                <th class="p-4 text-left text-sm font-semibold text-gray-600">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($contacts as $contact)
                                <tr wire:key="contact-{{ $contact->id }}"
                                    class="{{ $selectedContact?->id === $contact->id ? 'bg-blue-50' : 'bg-white' }} border-b border-gray-100">
                                    <td class="p-4">
                                        <div class="font-medium text-gray-900">{{ $contact->name }}</div>
                                        <div class="text-xs text-gray-500">#{{ $contact->id }}</div>
                                    </td>
                                    <td class="p-4 text-sm text-gray-700">{{ $contact->email ?? '—' }}</td>
                                    <td class="p-4 text-sm text-gray-700">{{ $contact->phone ?? '—' }}</td>
                                    <td class="p-4">
                                        <span
                                              class="{{ $contact->responded_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">
                                            {{ $contact->responded_at ? 'Responded' : 'Pending' }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-sm text-gray-700">{{ $contact->created_at?->diffForHumans() }}
                                    </td>
                                    <td class="p-4">
                                        <button type="button"
                                                wire:click="selectContact({{ $contact->id }})"
                                                class="rounded border border-blue-200 px-3 py-1 text-sm font-semibold text-blue-950 hover:bg-blue-50">
                                            View
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="p-8 text-center text-sm text-gray-500">
                                        No contact messages found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($contacts->hasPages())
                    <div class="border-t border-gray-200 bg-white p-4">
                        {{ $contacts->links() }}
                    </div>
                @endif
            </div>
        </div>

        <div>
            <div class="h-full rounded border border-gray-200 bg-white shadow">
                <div class="border-b border-gray-200 p-4">
                    <h4 class="text-lg font-semibold text-blue-950">Conversation</h4>
                </div>

                @if ($selectedContact)
                    <div class="space-y-6 p-6">
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $selectedContact->name }}</p>
                                    <p class="text-xs text-gray-500">Submitted
                                        {{ $selectedContact->created_at?->diffForHumans() }}</p>
                                </div>
                                <span
                                      class="{{ $selectedContact->responded_at ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }} inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold">
                                    {{ $selectedContact->responded_at ? 'Responded' : 'Pending' }}
                                </span>
                            </div>
                            <div class="grid gap-2 text-xs text-gray-600">
                                <p><span class="font-semibold text-gray-800">Email:</span>
                                    {{ $selectedContact->email ?? '—' }}</p>
                                <p><span class="font-semibold text-gray-800">Phone:</span>
                                    {{ $selectedContact->phone ?? '—' }}</p>
                                @if ($selectedContact->responded_at)
                                    <p>
                                        <span class="font-semibold text-gray-800">Responded:</span>
                                        {{ $selectedContact->responded_at->diffForHumans() }}
                                        @if ($selectedContact->responder)
                                            by
                                            {{ $selectedContact->responder->profile->name ?? $selectedContact->responder->email }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <h5 class="text-sm font-semibold text-blue-950">Original message</h5>
                            <p class="mt-2 rounded border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700">
                                {{ $selectedContact->message }}</p>
                        </div>

                        <form wire:submit.prevent="sendResponse"
                              class="space-y-4">
                            <div>
                                <label for="contact-response"
                                       class="mb-2 block text-sm font-semibold text-gray-800">
                                    Response
                                </label>
                                <textarea id="contact-response"
                                          wire:model.defer="responseMessage"
                                          rows="6"
                                          class="w-full rounded border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                                          placeholder="Write your reply"></textarea>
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
                                        wire:target="sendResponse">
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
                        <p class="text-sm text-gray-500">Select a contact message to review details and send a
                            response.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
