<div
    class="lg:border-r-4 border-gray-300 fixed lg:sticky w-full top-0 h-screen overflow-y-auto overflow-x-hidden bg-white block z-50 transition-all -left-full">
    <div class="md:p-6 p-4">
        <div class="text-lg flex gap-3 items-center"><img src="/assets/logo-12b37dc5.png" alt="" class="h-10">
            <div class="border h-10 border-blue-950"></div>
            <p class="text-sm leading-5 text-blue-950 font-semibold">Rivers State <br> ACJMC</p>
        </div>
    </div>
    <div class="absolute h-full p-4 pt-6 bg-blue-950 top-0 right-0 text-white lg:hidden"><svg
            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            aria-hidden="true" data-slot="icon" class="h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="m18.75 4.5-7.5 7.5 7.5 7.5m-6-15L5.25 12l7.5 7.5">
            </path>
        </svg></div>
    <ul class="md:p-6 p-4 flex flex-col gap-2 font-medium">
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('dashboard'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('dashboard') }}"><svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z">
                    </path>
                </svg> Overview</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('messages'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('messages') }}"><svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155">
                    </path>
                </svg> Messages</a></li>
        <li x-data class="flex flex-col gap-2 cursor-pointer">
            <span x-on:click="$dispatch('show-notification')"
                class="p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative"><svg
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0">
                    </path>
                </svg> Notifications
            </span>
        </li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('search'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('search') }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                    class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                    </path>
                </svg> Search</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('complaints'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('complaints') }}"><svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z">
                    </path>
                </svg> Complaints</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('transferred'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('transferred') }}"><svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z">
                    </path>
                </svg> Transferred Cases</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('suspects'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('suspects') }}"><svg xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z">
                    </path>
                </svg> Suspects</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('reports'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('reports') }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                    class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.666 3.888A2.25 2.25 0 0 0 13.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 0 1-.75.75H9a.75.75 0 0 1-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 0 1 1.927-.184">
                    </path>
                </svg> Reports</a></li>
        <li class="flex flex-col gap-2"><a class="@if (request()->routeIs('history'))
                    p-4 border-l-4 text-blue-950 border-blue-950 flex items-center gap-3 relative
                @else
                    p-4 border-l-4 text-gray-500 border-transparent flex items-center gap-3 relative
                @endif" wire:navigate href="{{ route('history') }}"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                    class="h-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                </svg> History</a></li>
    </ul>
</div>
<div class="lg:col-span-4 lg:h-screen lg:overflow-y-auto overflow-x-hidden bg-gray-50 flex flex-col">
    <div
        class="w-full p-4 md:p-6 border-b-4 border-gray-300 flex justify-between items-center bg-white sticky top-0 z-40">
        <div class="flex gap-4 items-center"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                class="h-6 cursor-pointer lg:hidden">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5">
                </path>
            </svg>
            @isset($title)
            <h3 class="font-semibold flex gap-4"><a wire:navigate href="{{ route('dashboard') }}">{{ $title }}</a></h3>
            @endisset
        </div>
        <ul x-data="{ isOpen: false, openedWithKeyboard: false }" class="flex gap-4 md:gap-8 items-center ml-auto">
            <li class="relative flex justify-center"><button x-on:click="$dispatch('show-notification')"
                    class="md:h-10 aspect-square md:border border-gray-200 rounded-full md:hidden flex justify-center items-center relative"><svg
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6 text-rose-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0">
                        </path>
                    </svg>
                </button>
                <button x-on:click="$dispatch('show-notification')"
                    class="md:h-10 aspect-square md:border border-gray-200 rounded-full hidden md:flex justify-center items-center relative"><svg
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6 text-rose-500">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0">
                        </path>
                    </svg>
                </button>
            </li>
            <li x-data="{ isOpen: false, openedWithKeyboard: false }" class="relative"
                x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
                <button x-on:click="isOpen = ! isOpen" class="flex gap-2 md:pr-4 items-center cursor-pointer"
                    type="button" aria-haspopup="menu" aria-expanded="false">
                    <div
                        class="h-10 aspect-square rounded-full bg-blue-950 text-blue-200 flex justify-center items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z">
                            </path>
                        </svg>
                    </div>
                    <div class="flex-col hidden md:flex">
                        <h4 class="font-semibold text-sm">
                            {{ auth()->user()->profile->fullName() }}
                        </h4>
                        {{-- <p class="text-xs">{{ auth()->user()->role }}</p> --}}
                    </div><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-4 ml-2 hidden md:block">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5">
                        </path>
                    </svg>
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
    @if (auth()->user()->can('transfer complaints'))
    <livewire:app.complaints.transfer />
    @endif
    <livewire:app.notifications />
    {{ $slot }}
    <div x-data="{ suspect: false, suspectSelect: false, report: false }"
        x-on:show-create-suspect.window="suspect = true" x-on:show-select-suspect.window="suspectSelect = true"
        x-on:show-create-report.window="report = true">
        @if (auth()->user()->can('create suspect'))
        <div x-cloak x-show="suspect" x-transition.opacity.duration.200ms x-trap.inert.noscroll="suspect"
            x-on:keydown.esc.window="suspect = false" x-on:click.self="suspect = false"
            x-on:new_suspect_added.window="suspect = false"
            class="fixed inset-0 z-60 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspect />
        </div>
        @endif
        @if (auth()->user()->can('view suspects'))
        <div x-cloak x-show="suspectSelect" x-transition.opacity.duration.200ms x-trap.inert.noscroll="suspectSelect"
            x-on:keydown.esc.window="suspectSelect = false" x-on:click.self="suspectSelect = false"
            class="fixed inset-0 z-60 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspects />
        </div>
        @endif
        <div x-cloak x-show="report" x-transition.opacity.duration.200ms x-trap.inert.noscroll="report"
            x-on:keydown.esc.window="report = false" x-on:click.self="report = false"
            x-on:report-created.window="report = false"
            class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.reports.create />
        </div>
    </div>