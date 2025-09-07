@props([
'title' => null
])

<div class="w-full p-4 md:p-6 border-b-4 border-gray-300 flex justify-between items-center bg-white sticky top-0 z-40">
    <div class="flex gap-4 items-center">
        <x-icon name="bars-3" class="h-6 cursor-pointer lg:hidden" />

        @if($title)
        <h3 class="font-semibold flex gap-4">
            <a wire:navigate href="{{ route('dashboard') }}">{{ $title }}</a>
        </h3>
        @endif
    </div>

    <ul x-data="{ isOpen: false, openedWithKeyboard: false }" class="flex gap-4 md:gap-8 items-center ml-auto">
        <!-- Mobile notification button -->
        <li class="relative flex justify-center">
            <button x-on:click="$dispatch('show-notification')"
                class="md:h-10 aspect-square md:border border-gray-200 rounded-full md:hidden flex justify-center items-center relative">
                <x-icon name="bell" class="h-6 text-rose-500" />
                {{-- --}}
            </button>

            <!-- Desktop notification button -->
            <button x-on:click="$dispatch('show-notification')"
                class="md:h-10 aspect-square md:border border-gray-200 rounded-full hidden md:flex justify-center items-center relative">
                <x-icon name="bell" class="h-6 text-rose-500" />
            </button>
        </li>

        <!-- User dropdown -->
        <li x-data="{ isOpen: false, openedWithKeyboard: false }" class="relative"
            x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
            <button x-on:click="isOpen = ! isOpen" class="flex gap-2 md:pr-4 items-center cursor-pointer" type="button"
                aria-haspopup="menu" aria-expanded="false">
                <div class="h-10 aspect-square rounded-full bg-blue-950 text-blue-200 flex justify-center items-center">
                    <x-icon name="user" class="h-6" />
                </div>

                <div class="flex-col hidden md:flex">
                    <h4 class="font-semibold text-sm">
                        {{ auth()->user()->profile->fullName() }}
                    </h4>
                </div>

                <x-icon name="chevron-down" class="h-4 ml-2 hidden md:block" />
            </button>

            <!-- Dropdown Menu -->
            <div x-cloak x-show="isOpen || openedWithKeyboard" x-transition x-trap="openedWithKeyboard"
                x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                x-on:keydown.down.prevent="$focus.wrap().next()" x-on:keydown.up.prevent="$focus.wrap().previous()"
                class="absolute top-16 right-0 flex w-max sm:min-w-52 flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 dark:border-slate-700 dark:bg-slate-800"
                role="menu">
                <button wire:navigate href="{{ route('profile') }}"
                    class="bg-white flex items-center space-x-3 border-b border-gray-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black focus-visible:outline-hidden dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                    role="menuitem">
                    <x-icon name='user' size="16" />
                    <span>Profile</span>
                </button>

                <livewire:app.action.logout />
            </div>
        </li>
    </ul>
</div>