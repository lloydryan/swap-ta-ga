@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full px-4 py-2 text-start text-base font-semibold text-white bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] border-l-4 border-[var(--brand-700)] transition duration-150 ease-in-out'
            : 'block w-full px-4 py-2 text-start text-base font-medium text-[var(--brand-700)] hover:text-[var(--brand-800)] hover:bg-red-50 border-l-4 border-transparent transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>

