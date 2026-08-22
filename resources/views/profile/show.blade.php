<x-app-layout>
    <div class="max-w-4xl mx-auto pb-10">
        
        <!-- Header Image & Avatar -->
        <div class="relative rounded-[2rem] overflow-hidden bg-white shadow-sm border border-gray-50 mb-8">
            <div class="h-48 bg-gradient-to-r from-yellow-400 via-orange-400 to-pink-500 relative">
                <div class="absolute top-4 left-4 bg-black/30 backdrop-blur-md text-white text-xs font-bold px-3 py-1.5 rounded-full flex items-center gap-1">
                    💎 1+
                </div>
            </div>
            
            <div class="px-6 sm:px-10 pb-8 relative">
                <div class="flex justify-between items-end -mt-16 mb-4">
                    @php
                        $profile = $user->profile;
                        $name = $profile->display_name ?? $user->username;
                        $photoUrl = ($profile && $profile->primaryPhoto)
                            ? asset('storage/' . $profile->primaryPhoto->file_path)
                            : 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=f3e8ff&color=9333ea';
                    @endphp
                    <div class="relative">
                        <img src="{{ $photoUrl }}" class="w-32 h-32 rounded-full border-4 border-white object-cover shadow-md bg-white">
                        <div class="absolute -top-2 -left-2 bg-yellow-400 text-white text-[10px] font-extrabold px-2 py-0.5 rounded-full transform -rotate-12">NEW</div>
                    </div>
                    
                    @if(Auth::id() !== $user->id)
                        <!-- Jika ini profil orang lain, tampilkan tombol Chat -->
                        <div class="flex gap-2">
                            <button class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-600 hover:bg-gray-200 transition">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path></svg>
                            </button>
                            <a href="{{ route('messages') }}" class="bg-purple-600 text-white px-6 py-2.5 rounded-full font-bold shadow-md hover:bg-purple-700 transition flex items-center gap-2">
                                Chat
                            </a>
                        </div>
                    @else
                        <!-- Jika ini profil milik sendiri, tampilkan tombol Edit -->
                        <div class="flex gap-2">
                            <a href="{{ route('profile.edit') }}" class="bg-white border-2 border-gray-100 text-gray-700 px-6 py-2.5 rounded-full font-bold shadow-sm hover:bg-gray-50 hover:border-gray-200 transition flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Edit Profile
                            </a>
                        </div>
                    @endif
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-xl">🇮🇩</span>
                        <h1 class="text-2xl font-extrabold text-gray-900">{{ $name }}</h1>
                        <span class="bg-blue-50 text-blue-500 text-xs font-bold px-2 py-0.5 rounded-full">♂ {{ $profile->age ?? 21 }}</span>
                    </div>
                    <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                        lit ID: {{ $user->id }}007{{ rand(100,999) }} <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                    </p>
                    
                    <p class="text-gray-800 text-lg font-medium mt-4">{{ $profile->bio ?? 'Belum ada bio.' }}</p>
                    <p class="text-xs text-gray-400 mt-2 flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Bergabung {{ $user->created_at->translatedFormat('F Y') }}
                    </p>
                </div>

                <!-- Tags / Interests (Gaya Litmatch) -->
                <div class="flex flex-wrap gap-2 mt-6">
                    <span class="border border-gray-200 text-gray-500 px-4 py-1.5 rounded-full text-sm font-medium">Kesepian</span>
                    <span class="border border-gray-200 text-gray-500 px-4 py-1.5 rounded-full text-sm font-medium">Tidak merokok</span>
                    <span class="border border-gray-200 text-gray-500 px-4 py-1.5 rounded-full text-sm font-medium">Suka begadang</span>
                    <span class="border border-gray-200 text-gray-500 px-4 py-1.5 rounded-full text-sm font-medium">Cari yang serius</span>
                    @foreach($user->interests as $interest)
                        <span class="border border-gray-200 text-gray-500 px-4 py-1.5 rounded-full text-sm font-medium">{{ $interest->name }}</span>
                    @endforeach
                </div>

                <!-- Stats Bar -->
                <div class="flex gap-6 mt-8 pt-6 border-t border-gray-50 text-sm font-bold text-gray-900">
                    <div>0 <span class="text-gray-400 font-normal">Mengikuti</span></div>
                    <div>0 <span class="text-gray-400 font-normal">Pengikut</span></div>
                    <div>110 <span class="text-gray-400 font-normal">dikunjungi</span></div>
                </div>
            </div>
        </div>

        <!-- Posts (Gaya Litmatch Grid) -->
        @if($user->posts->isNotEmpty())
            <div>
                <h3 class="text-sm font-bold text-gray-400 mb-4">{{ $user->posts->first()->created_at->diffForHumans() }}</h3>
                @foreach($user->posts as $post)
                    <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-50 mb-6">
                        <p class="text-gray-800 text-lg mb-4">{{ $post->content }}</p>
                        @if($post->images->isNotEmpty())
                            <div class="grid grid-cols-3 gap-2 rounded-xl overflow-hidden">
                                @foreach($post->images as $img)
                                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-32 object-cover">
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>