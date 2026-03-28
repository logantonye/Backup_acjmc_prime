<div x-data="{
    selectedTab: 'general',
    witnessModal: false,
    victimModal: false,
    selectedWitness: null,
    selectedVictim: null,

    showWitnessModal(witness) {
        this.selectedWitness = witness;
        this.witnessModal = true;
    },

    showVictimModal(victim) {
        this.selectedVictim = victim;
        this.victimModal = true;
    }
}"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 pb-6 print:grid-cols-1">
        <div class="bg-white p-4 shadow">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'general'"
                        :class="selectedTab == 'general' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        General Details</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Complaint Info</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'parties'"
                        :class="selectedTab == 'parties' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Parties Involved</h4>
                </div>
                <a target="__blank"
                   href="{{ route('complaint.pdf', ['id' => $complaint->id]) }}"
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8"><svg
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm5.845 17.03a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V12a.75.75 0 0 0-1.5 0v4.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3Z"
                              clip-rule="evenodd"></path>
                        <path
                              d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>
                    <span class="hidden whitespace-nowrap md:block">Print details</span>
                </a>
            </div>
        </div>

        <div x-cloak
             x-show="selectedTab === 'general'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>General Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Complaint Title</h5>
                    <p class="text-base text-gray-600">{{ $complaint->title }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Complaint ID</h5>
                    <p class="text-base text-gray-600">{{ $complaint->id }}</p>
                </div> --}}
                <div class="grid min-h-[80px] grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Complaint Summary</h5>
                    <x-read-more :text="$complaint->description"
                                 :limit="200" />
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Name</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Charge Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->charge_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Location</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_location }}</p>
                </div>
<<<<<<< HEAD
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Bail Status</h5>
                    <p class="text-base text-gray-600">{{ $complaint->bail_status ?? 'N/A' }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Investigation Police Officer(s)</h5>
                    <p class="text-base text-gray-600">
                        {{ $complaint->formattedOfficers() ?: 'N/A' }}
                    </p>
                </div>

=======
>>>>>>> main
                <h5 class="font-semibold text-blue-950">Files Relating To Complaint</h5>
                <div class="col-span-3 flex flex-col gap-2 md:col-span-1">
                    <div class="grid w-full max-w-[30%] grid-cols-3 gap-4">
                        @foreach ($complaint->files as $file)
                            <div class="relative flex aspect-square items-center justify-center border text-zinc-500">
                                <a download=""
                                   href="{{ $file->file() }}"
                                   class="absolute bottom-0 right-0 z-10 bg-gradient-to-br from-transparent via-black/20 to-black/50 p-2 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         fill="currentColor"
                                         aria-hidden="true"
                                         data-slot="icon"
                                         class="h-4">
                                        <path fill-rule="evenodd"
                                              d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                </a>

                                @if (str_starts_with($file->mime_type ?? '', 'image/'))
                                    {{-- Display image --}}
                                    <img src="{{ $file->file() }}"
                                         alt="Complaint File"
                                         class="h-full w-full object-cover">
                                @else
                                    {{-- Display file type icon and name --}}
                                    <div
                                         class="flex h-full w-full flex-col items-center justify-center bg-gray-100 p-2 text-center">
                                        @php
                                            $extension = strtoupper(pathinfo($file->original_name, PATHINFO_EXTENSION));
                                            $iconColor = match ($extension) {
                                                'PDF' => 'text-red-600',
                                                'DOC', 'DOCX' => 'text-blue-600',
                                                'XLS', 'XLSX' => 'text-green-600',
                                                'TXT' => 'text-gray-600',
                                                'MP4', 'AVI', 'MOV' => 'text-purple-600',
                                                'MP3', 'WAV' => 'text-orange-600',
                                                default => 'text-gray-500',
                                            };
                                        @endphp

                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             class="{{ $iconColor }} h-8 w-8">
                                            <path fill-rule="evenodd"
                                                  d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625ZM7.5 15a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 7.5 15Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H8.25Z"
                                                  clip-rule="evenodd" />
                                            <path
                                                  d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                                        </svg>

                                        <span
                                              class="{{ $iconColor }} mt-1 text-xs font-medium">{{ $extension }}</span>
                                        <span
                                              class="mt-1 line-clamp-2 text-xs text-gray-600">{{ $file->original_name }}</span>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @if ($complaint->files->isEmpty())
                        <div
                             class="rounded-lg border border-zinc-300 bg-zinc-50 p-6 text-center font-semibold text-blue-950 shadow-sm">
                            <span class="text-sm font-medium">No Files Relating to Complaint</span>
                        </div>
                    @endif
                </div>

            </ul>
        </div>

        <div x-cloak
             x-show="selectedTab === 'info'"
             class="sticky top-28 flex h-max flex-col bg-white shadow print:relative print:top-0 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Complaint Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Crime Registration Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->crime_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Alleged Offence</h5>
                    <p class="text-base text-gray-600">
                        {{ implode(', ', $complaint->offences->pluck('name')->toArray()) }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Complaint Status</h5>
                    <p class="text-base text-gray-600">{{ $complaint->status->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Opened</h5>
                    <p class="text-base text-gray-600">{{ $complaint->created_at->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Of Incident</h5>
                    <p class="text-base text-gray-600">{{ $complaint->incident_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Scene Of Crime</h5>
                    <p class="text-base text-gray-600">{{ $complaint->location }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Assigned Department</h5>
                    <p class="text-base text-gray-600">{{ $complaint->department }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Investigation Police Officer(s)</h5>
                    <p class="text-base text-gray-600">
<<<<<<< HEAD
                        {{ $complaint->formattedOfficers() ?: 'N/A' }}
=======
                        @if (is_null($complaint->officers))
                            N/A
                        @else
                            {{ implode(', ', json_decode((string) $complaint->officers ?? '', true) ?? []) }}
                        @endif
>>>>>>> main
                    </p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Created By</h5>
                    <p class="text-base text-gray-600">{{ $complaint->creator->fullname() }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold decoration-zinc-500">Transfer History</h5>
                    <p class="text-base text-gray-600">N/A</p>
                </div> --}}
            </div>
        </div>

        <div x-cloak
             x-show="selectedTab === 'parties'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>Parties Involved</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="relative grid grid-cols-5 gap-4 border border-dashed p-4 text-gray-400">
                    <label class="col-span-5 text-gray-700">Suspect(s)</label>
                    @forelse ($complaint->suspects as $suspect)
                        <a wire:navigate
                           href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                           class="flex cursor-pointer flex-col items-center gap-1 hover:bg-gray-50">
                            <button type="button"
                                    class="flex aspect-square h-max w-full flex-col items-center justify-center border text-blue-950">
                                @if ($suspect->images->isNotEmpty())
                                    <img src="{{ $suspect->images->first()->file() }}"
                                         alt="{{ $suspect->fullname() }}"
                                         class="h-full w-full object-cover">
                                @endif
                            </button>
                            <small class="text-xs">{{ $suspect->fullname() }}</small>
                        </a>
                    @empty
                        <div class="col-span-5 text-center">No suspect(s) found.</div>
                    @endforelse

                </div>
                <div class="relative grid grid-cols-5 gap-4 border border-dashed p-4 text-gray-400">
                    <label class="col-span-5 text-gray-700">Witness(es)</label>
                    @forelse ($complaint->witnesses as $witness)
                        <div class="flex cursor-pointer flex-col items-center gap-1 rounded p-2 hover:bg-gray-50"
                             x-on:click="showWitnessModal({
                                fname: '{{ $witness->fname }}',
                                lname: '{{ $witness->lname }}',
                                email: '{{ $witness->email }}',
                                phone: '{{ $witness->phone }}',
                                state: '{{ $witness->state }}',
                                gender: '{{ $witness->gender }}',
                                nationality: '{{ $witness->nationality }}',
                                image: {{ $witness->image ? "{ file: '" . $witness->image->file() . "' }" : 'null' }}
                             })">
                            @if ($witness->image)
                                <img src="{{ $witness->image->file() }}"
                                     alt="{{ $witness->fullname() }}"
                                     class="aspect-square w-full rounded object-cover">
                            @else
                                <button type="button"
                                        class="flex aspect-square h-max w-full flex-col items-center justify-center rounded border text-blue-950">
                                    {{ strtoupper(substr($witness->fullName() ?? '', 0, 1)) }}
                                </button>
                            @endif
                            <small class="text-center text-xs">{{ $witness->fullname() }}</small>
                        </div>
                    @empty
                        <small class="col-span-5 text-center">No witness(es) found.</small>
                    @endforelse
                </div>
                <div class="relative grid grid-cols-5 gap-4 border border-dashed p-4 text-gray-400">
                    <label class="col-span-5 text-gray-700">Victim(s)</label>
                    @forelse ($complaint->victims as $victim)
                        <div class="flex cursor-pointer flex-col items-center gap-1 rounded p-2 hover:bg-gray-50"
                             x-on:click="showVictimModal({
                                fname: '{{ $victim->fname }}',
                                lname: '{{ $victim->lname }}',
                                email: '{{ $victim->email }}',
                                phone: '{{ $victim->phone }}',
                                state: '{{ $victim->state }}',
                                gender: '{{ $victim->gender }}',
                                nationality: '{{ $victim->nationality }}',
                                image: {{ $victim->image ? "{ file: '" . $victim->image->file() . "' }" : 'null' }}
                             })">
                            @if ($victim->image)
                                <img src="{{ $victim->image->file() }}"
                                     alt="{{ $victim->fullname() }}"
                                     class="aspect-square w-full rounded object-cover">
                            @else
                                <button type="button"
                                        class="flex aspect-square h-max w-full flex-col items-center justify-center rounded border text-blue-950">
                                    {{ strtoupper(substr($victim->fullName() ?? '', 0, 1)) }}
                                </button>
                            @endif
                            <small class="text-center text-xs">{{ $victim->fullname() }}</small>
                        </div>
                    @empty
                        <small class="col-span-5 text-center">No victim(s) found.</small>
                    @endforelse
                </div>
            </ul>
        </div>
    </div>

    <!-- Witness Detail Modal -->
    <x-modals.witness-detail />

    <!-- Victim Detail Modal -->
    <x-modals.victim-detail />
</div>
