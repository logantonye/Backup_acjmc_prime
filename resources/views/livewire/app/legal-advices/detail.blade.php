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
                            <p class="text-sm text-gray-600">Category</p>
                            <p class="text-base font-medium">
                                @if ($advice->category)
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-sm font-medium text-blue-800">
                                        {{ $advice->category->label() }}
                                    </span>
                                @else
                                    <span class="text-gray-400">Not Set</span>
                                @endif
                            </p>
                            <p class="mt-4 text-sm text-gray-600">Remand Application Number</p>
                            <p class="text-base font-medium">{{ $advice->remand_application_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $advice->ccr_number }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Summary of Case Details</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="col-span-2">
                            <p class="text-sm text-gray-600">Parties Involved</p>
                            <div class="mt-3 space-y-6">
                                @php
                                    $groupedParties = $advice->parties->groupBy('party_category_id');
<<<<<<< HEAD
                                    $categories = ['Complainant', 'Nominal Complainant', 'Defendant/Suspect', 'Prosecuting Agency'];
=======
                                    $categories = ['Complainant', 'Nominal Complainant', 'Defendant', 'Prosecutor'];
>>>>>>> main
                                @endphp

                                @forelse ($categories as $categoryName)
                                    @php
                                        $category = \App\Models\PartyCategory::where('name', $categoryName)->first();
                                        $parties = $category
                                            ? $groupedParties->get($category->id, collect())
                                            : collect();
                                    @endphp

                                    @if ($parties->isNotEmpty())
                                        <div class="space-y-3">
                                            <h6
                                                class="border-b border-blue-200 pb-1 text-sm font-semibold uppercase tracking-wide text-blue-900">
                                                {{ $categoryName }}{{ $parties->count() > 1 ? 's' : '' }}
                                            </h6>
                                            @foreach ($parties as $party)
                                                <div
                                                     class="flex items-start space-x-4 rounded-lg border border-gray-200 bg-gray-50 p-4 transition-colors hover:bg-gray-100">
                                                    <!-- Party Avatar -->
<<<<<<< HEAD
                                                    <div class="shrink-0">
=======
                                                    <div class="flex-shrink-0">
>>>>>>> main
                                                        @if ($party->image)
                                                            <img src="{{ $party->image->file() }}"
                                                                 alt="{{ $party->fullName() }}"
                                                                 class="h-16 w-16 rounded-full border-2 border-white object-cover shadow-sm">
                                                        @else
                                                            <div
                                                                 class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-white bg-blue-100 text-lg font-semibold text-blue-900 shadow-sm">
                                                                {{ substr($party->fname, 0, 1) }}{{ substr($party->lname, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Party Details -->
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center justify-between">
                                                            <h4 class="text-lg font-semibold text-gray-900">
                                                                {{ $party->fullName() }}
                                                            </h4>
                                                            {{-- <a wire:navigate
                                                   href="{{ route('parties.detail', ['id' => $party->id]) }}"
                                                   class="inline-flex items-center gap-1 rounded-full bg-blue-600 px-3 py-1 text-xs font-medium text-white transition-colors hover:bg-blue-700">
                                                    <svg class="h-3 w-3"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    View Details
                                                </a> --}}
                                                        </div>

                                                        <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2">
                                                            @if ($party->gender)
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
                                                                    {{ ucfirst($party->gender) }}
                                                                </div>
                                                            @endif

                                                            @if ($party->dob)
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
                                                                    Born {{ $party->dob->format('M j, Y') }}
                                                                </div>
                                                            @endif

                                                            @if ($party->phone)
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
                                                                    {{ $party->phone }}
                                                                </div>
                                                            @endif

                                                            @if ($party->address)
                                                                <div
                                                                     class="flex items-start text-sm text-gray-600 sm:col-span-2">
<<<<<<< HEAD
                                                                    <svg class="mr-2 mt-0.5 h-4 w-4 shrink-0 text-gray-400"
=======
                                                                    <svg class="mr-2 mt-0.5 h-4 w-4 flex-shrink-0 text-gray-400"
>>>>>>> main
                                                                         fill="none"
                                                                         stroke="currentColor"
                                                                         viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round"
                                                                              stroke-linejoin="round"
                                                                              stroke-width="2"
                                                                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                                        <path stroke-linecap="round"
                                                                              stroke-linejoin="round"
                                                                              stroke-width="2"
                                                                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                                                    </svg>
                                                                    <span
<<<<<<< HEAD
                                                                          class="wrap-break-word">{{ $party->address }}</span>
=======
                                                                          class="break-words">{{ $party->address }}</span>
>>>>>>> main
                                                                </div>
                                                            @endif
                                                        </div>

                                                        @if ($party->occupation || $party->nationality)
                                                            <div class="mt-3 flex flex-wrap gap-2">
                                                                @if ($party->occupation)
                                                                    <span
                                                                          class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-medium text-blue-800">
                                                                        {{ $party->occupation }}
                                                                    </span>
                                                                @endif
                                                                @if ($party->nationality)
                                                                    <span
                                                                          class="inline-flex items-center rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-medium text-green-800">
                                                                        {{ $party->nationality }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                @empty
                                    <div
                                         class="flex items-center justify-center rounded-lg border border-gray-200 bg-gray-50 p-8 text-center">
                                        <div class="flex flex-col items-center">
                                            <svg class="mb-2 h-8 w-8 text-gray-400"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                            </svg>
                                            <p class="text-sm font-medium text-gray-600">No parties involved</p>
                                            {{-- <p class="text-xs text-gray-500">No parties have been added to this case
                                                file</p> --}}
                                        </div>
                                    </div>
                                @endforelse
                            </div>
                            <p class="mt-4 text-sm text-gray-600">Alleged Offence(s)</p>
<<<<<<< HEAD
                            <p class="wrap-break-word text-base font-medium">
=======
                            <p class="break-words text-base font-medium">
>>>>>>> main
                                {{ collect(json_decode($advice->offences, true))->implode(', ') }}</p>
                        </div>
                    </div>
                </div>
                @if (!is_null($advice->status))
                    <hr class="my-2">
                    <div class="flex flex-col gap-2">
<<<<<<< HEAD
                        <h5 class="text-zinc-500">Recommended Advice</h5>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <p class="wrap-break-word text-start text-base font-medium">
=======
                        <h5 class="text-zinc-500">{{ $advice->sendable->fullName() }}'s advice</h5>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <p class="break-words text-start text-base font-medium">
>>>>>>> main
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
                            <p class="text-base font-medium">{{ $advice->court_name }} - {{ $advice->court_number }}
                            </p>
                            <p class="mt-4 text-sm text-gray-600">Name of Magistrate</p>
                            <p class="text-base font-medium">{{ $advice->magistrate_name }}
                                ({{ $advice->magisterial_district }})</p>
                        </div>
                        <div class="flex flex-col space-y-5">
                            @if (auth()->user()->can('send legal advice') || auth()->user()->can('receive legal advice'))
                                @if (!is_null($advice->forwardable_acknowledged_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date received by
                                            {{ $advice->forwardable->fullName() }}
                                        </p>
                                        <p class="text-base font-medium">
                                            {{ $advice->forwardable_acknowledged_at?->format('F jS, Y') }}</p>
                                    </div>
                                @endif
                            @endif
                            @if (auth()->user()->can('send legal advice') || auth()->user()->can('forward legal advice'))
                                @if (!is_null($advice->received_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date received by
                                            {{ $advice->receivable?->fullName() }}</p>
                                        <p class="text-base font-medium">
                                            {{ $advice->received_at?->format('F jS, Y') }}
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
<<<<<<< HEAD
                    @if (is_null($advice->received_at))
                        <x-dialog z-index="z-5"
                                  title="Select Legal Advice Status"
                                  align="center"
                                  id="custom"
                                  x-on:close-status-modal.window="$wireui.dialog.close('custom')">
=======
                    @if (is_null($advice->sent_at) && is_null($advice->status_id))
                        <x-dialog z-index="z-5"
                                  title="Select Legal Advice Status"
                                  align="center"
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
<<<<<<< HEAD

                                    @if (!$receivable_id || $advice->receivable_type == \App\Models\Profiles\ChiefRegistrar::class)
                                        <x-select label="Magistrate Court"
                                                  placeholder="Select target court"
                                                  wire:model.live="receivable_id"
                                                  :options="$this->courts"
                                                  option-value="id"
                                                  option-label="name" />
                                    @endif
                                </div>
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
                        <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                            <x-layouts.errors />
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
                                        <a href="{{ route('information-filed.detail', ['id' => $this->informationFiled->id]) }}"
                                           class="inline-flex items-center justify-center rounded bg-blue-100 px-4 py-2 text-blue-900 transition-colors hover:bg-blue-200">
                                            <svg class="mr-2 h-4 w-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            View Filed Information
                                        </a>
                                    @else
                                        <div class="rounded border border-green-200 bg-green-50 px-4 py-2 text-sm font-medium text-green-800">
                                            This legal advice has been updated and forwarded.
                                        </div>
                                    @endif
                                </div>
                            @elseif (is_null($advice->received_at))
                                <div class="flex flex-col gap-2">
                                    <h5 class="text-black-500 font-bold">Update Status</h5>
                                     <button x-on:click="$wireui.dialog({
                                                 id: 'custom'
                                             })"
                                            wire:loading.class='animate-pulse'
                                            wire:target='send'
                                            class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                        <span wire:loading.remove
                                              wire:target='send'>Update Status</span>
                                        <span wire:loading
                                              wire:target='send'>Updating...</span>
                                    </button>
                                </div>
                            @endif
=======
                                </div>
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
                        <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                            <x-layouts.errors />
                            <div class="flex flex-col gap-2">
                                <h5 class="text-black-500 font-bold">Update Status</h5>
                                {{-- <p class="text-sm text-red-600">By clicking this button, you are
                                        forward the legal advice to the {{ $advice->forwardable->fullName() }}.</p> --}}
                                <button x-on:click="$wireui.dialog({
                                            id: 'custom',
                                            accept: {
                                                label: 'Yes, Confirm',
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
                                          wire:target='send'>Update Status</span>
                                    <span wire:loading
                                          wire:target='send'>Updating...</span>
                                </button>
                            </div>
>>>>>>> main
                        </div>
                    @else
                        @if ($advice->status_id = 1)
                            <div class="rounded-lg border border-blue-200 bg-blue-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-blue-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Information Filled</p>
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
<<<<<<< HEAD
                                <h5 class="font-bold text-black-500 text-lg">Acknowledge &amp; Forward</h5>
                                @php
                                    $showCourtSelect = false;
                                @endphp
                                @if ($showCourtSelect)
                                    <div class="mb-4">
                                        <x-select label="Target Magistrate Court"
                                                  placeholder="Select target court"
                                                  wire:model.live="receivable_id"
                                                  :options="$this->courts"
                                                  option-value="id"
                                                  option-label="name" />
                                        <p class="mt-1 text-xs text-gray-500">Please select the court where the physical file
                                            will be forwarded.</p>
                                    </div>
                                @endif
                                <p class="text-sm text-red-600">By clicking this button, you acknowledge receipt and
                                    will forward the legal advice to the
                                    {{ $receivable_id ? collect($this->courts)->firstWhere('id', $receivable_id)['name'] : ($advice->court_name ?: ($advice->receivable ? $advice->receivable->fullName() : 'Recipient')) }}.
                                </p>
                                <button x-on:click="$wireui.confirmDialog({
                                                     title: 'Confirm Forward',
                                                     description: 'Are you sure you have received and want to forward the advice?',
=======
                                <h5 class="text-black-500 font-bold">Acknowledge &amp; Forward</h5>
                                <p class="text-sm text-red-600">By clicking this button, you acknowledge receipt and
                                    will forward the legal advice to the {{ $advice->receivable->fullName() }}.</p>
                                <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Confirm Forward to {{ $advice->receivable->fullName() }}',
                                                    description: 'Are you sure you have received and want to forward the advice to {{ $advice->receivable->fullName() }}?',
>>>>>>> main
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
<<<<<<< HEAD
                                        and Forward</span>
=======
                                        and Forward to {{ $advice->receivable->fullName() }}</span>
>>>>>>> main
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
