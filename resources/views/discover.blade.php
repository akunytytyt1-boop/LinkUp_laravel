<x-app-layout>
    <div x-data="discoverCards({{ json_encode($profiles) }}, {{ json_encode($preferences ?? []) }})" class="relative flex flex-col items-center h-[calc(100vh-6rem)] max-w-sm md:max-w-md mx-auto w-full pt-6 px-4">
        
        <!-- HEADER DISCOVER & TOMBOL FILTER -->
        <div class="w-full flex justify-between items-center mb-6 z-20">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Discover</h2>
            
            <button @click="showFilterModal = true" class="flex items-center gap-2 px-5 py-2.5 bg-purple-100 text-purple-700 rounded-full font-bold hover:bg-purple-200 transition shadow-sm active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                Filter
            </button>
        </div>

        <!-- STATE JIKA KARTU HABIS / FILTER TIDAK KETEMU -->
        <template x-if="profiles.length === 0">
            <div class="bg-white/80 backdrop-blur-md rounded-[2.5rem] shadow-xl shadow-purple-100 border border-purple-50 p-12 text-center flex flex-col items-center justify-center w-full transform transition-all mt-4">
                <div class="w-24 h-24 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center text-4xl mb-6 shadow-inner animate-pulse">
                    🔭
                </div>
                <h3 class="text-2xl font-extrabold text-gray-900">Kosong Melompong</h3>
                <p class="text-gray-500 mt-2 text-sm">Tidak ada yang cocok dengan filter pencarianmu, atau kamu sudah melihat semuanya.</p>
                
                <button @click="showFilterModal = true" class="mt-6 text-purple-600 font-bold hover:text-purple-700 underline">
                    Ubah Filter
                </button>
            </div>
        </template>

        <!-- STACK KARTU PROFIL -->
        <div class="relative w-full flex-1 z-10 max-h-[36rem]">
            <template x-for="(profile, index) in profiles" :key="profile.id">
                <div x-show="index === 0"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                     x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100 translate-x-0"
                     x-transition:leave-end="opacity-0 translate-x-full rotate-6"
                     class="absolute top-0 left-0 w-full h-full bg-white rounded-[2.5rem] shadow-2xl shadow-purple-200/50 overflow-hidden flex flex-col">
                    
                    <!-- Full Image Area -->
                    <div class="relative w-full h-full bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
                        <img :src="profile.photo_url" class="object-cover w-full h-full" alt="Profile Photo" draggable="false">
                        
                        <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>

                        <!-- Compatibility Badge -->
                        <div class="absolute top-5 left-5 bg-white/20 backdrop-blur-md text-white text-xs font-extrabold px-4 py-1.5 rounded-full border border-white/30 shadow-sm flex items-center gap-1.5">
                            ✨ <span x-text="profile.compatibility_score + '% Match'"></span>
                        </div>

                        <!-- Info Area -->
                        <div class="absolute bottom-0 left-0 w-full p-6 text-white pb-24">
                            <h2 class="text-3xl font-extrabold drop-shadow-md flex items-end gap-2">
                                <span x-text="profile.display_name"></span>
                                <span x-text="profile.age ? profile.age : ''" class="text-xl font-normal opacity-90"></span>
                            </h2>
                            <p class="text-white/90 text-sm mt-1 flex items-center gap-1 drop-shadow">
                                📍 <span x-text="profile.location_name || 'Location hidden'"></span>
                            </p>
                            
                            <p class="text-white/80 mt-2 text-sm line-clamp-2 drop-shadow" x-text="profile.bio"></p>
                        </div>
                    </div>
                </div>
            </template>
        </div>

        <!-- TOMBOL AKSI LIKES/PASS -->
        <div x-show="profiles.length > 0" class="absolute bottom-10 w-full flex justify-center items-center gap-6 z-20">
            <!-- Pass -->
            <button @click="action('pass')" class="w-16 h-16 bg-white rounded-full flex items-center justify-center text-red-500 shadow-xl shadow-red-500/20 hover:scale-110 hover:bg-red-50 transition-all duration-200 border border-gray-50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            
            <!-- Super Like -->
            <button @click="action('superlike')" class="w-14 h-14 bg-white rounded-full flex items-center justify-center text-blue-500 shadow-lg shadow-blue-500/20 hover:scale-110 hover:bg-blue-50 transition-all duration-200 transform translate-y-2 border border-gray-50">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
            </button>
            
            <!-- Like -->
            <button @click="action('like')" class="w-20 h-20 bg-gradient-to-tr from-purple-600 to-pink-500 rounded-full flex items-center justify-center text-white shadow-2xl shadow-pink-500/40 hover:scale-110 hover:shadow-pink-500/60 transition-all duration-200">
                <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
            </button>
        </div>

        <!-- 🔴 MODAL FILTER PREFERENSI 🔴 -->
        <template x-teleport="body">
            <div x-show="showFilterModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showFilterModal = false"></div>
                
                <div x-show="showFilterModal" 
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 translate-y-8"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     class="relative bg-white w-full max-w-sm rounded-[2.5rem] p-8 shadow-2xl">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-900">Filter Match</h3>
                        <button @click="showFilterModal = false" class="text-gray-400 hover:text-red-500 bg-gray-50 w-10 h-10 rounded-full flex items-center justify-center transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form @submit.prevent="savePreferences" class="space-y-6">
                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Saya ingin melihat:</label>
                            <select x-model="prefs.preferred_gender" class="w-full bg-gray-50 border-gray-200 rounded-2xl focus:ring-purple-500 py-3.5 px-4 text-gray-700 font-medium font-sans">
                                <option value="">Semua Gender</option>
                                <option value="male">Laki-laki</option>
                                <option value="female">Perempuan</option>
                            </select>
                        </div>

                        <!-- Rentang Umur -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Rentang Umur</label>
                            <div class="flex items-center gap-3">
                                <input type="number" x-model="prefs.min_age" min="17" class="w-full bg-gray-50 border-gray-200 rounded-2xl text-center py-3 font-bold text-purple-600">
                                <span class="text-gray-400 font-bold">-</span>
                                <input type="number" x-model="prefs.max_age" max="80" class="w-full bg-gray-50 border-gray-200 rounded-2xl text-center py-3 font-bold text-purple-600">
                            </div>
                        </div>

                        <!-- Jarak Maksimal -->
                        <div class="pb-2">
                            <div class="flex justify-between mb-3">
                                <label class="text-sm font-bold text-gray-700">Jarak Maksimal</label>
                                <span class="text-sm text-purple-600 font-extrabold" x-text="prefs.max_distance + ' km'"></span>
                            </div>
                            <input type="range" x-model="prefs.max_distance" min="1" max="100" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-purple-600">
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-purple-600 to-pink-500 text-white py-4 rounded-full font-bold shadow-lg shadow-purple-500/30 hover:scale-105 active:scale-95 transition-all">
                            Terapkan Filter
                        </button>
                    </form>
                </div>
            </div>
        </template>
        
        <!-- 🔴 MODAL IT'S A MATCH 🔴 -->
        <template x-teleport="body">
            <div x-show="showMatchModal" style="display: none;" class="fixed inset-0 z-[100] flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showMatchModal = false"></div>
                <div x-show="showMatchModal" class="relative bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 w-full max-w-sm rounded-[3rem] p-1 text-center shadow-2xl">
                    <div class="bg-white rounded-[2.8rem] pt-12 pb-8 px-6 flex flex-col items-center relative overflow-hidden">
                        <h2 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-500 italic mb-2 tracking-tighter">It's a Match!</h2>
                        <p class="text-gray-500 font-medium mb-8">You and <strong x-text="matchData?.display_name" class="text-gray-900"></strong> liked each other.</p>
                        
                        <div class="relative flex justify-center items-center w-full mb-10">
                            <img src="{{ Auth::user()->profile && Auth::user()->profile->primaryPhoto ? asset('storage/' . Auth::user()->profile->primaryPhoto->file_path) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->username) }}" 
                                 class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg absolute -translate-x-8 z-10 rotate-[-5deg]">
                            <img :src="matchData?.photo_url" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg absolute translate-x-8 rotate-[5deg]">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-pink-500 text-xl shadow-xl z-20 animate-bounce">❤️</div>
                        </div>

                        <a href="{{ route('messages') }}" class="w-full bg-gradient-to-r from-purple-600 to-pink-500 text-white py-4 rounded-full font-bold shadow-lg hover:scale-105 transition active:scale-95 mb-3">Send a Message</a>
                        <button @click="showMatchModal = false" class="w-full bg-gray-50 text-gray-500 py-4 rounded-full font-bold hover:bg-gray-100 transition">Keep Swiping</button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('discoverCards', (initialProfiles, initialPrefs) => ({
                profiles: initialProfiles,
                showMatchModal: false,
                showFilterModal: false,
                matchData: null,
                prefs: {
                    min_age: initialPrefs.min_age || 18,
                    max_age: initialPrefs.max_age || 40,
                    max_distance: initialPrefs.max_distance || 50,
                    preferred_gender: initialPrefs.preferred_gender || ''
                },
                
                action(type) {
                    if (this.profiles.length === 0) return;
                    const currentProfile = this.profiles[0];
                    fetch("{{ route('action.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ to_user_id: currentProfile.user_id, type: type })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.is_match) {
                            this.matchData = currentProfile;
                            this.showMatchModal = true;
                        }
                    });
                    this.profiles.shift();
                },

                savePreferences() {
                    // Pastikan dikirim sebagai tipe data yang benar ke controller
                    const payload = {
                        min_age: parseInt(this.prefs.min_age),
                        max_age: parseInt(this.prefs.max_age),
                        max_distance: parseInt(this.prefs.max_distance),
                        preferred_gender: this.prefs.preferred_gender === "" ? null : this.prefs.preferred_gender
                    };

                    fetch("{{ route('discover.preferences') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(payload)
                    })
                    .then(async res => {
                        if (!res.ok) {
                            // Tangkap pesan error dari server jika validasi gagal
                            const err = await res.json();
                            alert("Oops, ada yang salah: " + (err.message || "Pastikan umur diisi angka."));
                            throw new Error("Validation Failed");
                        }
                        return res.json();
                    })
                    .then(data => {
                        this.showFilterModal = false;
                        window.location.reload(); 
                    })
                    .catch(err => {
                        console.log("Gagal menyimpan filter:", err);
                    });
                }
            }))
        })
    </script>
</x-app-layout>