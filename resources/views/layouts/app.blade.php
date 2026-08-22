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
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-sans antialiased bg-[#FAFAFA] text-gray-900">
    <div class="flex h-screen overflow-hidden">

        <!-- 🔴 SIDEBAR (Desktop) 🔴 -->
        <aside class="hidden md:flex flex-col w-64 bg-white border-r border-gray-100 shadow-sm z-20">
            <!-- Logo -->
            <div class="h-20 flex items-center px-8 border-b border-gray-50">
                <a href="/" class="text-2xl font-extrabold text-gray-900 tracking-tight flex items-center gap-2">
                    <div class="w-8 h-8 bg-gradient-to-tr from-purple-600 to-pink-500 rounded-xl flex items-center justify-center text-white text-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                    </div>
                    LinkUp
                </a>
            </div>

            <!-- Nav Links -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
                <a href="{{ route('home') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl {{ request()->routeIs('home') ? 'bg-purple-50 text-purple-600 font-bold' : 'text-gray-500 hover:bg-gray-50 font-medium' }} transition-colors">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('home') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Home
                </a>
                
                <a href="{{ route('discover') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl {{ request()->routeIs('discover') ? 'bg-purple-50 text-purple-600 font-bold' : 'text-gray-500 hover:bg-gray-50 font-medium' }} transition-colors">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('discover') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    Planet
                </a>

                <a href="{{ route('feed') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl {{ request()->routeIs('feed') ? 'bg-purple-50 text-purple-600 font-bold' : 'text-gray-500 hover:bg-gray-50 font-medium' }} transition-colors">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('feed') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Feed
                </a>

                <a href="{{ route('messages') }}" class="flex items-center gap-4 px-4 py-3 rounded-2xl {{ request()->routeIs('messages') ? 'bg-purple-50 text-purple-600 font-bold' : 'text-gray-500 hover:bg-gray-50 font-medium' }} transition-colors">
                    <svg class="w-6 h-6" fill="{{ request()->routeIs('messages') ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    Chat
                </a>
            </nav>

            <!-- Profil Mini & Logout -->
            <div class="p-4 border-t border-gray-50">
                <a href="{{ route('profile.show', Auth::user()->username) }}" class="flex items-center gap-3 px-4 py-2 rounded-2xl hover:bg-gray-50 transition">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 font-bold">
                        {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                    </div>
                    <div class="flex-1 truncate">
                        <p class="text-sm font-bold text-gray-900">{{ Auth::user()->username }}</p>
                        <p class="text-xs text-gray-400">View Profile</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 rounded-2xl text-red-500 hover:bg-red-50 transition font-medium text-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- 🔴 MAIN CONTENT 🔴 -->
        <main class="flex-1 relative overflow-y-auto bg-[#FAFAFA]">
            <!-- Topbar (Notifikasi) -->
            <header class="sticky top-0 z-10 bg-white/80 backdrop-blur-md border-b border-gray-100 px-6 h-16 flex items-center justify-between md:justify-end">
                <!-- Mobile Logo -->
                <div class="md:hidden font-extrabold text-xl text-gray-900">LinkUp</div>
                
                <a href="{{ route('notifications') }}" class="relative p-2 text-gray-400 hover:text-purple-600 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"></path></svg>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 border-2 border-white rounded-full"></span>
                    @endif
                </a>
            </header>

            <div class="p-4 sm:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>