<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LinkUp') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased selection:bg-pink-500 selection:text-white">
        
        <!-- Background Gradient ala Dating App -->
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 relative overflow-hidden">
            
            <!-- Dekorasi Latar Belakang (Circles) -->
            <div class="absolute top-[-10%] left-[-10%] w-96 h-96 bg-white opacity-10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-96 h-96 bg-pink-300 opacity-20 rounded-full blur-3xl"></div>

            <!-- Logo -->
            <div class="relative z-10 mb-8 mt-10 sm:mt-0 text-center">
                <a href="/" class="text-5xl font-extrabold text-white tracking-tighter drop-shadow-lg">
                    LinkUp<span class="text-pink-300">.</span>
                </a>
                <p class="text-white/80 mt-2 font-medium">Find your vibe. Meet your match.</p>
            </div>

            <!-- Card Form (Glassmorphism) -->
            <div class="w-full sm:max-w-md px-8 py-10 bg-white/95 backdrop-blur-xl shadow-2xl overflow-hidden sm:rounded-[2.5rem] relative z-10">
                {{ $slot }}
            </div>
            
        </div>
    </body>
</html>