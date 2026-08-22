<x-app-layout>
    <div x-data="{ storyModalOpen: false, currentStoryImage: '', currentStoryUser: '' }" class="max-w-2xl mx-auto py-6 px-4 sm:px-0">
        
        <!-- Header -->
        <div class="mb-6">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Social Feed</h2>
            <p class="text-sm text-gray-500 mt-1">Share your thoughts and moments with your matches.</p>
        </div>

        <!-- 🔴 STORIES SECTION 🔴 -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 p-5 mb-8 flex gap-4 overflow-x-auto no-scrollbar">
            
            <!-- Tombol Tambah Story -->
            <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data" class="shrink-0 flex flex-col items-center gap-2">
                @csrf
                <label class="w-16 h-16 rounded-full border-2 border-dashed border-purple-300 flex items-center justify-center text-purple-500 cursor-pointer hover:bg-purple-50 transition relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <input type="file" name="image" class="hidden" accept="image/*" onchange="this.form.submit()">
                </label>
                <span class="text-xs font-bold text-gray-700">Add Story</span>
            </form>

            <!-- List Stories -->
            @foreach($stories as $storyUser)
                @php
                    $storyName = $storyUser->profile->display_name ?? $storyUser->username;
                    $storyAvatar = ($storyUser->profile && $storyUser->profile->primaryPhoto) ? asset('storage/' . $storyUser->profile->primaryPhoto->file_path) : 'https://ui-avatars.com/api/?name='.urlencode($storyName).'&background=f3e8ff&color=9333ea';
                    $latestStoryImage = asset('storage/' . $storyUser->stories->first()->media_path);
                @endphp
                
                <button @click="storyModalOpen = true; currentStoryImage = '{{ $latestStoryImage }}'; currentStoryUser = '{{ $storyName }}'" 
                        class="shrink-0 flex flex-col items-center gap-2 group outline-none">
                    <div class="w-16 h-16 rounded-full p-[2px] bg-gradient-to-tr from-yellow-400 via-pink-500 to-purple-500 group-hover:scale-105 transition-transform shadow-sm">
                        <img src="{{ $storyAvatar }}" class="w-full h-full rounded-full object-cover border-2 border-white bg-white">
                    </div>
                    <span class="text-xs font-medium text-gray-600 truncate w-16 text-center">{{ $storyName }}</span>
                </button>
            @endforeach
        </div>

        <!-- Modal Story (Dipertahankan) -->
        <template x-teleport="body">
            <div x-show="storyModalOpen" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 backdrop-blur-sm">
                <button @click="storyModalOpen = false" class="absolute top-6 right-6 text-white/70 hover:text-white bg-black/20 p-2 rounded-full transition z-50">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                
                <div class="absolute top-6 left-6 flex items-center gap-3 z-50">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white font-bold backdrop-blur-md">
                        <span x-text="currentStoryUser.charAt(0).toUpperCase()"></span>
                    </div>
                    <h3 class="text-white font-bold text-lg shadow-black drop-shadow-md" x-text="currentStoryUser"></h3>
                </div>

                <img :src="currentStoryImage" @click.outside="storyModalOpen = false" class="max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl">
            </div>
        </template>

        <!-- Create Post Box -->
        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 p-6 mb-8 relative overflow-hidden">
            <form action="{{ route('feed.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="flex gap-4">
                    <img src="{{ Auth::user()->profile && Auth::user()->profile->primaryPhoto ? asset('storage/' . Auth::user()->profile->primaryPhoto->file_path) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->username).'&background=f3e8ff&color=9333ea' }}" 
                         class="w-12 h-12 rounded-full object-cover shadow-sm shrink-0 bg-gray-100">
                    
                    <div class="flex-1">
                        <textarea name="content" rows="2" placeholder="What's on your mind?" 
                                  class="w-full border-none focus:ring-0 resize-none text-gray-800 placeholder-gray-400 p-0 mt-2 text-lg bg-transparent"></textarea>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-50 flex items-center justify-between">
                    <label class="cursor-pointer text-gray-400 hover:text-purple-500 flex items-center gap-2 p-2 rounded-xl hover:bg-purple-50 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-medium">Add Photo</span>
                        <input type="file" name="image" class="hidden" accept="image/*" onchange="document.getElementById('file-name').textContent = this.files[0].name">
                    </label>
                    <span id="file-name" class="text-xs text-gray-400 max-w-[100px] truncate"></span>
                    
                    <button type="submit" class="bg-gradient-to-r from-purple-600 to-pink-500 text-white px-8 py-2.5 rounded-full font-bold shadow-md hover:opacity-90 transition active:scale-95">
                        Post
                    </button>
                </div>
            </form>
        </div>

        <!-- Feed Stream -->
        <div class="space-y-6">
            @forelse ($posts as $post)
                <div x-data="postCard({{ $post->id }}, {{ $post->isLikedBy(Auth::id()) ? 'true' : 'false' }}, {{ $post->likes->count() }})" 
                     class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden hover:shadow-md transition-shadow">
                    
                    <div class="p-6 flex items-start gap-4">
                        @php
                            $posterProfile = $post->user->profile;
                            $posterName = $posterProfile->display_name ?? $post->user->username;
                            $posterPhoto = ($posterProfile && $posterProfile->primaryPhoto) ? asset('storage/' . $posterProfile->primaryPhoto->file_path) : 'https://ui-avatars.com/api/?name='.urlencode($posterName).'&background=f3e8ff&color=9333ea';
                        @endphp
                        <img src="{{ $posterPhoto }}" class="w-12 h-12 rounded-full object-cover shadow-sm bg-gray-100">
                        <div>
                            <h3 class="font-bold text-gray-900 leading-tight">{{ $posterName }}</h3>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <div class="px-6 pb-4">
                        <p class="text-gray-800 whitespace-pre-wrap text-[15px]">{{ $post->content }}</p>
                    </div>

                    @if($post->images->isNotEmpty())
                        <div class="w-full bg-gray-50">
                            <img src="{{ asset('storage/' . $post->images->first()->image_path) }}" class="w-full h-auto object-cover max-h-[500px]">
                        </div>
                    @endif

                    <div class="px-6 py-4 border-t border-gray-50 flex items-center gap-6">
                        <button @click="toggleLike" class="flex items-center gap-2 group transition">
                            <svg class="w-6 h-6 transition-transform group-active:scale-75" 
                                 :class="isLiked ? 'fill-pink-500 text-pink-500' : 'fill-none text-gray-400 group-hover:text-pink-500'" 
                                 stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="text-sm font-medium" :class="isLiked ? 'text-pink-600' : 'text-gray-500'" x-text="likesCount"></span>
                        </button>
                        
                        <button @click="showComments = !showComments" class="flex items-center gap-2 text-gray-400 hover:text-purple-600 transition group">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <span class="text-sm font-medium">{{ $post->comments->count() }}</span>
                        </button>
                    </div>

                    <div x-show="showComments" x-transition.opacity style="display: none;" class="bg-[#FAFAFA] border-t border-gray-50 p-6">
                        <div class="space-y-4 mb-4">
                            @foreach($post->comments as $comment)
                                <div class="flex gap-3">
                                    <div class="w-8 h-8 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-xs shrink-0">
                                        {{ strtoupper(substr($comment->user->username, 0, 1)) }}
                                    </div>
                                    <div class="flex-1 bg-white p-3.5 rounded-2xl rounded-tl-none shadow-sm border border-gray-100">
                                        <h4 class="font-bold text-xs text-gray-900">{{ $comment->user->profile->display_name ?? $comment->user->username }}</h4>
                                        <p class="text-sm text-gray-700 mt-1">{{ $comment->body }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <form action="{{ route('feed.comment', $post->id) }}" method="POST" class="flex items-center gap-2 mt-4">
                            @csrf
                            <input type="text" name="body" placeholder="Write a comment..." required
                                   class="flex-1 bg-white border border-gray-200 rounded-full px-5 py-2.5 text-sm focus:ring-1 focus:ring-purple-500 focus:border-purple-500 transition">
                            <button type="submit" class="bg-purple-100 text-purple-600 p-2.5 rounded-full hover:bg-purple-200 transition">
                                <svg class="w-5 h-5 transform rotate-90" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-[2rem] border border-gray-50">
                    <span class="text-6xl text-gray-200">🍃</span>
                    <h3 class="mt-4 text-xl font-bold text-gray-900">It's quiet here...</h3>
                    <p class="text-gray-500 mt-2">Be the first to share something!</p>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('postCard', (postId, initialLiked, initialCount) => ({
                isLiked: initialLiked,
                likesCount: initialCount,
                showComments: false,

                toggleLike() {
                    this.isLiked = !this.isLiked;
                    this.likesCount += this.isLiked ? 1 : -1;

                    fetch(`/feed/${postId}/like`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(res => res.json())
                    .then(data => {
                        this.isLiked = data.isLiked;
                        this.likesCount = data.likesCount;
                    })
                    .catch(err => {
                        this.isLiked = !this.isLiked;
                        this.likesCount += this.isLiked ? 1 : -1;
                    });
                }
            }))
        })
    </script>
</x-app-layout>