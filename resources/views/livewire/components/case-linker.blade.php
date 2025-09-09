<div x-data="{ cases: @js($cases) }"
     class="relative flex flex-col gap-2">
    <label class="font-medium text-gray-700">{{ $label }} (Optional)</label>

    <div class="relative gap-4 border border-dashed p-4 text-gray-400">
        <div class="col-span-4 mb-2 text-sm text-gray-500">
            Linked Cases: {{ count($cases) }}
        </div>

        <div class="mb-2 flex flex-col space-y-3">
            @foreach ($cases as $key => $case)
                <div
                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex w-full items-center justify-between gap-3">
                            <div>
                                <p class="font-medium leading-tight">
                                    {{ $case['court_number'] ?? 'No Court Number' }}
                                </p>
                                <p class="text-xs opacity-75">
                                    {{ $case['court_name'] ?? 'Court Name Not Set' }}
                                </p>
                                @if (isset($case['charge_number']) && $case['charge_number'])
                                    <p class="text-xs opacity-75">
                                        Charge: {{ $case['charge_number'] }}
                                    </p>
                                @endif
                            </div>
                            <button type="button"
                                    wire:click='removeCase({{ $key }})'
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

        <div x-data="{ isOpen: false, openedWithKeyboard: false }"
             class="relative"
             x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
            <!-- Toggle Button -->
            <button type="button"
                    x-on:click="$dispatch('show-select-case-{{ $eventPrefix }}')"
                    class="sm:min-w-sm inline-flex w-max items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-16 py-10 text-sm font-medium tracking-wide transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:focus-visible:outline-slate-300"
                    aria-haspopup="true"
                    x-on:keydown.space.prevent="openedWithKeyboard = true"
                    x-on:keydown.enter.prevent="openedWithKeyboard = true"
                    x-on:keydown.down.prevent="openedWithKeyboard = true"
                    x-bind:class="isOpen || openedWithKeyboard ? 'text-black dark:text-white' : 'text-slate-700 dark:text-slate-300'"
                    x-bind:aria-expanded="isOpen || openedWithKeyboard">
                <x-icon name='plus' />
            </button>
        </div>
    </div>
</div>
