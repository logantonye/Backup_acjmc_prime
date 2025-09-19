<div x-data="{ convicts: @js($convicts) }"
     class="relative flex flex-col gap-2">
    <label class="font-medium text-gray-700">Link Convict(s) (Optional)</label>

    <div class="relative gap-4 border border-dashed p-4 text-gray-400">
        <div class="col-span-4 mb-2 text-sm text-gray-500">
            Linked Convicts: {{ count($convicts) }}
        </div>

        <div class="mb-2 flex flex-col space-y-3">
            @foreach ($convicts as $key => $convict)
                <div
                     class="cursor-pointer rounded-lg border border-blue-950 bg-blue-950 p-3 text-white transition-all duration-200">
                    <div class="flex items-center justify-between">
                        <div class="flex w-full items-center justify-between gap-3">
                            <div>
                                <p class="font-medium leading-tight">
                                    {{ $convict['fname'] }} {{ $convict['mname'] }} {{ $convict['lname'] }}
                                </p>
                                @if (isset($convict['status']) && $convict['status'])
                                    <p class="text-xs opacity-75">
                                        Status: {{ $convict['status']['name'] }}
                                    </p>
                                @endif
                                @if (isset($convict['category']) && $convict['category'])
                                    <p class="text-xs opacity-75">
                                        Category: {{ $convict['category']['name'] }}
                                    </p>
                                @endif
                            </div>
                            <button wire:click='removeConvict({{ $key }})'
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
                {{-- @if (auth()->user()->can('create convict'))
                    <button x-on:click="$dispatch('show-create-convict')"
                            class="focus-visible:outline-hidden flex items-center space-x-3 border-b border-gray-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                            role="menuitem">
                        <x-icon name='user-plus'
                                size="16" />
                        <span>Create new Convict</span>
                    </button>
                @endif --}}
                <button x-on:click="$dispatch('show-select-convict')"
                        class="focus-visible:outline-hidden flex items-center space-x-3 border-t border-gray-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                        role="menuitem">
                    <x-icon name='link'
                            size="16" />
                    <span>Link Existing Convict</span>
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
        You can link convicts. You can also create entirely new
        Convicts
    </div>
</div>
