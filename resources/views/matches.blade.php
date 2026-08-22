<x-app-layout>
    <div class="max-w-5xl mx-auto py-6 px-4 sm:px-0">
        
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Your Matches</h2>
            <p class="text-gray-500 mt-1">People who liked you back. Don't keep them waiting!</p>
        </div>

        @if($matches->isEmpty())
            <!-- Empty State -->
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-12 text-center flex flex-col items-center justify-center min-h-[50vh]">
                <span class="text-6xl text-gray-300 mb-4">💔</span>
                <h3 class="text-2xl font-bold text-gray-900">No matches yet</h3>
                <p class="text-gray-500 mt-2 max-w-sm">Keep exploring and liking profiles in the Discover tab to find your perfect match!</p>
                <a href="{{ route('discover') }}" class="mt-8 bg-indigo-600 text-white px-8 py-3 rounded-full font-bold shadow-md hover:bg-indigo-700 transition active:scale-95">
                    Start Swiping
                </a>
            </div>
        @else
            <!-- Grid Layout -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                @foreach($matches as $match)
                    @php
                        $profile = $match->partner->profile;
                        $name = $profile->display_name ?? $match->partner->username;
                        $photoUrl = ($profile && $profile->primaryPhoto)
                            ? asset('storage/' . $profile->primaryPhoto->file_path)
                            : 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=e0e7ff&color=4338ca';
                    @endphp
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 group flex flex-col">
                        
                        <!-- Profile Photo Area -->
                        <div class="aspect-[4/5] w-full relative overflow-hidden bg-gray-100">
                            <img src="{{ $photoUrl }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Gradient Overlay & Info -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 right-4 text-white">
                                <h3 class="font-extrabold text-xl leading-tight truncate">{{ $name }}</h3>
                                <p class="text-xs text-white/80 mt-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300 transform translate-y-2 group-hover:translate-y-0">
                                    Matched {{ $match->matched_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="p-3 bg-white grid grid-cols-2 gap-2 mt-auto border-t border-gray-50">
                            <!-- Tombol Chat -->
                            <a href="{{ route('messages') }}" class="flex items-center justify-center gap-1.5 bg-indigo-50 text-indigo-600 py-2 rounded-xl text-sm font-bold hover:bg-indigo-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                Chat
                            </a>
                            
                            <!-- Tombol Profile (Yang Sudah Dirapikan) -->
                            <a href="{{ route('profile.show', $match->partner->username) }}" class="flex items-center justify-center gap-1.5 bg-gray-50 text-gray-600 py-2 rounded-xl text-sm font-bold hover:bg-gray-100 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Profile
                            </a>
                        </div>
                    </div> <!-- Penutup dari pembungkus utama card -->
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>