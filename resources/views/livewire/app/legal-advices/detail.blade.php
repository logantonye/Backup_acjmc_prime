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
                            <p class="text-sm text-gray-600">Remand Application Number</p>
                            <p class="text-base font-medium">{{ $advice->remand_application_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $advice->ccr_number }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Summary of Case Details</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Names of Parties</p>
                            <p class="break-words text-start text-base font-medium">
                                {{ $advice->parties->map(fn($party) => $party->fullName())->implode(', ') }}</p>
                            <p class="mt-4 text-sm text-gray-600">Alleged Offence(s)</p>
                            <p class="break-words text-base font-medium">
                                {{ collect(json_decode($advice->offences, true))->implode(', ') }}</p>
                        </div>
                    </div>
                </div>
                @if (!is_null($advice->status))
                    <hr class="my-2">
                    <div class="flex flex-col gap-2">
                        <h5 class="text-zinc-500">{{ $advice->sendable->fullName() }} advice</h5>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <p class="break-words text-start text-base font-medium">
                                {{ $advice->status?->name }}</p>
                        </div>
                    </div>
                @endif
                <hr class="my-2">
                <div class="flex flex-col gap-2">
                    <h3 class="mb-2 text-lg font-semibold text-blue-950">Court Information</h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Court</p>
                            <p class="text-base font-medium">{{ $advice->court_name }} - {{ $advice->court_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">Name of Magistrate</p>
                            <p class="text-base font-medium">{{ $advice->magistrate_name }}
                                ({{ $advice->magisterial_district }})</p>
                        </div>
                        <div class="flex flex-col space-y-5">
                            @if (auth()->user()->can('send legal advice') || auth()->user()->can('receive legal advice'))
                                @if (!is_null($advice->sent_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date sent to
                                            {{ $advice->forwardable->fullName() }}
                                        </p>
                                        <p class="text-base font-medium">{{ $advice->sent_at?->format('F jS, Y') }}</p>
                                    </div>
                                @endif
                            @endif
                            @if (auth()->user()->can('send legal advice') || auth()->user()->can('forward legal advice'))
                                @if (!is_null($advice->forwarded_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date forwarded to
                                            {{ $advice->receivable?->fullName() }}</p>
                                        <p class="text-base font-medium">
                                            {{ $advice->forwarded_at?->format('F jS, Y') }}
                                        </p>
                                    </div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <div
             class="sticky top-28 flex h-max flex-col bg-white shadow print:relative print:top-0 print:mt-6 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3 class="text-lg font-semibold">Legal Advice Info</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">ID</h5>
                    <p class="text-base font-medium">CF17578449311104</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created By</h5>
                    <p class="text-base font-medium">{{ $advice->sendable->fullName() }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created At</h5>
                    <p class="text-base font-medium">{{ $advice->created_at->format('F jS, Y, H:i A') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Last Updated</h5>
                    <p class="text-base font-medium">{{ $advice->updated_at->format('F jS, Y, H:i A') }}</p>
                </div>
                @if (auth()->user()->can('send legal advice'))
                    @if (is_null($advice->sent_at) && is_null($advice->status_id))
                        <x-dialog z-index="z-5"
                                  title="Select Legal Advice Status"
                                  align="center"
                                  id="custom">
                            <x-select placeholder="Legal Advice Status"
                                      wire:model='status'
                                      :options="$this->statuses"
                                      option-value="id"
                                      option-label="name" />
                        </x-dialog>
                        <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                            <div class="flex flex-col gap-2">
                                <h5 class="text-black-500 font-bold">Acknowledge &amp; Forward</h5>
                                <p class="text-sm text-red-600">By clicking this button, you acknowledge receipt and
                                    will
                                    forward the legal advice to the {{ $advice->forwardable->fullName() }}.</p>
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
                                        wire:loading.class='animate-pulse'
                                        wire:target='send'
                                        class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                    <span wire:loading.remove
                                          wire:target='send'>Send Legal Advice</span>
                                    <span wire:loading
                                          wire:target='send'>Sending...</span>
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                            <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     viewBox="0 0 20 20"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>Sent to {{ $advice->forwardable->fullName() }}</p>
                        </div>
                    @endif
                    @if ($advice->forwardable_acknowledged && !is_null($advice->forwarded_at))
                        <div class="rounded-lg border border-blue-200 bg-blue-50 px-6 py-3">
                            <p class="flex items-center gap-2 font-medium text-blue-600"><svg
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     viewBox="0 0 20 20"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>Forwarded from {{ $advice->forwardable->fullName() }} to
                                {{ $advice->receivable->fullName() }} </p>
                        </div>
                    @endif
                    @if ($advice->receivable_acknowledged && !is_null($advice->received_at))
                        <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                            <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                     xmlns="http://www.w3.org/2000/svg"
                                     class="h-5 w-5"
                                     viewBox="0 0 20 20"
                                     fill="currentColor">
                                    <path fill-rule="evenodd"
                                          d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                          clip-rule="evenodd"></path>
                                </svg>Acknowledged by
                                {{ $advice->receivable->fullName() }} </p>
                        </div>
                    @endif
                @endif
                @if (auth()->user()->can('forward legal advice'))
                    <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                        @if (is_null($advice->forwarded_at) && !$advice->forwarded_acknowledged)
                            <div class="flex flex-col gap-2">
                                <h5 class="text-black-500 font-bold">Acknowledge &amp; Forward</h5>
                                <p class="text-sm text-red-600">By clicking this button, you acknowledge receipt and
                                    will forward the legal advice to the {{ $advice->receivable->fullName() }}.</p>
                                <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Confirm Forward to {{ $advice->receivable->fullName() }}',
                                                    description: 'Are you sure you have received and want to forward the advice to {{ $advice->receivable->fullName() }}?',
                                                    accept: {
                                                            label: 'Yes, I Confirm',
                                                            execute: () => $wire.call('forward')
                                                        },
                                                })"
                                        wire:loading.class='animate-pulse'
                                        wire:target='forward'
                                        class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                    <span wire:loading.remove
                                          wire:target='forward'>Acknowledge
                                        and Forward to {{ $advice->receivable->fullName() }}</span>
                                    <span wire:loading
                                          wire:target='forward'>Forwarding...</span>
                                </button>
                            </div>
                        @endif
                        @if ($advice->forwardable_acknowledged && !is_null($advice->forwarded_at))
                            <div class="rounded-lg border border-blue-200 bg-blue-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-blue-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Forwarded to
                                    {{ $advice->receivable->fullName() }}</p>
                            </div>
                        @endif
                    </div>
                @endif

                @if (auth()->user()->can('receive legal advice'))
                    <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                        @if ($advice->receivable_acknowledged)
                            <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Legal Advice Acknowledged</p>
                            </div>
                        @else
                            <div class="flex flex-col gap-2">
                                <h5 class="text-black-500 font-bold">Legal Advice Receipt</h5>
                                <p class="text-sm text-red-600">By clicking yes, you confirm that a physical copy of
                                    the
                                    case
                                    file has been forwarded to your office.</p>
                                <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Please confirm',
                                                    description: 'Are you sure you have physically received this legal advice?',
                                                    accept: {
                                                            label: 'Yes, I have received it',
                                                            execute: () => $wire.call('acknowledge')
                                                        },
                                                })"
                                        wire:loading.class='animate-pulse'
                                        wire:target='acknowledge'
                                        class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                    <span wire:loading.remove
                                          wire:target='acknowledge'>Acknowledge Legal Advice</span>
                                    <span wire:loading
                                          wire:target='acknowledge'>Acknowledging...</span>
                                </button>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
