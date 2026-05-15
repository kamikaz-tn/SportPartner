@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-[#0a0a0a] border border-[#222] text-white placeholder-gray-500 focus:border-[#4da3ff] focus:ring-[#4da3ff] rounded-xl px-4 py-2']) }}>
