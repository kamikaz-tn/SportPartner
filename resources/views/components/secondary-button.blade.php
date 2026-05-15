<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-5 py-2 bg-transparent border border-[#333] hover:border-[#4da3ff] rounded-xl font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-[#4da3ff] focus:ring-offset-2 focus:ring-offset-[#0a0a0a] disabled:opacity-25 transition']) }}>
    {{ $slot }}
</button>
