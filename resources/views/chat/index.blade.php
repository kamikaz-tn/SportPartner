<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Conversations</p>
            <h1 class="text-4xl font-bold">Chat</h1>
        </div>

        @if ($partners->isEmpty())
            <div class="bg-[#111] border border-[#222] rounded-2xl p-10 text-center">
                <p class="text-gray-400 mb-4">You don't have any accepted partners yet.</p>
                <a href="{{ route('browse.index') }}" class="inline-block px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm">Find Partners</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($partners as $p)
                    <a href="{{ route('chat.open', $p) }}" class="bg-[#111] border border-[#222] rounded-2xl p-5 transition hover:border-[#4da3ff] flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#4da3ff]/20 border border-[#4da3ff]/40 flex items-center justify-center font-bold text-[#4da3ff]">
                            {{ strtoupper(substr($p->name, 0, 1)) }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold truncate">{{ $p->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ $p->sport ? ucfirst($p->sport) : 'Partner' }} &middot; {{ $p->city ?: '-' }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
