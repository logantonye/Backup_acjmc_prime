<nav class="z-5 fixed top-0 w-full text-zinc-700 shadow">
    <div class="hidden bg-blue-950 py-2 text-sm text-white md:block">
        <div class="mw flex items-center justify-between">
            <p class="">An official website of the Rivers State Administration of Criminal Justice Monitoring
                Council
            </p>
            <ul class="flex items-center gap-6 font-semibold">
                {{-- <li><a class=""
                       wire:navigate
                       href="/">Search Records</a></li> --}}
                <li><a class=""
                       wire:navigate
                       href="{{ route('members') }}">Members</a></li>
                <li><a class=""
                       wire:navigate
                       href="{{ route('login') }}">Sign-in</a></li>
            </ul>
        </div>
    </div>
    <div x-data="{ isOpen: false }"
         class="flex flex-col bg-white">
        <div class="mw flex w-full items-center justify-between px-4 py-2 md:px-0 md:py-4"><a
               class="flex items-center gap-3 text-lg"
               wire:navigate
               href="/"><img src="{{ asset('assets/logo.png') }}"
                     alt=""
                     class="h-10">
                <div class="h-10 border border-blue-950"></div>
                <p class="text-sm font-semibold leading-5 text-blue-950">Rivers State <br>ACJMC</p>
            </a>
            <ul class="hidden items-center gap-6 md:flex">
                <li><a class=""
                       wire:navigate
                       href="{{ route('welcome') }}">Home</a></li>
                <li><a class=""
                       wire:navigate
                       href="{{ route('about') }}">About</a></li>
                <li><a class=""
                       wire:navigate
                       href="{{ route('practices') }}">Our Practices</a></li>
                <li><a class=""
                       wire:navigate
                       href="{{ route('blog') }}">Blog</a></li>
                <li><a class=""
                       wire:navigate
                       href="{{ route('contact') }}">Contact</a></li>
                <li><a class="bg-blue-950 px-6 py-1.5 font-medium text-white"
                       wire:navigate
                       href="{{ route('report') }}">Report</a>
                </li>
            </ul>
            <button x-on:click="isOpen = !isOpen"
                    class="md:hidden">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M3 6.75A.75.75 0 0 1 3.75 6h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6.75ZM3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Zm0 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        <ul x-cloak
            x-show="isOpen"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="flex max-h-[65vh] w-full flex-col overflow-hidden bg-blue-50">
            <li><a class="block w-full border-b border-gray-300 p-4"
                   wire:navigate
                   href="{{ route('welcome') }}">Home</a></li>
            <li><a class="block w-full border-b border-gray-300 p-4"
                   wire:navigate
                   href="{{ route('about') }}">About</a></li>
            <li><a class="block w-full border-b border-gray-300 p-4"
                   wire:navigate
                   href="{{ route('practices') }}">Our Practices</a>
            </li>
            <li><a class="block w-full border-b border-gray-300 p-4"
                   wire:navigate
                   href="{{ route('blog') }}">Blog</a></li>
            <li><a class="block w-full border-b border-gray-300 p-4"
                   wire:navigate
                   href="{{ route('contact') }}">Contact</a></li>
            <li class="w-full p-4"><a class="block w-full bg-blue-950 px-6 py-2 text-center font-medium text-white"
                   wire:navigate
                   href="{{ route('report') }}">Report</a></li>
            <li class="">
                <ul class="flex justify-between gap-6 border-t border-gray-300 p-4 text-sm font-semibold">
                    <li><a class=""
                           wire:navigate
                           href="{{ route('members') }}">Members</a></li>
                    <li><a class=""
                           wire:navigate
                           href="/">Search Records</a></li>
                    <li><a class=""
                           wire:navigate
                           href="{{ route('login') }}">Sign-in</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
