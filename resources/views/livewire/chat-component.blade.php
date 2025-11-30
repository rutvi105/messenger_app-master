<div class="flex flex-col h-screen bg-zinc-800">
    <!-- Header -->
    <div class="bg-green-400 h-16 flex items-center justify-between px-4 shadow-md z-10 flex-shrink-0">
        <div class="flex items-center gap-3">
            <!-- Sidebar Toggle Button -->
            <button 
                onclick="document.querySelector('[data-flux-sidebar]')?.classList.toggle('stashed')"
                class="p-2 hover:bg-green-500 rounded-lg transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="w-6 h-6 text-white">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <a href="/dashboard" class="flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-10 h-10 text-green-100">
                    <path class="text-green-100 fill-current"
                        d="M9.41 11H17a1 1 0 0 1 0 2H9.41l2.3 2.3a1 1 0 1 1-1.42 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.42 1.4L9.4 11z" />
                </svg>
            </a>
        </div>
        
        <div class="text-white font-bold text-lg tracking-wide">{{ $user_id->name }}</div>
        
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-8 h-8 text-green-100">
            <path class="text-green-100 fill-current" fill-rule="evenodd"
                d="M12 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4z" />
        </svg>
    </div>

    <!-- Messages Container -->
    <div class="flex-1 overflow-y-auto px-4 py-3 space-y-3">
        @foreach ($messages as $message)
            @if ($message['sender'] != auth()->user()->name)
                <div class="flex justify-start">
                    <div class="bg-gray-300 px-4 py-2 rounded-lg max-w-[70%]">
                        <b>{{ $message['sender'] }}:</b> {{ $message['message'] }}
                    </div>
                </div>
            @else
                <div class="flex justify-end">
                    <div class="bg-green-300 px-4 py-2 rounded-lg max-w-[70%] text-right">
                        {{ $message['message'] }} <b>:You</b>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Input Form -->
    <form wire:submit="sendMessage()" class="border-t border-zinc-700 flex-shrink-0">
        <div class="flex items-center gap-3 bg-[#1F1F1F] p-4">
            <textarea
                class="flex-1 py-2 px-4 rounded-full border border-gray-600 bg-[#2B2B2B] text-white resize-none focus:outline-none focus:ring-2 focus:ring-green-400"
                rows="1"
                wire:model="message"
                placeholder="Message..."
                @keydown.enter.prevent="$wire.sendMessage()"></textarea>
            <button type="submit" class="flex-shrink-0 focus:outline-none hover:scale-110 transition-transform">
                <svg class="text-green-400 w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="M476 3.2L12.5 270.6c-18.1 10.4-15.8 35.6 2.2 43.2L121 358.4l287.3-253.2c5.5-4.9 13.3 2.6 8.6 8.3L176 407v80.5c0 23.6 28.5 32.9 42.5 15.8L282 426l124.6 52.2c14.2 6 30.4-2.9 33-18.2l72-432C515 7.8 493.3-6.8 476 3.2z" />
                </svg>
            </button>
        </div>
    </form>
</div>
