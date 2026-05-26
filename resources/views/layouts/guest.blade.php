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
    <body class="font-sans antialiased bg-slate-950 text-slate-100 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
        <!-- Glowing background auras -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-cyan-500/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>
        
        <div class="z-10 flex flex-col items-center">
            <a href="/" class="flex items-center gap-2 group mb-6">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-r from-cyan-500 to-indigo-650 flex items-center justify-center font-black text-slate-950 text-xl shadow-[0_0_20px_rgba(6,182,212,0.4)] group-hover:scale-105 transition duration-300">
                    H
                </div>
                <span class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400 text-lg tracking-wider">HKI CHAIN</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-slate-900/60 border border-slate-800 backdrop-blur-md shadow-2xl rounded-3xl z-10">
            {{ $slot }}
        </div>
    </body>
</html>
