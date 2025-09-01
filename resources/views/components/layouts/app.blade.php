<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ _(asset('assets/logo.png')) }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles()
</head>

<body>
    <x-layouts.notifications />
    <div class="grid lg:grid-cols-5 bg-white">
        <x-layouts.app.sidebar :title="$title ?? ''">
            {{ $slot }}
        </x-layouts.app.sidebar>
    </div>
    @livewireScripts()
    @wireUiScripts
</body>

</html>
