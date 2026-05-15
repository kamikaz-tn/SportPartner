<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Network</p>
            <h1 class="text-4xl font-bold">My Partners</h1>
        </div>

        @if (session('status'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-[#111] border border-[#4da3ff] text-sm">{{ session('status') }}</div>
        @endif

        <section class="mb-12">
            <h2 class="text-xl font-semibold mb-4">Incoming Requests <span class="text-gray-500 text-sm">({{ $incoming->count() }})</span></h2>
            @if ($incoming->isEmpty())
                <p class="text-gray-500 text-sm">No incoming requests.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($incoming as $r)
                        <div class="bg-[#111] border border-[#222] rounded-2xl p-5">
                            <p class="font-semibold mb-1">{{ $r->sender->name }}</p>
                            <p class="text-xs text-gray-500 mb-4">{{ $r->sender->sport ? ucfirst($r->sender->sport) : 'Athlete' }} &middot; {{ $r->sender->city ?: '-' }}</p>
                            <div class="flex gap-2">
                                <form method="POST" action="{{ route('partner-requests.accept', $r) }}" class="flex-1">
                                    @csrf @method('PATCH')
                                    <button class="w-full px-4 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] text-sm transition">Accept</button>
                                </form>
                                <form method="POST" action="{{ route('partner-requests.decline', $r) }}" class="flex-1">
                                    @csrf @method('PATCH')
                                    <button class="w-full px-4 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] text-sm transition">Decline</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mb-12">
            <h2 class="text-xl font-semibold mb-4">Sent <span class="text-gray-500 text-sm">({{ $sent->count() }})</span></h2>
            @if ($sent->isEmpty())
                <p class="text-gray-500 text-sm">You haven't sent any requests.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($sent as $r)
                        <div class="bg-[#111] border border-[#222] rounded-2xl p-5 flex items-center justify-between">
                            <div>
                                <p class="font-semibold">{{ $r->receiver->name }}</p>
                                <p class="text-xs text-gray-500">{{ $r->receiver->city ?: '-' }}</p>
                            </div>
                            <span class="text-xs px-3 py-1 rounded-full border border-[#222]">{{ ucfirst($r->status) }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mb-12">
            <h2 class="text-xl font-semibold mb-4">Accepted Partners <span class="text-gray-500 text-sm">({{ $accepted->count() }})</span></h2>
            @if ($accepted->isEmpty())
                <p class="text-gray-500 text-sm">No accepted partners yet.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($accepted as $r)
                        @php $other = $r->sender_id === auth()->id() ? $r->receiver : $r->sender; @endphp
                        <div class="bg-[#111] border border-[#222] rounded-2xl p-5">
                            <p class="font-semibold mb-1">{{ $other->name }}</p>
                            <p class="text-xs text-gray-500 mb-4">{{ $other->sport ? ucfirst($other->sport) : 'Athlete' }} &middot; {{ $other->city ?: '-' }}</p>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('users.show', $other) }}" class="flex-1 text-center px-3 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] text-sm transition">Profile</a>
                                <a href="{{ route('chat.open', $other) }}" class="flex-1 text-center px-3 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] text-sm transition">Chat</a>
                                <form method="POST" action="{{ route('partner-requests.destroy', $r) }}" class="flex-1"
                                      onsubmit="return confirm('Remove this partner?');">
                                    @csrf @method('DELETE')
                                    <button class="w-full px-3 py-2 rounded-xl border border-[#333] hover:border-yellow-500 hover:text-yellow-400 text-sm transition">Remove</button>
                                </form>
                                <form method="POST" action="{{ route('partner-requests.block', $other) }}" class="flex-1"
                                      onsubmit="return confirm('Block this user? They will no longer be able to contact you.');">
                                    @csrf
                                    <button class="w-full px-3 py-2 rounded-xl border border-[#333] hover:border-red-500 hover:text-red-400 text-sm transition">Block</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-4">Blocked <span class="text-gray-500 text-sm">({{ $blocked->count() }})</span></h2>
            @if ($blocked->isEmpty())
                <p class="text-gray-500 text-sm">You haven't blocked anyone.</p>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($blocked as $r)
                        <div class="bg-[#111] border border-[#222] rounded-2xl p-5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold">{{ $r->receiver->name }}</p>
                                <p class="text-xs text-gray-500">Blocked</p>
                            </div>
                            <form method="POST" action="{{ route('partner-requests.unblock', $r) }}">
                                @csrf @method('DELETE')
                                <button class="px-4 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] text-sm transition">Unblock</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
