<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Discover</p>
            <h1 class="text-4xl font-bold">Browse Athletes</h1>
            <p class="text-gray-400 mt-2">Filter by sport, level, or city to find your next training partner.</p>
        </div>

        @if (session('status'))
            <div class="mb-6 px-4 py-3 rounded-xl bg-[#111] border border-[#4da3ff] text-sm">{{ session('status') }}</div>
        @endif

        <form method="GET" class="bg-[#111] border border-[#222] rounded-2xl p-5 mb-8 grid grid-cols-1 sm:grid-cols-4 gap-3">
            <select name="sport" class="bg-[#0a0a0a] border border-[#222] rounded-xl px-3 py-2 text-sm">
                <option value="">All sports</option>
                @foreach (['gym','padel','running','football','basketball','other'] as $opt)
                    <option value="{{ $opt }}" @selected(($filters['sport'] ?? '') === $opt)>{{ ucfirst($opt) }}</option>
                @endforeach
            </select>
            <select name="level" class="bg-[#0a0a0a] border border-[#222] rounded-xl px-3 py-2 text-sm">
                <option value="">All levels</option>
                @foreach (['beginner','intermediate','advanced'] as $opt)
                    <option value="{{ $opt }}" @selected(($filters['level'] ?? '') === $opt)>{{ ucfirst($opt) }}</option>
                @endforeach
            </select>
            <input type="text" name="city" value="{{ $filters['city'] ?? '' }}" placeholder="City"
                class="bg-[#0a0a0a] border border-[#222] rounded-xl px-3 py-2 text-sm" />
            <button class="px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm font-medium">Filter</button>
        </form>

        @if ($users->isEmpty())
            <p class="text-gray-500 text-center py-12">No athletes match your filters yet.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($users as $u)
                    <div class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:border-[#4da3ff]">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-14 h-14 rounded-full bg-[#4da3ff]/20 border border-[#4da3ff]/40 flex items-center justify-center text-lg font-bold text-[#4da3ff]">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-semibold">{{ $u->name }}</h3>
                                <p class="text-xs text-gray-500">{{ $u->city ?: 'Unknown city' }}</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-4 text-xs">
                            @if ($u->sport)<span class="px-2 py-1 rounded-full bg-[#0a0a0a] border border-[#222]">{{ ucfirst($u->sport) }}</span>@endif
                            @if ($u->level)<span class="px-2 py-1 rounded-full bg-[#0a0a0a] border border-[#222]">{{ ucfirst($u->level) }}</span>@endif
                        </div>
                        <p class="text-sm text-gray-400 mb-5 line-clamp-2">{{ $u->goals ?: 'No goals listed.' }}</p>
                        <div class="flex gap-2">
                            <a href="{{ route('users.show', $u) }}" class="flex-1 text-center px-4 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] transition text-sm">View</a>
                            <form method="POST" action="{{ route('partner-requests.store') }}" class="flex-1">
                                @csrf
                                <input type="hidden" name="receiver_id" value="{{ $u->id }}" />
                                <button class="w-full px-4 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm">Connect</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $users->links() }}</div>
        @endif
    </div>
</x-app-layout>
