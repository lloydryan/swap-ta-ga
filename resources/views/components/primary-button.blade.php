<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider text-white shadow-sm transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-[var(--brand-500)] focus:ring-offset-2']) }} data-brand-btn>
    {{ $slot }}
</button>

