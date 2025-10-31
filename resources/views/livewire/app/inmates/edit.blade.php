<div>
    <!-- Custom Modal -->
    <div x-cloak
         x-show="$wire.showModal"
         x-transition.opacity.duration.200ms
         x-trap.inert.noscroll="$wire.showModal"
         @keydown.esc.window="$wire.showModal = false"
         @click.self="$wire.showModal = false"
         class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editInmateModalTitle">

        <div class="relative max-h-full w-full max-w-2xl overflow-hidden rounded-lg bg-white shadow-xl">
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
                        <h3 id="editInmateModalTitle"
                            class="text-lg font-semibold text-gray-900">Edit Inmate</h3>
                        @if ($inmate)
                            <p class="text-sm text-gray-500">{{ $inmate->name }}</p>
                        @endif
                    </div>
                </div>
                <button wire:click="closeModal"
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
            <div class="max-h-[calc(100vh-200px)] overflow-y-auto p-6">
                @if ($inmate)
                    <!-- Inmate Info -->
                    <div class="mb-6 rounded-lg bg-gray-50 p-4">
                        <div class="flex items-center space-x-4">
                            @if ($inmate->image)
                                <x-avatar lg
                                          :src="$inmate->image->file()" />
                            @else
                                <x-avatar lg
                                          :label="$inmate->initials()" />
                            @endif
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $inmate->name }}</h4>
                                <p class="text-sm text-gray-600">
                                    Inmate ID: {{ $inmate->inmate_id }} |
                                    Admitted: {{ $inmate->admitted_at->format('M d, Y') }}
                                </p>
                                @if ($inmate->released_at)
                                    <p class="text-sm text-green-600">
                                        Released: {{ $inmate->released_at->format('M d, Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Edit Form -->
                    <form wire:submit="save"
                          class="space-y-6">
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Status -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Nature of Case Disposal</label>
                                <select wire:model.live="inmate_status_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Nature of Case Disposal</option>
                                    @foreach ($this->statuses as $status)
                                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                                    @endforeach
                                </select>
                                @error('inmate_status_id')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            @if ($othersStatusId && (int) $inmate_status_id === $othersStatusId)
                                <div class="space-y-2 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Specify Nature of Case
                                        Disposal</label>
                                    <input type="text"
                                           wire:model="custom_status"
                                           required
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('custom_status')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endif

                            <!-- Category -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select wire:model.live="inmate_category_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Category</option>
                                    @foreach ($this->categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('inmate_category_id')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        @if ((int) $inmate_category_id === \App\InmateCategory::CONVICTED->value)
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Conviction Term</label>
                                <select wire:model="term"
                                        required
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Term</option>
                                    @foreach ($convictionTerms as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                                @error('term')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <!-- Release Date -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Release Date</label>
                            <input type="date"
                                   wire:model="released_at"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                   @if ($inmate->released_at) disabled @endif>
                            @error('released_at')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if ($inmate->released_at)
                                <p class="text-xs text-gray-500">
                                    This inmate has already been released. Release date cannot be modified.
                                </p>
                            @endif
                        </div>

                        <!-- Remarks -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Remarks</label>
                            <textarea wire:model="remark"
                                      rows="4"
                                      placeholder="Additional remarks or notes..."
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                            @error('remark')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-3 border-t border-gray-200 pt-6">
                            <x-button wire:click="closeModal"
                                      label="Cancel"
                                      flat />
                            <x-button type="submit"
                                      wire:loading.attr="disabled"
                                      primary>
                                <span wire:loading.remove>Update Inmate</span>
                                <span wire:loading>Updating...</span>
                            </x-button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
