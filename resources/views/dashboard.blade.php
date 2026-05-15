<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-10">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Dashboard</p>
            <h1 class="text-4xl font-bold">Welcome back, <span class="text-[#4da3ff]">{{ auth()->user()->name }}</span></h1>
            <p class="text-gray-400 mt-2">Your training network, all in one place.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-10">
            <div class="bg-[#111] border border-[#222] rounded-2xl p-6">
                <p class="text-gray-400 text-sm mb-1">Pending Requests</p>
                <p class="text-3xl font-bold text-[#4da3ff]">{{ $pendingIncoming }}</p>
            </div>
            <div class="bg-[#111] border border-[#222] rounded-2xl p-6">
                <p class="text-gray-400 text-sm mb-1">Accepted Partners</p>
                <p class="text-3xl font-bold text-[#4da3ff]">{{ $acceptedPartners }}</p>
            </div>
            <div class="bg-[#111] border border-[#222] rounded-2xl p-6">
                <p class="text-gray-400 text-sm mb-1">Unread Messages</p>
                <p class="text-3xl font-bold text-[#4da3ff]">{{ $unreadMessages }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <a href="{{ route('browse.index') }}" class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:-translate-y-1 hover:border-[#4da3ff] block">
                <h3 class="text-lg font-semibold mb-2">Browse Partners</h3>
                <p class="text-gray-400 text-sm">Discover athletes near you and match by sport and level.</p>
            </a>
            <a href="{{ route('partners.index') }}" class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:-translate-y-1 hover:border-[#4da3ff] block">
                <h3 class="text-lg font-semibold mb-2">My Partners</h3>
                <p class="text-gray-400 text-sm">Review incoming, sent, and accepted partner requests.</p>
            </a>
            <a href="{{ route('chat.index') }}" class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:-translate-y-1 hover:border-[#4da3ff] block">
                <h3 class="text-lg font-semibold mb-2">Chat</h3>
                <p class="text-gray-400 text-sm">Talk to your accepted partners in realtime.</p>
            </a>
            <a href="{{ route('nearby.index') }}" class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:-translate-y-1 hover:border-[#4da3ff] block">
                <h3 class="text-lg font-semibold mb-2">Nearby Sports</h3>
                <p class="text-gray-400 text-sm">Find gyms, padel courts, and running spots in your city.</p>
            </a>
            <a href="{{ route('profile.edit') }}" class="bg-[#111] border border-[#222] rounded-2xl p-6 transition hover:-translate-y-1 hover:border-[#4da3ff] block">
                <h3 class="text-lg font-semibold mb-2">Edit Profile</h3>
                <p class="text-gray-400 text-sm">Update your sport, level, city, and goals.</p>
            </a>
        </div>
    </div>
</x-app-layout>
