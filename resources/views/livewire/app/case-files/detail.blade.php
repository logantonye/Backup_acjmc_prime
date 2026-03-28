<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Case File Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="mb-2 text-lg font-semibold text-blue-950">Basic Information</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Category</p>
                            <p class="text-base font-medium">
                                @if ($file->category)
                                    <span class="inline-flex items-center rounded-full bg-blue-100 px-2.5 py-0.5 text-sm font-medium text-blue-800">
                                        {{ $file->category->label() }}
                                    </span>
                                @else
                                    <span class="text-gray-400">Not Set</span>
                                @endif
                            </p>
                            <p class="mt-4 text-sm text-gray-600">Remand Application Number</p>
                            <p class="text-base font-medium">{{ $file->remand_application_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $file->ccr_number }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Summary of Case Details</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="sm:col-span-2">
                            <p class="text-sm text-gray-600">Parties Involved</p>
                            <div class="mt-3 space-y-6">
                                @php
                                    $groupedParties = $file->parties->groupBy('party_category_id');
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
                                                @php
                                                    $fullName = trim($party->fullName());
                                                    $prosecutorName = trim($party->prosecutor ?? '');
                                                    $divisionName = trim($party->division ?? '');
                                                    $primaryLabel =
                                                        $fullName !== ''
                                                            ? $fullName
                                                            : ($prosecutorName !== ''
                                                                ? $prosecutorName
                                                                : ($divisionName !== ''
                                                                    ? $divisionName
                                                                    : 'Party Details'));
                                                    $secondarySegments = [];
                                                    if ($prosecutorName !== '' && $prosecutorName !== $primaryLabel) {
                                                        $secondarySegments[] = $prosecutorName;
                                                    }
                                                    if ($divisionName !== '' && $divisionName !== $primaryLabel) {
                                                        $secondarySegments[] = $divisionName;
                                                    }
                                                    $secondaryLabel = implode(
                                                        ' • ',
                                                        array_unique(array_filter($secondarySegments)),
                                                    );

                                                    $initialSources = array_values(
                                                        array_filter(
                                                            [
                                                                $party->fname,
                                                                $party->lname,
                                                                $prosecutorName,
                                                                $divisionName,
                                                            ],
                                                            fn($value) => filled($value),
                                                        ),
                                                    );

                                                    $initials = '';
                                                    foreach ($initialSources as $source) {
                                                        $initials .= strtoupper(substr(trim((string) $source), 0, 1));
                                                        if (strlen($initials) >= 2) {
                                                            $initials = substr($initials, 0, 2);
                                                            break;
                                                        }
                                                    }
                                                    if ($initials === '') {
                                                        $initials = 'NA';
                                                    } elseif (strlen($initials) === 1) {
                                                        $initials .= $initials;
                                                    }
                                                @endphp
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
                                                                 alt="{{ $primaryLabel }}"
                                                                 class="h-16 w-16 rounded-full border-2 border-white object-cover shadow-sm">
                                                        @else
                                                            <div
                                                                 class="flex h-16 w-16 items-center justify-center rounded-full border-2 border-white bg-blue-100 text-lg font-semibold text-blue-900 shadow-sm">
                                                                {{ $initials }}
                                                            </div>
                                                        @endif
                                                    </div>

                                                    <!-- Party Details -->
                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex items-center justify-between">
                                                            <div>
                                                                <h4 class="text-lg font-semibold text-gray-900">
                                                                    {{ $primaryLabel }}
                                                                </h4>
                                                                @if ($secondaryLabel !== '')
                                                                    <p class="text-sm text-gray-500">
                                                                        {{ $secondaryLabel }}</p>
                                                                @endif
                                                            </div>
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

                                                            @if ($party->prosecutor)
                                                                <div class="flex items-center text-sm text-gray-600">
                                                                    <span
<<<<<<< HEAD
                                                                          class="mr-2 font-semibold text-gray-500">Prosecuting Agency:</span>
=======
                                                                          class="mr-2 font-semibold text-gray-500">Prosecutor:</span>
>>>>>>> main
                                                                    {{ $party->prosecutor }}
                                                                </div>
                                                            @endif

                                                            @if ($party->division)
                                                                <div class="flex items-center text-sm text-gray-600">
                                                                    <span
                                                                          class="mr-2 font-semibold text-gray-500">Division:</span>
                                                                    {{ $party->division }}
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
                                            <p class="text-xs text-gray-500">No parties have been added to this case
                                                file</p>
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
                                {{ collect(json_decode($file->offences, true))->implode(', ') }}</p>
                        </div>
                    </div>
                </div>
                <hr class="my-2">
                <div class="flex flex-col gap-2">
                    <h3 class="mb-2 text-lg font-semibold text-blue-950">Court Information</h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Court</p>
                            <p class="text-base font-medium">{{ $file->court_name }} - {{ $file->court_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">Name of Magistrate</p>
                            <p class="text-base font-medium">{{ $file->magistrate_name }}
                                ({{ $file->magisterial_district }})</p>
                        </div>
                        <div class="flex flex-col space-y-5">
                            @if (auth()->user()->can('send case file') || auth()->user()->can('receive case file'))
                                @if (!is_null($file->forwardable_acknowledged_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date received by
                                            {{ $file->forwardable->fullName() }}
                                        </p>
                                        <p class="text-base font-medium">
                                            {{ $file->forwardable_acknowledged_at?->format('F jS, Y') }}</p>
                                    </div>
                                @endif
                            @endif
                            @if (auth()->user()->can('send case file') || auth()->user()->can('forward case file'))
                                @if (!is_null($file->received_at))
                                    <div class="flex flex-col items-center justify-start">
                                        <p class="text-sm text-gray-600">Date received by
                                            {{ $file->receivable?->fullName() }}</p>
                                        <p class="text-base font-medium">{{ $file->received_at?->format('F jS, Y') }}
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
                <h3 class="text-lg font-semibold">Case File Info</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">ID</h5>
                    <p class="text-base font-medium">CF17578449311104</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created By</h5>
                    <p class="text-base font-medium">{{ $file->fileable->fullName() }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created At</h5>
                    <p class="text-base font-medium">{{ $file->created_at->format('F jS, Y, H:i A') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Last Updated</h5>
                    <p class="text-base font-medium">{{ $file->updated_at->format('F jS, Y, H:i A') }}</p>
                </div>
                @if (auth()->user()->can('send case file'))
                    <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                        @if ($file->forwardable_acknowledged)
                            <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Acknowledged by {{ $file->forwardable->fullName() }}</p>
                            </div>
                        @endif
                        @if (!is_null($file->receivable))
                            <div class="rounded-lg border border-blue-200 bg-blue-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-blue-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Forwarded from {{ $file->forwardable->fullName() }} to
                                    {{ $file->receivable->fullName() }}</p>
                            </div>
                        @endif
                        @if ($file->receivable_acknowledged)
                            <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Acknowledged by {{ $file->receivable->fullName() }}</p>
                            </div>
                        @endif
                    </div>
                @endif
                @if (auth()->user()->can('forward case file'))
                    <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                        @if (is_null($file->receivable))
                            @if ($file->forwardable_acknowledged)
                                <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Confirm Forward to {{ $receiver->profile->fullName() }}',
                                                    description: 'By Clicking Yes, You confirm that the physical case file has been delivered to the {{ $receiver->profile->fullName() }}?',
                                                    accept: {
                                                            label: 'Yes, I Confirm',
                                                            execute: () => $wire.call('forward')
                                                        },
                                                })"
                                        wire:loading.class='animate-pulse'
                                        wire:target='forward'
                                        class="flex items-center gap-2 rounded bg-blue-600 px-4 py-2 text-white shadow-sm transition-colors duration-200 hover:bg-blue-700"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                    <span wire:loading.remove
                                          wire:target='forward'>Forward to {{ $receiver->profile->fullName() }}</span>
                                    <span wire:loading
                                          wire:target='forward'>Forwarding...</span>
                                </button>
                            @else
                                <div class="flex flex-col gap-2">
                                    <h5 class="text-black-500 font-bold">Case File Receipt</h5>
                                    <p class="text-sm text-red-600">By clicking yes, you confirm that a physical copy
                                        of
                                        the
                                        case
                                        file has been sent to your office.</p>
                                    <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Please confirm',
                                                    description: 'Are you sure you have physically received this case file?',
                                                    accept: {
                                                            label: 'Yes, I have received it',
                                                            execute: () => $wire.call('acknowledge')
                                                        },
                                                })"
                                            wire:loading.class='animate-pulse'
                                            wire:target='acknowledge'
                                            class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                        <span wire:loading.remove
                                              wire:target='acknowledge'>Received Case File</span>
                                        <span wire:loading
                                              wire:target='acknowledge'>Acknowledging...</span>
                                    </button>
                                </div>
                            @endif
                        @else
                            <div class="rounded-lg border border-blue-200 bg-blue-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-blue-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Forwarded to {{ $receiver->profile->fullName() }}</p>
                            </div>
                            @if ($file->receivable_acknowledged)
                                <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                                    <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                             xmlns="http://www.w3.org/2000/svg"
                                             class="h-5 w-5"
                                             viewBox="0 0 20 20"
                                             fill="currentColor">
                                            <path fill-rule="evenodd"
                                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                  clip-rule="evenodd"></path>
                                        </svg>Acknowledged by {{ $file->receivable->fullName() }}</p>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                @if (auth()->user()->can('receive case file'))
                    <div class="mt-4 flex flex-col gap-4 border-t border-gray-300 pt-4">
                        @if ($file->receivable_acknowledged)
                            <div class="rounded-lg border border-green-200 bg-green-50 px-6 py-3">
                                <p class="flex items-center gap-2 font-medium text-green-600"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         class="h-5 w-5"
                                         viewBox="0 0 20 20"
                                         fill="currentColor">
                                        <path fill-rule="evenodd"
                                              d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                              clip-rule="evenodd"></path>
                                    </svg>Case file Acknowledged</p>
                            </div>
                        @else
                            <div class="flex flex-col gap-2">
                                <h5 class="text-black-500 font-bold">Case File Receipt</h5>
                                <p class="text-sm text-red-600">By clicking yes, you confirm that a physical copy of
                                    the
                                    case
                                    file has been forwarded to your office.</p>
                                <button x-on:click="$wireui.confirmDialog({
                                                    title: 'Please confirm',
                                                    description: 'Are you sure you have physically received this case file?',
                                                    accept: {
                                                            label: 'Yes, I have received it',
                                                            execute: () => $wire.call('acknowledge')
                                                        },
                                                })"
                                        wire:loading.class='animate-pulse'
                                        wire:target='acknowledge'
                                        class="rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
                                    <span wire:loading.remove
                                          wire:target='acknowledge'>Acknowledge Case File</span>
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
