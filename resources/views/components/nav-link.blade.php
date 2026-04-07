@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] border border-[var(--brand-700)] shadow-sm transition duration-150 ease-in-out'
            : 'inline-flex items-center px-3 py-2 rounded-lg text-sm font-medium text-[var(--brand-700)] hover:text-[var(--brand-800)] hover:bg-red-50 border border-transparent hover:border-red-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

