@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full px-4 py-3 rounded-xl border-2 border-gray-200 focus:border-primary-dark focus:ring focus:ring-primary/20 bg-gray-50/50 focus:bg-white transition-all duration-200 text-gray-800 shadow-sm']) }}>
