<x-app-layout>
    <div x-data="chatApp({{ json_encode($conversations) }}, {{ Auth::id() }})" class="flex h-[calc(100vh-8rem)] md:h-[calc(100vh-4rem)] bg-white rounded-[2.5rem] shadow-sm border border-gray-50 overflow-hidden mt-4 mx-auto max-w-6xl relative">
        
        <!-- 🔴 CUSTOM TOAST PENGGANTI ALERT 🔴 -->
        <div x-show="showFeatureToast" 
             x-transition.opacity.duration.300ms
             style="display: none;" 
             class="absolute top-6 left-1/2 -translate-x-1/2 z-50 bg-gray-900/90 backdrop-blur-md text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 text-sm font-medium">
            <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
            <span x-text="toastMessage"></span>
        </div>

        <!-- SIDEBAR: List Conversations -->
        <div :class="activeConversationId ? 'hidden md:flex' : 'flex'" class="w-full md:w-1/3 flex-col border-r border-gray-50 bg-[#FAFAFA]">
            <div class="p-6 bg-white border-b border-gray-50">
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Messages</h2>
                <div class="mt-4 relative">
                    <input type="text" placeholder="Search matches..." class="w-full bg-gray-100 border-none rounded-full py-2.5 pl-10 pr-4 text-sm focus:ring-2 focus:ring-purple-200 transition">
                    <svg class="w-4 h-4 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>
            
            <div class="flex-1 overflow-y-auto p-2">
                <template x-if="conversations.length === 0">
                    <div class="p-8 text-center flex flex-col items-center mt-10">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-3xl mb-4 shadow-inner">👻</div>
                        <p class="text-gray-500 text-sm font-medium">No matches yet. Keep swiping on Planet to find friends!</p>
                    </div>
                </template>
                
                <template x-for="conv in conversations" :key="conv.id">
                    <button @click="openConversation(conv)" 
                            :class="activeConversationId === conv.id ? 'bg-white shadow-sm border-l-4 border-purple-500 rounded-xl' : 'hover:bg-white rounded-xl'"
                            class="w-full flex items-center gap-4 p-4 transition-all text-left mb-1">
                        <div class="relative">
                            <img :src="conv.receiver_photo" class="w-12 h-12 rounded-full object-cover shadow-sm bg-gray-100">
                            <div class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-green-400 border-2 border-white rounded-full"></div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-bold text-gray-900 truncate" x-text="conv.receiver_name"></h3>
                            <p class="text-xs text-gray-400 truncate">Tap to start chatting...</p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        <!-- MAIN: Chat Area -->
        <div :class="activeConversationId ? 'flex' : 'hidden md:flex'" class="w-full md:w-2/3 flex-col bg-white relative">
            
            <!-- Empty State -->
            <template x-if="!activeConversationId">
                <div class="flex-1 flex flex-col items-center justify-center text-center p-12 bg-gradient-to-br from-white to-purple-50/50">
                    <div class="w-32 h-32 mb-6 relative">
                        <div class="absolute inset-0 bg-purple-100 rounded-full animate-ping opacity-75"></div>
                        <div class="relative w-full h-full bg-white rounded-full shadow-xl flex items-center justify-center border-4 border-purple-50">
                            <svg class="w-12 h-12 text-purple-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                    <h3 class="text-2xl font-extrabold text-gray-900">Your Messages</h3>
                    <p class="text-gray-500 mt-2 max-w-sm">Select a match from the sidebar to view your conversation or start a new one.</p>
                </div>
            </template>

            <!-- Active Chat -->
            <template x-if="activeConversationId">
                <div class="flex flex-col h-full w-full">
                    
                    <!-- Chat Header -->
                    <div class="h-20 border-b border-gray-50 bg-white flex items-center px-6 shadow-sm z-10 shrink-0">
                        <button @click="activeConversationId = null" class="md:hidden mr-4 w-10 h-10 bg-gray-50 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-100 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                        </button>
                        <img :src="activeReceiver.receiver_photo" class="w-12 h-12 rounded-full object-cover shadow-sm">
                        
                        <div class="ml-4 flex-1">
                            <h3 class="font-extrabold text-gray-900 text-lg" x-text="activeReceiver.receiver_name"></h3>
                            
                            <!-- STATUS ONLINE & TYPING DINAMIS -->
                            <template x-if="isTyping">
                                <p class="text-xs text-purple-500 font-bold flex items-center gap-1 animate-pulse">
                                    <span class="w-2 h-2 rounded-full bg-purple-500"></span> typing...
                                </p>
                            </template>
                            <template x-if="!isTyping && isOnline">
                                <p class="text-xs text-green-500 font-bold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span> Online
                                </p>
                            </template>
                            <template x-if="!isTyping && !isOnline">
                                <p class="text-xs text-gray-400 font-medium flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-gray-400"></span> Offline
                                </p>
                            </template>
                        </div>
                        
                        <!-- ACTION BUTTONS (Call & Video) -->
                        <div class="flex items-center gap-2">
                            <button @click="toastMessage = 'WebRTC Voice Call is under development (Phase 14).'; showFeatureToast = true; setTimeout(() => showFeatureToast = false, 3000)" class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center hover:bg-purple-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </button>
                            <button @click="toastMessage = 'WebRTC Video Call is under development (Phase 14).'; showFeatureToast = true; setTimeout(() => showFeatureToast = false, 3000)" class="w-10 h-10 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center hover:bg-purple-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Chat Messages List -->
                    <div id="chat-container" class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50/50">
                        <template x-for="msg in messages" :key="msg.id">
                            <div class="flex" :class="msg.sender_id === currentUserId ? 'justify-end' : 'justify-start'">
                                <div :class="msg.sender_id === currentUserId ? 'bg-gradient-to-tr from-purple-600 to-pink-500 text-white rounded-l-2xl rounded-tr-2xl' : 'bg-white border border-gray-100 text-gray-800 rounded-r-2xl rounded-tl-2xl'" 
                                     class="p-1 max-w-[75%] shadow-sm overflow-hidden flex flex-col">
                                     
                                    <!-- Jika ada gambar -->
                                    <template x-if="msg.attachment_path && msg.attachment_type === 'image'">
                                        <img :src="'/storage/' + msg.attachment_path" class="w-full max-w-sm rounded-xl mb-1 object-cover">
                                    </template>
                                    
                                    <!-- Teks Pesan & Read Receipt -->
                                    <template x-if="msg.body || msg.is_read !== undefined">
                                        <div class="px-4 py-2 text-[15px] whitespace-pre-wrap break-words relative flex flex-col">
                                            <span x-text="msg.body" class="mb-1"></span>
                                            
                                            <!-- Indikator Waktu & Status (Hanya untuk pesan yang KITA kirim) -->
                                            <template x-if="msg.sender_id === currentUserId">
                                                <div class="self-end flex items-center gap-1 mt-0.5">
                                                    <!-- Centang Dobel (Sudah Dibaca) -->
                                                    <template x-if="msg.is_read">
                                                        <svg class="w-3.5 h-3.5 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7 M5 13l4 4L19 7"></path></svg>
                                                    </template>
                                                    <!-- Centang Tunggal (Terkirim, Belum Dibaca) -->
                                                    <template x-if="!msg.is_read">
                                                        <svg class="w-3.5 h-3.5 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Chat Input -->
                    <div class="p-5 bg-white border-t border-gray-50 shrink-0">
                        
                        <!-- Preview Nama File yang akan dikirim -->
                        <div x-show="attachmentFile" style="display: none;" class="mb-2 px-4 py-2 bg-purple-50 text-purple-700 text-sm font-medium rounded-lg inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            <span x-text="attachmentFile ? attachmentFile.name : ''"></span>
                            <button type="button" @click="attachmentFile = null" class="ml-2 text-purple-400 hover:text-red-500">&times;</button>
                        </div>

                        <form @submit.prevent="sendMessageWithAttachment" class="flex items-center gap-3 relative">
                            
                            <!-- ATTACHMENT BUTTON -->
                            <label class="w-12 h-12 rounded-full text-gray-400 flex items-center justify-center hover:text-purple-600 hover:bg-purple-50 transition shrink-0 cursor-pointer">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                <input type="file" class="hidden" @change="attachmentFile = $event.target.files[0]">
                            </label>

                            <!-- INPUT CHAT -->
                            <input @input="triggerTyping()" type="text" x-model="newMessage" placeholder="Type a message..." 
                                   class="flex-1 bg-gray-100 border-none rounded-full px-6 py-4 text-[15px] focus:outline-none focus:ring-2 focus:ring-purple-200 transition"
                                   autocomplete="off">
                                   
                            <button type="submit" :disabled="!newMessage.trim() && !attachmentFile" 
                                    class="w-14 h-14 bg-gradient-to-tr from-purple-600 to-pink-500 text-white rounded-full flex items-center justify-center hover:opacity-90 transition disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-pink-500/30 shrink-0">
                                <svg class="w-6 h-6 transform -rotate-45 ml-1 mb-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path></svg>
                            </button>
                        </form>
                    </div>

                </div>
            </template>
        </div>
    </div>

    <!-- Script Alpine.js -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatApp', (initialConversations, userId) => ({
                conversations: initialConversations,
                currentUserId: userId,
                activeConversationId: null,
                activeReceiver: null,
                messages: [],
                newMessage: '',
                
                // INSTANCE CHANNEL
                echoChannelName: null,
                echoChannelInstance: null, 
                attachmentFile: null,
                
                showFeatureToast: false,
                toastMessage: '',
                isOnline: false,
                isTyping: false,
                typingTimer: null,
                lastWhisperTime: 0, // Anti-Spam Typing

                openConversation(conv) {
                    this.activeConversationId = conv.id;
                    this.activeReceiver = conv;
                    this.messages = [];
                    // Reset status saat berpindah chat
                    this.isOnline = false;
                    this.isTyping = false; 
                    
                    this.fetchMessages();
                    this.listenForMessages();
                },

                fetchMessages() {
                    fetch('/messages/' + this.activeConversationId)
                        .then(res => res.json())
                        .then(data => {
                            this.messages = data.messages;
                            this.scrollToBottom();
                            
                            // Kirim sinyal bahwa kita sudah membaca pesan-pesan tersebut
                            this.markConversationAsRead();
                        });
                },

                markConversationAsRead() {
                    fetch('/messages/' + this.activeConversationId + '/read', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    }).catch(err => console.log('Gagal update status read:', err));
                },

                triggerTyping() {
                    // Cegah spam whisper: Maksimal kirim 1 sinyal per detik
                    let now = Date.now();
                    if (this.echoChannelInstance && (now - this.lastWhisperTime > 1000)) {
                        this.echoChannelInstance.whisper('typing', {
                            user_id: this.currentUserId
                        });
                        this.lastWhisperTime = now;
                    }
                },

                sendMessageWithAttachment() {
                    if (this.newMessage.trim() === '' && !this.attachmentFile) return;
                    
                    let formData = new FormData();
                    if(this.newMessage.trim()) formData.append('body', this.newMessage);
                    if(this.attachmentFile) formData.append('attachment', this.attachmentFile);

                    this.newMessage = ''; 
                    this.attachmentFile = null;

                    fetch('/messages/' + this.activeConversationId, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(savedMessage => {
                        this.messages.push(savedMessage);
                        this.scrollToBottom();
                        
                        if(this.echoChannelInstance) {
                             this.echoChannelInstance.whisper('typing_stopped', { user_id: this.currentUserId });
                        }
                    })
                    .catch(err => console.error('Gagal mengirim:', err));
                },

                listenForMessages() {
                    // Tinggalkan channel lama jika berpindah kontak
                    if (this.echoChannelName && window.Echo) {
                        window.Echo.leave(this.echoChannelName);
                    }

                    this.echoChannelName = 'chat.' + this.activeConversationId;

                    if (window.Echo) {
                        // Simpan Instance ke dalam memori agar stabil
                        this.echoChannelInstance = window.Echo.join(this.echoChannelName);
                        
                        this.echoChannelInstance
                            .here((users) => {
                                this.isOnline = users.some(u => u.id !== this.currentUserId);
                            })
                            .joining((user) => {
                                if (user.id !== this.currentUserId) this.isOnline = true;
                            })
                            .leaving((user) => {
                                if (user.id !== this.currentUserId) {
                                    this.isOnline = false;
                                    this.isTyping = false;
                                }
                            })
                            .listen('MessageSent', (e) => {
                                this.messages.push(e.message);
                                this.scrollToBottom();
                                
                                // Jika pesan baru bukan dari kita, otomatis tandai terbaca & matikan animasi typing
                                if (e.message.sender_id !== this.currentUserId) {
                                    this.isTyping = false;
                                    this.markConversationAsRead();
                                }
                            })
                            .listenForWhisper('typing', (e) => {
                                if (e.user_id !== this.currentUserId) {
                                    this.isTyping = true;
                                    
                                    clearTimeout(this.typingTimer);
                                    this.typingTimer = setTimeout(() => {
                                        this.isTyping = false;
                                    }, 2000);
                                }
                            })
                            .listenForWhisper('typing_stopped', (e) => {
                                if (e.user_id !== this.currentUserId) this.isTyping = false;
                            });
                    } else {
                        console.error('Echo is not defined. Ensure Vite is running.');
                    }
                },

                scrollToBottom() {
                    setTimeout(() => {
                        const container = document.getElementById('chat-container');
                        if (container) container.scrollTop = container.scrollHeight;
                    }, 50);
                }
            }))
        })
    </script>
</x-app-layout>