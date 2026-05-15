<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Sport Partner') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#0a0a0a] text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
            <div class="absolute inset-0 pointer-events-none" style="background: radial-gradient(circle at 50% 0%, rgba(77,163,255,0.15), transparent 60%);"></div>
            <div class="relative z-10">
                <a href="/" class="text-2xl font-bold tracking-widest">
                    SPORT <span class="text-[#4da3ff]">PARTNER</span>
                </a>
            </div>
            <div class="relative z-10 w-full sm:max-w-md mt-6 px-6 py-6 bg-[#111] border border-[#222] rounded-2xl shadow-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
