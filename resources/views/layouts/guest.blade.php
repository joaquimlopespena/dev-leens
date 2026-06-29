<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-[#2d3445] px-4 py-10 text-white sm:px-6 lg:px-8">
            <div class="mx-auto flex min-h-screen w-full max-w-2xl items-center justify-center">
                <div class="w-full max-w-xl rounded-[2rem] bg-[#31384a] px-6 py-8 shadow-2xl shadow-slate-950/30 sm:px-10 sm:py-10">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
