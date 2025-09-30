<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
      data-theme="light">

    <head>
        <meta charset="utf-8">
        <meta name="viewport"
              content="width=device-width, initial-scale=1">
        <meta name="csrf-token"
              content="{{ csrf_token() }}">

        <title>{{ config('app.name') }}</title>

        <!-- Favicon -->
        <link rel="icon"
              type="image/png"
              href="{{ asset('assets/logo.png') }}">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles()
    </head>

    <body>
        <div x-data="{
            mobileNav: window.innerWidth >= 1024,
            init() {
                this.handleResize();
                window.addEventListener('resize', this.handleResize.bind(this), { passive: true });
            },
            handleResize() {
                this.mobileNav = window.innerWidth >= 1024;
            }
        }"
             class="grid bg-white lg:grid-cols-5">
            <x-dialog />
            <x-notifications />
            <x-layouts.app.sidebar :title="$title ?? ''">
                {{ $slot }}
            </x-layouts.app.sidebar>
        </div>
        @livewireScripts()
        @wireUiScripts
    </body>

</html>
