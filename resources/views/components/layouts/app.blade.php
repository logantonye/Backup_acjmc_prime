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

        <!-- Google Fonts -->
        <link rel="preconnect"
              href="https://fonts.googleapis.com">
        <link rel="preconnect"
              href="https://fonts.gstatic.com"
              crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
              rel="stylesheet">

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/tiptap-editor.js'])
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
