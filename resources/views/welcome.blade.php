<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LinkUp - Meet Your Match</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,800,900&display=swap" rel="stylesheet" />
    <!-- Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-white font-sans text-gray-900">
    
    <!-- Navbar -->
    <nav class="absolute top-0 w-full p-6 flex justify-between items-center z-50">
        <div class="text-3xl font-extrabold text-indigo-600 tracking-tighter">
            LinkUp<span class="text-pink-500">.</span>
        </div>
        @if (Route::has('login'))
            <div class="flex gap-4">
                @auth
                    <a href="{{ url('/discover') }}" class="font-bold text-gray-700 hover:text-indigo-600 transition">Go to App</a>
                @else
                    <a href="{{ route('login') }}" class="font-bold text-gray-700 hover:text-indigo-600 transition py-2">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full font-bold shadow-md hover:bg-indigo-700 transition">Sign Up</a>
                    @endif
                @endauth
            </div>
        @endif
    </nav>

    <!-- Hero Section -->
    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">
        
        <!-- Abstract Background -->
        <div class="absolute inset-0 bg-slate-50">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute top-0 right-1/4 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-32 left-1/2 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto mt-16">
            <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight mb-6">
                Swipe Right on <br> 
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-500">
                    Meaningful Connections.
                </span>
            </h1>
            <p class="mt-4 text-xl sm:text-2xl text-gray-500 max-w-2xl mx-auto mb-10 font-medium">
                Ditch the endless scrolling. Join LinkUp to meet people who share your vibe, interests, and passions.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-indigo-600 to-pink-500 text-white rounded-full font-extrabold text-lg shadow-xl shadow-pink-500/30 hover:scale-105 transition-transform">
                    Create an Account
                </a>
            </div>
            
            <div class="mt-12 text-sm text-gray-400 font-medium">
                Trusted by students and young professionals.
            </div>
        </div>
    </div>

</body>
</html>