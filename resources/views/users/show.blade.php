<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-[#111] border border-[#222] rounded-2xl p-8">
            <div class="flex items-center gap-5 mb-6">
                <div class="w-20 h-20 rounded-full bg-[#4da3ff]/20 border border-[#4da3ff]/40 flex items-center justify-center text-2xl font-bold text-[#4da3ff]">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $user->name }}</h1>
                    <p class="text-gray-500 text-sm">{{ $user->city ?: 'Unknown city' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-[#0a0a0a] border border-[#222] rounded-xl p-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Sport</p>
                    <p class="font-medium">{{ $user->sport ? ucfirst($user->sport) : '-' }}</p>
                </div>
                <div class="bg-[#0a0a0a] border border-[#222] rounded-xl p-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Level</p>
                    <p class="font-medium">{{ $user->level ? ucfirst($user->level) : '-' }}</p>
                </div>
                <div class="bg-[#0a0a0a] border border-[#222] rounded-xl p-4">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">City</p>
                    <p class="font-medium">{{ $user->city ?: '-' }}</p>
                </div>
            </div>

            @if ($user->bio)
                <div class="mb-5">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Bio</p>
                    <p class="text-gray-300 leading-relaxed">{{ $user->bio }}</p>
                </div>
            @endif

            @if ($user->goals)
                <div class="mb-6">
                    <p class="text-xs text-gray-500 uppercase tracking-wider mb-2">Goals</p>
                    <p class="text-gray-300 leading-relaxed">{{ $user->goals }}</p>
                </div>
            @endif

            @if ($user->id !== auth()->id())
                <div class="flex gap-3">
                    <form method="POST" action="{{ route('partner-requests.store') }}">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $user->id }}" />
                        <button class="px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm">Send Partner Request</button>
                    </form>
                    <a href="{{ route('chat.open', $user) }}" class="px-5 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] transition text-sm">Open Chat</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
