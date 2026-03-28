<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Legal Advice Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="mb-2 text-lg font-semibold text-blue-950">Basic Information</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $advice->ccr_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">Complainant</p>
                            <p class="text-base font-medium">{{ $advice->complainant }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">IPO Name</p>
                            <p class="text-base font-medium">{{ $advice->ipo }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Suspects Involved</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="sm:col-span-2">
                            <div class="mt-3 space-y-4">
                                @forelse ($advice->suspects as $suspect)
                                    <div
                                         class="flex items-start space-x-4 rounded-lg border border-gray-200 bg-gray-50 p-4 transition-colors hover:bg-gray-100">
                                        <!-- Suspect Avatar -->
<<<<<<< HEAD
                                        <div class="shrink-0">
=======
                                        <div class="flex-shrink-0">
>>>>>>> main
                                            <div
                                                 class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-white bg-red-100 text-lg font-semibold text-red-900 shadow-sm">
                                                {{ substr($suspect->fname, 0, 1) }}{{ substr($suspect->lname, 0, 1) }}
                                            </div>
                                        </div>

                                        <!-- Suspect Details -->
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center justify-between">
                                                <h4 class="text-lg font-semibold text-gray-900">{{ $suspect->fname }}
                                                    {{ $suspect->lname }}</h4>
                                            </div>

                                            <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                @if ($suspect->gender)
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="mr-2 h-4 w-4 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                        </svg>
                                                        {{ ucfirst($suspect->gender) }}
                                                    </div>
                                                @endif

                                                @if ($suspect->dob)
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="mr-2 h-4 w-4 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        Born {{ $suspect->dob->format('M j, Y') }}
                                                    </div>
                                                @endif

                                                @if ($suspect->phone)
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="mr-2 h-4 w-4 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                        </svg>
                                                        {{ $suspect->phone }}
                                                    </div>
                                                @endif

                                                @if ($suspect->occupation)
                                                    <div class="flex items-center text-sm text-gray-600">
                                                        <svg class="mr-2 h-4 w-4 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m8 0H8m8 0v1.582a3 3 0 01-.879 2.121L12 16.794l-3.121-3.091A3 3 0 018 11.582V10" />
                                                        </svg>
                                                        {{ $suspect->occupation }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div
                                         class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-center text-sm text-gray-500">
                                        No suspects attached to this advice.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
                @if (!is_null($advice->status))
                    <hr class="my-2">
                    <div class="flex flex-col gap-2">
                        <h5 class="text-zinc-500">{{ $advice->sendable->fullName() }}'s advice</h5>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
<<<<<<< HEAD
                            <p class="wrap-break-word text-start text-base font-medium">
=======
                            <p class="break-words text-start text-base font-medium">
>>>>>>> main
                                {{ $advice->status?->name }}</p>
                        </div>
                    </div>
                @endif
            </ul>
        </div>

        <!-- Sidebar -->
        <div class="h-max bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3 class="text-blue-950">Legal Advice Status</h3>
            </div>
            <div class="flex flex-col gap-4 p-4">
                @if ($advice->receivable_acknowledged)
                    <div class="rounded-lg bg-green-50 p-4">
                        <div class="flex items-center">
                            <svg class="mr-2 h-5 w-5 text-green-400"
                                 viewBox="0 0 20 20"
                                 fill="currentColor">
                                <path fill-rule="evenodd"
                                      d="M16.704 4.153a.75.75 0 01.143 1.052l-7.5 9.5a.75.75 0 01-1.127.075l-4-4a.75.75 0 011.06-1.06l3.353 3.353 6.973-8.835a.75.75 0 011.098-.085z"
                                      clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm font-medium text-green-800">Acknowledged</span>
                        </div>
                        <p class="mt-2 text-xs text-green-700">
                            This legal advice has been acknowledged on
                            {{ $advice->received_at->format('F jS, Y \a\t g:i A') }}
                        </p>
                    </div>
                @else
<<<<<<< HEAD
                    @if ($advice->sent_at)
                        <div class="flex flex-col gap-2">
                            <h5 class="flex items-center gap-2 font-bold text-black-500">
                                <svg class="h-5 w-5 text-green-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $advice->status?->name ?? 'Updated' }}
                            </h5>
                            @if ($this->informationFiled)
                                <div class="rounded-lg bg-blue-50 p-4">
                                    <div class="flex items-center text-blue-800">
                                        <svg class="mr-2 h-5 w-5 text-blue-400"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span class="text-sm font-medium">Information Filed</span>
                                    </div>
                                    <div class="mt-4">
                                        <a href="{{ route('dpp-information-filed-detail', ['id' => $this->informationFiled->id]) }}"
                                           class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                                            View Filed Information
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-sm font-medium text-green-800">
                                    This legal advice has been updated and forwarded.
                                </div>
                            @endif
                        </div>
                    @else
                        <!-- Modal and Update Button -->
=======
                    @if (is_null($advice->status))
                        <div class="rounded-lg bg-yellow-50 p-4">
                            <div class="flex items-center">
                                <svg class="mr-2 h-5 w-5 text-yellow-400"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <span class="text-sm font-medium text-yellow-800">Drafted</span>
                            </div>
                            <p class="mt-2 text-xs text-yellow-700">
                                This legal advice is currently a draft.
                            </p>
                        </div>
>>>>>>> main
                        @can('send dpp legal advice')
                            <x-dialog z-index="z-5"
                                      title="Select Legal Advice Status"
                                      align="center"
<<<<<<< HEAD
                                      id="custom"
                                      x-on:close-status-modal.window="$wireui.dialog.close('custom')">
=======
                                      id="custom">
>>>>>>> main
                                <x-select placeholder="Legal Advice Status"
                                          wire:model.live='status'
                                          :options="$this->statuses"
                                          option-value="id"
                                          option-label="name" />

                                @if ($status == 1)
                                    <div class="mt-4 space-y-4">
                                        <h5 class="text-sm font-medium text-gray-700">Information Filing Details</h5>

                                        <x-input label="Date Filed"
                                                 wire:model.live="date_filed"
                                                 type="date"
                                                 max="{{ now()->toDateString() }}"
                                                 placeholder="Select filing date" />

                                        <x-input label="Court Filed"
                                                 wire:model.live="court_filed"
                                                 placeholder="Enter court where filed" />

                                        <x-input label="Charge Number"
                                                 wire:model.live="charge_number"
                                                 placeholder="Enter charge number" />
                                    </div>
<<<<<<< HEAD
                                 @endif
                                 @if ($status)
                                     <div class="mt-4">
                                         <x-button primary
                                                   spinner="send"
                                                   full
                                                   wire:click="send"
                                                   label="Yes, Confirm Status Update" />
                                     </div>
                                 @endif
                             </x-dialog>
                            <x-layouts.errors />
                             <button x-on:click="$wireui.dialog({
                                             id: 'custom'
                                         })"
=======
                                @endif
                                @isset($status)
                                    <div class="mt-4 w-full">
                                        <x-button primary
                                                  spinner='send'
                                                  full
                                                  wire:click='send'
                                                  label="Confirm" />
                                    </div>
                                @endisset
                            </x-dialog>
                            <x-layouts.errors />
                            <button x-on:click="$wireui.dialog({
                                            id: 'custom',
                                             accept: {
                                                label: 'Yes, Confirmed',
                                                execute: () => $wire.call('send')
                                            },
                                            reject: {
                                                label: 'Cancel'
                                            }
                                        })"
>>>>>>> main
                                    wire:loading.attr="disabled"
                                    class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                                <span wire:loading.remove
                                      wire:target="send">Update Status</span>
                                <span wire:loading
                                      wire:target="send">Updating...</span>
                            </button>
                        @endcan
<<<<<<< HEAD
                    @endif

                    @if ($advice->sent_at && !$advice->received_at)
                        <div class="mt-4 rounded-lg bg-yellow-50 p-4">
                            <div class="flex items-center">
                                <svg class="mr-2 h-5 w-5 text-yellow-400"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <span class="text-sm font-medium text-yellow-800">Pending</span>
                            </div>
                            <p class="mt-2 text-xs text-yellow-700">
                                This legal advice is awaiting acknowledgment.
                            </p>
                        </div>
                    @endif

                    @if (Auth::user()->can('receive dpp legal advice'))
                        <div class="mt-4">
                            <button x-on:click="$wireui.confirmDialog({
                                        title: 'Please confirm',
                                        description: 'Are you sure you have physically received this advice file?',
                                        accept: {
                                                label: 'Yes, I have received it',
                                                execute: () => $wire.call('acknowledge')
                                            },
                                    })"
                                    wire:loading.attr="disabled"
                                    class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                                <span wire:loading.remove
                                      wire:target="acknowledge">Acknowledge Receipt</span>
                                <span wire:loading
                                      wire:target="acknowledge">Acknowledging...</span>
                            </button>
                        </div>
=======
                    @else
                        @if ($advice->status_id == 1)
                            <div class="rounded-lg bg-blue-50 p-4">
                                <div class="flex items-center">
                                    <svg class="mr-2 h-5 w-5 text-blue-400"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span class="text-sm font-medium text-blue-800">Information Filed</span>
                                </div>
                                {{-- <p class="mt-2 text-xs text-blue-700">
                                This legal advice is awaiting acknowledgment.
                            </p> --}}
                            </div>
                        @else
                            <div class="rounded-lg bg-yellow-50 p-4">
                                <div class="flex items-center">
                                    <svg class="mr-2 h-5 w-5 text-yellow-400"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                    </svg>
                                    <span class="text-sm font-medium text-yellow-800">Pending</span>
                                </div>
                                <p class="mt-2 text-xs text-yellow-700">
                                    This legal advice is awaiting acknowledgment.
                                </p>
                            </div>
                        @endif
                    @endif

                    @if (Auth::user()->can('receive dpp legal advice'))
                        <button x-on:confirm="{
                                    title: 'Please confirm',
                                    description: 'Are you sure you have physically received this advice file?',
                                    accept: {
                                            label: 'Yes, I confirm',
                                            execute: () => $wire.call('acknowledge')
                                        },
                                }"
                                wire:loading.attr="disabled"
                                class="w-full rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50">
                            <span wire:loading.remove
                                  wire:target="acknowledge">Acknowledge Receipt</span>
                            <span wire:loading
                                  wire:target="acknowledge">Acknowledging...</span>
                        </button>
>>>>>>> main
                    @endif
                @endif

                <div class="border-t pt-4">
                    <h4 class="text-sm font-medium text-gray-900">Transmission Details</h4>
                    <div class="mt-2 space-y-2 text-xs text-gray-600">
                        @if ($advice->sendable)
                            <div>
                                <span class="font-medium">From:</span> {{ $advice->sendable->fullName() }}
                            </div>
                        @endif
                        @if ($advice->receivable && $advice->status_id != 1)
                            <div>
                                <span class="font-medium">To:</span> {{ $advice->receivable->fullName() }}
                            </div>
                        @endif
                        @if ($advice->sent_at)
                            <div>
                                <span class="font-medium">Sent:</span>
                                {{ $advice->sent_at->format('F jS, Y \a\t g:i A') }}
                            </div>
                        @endif
                        @if ($advice->received_at)
                            <div>
                                <span class="font-medium">Received:</span>
                                {{ $advice->received_at->format('F jS, Y \a\t g:i A') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
