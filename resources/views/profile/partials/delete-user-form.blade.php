<section class="space-y-5">
    <header>
        <h2 class="text-lg font-semibold text-red-400">{{ __('Delete Account') }}</h2>
        <p class="mt-1 text-sm text-gray-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="inline-flex items-center px-5 py-2 bg-red-600 hover:bg-red-700 border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest transition">
        {{ __('Delete Account') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-[#111] text-white">
            @csrf
            @method('delete')

            <h2 class="text-lg font-semibold">{{ __('Are you sure you want to delete your account?') }}</h2>

            <p class="mt-2 text-sm text-gray-400">
                {{ __('Enter your password to confirm permanent deletion.') }}
            </p>

            <div class="mt-6" x-data="{ show: false }">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                <div class="relative">
                    <input id="password" name="password" :type="show ? 'text' : 'password'"
                        placeholder="{{ __('Password') }}"
                        class="block w-3/4 bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2 pr-16" />
                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 left-[calc(75%-3.5rem)] px-3 text-xs text-gray-400 hover:text-[#4da3ff] uppercase tracking-wider">
                        <span x-text="show ? 'Hide' : 'Show'"></span>
                    </button>
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')"
                    class="px-5 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] text-xs uppercase tracking-widest text-white transition">
                    {{ __('Cancel') }}
                </button>
                <button type="submit"
                    class="px-5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-xs uppercase tracking-widest text-white transition">
                    {{ __('Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
