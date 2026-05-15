<section>
    <header class="mb-6">
        <h2 class="text-lg font-semibold text-white">{{ __('Profile Information') }}</h2>
        <p class="mt-1 text-sm text-gray-400">{{ __("Update your account details and athlete profile.") }}</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                <x-input-label for="sport" :value="__('Sport')" />
                <select id="sport" name="sport"
                    class="mt-1 block w-full bg-[#0a0a0a] border border-[#222] text-white rounded-xl px-4 py-2 focus:border-[#4da3ff] focus:ring-[#4da3ff]">
                    <option value="">Choose...</option>
                    @foreach (['gym','padel','running','football','basketball','other'] as $opt)
                        <option value="{{ $opt }}" @selected(old('sport', $user->sport) === $opt)>{{ ucfirst($opt) }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('sport')" />
            </div>

            <div>
                <x-input-label for="level" :value="__('Level')" />
                <select id="level" name="level"
                    class="mt-1 block w-full bg-[#0a0a0a] border border-[#222] text-white rounded-xl px-4 py-2 focus:border-[#4da3ff] focus:ring-[#4da3ff]">
                    <option value="">Choose...</option>
                    @foreach (['beginner','intermediate','advanced'] as $opt)
                        <option value="{{ $opt }}" @selected(old('level', $user->level) === $opt)>{{ ucfirst($opt) }}</option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('level')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="city" :value="__('City')" />
                <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $user->city)" autocomplete="address-level2" />
                <x-input-error class="mt-2" :messages="$errors->get('city')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="bio" :value="__('Bio')" />
                <textarea id="bio" name="bio" rows="3"
                    class="mt-1 block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 rounded-xl px-4 py-2 focus:border-[#4da3ff] focus:ring-[#4da3ff]">{{ old('bio', $user->bio) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('bio')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="goals" :value="__('Goals')" />
                <textarea id="goals" name="goals" rows="3"
                    class="mt-1 block w-full bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 rounded-xl px-4 py-2 focus:border-[#4da3ff] focus:ring-[#4da3ff]">{{ old('goals', $user->goals) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('goals')" />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="text-sm text-gray-400">
                {{ __('Your email address is unverified.') }}
                <button form="send-verification" class="underline text-[#4da3ff] hover:text-[#2f8fff]">
                    {{ __('Click here to re-send the verification email.') }}
                </button>
            </p>
            @if (session('status') === 'verification-link-sent')
                <p class="font-medium text-sm text-green-400">{{ __('A new verification link has been sent to your email address.') }}</p>
            @endif
        @endif

        <div class="flex items-center gap-4 pt-2">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-400">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
