<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-5 py-2 bg-[#4da3ff] hover:bg-[#2f8fff] border border-transparent rounded-xl font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-[#4da3ff] focus:ring-offset-2 focus:ring-offset-[#0a0a0a] transition']) }}>
    {{ $slot }}
</button>
