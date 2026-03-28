<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Information File Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="mb-2 text-lg font-semibold text-blue-950">Basic Information</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Remand Application Number</p>
                            <p class="text-base font-medium">{{ $information->remand_application_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $information->ccr_number }}</p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Summary of Case Details</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Parties Involved</p>
                            @php
                                $groupedParties = $information->parties->groupBy('party_category_id');
<<<<<<< HEAD
                                $categories = ['Complainant', 'Nominal Complainant', 'Defendant/Suspect', 'Prosecuting Agency'];
=======
                                $categories = ['Complainant', 'Nominal Complainant', 'Defendant', 'Prosecutor'];
>>>>>>> main
                                $partiesByCategory = [];

                                foreach ($categories as $categoryName) {
                                    $category = \App\Models\PartyCategory::where('name', $categoryName)->first();
                                    if ($category) {
                                        $parties = $groupedParties->get($category->id, collect());
                                        if ($parties->isNotEmpty()) {
                                            $partiesByCategory[] =
                                                '<strong>' .
                                                $categoryName .
                                                ($parties->count() > 1 ? 's' : '') .
                                                ':</strong> ' .
                                                $parties->map(fn($party) => $party->fullName())->implode(', ');
                                        }
                                    }
                                }
                            @endphp
<<<<<<< HEAD
                            <p class="wrap-break-word text-start text-base font-medium">
                                {!! empty($partiesByCategory) ? 'No parties recorded' : implode('<br>', $partiesByCategory) !!}
                            </p>
                            <p class="mt-4 text-sm text-gray-600">Alleged Offence(s)</p>
                            <p class="wrap-break-word text-base font-medium">
=======
                            <p class="break-words text-start text-base font-medium">
                                {!! empty($partiesByCategory) ? 'No parties recorded' : implode('<br>', $partiesByCategory) !!}
                            </p>
                            <p class="mt-4 text-sm text-gray-600">Alleged Offence(s)</p>
                            <p class="break-words text-base font-medium">
>>>>>>> main
                                {{ collect(json_decode($information->offences, true))->implode(', ') }}</p>
                        </div>
                    </div>
                </div>
                <hr class="my-2">
                <div class="flex flex-col gap-2">
                    <h3 class="mb-2 text-lg font-semibold text-blue-950">Court Information</h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">Court</p>
                            <p class="text-base font-medium">{{ $information->court_name }} -
                                {{ $information->court_number }}</p>
                            <p class="mt-4 text-sm text-gray-600">Name of Magistrate</p>
                            <p class="text-base font-medium">{{ $information->magistrate_name }}
                                ({{ $information->magisterial_district }})</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Court Filed</p>
                            <p class="text-base font-medium">{{ $information->court_filed }}</p>
                            <p class="mt-4 text-sm text-gray-600">Charge Number</p>
                            <p class="text-base font-medium">{{ $information->charge_number }}</p>
                        </div>
                    </div>
                </div>
            </ul>
        </div>
        <div
             class="sticky top-28 flex h-max flex-col bg-white shadow print:relative print:top-0 print:mt-6 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3 class="text-lg font-semibold">Information File Info</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">ID</h5>
                    <p class="text-base font-medium">CF17578449311104</p>
                </div> --}}
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created By</h5>
                    <p class="text-base font-medium">{{ $information->sendable->fullName() }}</p>
                </div> --}}
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Filed At</h5>
                    <p class="text-base font-medium">
                        {{ $information->filed_at?->format('F jS, Y') ?? 'Not specified' }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created At</h5>
                    <p class="text-base font-medium">{{ $information->created_at->format('F jS, Y, H:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
