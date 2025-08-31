<nav class="z-50 fixed top-0 text-zinc-700 shadow w-full">
    <div class="bg-blue-950 text-white py-2 text-sm hidden md:block">
        <div class="mw flex items-center justify-between">
            <p class="">An official website of the Rivers State Administration of Criminal Justice Monitoring Council
            </p>
            <ul class="font-semibold flex items-center gap-6">
                <li><a class="" wire:navigate href="/">Search Records</a></li>
                <li><a class="" wire:navigate href="{{ route('members') }}">Members</a></li>
                <li><a class="" wire:navigate href="{{ route('login') }}">Sign-in</a></li>
            </ul>
        </div>
    </div>
    <div class="bg-white flex flex-col ">
        <div class="mw flex items-center justify-between py-2 md:py-4 px-4 md:px-0 w-full"><a
                class="text-lg flex gap-3 items-center" wire:navigate href="/"><img src="{{ asset('assets/logo.png') }}"
                    alt="" class="h-10">
                <div class="border h-10 border-blue-950"></div>
                <p class="text-sm leading-5 text-blue-950 font-semibold">Rivers State <br>ACJMC</p>
            </a>
            <ul class="md:flex items-center gap-6 hidden">
                <li><a class="" wire:navigate href="{{ route('welcome') }}">Home</a></li>
                <li><a class="" wire:navigate href="{{ route('about') }}">About</a></li>
                <li><a class="" wire:navigate href="{{ route('practices') }}">Our Practices</a></li>
                <li><a class="" wire:navigate href="/">Blog</a></li>
                <li><a class="" wire:navigate href="{{ route('contact') }}">Contact</a></li>
                <li><a class="px-6  py-1.5 bg-blue-950 text-white font-medium" wire:navigate
                        href="{{ route('report') }}">Report</a>
                </li>
            </ul><button class="md:hidden"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                    <path fill-rule="evenodd"
                        d="M3 6.75A.75.75 0 0 1 3.75 6h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 6.75ZM3 12a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 12Zm0 5.25a.75.75 0 0 1 .75-.75h16.5a.75.75 0 0 1 0 1.5H3.75a.75.75 0 0 1-.75-.75Z"
                        clip-rule="evenodd"></path>
                </svg></button>
        </div>
        <ul class="h-0 w-full bg-blue-50 flex flex-col overflow-hidden">
            <li><a class="p-4 border-b block w-full" wire:navigate href="{{ route('welcome') }}">Home</a></li>
            <li><a class="p-4 border-b block w-full" wire:navigate href="{{ route('about') }}">About</a></li>
            <li><a class="p-4 border-b block w-full" wire:navigate href="{{ route('practices') }}">Our Practices</a>
            </li>
            <li><a class="p-4 border-b block w-full" wire:navigate href="/">Blog</a></li>
            <li><a class="p-4 border-b block w-full" wire:navigate href="{{ route('contact') }}">Contact</a></li>
            <li class="p-4 w-full"><a class="px-6  py-2 text-center bg-blue-950 text-white font-medium w-full block"
                    wire:navigate href="{{ route('report') }}">Report</a></li>
            <li class="">
                <ul class="font-semibold text-sm flex justify-between gap-6 p-4 border-t">
                    <li><a class="" wire:navigate href="{{ route('members') }}">Members</a></li>
                    <li><a class="" wire:navigate href="/">Search Records</a></li>
                    <li><a class="" wire:navigate href="{{ route('login') }}">Sign-in</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
