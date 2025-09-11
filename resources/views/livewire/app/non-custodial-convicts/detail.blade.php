<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>{{ $convict->name }}</h3>
                    <p>Custody Number: {{ $convict->custody_number }}</p>
                </div>
            </div>
            <ul class="grid grid-cols-2 gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Gender</h5>
                    <p class="text-lg">{{ Str::of($convict->gender)->title() }}</p>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Arraignment</h5>
                    <p class="text-lg">{{ $convict->arraing }}</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Court Name</h5>
                    <p class="text-lg">{{ Str::of($convict->court->profileable_type)->explode('\\')->last() }} -
                        {{ $convict->court->profile->fullName() }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Case Number</h5>
                    <p class="text-lg">{{ $convict->charge_number }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Section of Law</h5>
                    <p class="text-lg">{{ $convict->section_of_law }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Admission</h5>
                    <p class="text-lg">{{ $convict->admitted_at?->format('F jS, Y') }}</p>
                </div>
                <hr class="col-span-2 border">
                <div class="col-span-2 flex flex-col gap-2">
                    <h5 class="text-zinc-500">Offences</h5>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($convict->offences as $offence)
                            <div class="flex flex-col items-center rounded-full bg-gray-100 px-3 py-1 text-sm">
                                <span class="mr-2">{{ $offence->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-span-2 flex flex-col gap-2">
                    <h5 class="text-zinc-500">Images of Convict</h5>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="flex aspect-square items-center justify-center border text-zinc-500">
                            @if ($convict->image)
                                <img src="{{ $convict->image->file() }}"
                                     alt="Inmate Image 1"
                                     class="h-full w-full object-cover">
                            @endif
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Convict Status</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Custody Category</h5>
                    <p class="text-lg">{{ $convict->category->name }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Status</h5>
                    <p class="text-lg">{{ $convict->status->name }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Release</h5>
                    <p class="text-lg">{{ $convict->released_at?->format('F jS, Y') }}</p>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Status Action</h5>
                    <p class="text-lg">N/A</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Remarks</h5>
                    <p class="text-lg">{!! $convict->remark !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>
