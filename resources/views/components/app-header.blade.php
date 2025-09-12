@props([
    'title' => null,
])

<div x-data="{ mobileNav: false }"
     class="sticky top-0 z-40 flex w-full items-center justify-between border-b-4 border-gray-300 bg-white p-4 md:p-6">
    <div class="flex items-center gap-4">
        <x-icon x-on:click="mobileNav = true"
                name="bars-3"
                class="h-6 cursor-pointer lg:hidden" />

        @if ($title)
            <h3 class="flex gap-4 font-semibold">
                <a wire:navigate
                   href="{{ route('dashboard') }}">{{ $title }}</a>
            </h3>
        @endif
    </div>

    <ul x-data="{ isOpen: false, openedWithKeyboard: false }"
        class="ml-auto flex items-center gap-4 md:gap-8">
        <!-- Mobile notification button -->
        <li class="relative flex justify-center">
            <button x-on:click="$dispatch('show-notification')"
                    class="relative flex aspect-square items-center justify-center rounded-full border-gray-200 md:hidden md:h-10 md:border">
                <x-icon name="bell"
                        class="h-6 text-rose-500" />
                {{-- --}}
            </button>

            <!-- Desktop notification button -->
            <button x-on:click="$dispatch('show-notification')"
                    class="relative hidden aspect-square items-center justify-center rounded-full border-gray-200 md:flex md:h-10 md:border">
                <x-icon name="bell"
                        class="h-6 text-rose-500" />
            </button>
        </li>

        <!-- User dropdown -->
        <li x-data="{ isOpen: false, openedWithKeyboard: false }"
            class="relative"
            x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
            <button x-on:click="isOpen = ! isOpen"
                    class="flex cursor-pointer items-center gap-2 md:pr-4"
                    type="button"
                    aria-haspopup="menu"
                    aria-expanded="false">
                <div class="flex aspect-square h-10 items-center justify-center rounded-full bg-blue-950 text-blue-200">
                    <x-icon name="user"
                            class="h-6" />
                </div>

                <div class="hidden flex-col md:flex">
                    <h4 class="text-sm font-semibold">
                        {{ auth()->user()->profile->fullName() }}
                    </h4>
                </div>

                <x-icon name="chevron-down"
                        class="ml-2 hidden h-4 md:block" />
            </button>

            <!-- Dropdown Menu -->
            <div x-cloak
                 x-show="isOpen || openedWithKeyboard"
                 x-transition
                 x-trap="openedWithKeyboard"
                 x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                 x-on:keydown.down.prevent="$focus.wrap().next()"
                 x-on:keydown.up.prevent="$focus.wrap().previous()"
                 class="absolute right-0 top-16 flex w-max flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 sm:min-w-52 dark:border-slate-700 dark:bg-slate-800"
                 role="menu">
                <button wire:navigate
                        href="{{ route('profile') }}"
                        class="focus-visible:outline-hidden flex items-center space-x-3 border-b border-gray-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                        role="menuitem">
                    <x-icon name='user'
                            size="16" />
                    <span>Profile</span>
                </button>

                <livewire:app.action.logout />
            </div>
        </li>
    </ul>
</div>
