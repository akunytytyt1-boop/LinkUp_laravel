<x-app-layout>
    <div class="max-w-6xl mx-auto">
        
        <!-- Litmatch Style Top Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
            <!-- Card 1 -->
            <div class="bg-[#FFF0F5] p-6 rounded-[2rem] flex flex-col items-center justify-center text-center cursor-pointer hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 bg-pink-400 rounded-full flex items-center justify-center text-white text-2xl mb-3 shadow-lg shadow-pink-200">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg">Soul Match</h3>
                <p class="text-xs text-pink-500 mt-1 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span> {{ number_format(rand(10000, 99999)) }} Online
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-[#F0FDF4] p-6 rounded-[2rem] flex flex-col items-center justify-center text-center cursor-pointer hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 bg-teal-400 rounded-full flex items-center justify-center text-white text-2xl mb-3 shadow-lg shadow-teal-200">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg">Voice Game</h3>
                <p class="text-xs text-teal-500 mt-1 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-blue-400"></span> {{ number_format(rand(10000, 99999)) }} Online
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-[#F5F3FF] p-6 rounded-[2rem] flex flex-col items-center justify-center text-center cursor-pointer hover:scale-105 transition-transform duration-300">
                <div class="w-16 h-16 bg-purple-400 rounded-full flex items-center justify-center text-white text-2xl mb-3 shadow-lg shadow-purple-200">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path></svg>
                </div>
                <h3 class="font-bold text-gray-900 text-lg">Party Match</h3>
                <p class="text-xs text-purple-500 mt-1 font-medium flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-red-400"></span> {{ number_format(rand(10000, 99999)) }} Online
                </p>
            </div>
        </div>

        <!-- Global Match Section -->
        <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-2xl shadow-sm border border-gray-50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-500">🪐</div>
                <div>
                    <h2 class="font-bold text-gray-900 text-lg">Pertandingan Global ></h2>
                    <p class="text-xs text-gray-500">Temui Teman di seluruh dunia online</p>
                </div>
            </div>
            <div class="bg-purple-50 text-purple-600 px-4 py-1.5 rounded-full text-xs font-bold">Domestik ⇌</div>
        </div>

        <!-- Recommended Users Grid (Desktop Adapted) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($suggestedUsers as $suggested)
                @php
                    $sName = $suggested->profile->display_name ?? $suggested->username;
                    $sPhoto = ($suggested->profile && $suggested->profile->primaryPhoto) 
                        ? asset('storage/' . $suggested->profile->primaryPhoto->file_path) 
                        : 'https://ui-avatars.com/api/?name='.urlencode($sName).'&background=f3e8ff&color=9333ea';
                @endphp
                <a href="{{ route('profile.show', $suggested->username) }}" class="bg-white p-4 rounded-3xl flex items-center gap-4 hover:bg-gray-50 transition border border-gray-50 shadow-sm cursor-pointer group">
                    <div class="relative">
                        <img src="{{ $sPhoto }}" class="w-16 h-16 rounded-full object-cover">
                        <div class="absolute bottom-0 right-0 w-4 h-4 bg-blue-400 border-2 border-white rounded-full"></div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-sm">🇮🇩</span>
                            <h4 class="font-bold text-gray-900 truncate">{{ $sName }}</h4>
                            <span class="bg-pink-100 text-pink-500 text-[10px] font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                                ♀ {{ $suggested->profile->age ?? 20 }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 truncate mt-1">{{ $suggested->profile->bio ?? 'Let\'s be friends!' }}</p>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</x-app-layout>