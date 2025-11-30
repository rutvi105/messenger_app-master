<x-layouts.app :title="__('Dashboard')">
    <div class="min-h-screen bg-zinc-800 p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-white mb-2">Messages</h1>
                <p class="text-zinc-400">Select a conversation to start chatting</p>
            </div>

            <!-- Users Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($users as $user)
                    <a href="{{ route('chat', ['id' => $user->id]) }}" 
                       class="group bg-zinc-900 hover:bg-zinc-800 rounded-xl p-6 transition-all duration-200 border border-zinc-700 hover:border-green-400 hover:shadow-lg hover:shadow-green-400/10">
                        <div class="flex items-center gap-4">
                            <!-- Avatar -->
                            <div class="relative">
                                <div class="w-14 h-14 rounded-full bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center text-white font-bold text-xl">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <!-- Online Status Indicator -->
                                <div class="absolute bottom-0 right-0 w-4 h-4 bg-green-500 rounded-full border-2 border-zinc-900"></div>
                            </div>

                            <!-- User Info -->
                            <div class="flex-1 min-w-0">
                                <h3 class="text-white font-semibold text-lg group-hover:text-green-400 transition-colors truncate">
                                    {{ $user->name }}
                                </h3>
                                <p class="text-zinc-500 text-sm">Click to chat</p>
                            </div>

                            <!-- Arrow Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-zinc-600 group-hover:text-green-400 group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Empty State -->
            @if($users->isEmpty())
                <div class="text-center py-16">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-20 h-20 mx-auto text-zinc-600 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <h3 class="text-xl font-semibold text-white mb-2">No users available</h3>
                    <p class="text-zinc-400">There are no users to chat with at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>
