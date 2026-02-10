<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>{{ $inmate->name }}</h3>
                    <p>Custody Number: {{ $inmate->custody_number }}</p>
                </div>
                <a target="__blank"
                   href="{{ route('inmate.pdf', ['id' => $inmate->id]) }}"
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045L18.48 18.5h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Zm.967-3.97a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H18a.75.75 0 0 1-.75-.75V10.5ZM15 9.75a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V10.5a.75.75 0 0 0-.75-.75H15Z"
                              clip-rule="evenodd"></path>
                        <path d="M6 7.5h3v-1.5H6v1.5Z"></path>
                    </svg>
                    <span class="hidden whitespace-nowrap md:block">Print details</span>
                </a>
            </div>
            <ul class="grid grid-cols-2 gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Gender</h5>
                    <p class="text-lg">{{ Str::of($inmate->gender)->title() }}</p>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Arraignment</h5>
                    <p class="text-lg">{{ $inmate->arraing }}</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Court Type</h5>
                    @php
                        $courtType = $inmate->court?->profileable_type;
                    @endphp
                    <p class="text-lg">
                        {{ $courtType ? split_by_capitals(class_basename($courtType)) : 'N/A' }}
                    </p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Case Number</h5>
                    <p class="text-lg">{{ $inmate->charge_number }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Section of the Law</h5>
                    <p class="text-lg">{{ $inmate->section_of_law }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Admission</h5>
                    <p class="text-lg">{{ $inmate->admitted_at?->format('F jS, Y') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Arraignment</h5>
                    <p class="text-lg">{{ $inmate->arraigned_at?->format('F jS, Y') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Sentence</h5>
                    <p class="text-lg">{{ $inmate->sentenced_at?->format('F jS, Y') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Judicial Division</h5>
                    <p class="text-lg">{{ $inmate->judicial_division ?? 'N/A' }}</p>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Assigned Court Contact</h5>
                    <p class="text-lg">{{ $inmate->court?->profile->fullName() ?? 'N/A' }}</p>
                </div> --}}
                <hr class="col-span-2 border">
                <div class="col-span-2 flex flex-col gap-2">
                    <h5 class="text-zinc-500">Offences</h5>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($inmate->offences as $offence)
                            <div class="flex flex-col items-center rounded-full bg-gray-100 px-3 py-1 text-sm">
                                <span class="mr-2">{{ $offence->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-span-2 flex flex-col gap-2">
                    <h5 class="text-zinc-500">Images of Inmate</h5>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="flex aspect-square items-center justify-center border bg-gray-100 text-zinc-500">
                            @if ($inmate->image)
                                <img src="{{ $inmate->image->file() }}"
                                     alt="Inmate Image 1"
                                     class="h-full w-full object-cover">
                            @else
                                <span class="text-3xl font-semibold text-blue-900">{{ $inmate->initials() }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Inmate Status</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Custody Category</h5>
                    <p class="text-lg">{{ $inmate->category->name }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Status</h5>
                    <p class="text-lg">{{ $inmate->status->name }}</p>
                </div>
                @if ($inmate->term)
                    <div class="flex flex-col gap-2">
                        <h5 class="text-zinc-500">Conviction Term</h5>
                        <p class="text-lg">{{ $inmate->term }}</p>
                    </div>
                @endif
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Release</h5>
                    <p class="text-lg">{{ $inmate->released_at?->format('F jS, Y') }}</p>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Status Action</h5>
                    <p class="text-lg">N/A</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Remarks</h5>
                    <p class="text-lg">{!! $inmate->remark !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>
