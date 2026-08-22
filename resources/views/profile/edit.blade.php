<x-app-layout>
    <div class="max-w-4xl mx-auto py-8 pb-16 px-4 sm:px-0">
        <!-- Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Edit Profile</h2>
            <p class="text-gray-500 mt-1">Make your profile stand out to get more matches!</p>
        </div>

        <!-- Alert Sukses -->
        @if (session('status') === 'profile-updated')
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" class="mb-6 bg-green-50 text-green-600 p-4 rounded-2xl font-bold flex items-center gap-2 shadow-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Profile updated successfully!
            </div>
        @endif

        <!-- Alert Error Validasi -->
        @if ($errors->any())
            <div class="mb-6 bg-red-50 text-red-600 p-4 rounded-2xl font-bold flex flex-col gap-1 shadow-sm border border-red-100">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Oops! Ada yang terlewat:</span>
                </div>
                <ul class="list-disc list-inside text-sm font-medium ml-8">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('patch')

            <!-- Bagian 1: Photo Preview & Upload -->
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-50 flex flex-col sm:flex-row gap-8 items-center">
                <div class="relative group">
                    @php
                        $photoUrl = ($user->profile && $user->profile->primaryPhoto) 
                            ? asset('storage/' . $user->profile->primaryPhoto->file_path) 
                            : 'https://ui-avatars.com/api/?name='.urlencode($user->username).'&background=f3e8ff&color=9333ea';
                    @endphp
                    <img id="photo-preview" src="{{ $photoUrl }}" class="w-32 h-32 rounded-full object-cover border-4 border-purple-100 shadow-md">
                    
                    <!-- Tombol Upload Camera -->
                    <label class="absolute bottom-0 right-0 w-10 h-10 bg-purple-600 text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-purple-700 transition shadow-lg border-2 border-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <input type="file" name="photo" class="hidden" accept="image/*" onchange="document.getElementById('photo-preview').src = window.URL.createObjectURL(this.files[0])">
                    </label>
                </div>
                <div class="text-center sm:text-left">
                    <h3 class="text-xl font-bold text-gray-900">Profile Photo</h3>
                    <p class="text-sm text-gray-500 mt-1">Upload a clear photo of your face. Max size 5MB.</p>
                </div>
            </div>

            <!-- Bagian 2: Basic Information -->
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-50">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Basic Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Display Name</label>
                        <input type="text" name="display_name" value="{{ old('display_name', $user->profile->display_name ?? $user->username) }}" class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 py-3 px-4 bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Location (City)</label>
                        <input type="text" name="location" value="{{ old('location', $user->profile->location ?? '') }}" class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 py-3 px-4 bg-gray-50" placeholder="e.g. Bandung">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Age</label>
                        <input type="number" name="age" value="{{ old('age', $user->profile->age ?? '') }}" class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 py-3 px-4 bg-gray-50">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gender</label>
                        <select name="gender" class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 py-3 px-4 bg-gray-50">
                            <option value="" disabled {{ empty($user->profile->gender) ? 'selected' : '' }}>Select Gender</option>
                            <option value="male" {{ (old('gender', $user->profile->gender ?? '') == 'male') ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ (old('gender', $user->profile->gender ?? '') == 'female') ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-bold text-gray-700 mb-2">About Me (Bio)</label>
                    <textarea name="bio" rows="4" class="w-full rounded-2xl border-gray-200 focus:border-purple-500 focus:ring-purple-500 py-3 px-4 bg-gray-50" placeholder="Write something interesting about yourself...">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                </div>
            </div>

            <!-- Bagian 3: Interests / Tags ala Litmatch -->
            <div class="bg-white p-6 md:p-8 rounded-[2rem] shadow-sm border border-gray-50">
                <h3 class="text-xl font-bold text-gray-900 mb-2">Interests</h3>
                <p class="text-sm text-gray-500 mb-6">Select topics you're passionate about to find like-minded people.</p>
                
                <div class="flex flex-wrap gap-3">
                    @foreach($interests as $interest)
                        <label class="cursor-pointer">
                            <!-- Checkbox asli disembunyikan (hidden) -->
                            <input type="checkbox" name="interests[]" value="{{ $interest->id }}" class="peer hidden" 
                                {{ $user->interests->contains($interest->id) ? 'checked' : '' }}>
                            
                            <!-- Tampilan Kapsul (Pill) -->
                            <div class="px-5 py-2 rounded-full border-2 border-gray-100 text-gray-600 font-medium peer-checked:border-purple-500 peer-checked:bg-purple-50 peer-checked:text-purple-700 transition select-none">
                                {{ $interest->name }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="flex justify-end pt-4 pb-12">
                <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-10 py-3.5 rounded-full font-bold shadow-lg shadow-purple-500/30 hover:shadow-xl hover:scale-105 transition-all active:scale-95">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>