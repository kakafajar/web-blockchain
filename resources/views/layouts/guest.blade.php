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
    <body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-blue-50/20 to-indigo-50/30 text-slate-800 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative overflow-hidden">
        <!-- Soft background blur auras -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-blue-500/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-purple-500/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-indigo-400/5 rounded-full blur-[150px] pointer-events-none"></div>
        
        <div class="z-10 flex flex-col items-center">
            <a href="/" class="flex items-center gap-2.5 group mb-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center font-black text-white text-xl shadow-[0_4px_20px_rgba(37,99,235,0.3)] group-hover:scale-105 transition duration-300">
                    C
                </div>
                <span class="font-extrabold text-slate-900 text-xl tracking-wider font-sans group-hover:text-blue-600 transition">BLOCK<span class="text-blue-600">COPY</span>ID</span>
            </a>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-6 sm:px-8 py-8 bg-white border border-slate-200/80 shadow-xl shadow-slate-100 rounded-3xl z-10">
            {{ $slot }}
        </div>
    </body>
</html>
