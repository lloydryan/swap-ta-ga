@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-lg shadow-sm w-full transition duration-150 ease-in-out']) }} data-brand-input>

