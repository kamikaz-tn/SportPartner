<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ show: false }">
            <x-input-label for="password" :value="__('Password')" />

            <div class="relative mt-1">
                <input id="password" name="password" required autocomplete="current-password"
                    :type="show ? 'text' : 'password'"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-[#333] bg-[#0a0a0a] text-[#4da3ff] focus:ring-[#4da3ff]" name="remember">
                <span class="ms-2 text-sm text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6 gap-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-400 hover:text-[#4da3ff] focus:outline-none" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button>{{ __('Log in') }}</x-primary-button>
        </div>

        <p class="mt-6 text-center text-sm text-gray-500">
            {{ __("Don't have an account?") }}
            <a href="{{ route('register') }}" class="text-[#4da3ff] hover:underline">{{ __('Register') }}</a>
        </p>
    </form>
</x-guest-layout>
