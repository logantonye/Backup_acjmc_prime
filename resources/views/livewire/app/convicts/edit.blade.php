<div class="relative max-h-full w-full max-w-4xl overflow-hidden rounded-lg bg-white shadow-xl">
    <!-- Modal Header -->
    <div class="flex items-center justify-between border-b border-gray-200 p-6">
        <div class="flex items-center gap-3">
            <svg class="h-6 w-6 text-blue-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
            </svg>
            <div>
                <h3 id="editConvictModalTitle"
                    class="text-lg font-semibold text-gray-900">Edit Convict</h3>
                @if ($convict)
                    <p class="text-sm text-gray-500">{{ $convict->fullName() }}</p>
                    <p class="text-xs text-gray-400">{{ $convict->category->name ?? 'Unknown Category' }}</p>
                @endif
            </div>
        </div>
        <button x-on:click="editConvict = false"
                type="button"
                class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <span class="sr-only">Close</span>
            <svg class="h-6 w-6"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Modal Body -->
    <div class="max-h-96 overflow-y-auto p-6">
        <div class="space-y-6">
            <!-- Non-editable name display -->
            @if ($convict)
                <div class="mb-6 rounded-lg bg-gray-50 p-4">
                    <h4 class="mb-2 text-sm font-medium text-gray-700">Name (Not Editable)</h4>
                    <p class="text-lg font-semibold text-gray-900">{{ $convict->fname }} {{ $convict->lname }}</p>
                    <p class="text-sm text-gray-500">First and last names cannot be modified</p>
                </div>
            @endif

            <!-- Basic Information -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- Other Names -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Other Names</label>
                    <input type="text"
                           wire:model="mname"
                           placeholder="Enter other names"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('mname')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="text"
                           wire:model="phone_number"
                           placeholder="Enter phone number"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('phone_number')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Occupation -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Occupation</label>
                    <input type="text"
                           wire:model="occupation"
                           placeholder="Enter occupation"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('occupation')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                    <input type="date"
                           wire:model="dob"
                           max="{{ now()->format('Y-m-d') }}"
                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    @error('dob')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Sex Offender Specific Fields -->
            @if ($this->isSexOffender())
                <div class="border-t border-gray-200 pt-6">
                    <div class="mb-4 rounded-lg bg-yellow-50 p-4">
                        <div class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-yellow-400"
                                 fill="currentColor"
                                 viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                      clip-rule="evenodd" />
                            </svg>
                            <h4 class="text-sm font-medium text-yellow-800">Sex Offender Additional Information</h4>
                        </div>
                        <p class="mt-1 text-sm text-yellow-700">Additional fields required for Sex Offender category</p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Court Number -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Court Number</label>
                            <input type="text"
                                   wire:model="court_number"
                                   placeholder="Enter court number"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('court_number')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Court Name -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Court Name</label>
                            <input type="text"
                                   wire:model="court_name"
                                   placeholder="Enter court name"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('court_name')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Magistrate Judge -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Magistrate/Judge</label>
                            <input type="text"
                                   wire:model="magistrate_judge"
                                   placeholder="Enter magistrate/judge name"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('magistrate_judge')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date of Conviction -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Date of Conviction</label>
                            <input type="date"
                                   wire:model="convicted_at"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('convicted_at')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Footer -->
    <div class="flex items-center justify-end gap-3 border-t border-gray-200 bg-gray-50 px-6 py-4">
        <button x-on:click="editConvict = false"
                type="button"
                class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            Cancel
        </button>
        <button wire:click="updateConvict"
                wire:loading.attr="disabled"
                type="button"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
            <span wire:loading.remove
                  wire:target="updateConvict">Update Convict</span>
            <span wire:loading
                  wire:target="updateConvict"
                  class="flex items-center">
                <svg class="mr-2 h-4 w-4 animate-spin"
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
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>
                Updating...
            </span>
        </button>
    </div>
</div>
