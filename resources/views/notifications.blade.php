<x-app-layout>
    <div class="max-w-3xl mx-auto py-4 sm:py-8">
        
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Notifications</h2>
                <p class="text-gray-500 mt-1">Stay updated with your latest interactions.</p>
            </div>
        </div>

        <div class="bg-white rounded-[2rem] shadow-sm border border-gray-50 overflow-hidden">
            @if($notifications->isEmpty())
                <div class="p-12 text-center flex flex-col items-center justify-center min-h-[40vh]">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                        <span class="text-4xl">🔕</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900">All caught up!</h3>
                    <p class="text-gray-500 mt-2">You don't have any new notifications right now.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50">
                    @foreach($notifications as $notification)
                        <a href="{{ $notification->data['url'] ?? '#' }}" class="flex items-start gap-4 p-5 hover:bg-gray-50 transition {{ is_null($notification->read_at) ? 'bg-purple-50/30' : '' }}">
                            <div class="w-12 h-12 rounded-full bg-pink-100 flex items-center justify-center text-xl shrink-0 shadow-inner">
                                {{ $notification->data['icon'] ?? '🔔' }}
                            </div>
                            <div class="flex-1 pt-1">
                                <p class="text-gray-900 font-medium">{{ $notification->data['message'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                            @if(is_null($notification->read_at))
                                <div class="w-3 h-3 bg-purple-500 rounded-full mt-2 shadow-sm"></div>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>