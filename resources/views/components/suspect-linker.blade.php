@props([
'suspects' => [],
'wireModel' => null,
'showCreateEvent' => 'show-create-suspect',
'showSelectEvent' => 'show-select-suspect',
'removeMethod' => 'removeSuspect'
])

<div class="flex flex-col gap-2 relative">
    <label class="text-gray-700 font-medium">Link Suspect(s) (Optional)</label>

    <div class="border-dashed border gap-4 p-4 text-gray-400 relative">
        <div class="col-span-4 text-sm text-gray-500 mb-2">
            Linked Suspects: {{ count($suspects) }}
        </div>

        <div class="flex flex-col space-y-3 mb-2">
            @foreach ($suspects as $key => $suspect)
            <div
                class="cursor-pointer p-3 rounded-lg border transition-all duration-200 bg-blue-950 text-white border-blue-950">
                <div class="flex items-center justify-between">
                    <div class="flex items-center justify-between gap-3 w-full">
                        <p class="font-medium leading-tight">
                            {{ $suspect['fname'] ?? $suspect['first_name'] ?? '' }}
                            {{ $suspect['mname'] ?? $suspect['middle_name'] ?? '' }}
                            {{ $suspect['lname'] ?? $suspect['last_name'] ?? '' }}
                        </p>
                        <button @if($wireModel) wire:click="{{ $removeMethod }}({{ $key }})" @else
                            wire:click="{{ $removeMethod }}({{ $key }})" @endif wire:loading.attr='disabled'
                            wire:loading.class='animate-pulse'
                            class="w-5 h-5 rounded border cursor-pointer flex items-center justify-center transition-colors border-white bg-white">
                            <x-icon name='x-mark' class="h-4 w-4 text-blue-950" />
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div x-data="{ isOpen: false, openedWithKeyboard: false }" class="relative"
            x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
            <!-- Toggle Button -->
            <button type="button" x-on:click="isOpen = ! isOpen"
                class="inline-flex w-max sm:min-w-sm items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-16 py-10 text-sm font-medium tracking-wide transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:focus-visible:outline-slate-300"
                aria-haspopup="true" x-on:keydown.space.prevent="openedWithKeyboard = true"
                x-on:keydown.enter.prevent="openedWithKeyboard = true"
                x-on:keydown.down.prevent="openedWithKeyboard = true"
                x-bind:class="isOpen || openedWithKeyboard ? 'text-black dark:text-white' : 'text-slate-700 dark:text-slate-300'"
                x-bind:aria-expanded="isOpen || openedWithKeyboard">
                <x-icon name='plus' />
            </button>

            <!-- Dropdown Menu -->
            <div x-cloak x-show="isOpen || openedWithKeyboard" x-transition x-trap="openedWithKeyboard"
                x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()"
                class="absolute top-26 left-0 flex w-max sm:min-w-sm flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 dark:border-slate-700 dark:bg-slate-800"
                role="menu">
                <button x-on:click="$dispatch('{{ $showCreateEvent }}')"
                    class="bg-white flex items-center space-x-3 border-b border-gray-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black focus-visible:outline-hidden dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                    role="menuitem">
                    <x-icon name='user-plus' size="16" />
                    <span>Create new Suspect</span>
                </button>
                <button x-on:click="$dispatch('{{ $showSelectEvent }}')"
                    class="bg-white flex items-center space-x-3 border-t border-gray-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black focus-visible:outline-hidden dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                    role="menuitem">
                    <x-icon name='link' size="16" />
                    <span>Link Existing Suspect</span>
                </button>
            </div>
        </div>
    </div>

    <div class="p-4 border-4 text-amber-500 bg-amber-100 border-amber-500 text-sm">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            data-slot="icon" class="h-4 inline">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z">
            </path>
        </svg>
        You can link suspects from cases instead of trying to create them again. You can also create entirely new
        Suspects
    </div>
</div>