<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3 class="text-xl font-semibold text-blue-950">Information Filed Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="mb-2 text-lg font-semibold text-blue-950">Basic Information</h5>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div>
                            <p class="text-sm text-gray-600">CCR Number</p>
                            <p class="text-base font-medium">{{ $information->ccr_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Complainant</p>
                            <p class="text-base font-medium">{{ $information->complainant }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">IPO</p>
                            <p class="text-base font-medium">{{ $information->ipo }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Court Filed</p>
                            <p class="text-base font-medium">{{ $information->court_filed }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Charge Number</p>
                            <p class="text-base font-medium">{{ $information->charge_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Date Filed</p>
                            <p class="text-base font-medium">
                                {{ $information->filed_at?->format('F jS, Y') ?? ($information->created_at?->format('F jS, Y \a\t g:i A') ?? 'Not specified') }}
                            </p>
                        </div>
                    </div>
                </div>

                @if ($information->suspects->isNotEmpty())
                    <div class="flex flex-col gap-2">
                        <h5 class="mb-2 text-lg font-semibold text-blue-950">Suspects</h5>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($information->suspects as $suspect)
                                <div class="rounded border p-3">
                                    <p class="font-medium">{{ $suspect->fullName() }}</p>
                                    @if ($suspect->address)
                                        <p class="text-sm text-gray-600">{{ $suspect->address }}</p>
                                    @endif
                                    @if ($suspect->phone)
                                        <p class="text-sm text-gray-600">{{ $suspect->phone }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </ul>
        </div>

        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3 class="text-lg font-semibold">Information File Info</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                @if ($information->fileable)
                    <div class="flex flex-col gap-2">
                        <h5 class="text-zinc-500">Filed By</h5>
                        <p class="text-base font-medium">{{ $information->fileable->fullName() }}</p>
                    </div>
                @endif
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Filed At</h5>
                    <p class="text-base font-medium">
                        {{ $information->filed_at?->format('F jS, Y') ?? 'Not specified' }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Created At</h5>
                    <p class="text-base font-medium">{{ $information->created_at->format('F jS, Y, H:i A') }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Last Updated</h5>
                    <p class="text-base font-medium">{{ $information->updated_at->format('F jS, Y, H:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
