<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-primary-dark to-green-600 hover:from-green-700 hover:to-primary-dark border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-wider hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5 cursor-pointer']) }}>
    {{ $slot }}
</button>
