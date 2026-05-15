<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative mt-1">
                <input id="password" name="password" required autocomplete="new-password"
                    :type="show ? 'text' : 'password'"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="relative mt-1">
                <input id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                    :type="show ? 'text' : 'password'"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-6 gap-4">
            <a class="underline text-sm text-gray-400 hover:text-[#4da3ff] focus:outline-none" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>
            <x-primary-button>{{ __('Register') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
