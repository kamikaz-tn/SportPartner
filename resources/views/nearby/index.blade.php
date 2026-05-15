<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Locations</p>
            <h1 class="text-4xl font-bold">Nearby Sports</h1>
            <p class="text-gray-400 mt-2">Gyms, padel courts and running spots curated by city.</p>
        </div>

        <form method="GET" class="bg-[#111] border border-[#222] rounded-2xl p-5 mb-8 grid grid-cols-1 sm:grid-cols-3 gap-3">
            <input type="text" name="city" value="{{ $filters['city'] ?? '' }}" placeholder="City"
                class="bg-[#0a0a0a] border border-[#222] rounded-xl px-3 py-2 text-sm" />
            <select name="type" class="bg-[#0a0a0a] border border-[#222] rounded-xl px-3 py-2 text-sm">
                <option value="">All types</option>
                @foreach (['gym','padel','running'] as $opt)
                    <option value="{{ $opt }}" @selected(($filters['type'] ?? '') === $opt)>{{ ucfirst($opt) }}</option>
                @endforeach
            </select>
            <button class="px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition text-sm font-medium">Filter</button>
        </form>

        @if ($spots->isEmpty())
            <p class="text-gray-500 text-center py-12">No spots match your filters.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($spots as $spot)
                    <div class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:border-[#4da3ff]">
                        <span class="text-xs px-3 py-1 rounded-full border border-[#222] text-[#4da3ff]">{{ ucfirst($spot->type) }}</span>
                        <h3 class="font-semibold mt-3 mb-1">{{ $spot->name }}</h3>
                        <p class="text-sm text-gray-400">{{ $spot->address }}</p>
                        <p class="text-xs text-gray-500 mt-2">{{ $spot->city }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
