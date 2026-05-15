<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-5">
        <div class="mb-2">
            <p class="tracking-[0.4em] text-[#4da3ff] text-xs uppercase mb-3">Account</p>
            <h1 class="text-4xl font-bold">Profile</h1>
        </div>

        <div class="bg-[#111] border border-[#222] rounded-2xl p-6 sm:p-8">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-[#111] border border-[#222] rounded-2xl p-6 sm:p-8">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-[#111] border border-red-900/40 rounded-2xl p-6 sm:p-8">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
