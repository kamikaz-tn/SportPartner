<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-white">{{ __('Update Password') }}</h2>
        <p class="mt-1 text-sm text-gray-400">{{ __('Ensure your account is using a long, random password to stay secure.') }}</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        <div x-data="{ show: false }">
            <x-input-label for="update_password_current_password" :value="__('Current Password')" />
            <div class="relative mt-1">
                <input id="update_password_current_password" name="current_password" :type="show ? 'text' : 'password'" autocomplete="current-password"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div x-data="{ show: false }">
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <div class="relative mt-1">
                <input id="update_password_password" name="password" :type="show ? 'text' : 'password'" autocomplete="new-password"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div x-data="{ show: false }">
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <div class="relative mt-1">
                <input id="update_password_password_confirmation" name="password_confirmation" :type="show ? 'text' : 'password'" autocomplete="new-password"
                    class="block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                <button type="button" @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                    <span x-text="show ? 'Hide' : 'Show'"></span>
                </button>
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
