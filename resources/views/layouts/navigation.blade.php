<nav x-data="{ open: false }" class="bg-[#050505] border-b border-[#1a1a1a]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-xl font-extrabold tracking-widest text-white">
                        SPORT <span class="text-[#4da3ff]">PARTNER</span>
                    </a>
                </div>

                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex sm:items-center">
                    @php
                        $linkClass = 'inline-flex items-center px-3 py-2 text-sm font-medium text-gray-300 hover:text-white transition';
                        $activeClass = 'text-[#4da3ff]';
                    @endphp
                    <a href="{{ route('home') }}" class="{{ $linkClass }} {{ request()->routeIs('home') ? $activeClass : '' }}">Home</a>
                    <a href="{{ route('dashboard') }}" class="{{ $linkClass }} {{ request()->routeIs('dashboard') ? $activeClass : '' }}">Dashboard</a>
                    <a href="{{ route('browse.index') }}" class="{{ $linkClass }} {{ request()->routeIs('browse.*') ? $activeClass : '' }}">Browse</a>
                    <a href="{{ route('partners.index') }}" class="{{ $linkClass }} {{ request()->routeIs('partners.*') ? $activeClass : '' }}">Partners</a>
                    <a href="{{ route('chat.index') }}" class="{{ $linkClass }} {{ request()->routeIs('chat.*') ? $activeClass : '' }}">Chat</a>
                    <a href="{{ route('nearby.index') }}" class="{{ $linkClass }} {{ request()->routeIs('nearby.*') ? $activeClass : '' }}">Nearby</a>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-[#222] text-sm leading-4 font-medium rounded-xl text-gray-300 bg-[#111] hover:border-[#4da3ff] hover:text-white focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <x-dropdown-link :href="route('users.show', Auth::user())">{{ __('View Public Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-white hover:bg-[#111] focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0a0a0a] border-t border-[#1a1a1a]">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('home')">Home</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('browse.index')" :active="request()->routeIs('browse.*')">Browse</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('partners.index')" :active="request()->routeIs('partners.*')">Partners</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('chat.index')" :active="request()->routeIs('chat.*')">Chat</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('nearby.index')" :active="request()->routeIs('nearby.*')">Nearby</x-responsive-nav-link>
        </div>
        <div class="pt-4 pb-1 border-t border-[#1a1a1a]">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
