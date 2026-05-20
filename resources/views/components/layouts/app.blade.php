<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon"/>

    <!-- Material Icons Link -->
    <link
        href="https://fonts.googleapis.com/icon?family=Material+Icons"
        rel="stylesheet"
    />

    <!-- Font Awesome Link -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"
        integrity="sha512-HK5fgLBL+xu6dm/Ii3z4xhlSUyZgTT9tuc/hSrtw6uzJOvgRr2a9jyxxT1ely+B+xFAmJKVSTbpM/CuL7qxO8w=="
        crossorigin="anonymous"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen font-sans antialiased bg-base-200">

<x-mary-nav stick>
    <x-slot:brand>
        <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white">TorchCraft</span>
    </x-slot:brand>

    <x-slot:actions class="gap-0!">
        <x-mary-button label="Home" icon="fas.home" link="{{ route('index') }}" class="btn-ghost btn-sm" responsive />
        <x-mary-button label="Survival" icon="fas.tree" link="{{ route('survival') }}" class="btn-ghost btn-sm" responsive />
        <x-mary-button label="SkyBlock" icon="fas.cloud" link="{{ route('skyblock') }}" class="btn-ghost btn-sm" responsive />
        <x-mary-button label="Creative" icon="fas.cubes" link="{{ route('creative') }}" class="btn-ghost btn-sm" responsive />
        <x-mary-button label="Hardcore" icon="fas.shield-halved" link="{{ route('hardcore') }}" class="btn-ghost btn-sm" responsive />
        <x-mary-theme-toggle class="btn btn-circle btn-ghost" />
    </x-slot:actions>
</x-mary-nav>

<x-mary-main with-nav>
    <x-slot:content>
        <x-scroll-to-top />

        {{ $slot }}
    </x-slot:content>

    <x-slot:footer>
        <div class="pt-16 text-center text-sm text-black dark:text-white/70">
            Copyright © ChimpGamer {{ now()->year }}
        </div>
    </x-slot:footer>
</x-mary-main>

</body>
</html>
