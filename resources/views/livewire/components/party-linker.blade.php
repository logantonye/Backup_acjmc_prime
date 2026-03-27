<div x-data="{ parties: @js($parties) }"
     class="relative flex flex-col gap-2">
    <label class="font-medium text-gray-700">Additional Parties (Optional)</label>

    <div class="relative gap-4 border border-dashed p-4 text-gray-400">
        <div class="col-span-4 mb-2 text-sm text-gray-500">
            Linked Parties/Suspects: {{ count($parties) }}
        </div>

        <div class="mb-2 flex flex-col space-y-3"
             x-data="{ showViewMore: {{ count($parties) > 5 ? 'true' : 'false' }}, viewMoreModal: false }"
             x-on:parties-updated.window="showViewMore = ($event.detail[0].length > 5)">
            @foreach (array_slice($parties, 0, 5) as $key => $party)
                @php
                    $fullName = trim(
                        implode(
                            ' ',
                            array_filter([$party['fname'] ?? null, $party['mname'] ?? null, $party['lname'] ?? null]),
                        ),
                    );
                    $prosecutor = trim($party['prosecutor'] ?? '');
                    $division = trim($party['division'] ?? '');
                    $primaryLabel =
                        $fullName !== ''
                            ? $fullName
                            : ($prosecutor !== ''
                                ? $prosecutor
                                : ($division !== ''
                                    ? $division
                                    : 'Unnamed Party'));
                    $secondaryParts = [];
                    if ($fullName !== '' && $prosecutor !== '') {
                        $secondaryParts[] = $prosecutor;
                    }
                    if ($division !== '' && $division !== $primaryLabel) {
                        $secondaryParts[] = $division;
                    }
                    if ($fullName === '' && $prosecutor !== '' && $division !== '' && $division !== $primaryLabel) {
                        $secondaryParts = [$division];
                    }
                    $secondaryLabel = implode(' • ', array_unique(array_filter($secondaryParts)));
                @endphp
                <div
                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex w-full items-center justify-between gap-3">
                            <div class="flex flex-col">
                                @if (!empty($party['role']))
                                    <p class="text-xs font-semibold uppercase tracking-wide text-white/70">
                                        {{ $party['role'] }}</p>
                                @endif
                                <p class="font-medium leading-tight">
                                    {{ $primaryLabel }}
                                </p>
                                @if ($secondaryLabel !== '')
                                    <p class="text-sm text-white/80">
                                        {{ $secondaryLabel }}
                                    </p>
                                @endif
                            </div>
                            <button wire:click='removeParty({{ $key }})'
                                    wire:loading.attr='disabled'
                                    wire:loading.class='animate-pulse'
                                    class="flex h-5 w-5 cursor-pointer items-center justify-center rounded border border-white bg-white transition-colors">
                                <x-icon name='x-mark'
                                        class="h-4 w-4 text-blue-950" />
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- View More Button -->
            <div x-cloak
                 x-show="showViewMore"
                 class="mt-3">
                <button type="button"
                        x-on:click="viewMoreModal = true"
                        class="inline-flex w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-gray-50 px-4 py-2 text-sm font-medium tracking-wide text-gray-700 transition hover:bg-gray-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800">
                    <x-icon name='eye'
                            class="h-4 w-4" />
                    View More ({{ count($parties) - 5 }} additional)
                </button>
            </div>

            <!-- View More Modal -->
            <div x-cloak
                 x-show="viewMoreModal"
                 x-transition.opacity.duration.200ms
                 x-trap.inert.noscroll="viewMoreModal"
                 x-on:keydown.esc.window="viewMoreModal = false"
                 x-on:click.self="viewMoreModal = false"
                 class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
                 role="dialog"
                 aria-modal="true"
                 aria-labelledby="partyViewMoreModalTitle">
                <div class="max-h-[80vh] w-full max-w-4xl overflow-hidden rounded-lg bg-white shadow-xl">
                    <!-- Modal Header -->
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                        <h3 id="partyViewMoreModalTitle"
                            class="text-lg font-semibold text-gray-900">
                            All Linked Parties/Suspects ({{ count($parties) }})
                        </h3>
                        <button type="button"
                                x-on:click="viewMoreModal = false"
                                class="rounded-lg p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600">
                            <x-icon name='x-mark'
                                    class="h-5 w-5" />
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="max-h-96 overflow-y-auto p-6">
                        <div class="flex flex-col space-y-3">
                            @foreach ($parties as $key => $party)
                                @php
                                    $fullName = trim(
                                        implode(
                                            ' ',
                                            array_filter([
                                                $party['fname'] ?? null,
                                                $party['mname'] ?? null,
                                                $party['lname'] ?? null,
                                            ]),
                                        ),
                                    );
                                    $prosecutor = trim($party['prosecutor'] ?? '');
                                    $division = trim($party['division'] ?? '');
                                    $primaryLabel =
                                        $fullName !== ''
                                            ? $fullName
                                            : ($prosecutor !== ''
                                                ? $prosecutor
                                                : ($division !== ''
                                                    ? $division
                                                    : 'Unnamed Party'));
                                    $secondaryParts = [];
                                    if ($fullName !== '' && $prosecutor !== '') {
                                        $secondaryParts[] = $prosecutor;
                                    }
                                    if ($division !== '' && $division !== $primaryLabel) {
                                        $secondaryParts[] = $division;
                                    }
                                    if (
                                        $fullName === '' &&
                                        $prosecutor !== '' &&
                                        $division !== '' &&
                                        $division !== $primaryLabel
                                    ) {
                                        $secondaryParts = [$division];
                                    }
                                    $secondaryLabel = implode(' • ', array_unique(array_filter($secondaryParts)));
                                @endphp
                                <div
                                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex w-full items-center justify-between gap-3">
                                            <div class="flex flex-col">
                                                @if (!empty($party['role']))
                                                    <p
                                                       class="text-xs font-semibold uppercase tracking-wide text-white/70">
                                                        {{ $party['role'] }}</p>
                                                @endif
                                                <p class="font-medium leading-tight">
                                                    {{ $primaryLabel }}
                                                </p>
                                                @if ($secondaryLabel !== '')
                                                    <p class="text-sm text-white/80">
                                                        {{ $secondaryLabel }}
                                                    </p>
                                                @endif
                                            </div>
                                            <button wire:click='removeParty({{ $key }})'
                                                    wire:loading.attr='disabled'
                                                    wire:loading.class='animate-pulse'
                                                    class="flex h-5 w-5 cursor-pointer items-center justify-center rounded border border-white bg-white transition-colors">
                                                <x-icon name='x-mark'
                                                        class="h-4 w-4 text-blue-950" />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-data="{ isOpen: false, openedWithKeyboard: false }"
             class="relative"
             x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
            <!-- Toggle Button -->
            <button type="button"
                    x-on:click="isOpen = ! isOpen"
                    class="sm:min-w-sm inline-flex w-max items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-16 py-10 text-sm font-medium tracking-wide transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:focus-visible:outline-slate-300"
                    aria-haspopup="true"
                    x-on:keydown.space.prevent="openedWithKeyboard = true"
                    x-on:keydown.enter.prevent="openedWithKeyboard = true"
                    x-on:keydown.down.prevent="openedWithKeyboard = true"
                    x-bind:class="isOpen || openedWithKeyboard ? 'text-black dark:text-white' : 'text-slate-700 dark:text-slate-300'"
                    x-bind:aria-expanded="isOpen || openedWithKeyboard">
                <x-icon name='plus' />
            </button>

            <!-- Dropdown Menu -->
            <div x-cloak
                 x-show="isOpen || openedWithKeyboard"
                 x-transition
                 x-trap="openedWithKeyboard"
                 x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                 x-on:keydown.down.prevent="$focus.wrap().next()"
                 x-on:keydown.up.prevent="$focus.wrap().previous()"
                 class="top-26 sm:min-w-sm absolute left-0 flex w-max flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 dark:border-slate-700 dark:bg-slate-800"
                 role="menu">
                @if (auth()->user()->can('create party'))
                    <button type="button"
                            x-on:click="$dispatch('show-create-party')"
                            class="focus-visible:outline-hidden flex items-center space-x-3 border-b border-gray-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                            role="menuitem">
                        <x-icon name='user-plus'
                                size="16" />
                        <span>Create Party</span>
                    </button>
                @endif
                <button type="button"
                        x-on:click="$dispatch('show-select-party')"
                        class="focus-visible:outline-hidden flex items-center space-x-3 border-t border-gray-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                        role="menuitem">
                    <x-icon name='link'
                            size="16" />
                    <span>Link Existing Party</span>
                </button>
            </div>
        </div>
    </div>

    <div class="border-4 border-amber-500 bg-amber-100 p-4 text-sm text-amber-500">
        <svg xmlns="http://www.w3.org/2000/svg"
             fill="none"
             viewBox="0 0 24 24"
             stroke-width="1.5"
             stroke="currentColor"
             data-slot="icon"
             class="inline h-4">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z">
            </path>
        </svg>
        You can link parties from cases instead of trying to create them again. You can also create entirely new
        Parties
    </div>
</div>
