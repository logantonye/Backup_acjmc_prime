@props(['division'])

<a wire:navigate
   href="{{ route('divisions.detail', ['id' => $division->id]) }}"
   class="block">
    <div class="flex justify-between rounded px-2 py-4 transition-colors hover:bg-gray-100">
        <div class="col-span-2 flex items-center gap-2 transition-colors">
            <div class="flex aspect-square h-10 items-center justify-center rounded-full bg-blue-100 text-blue-950">
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z">
                    </path>
                </svg>
            </div>
            <div class="flex flex-col">
                <div>
                    <h4 class="font-bold">{{ $division->profile->fullName() }}</h4>
                    <p class="text-xs">
<<<<<<< HEAD
                        @php
                            $profileType = split_by_capitals(Str::of($division->profileable_type)->explode('\\')->last());
                            // Custom display names
                            $profileType = match($profileType) {
                                'Police' => 'Police Division',
                                'Tactical Division' => 'Tactical Teams',
                                default => $profileType,
                            };
                        @endphp
                        {{ $profileType }},
=======
                        {{ split_by_capitals(Str::of($division->profileable_type)->explode('\\')->last()) }},
>>>>>>> main
                        {{ $division->profile->location }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</a>
