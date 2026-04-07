<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-semibold uppercase tracking-wider text-white bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] border border-[var(--brand-700)] hover:brightness-105 focus:outline-none focus:ring-2 focus:ring-[var(--brand-500)] focus:ring-offset-2 transition duration-150 ease-in-out']) }}>
    {{ $slot }}
</button>

