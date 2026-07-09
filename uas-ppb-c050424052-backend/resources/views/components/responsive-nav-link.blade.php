@props(['active'])

@php
$classes = ($active ?? false)
            ? 'relative block w-full ps-3 pe-4 py-2 text-start text-base font-medium text-text-primary bg-surface-elevated focus:outline-none focus:text-text-primary focus:bg-surface transition duration-150 ease-in-out before:absolute before:inset-y-0 before:left-0 before:w-1 before:rounded-r-full before:bg-gradient-to-b before:from-primary before:to-primary-alt'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-text-muted hover:text-text-primary hover:bg-surface-elevated hover:border-border focus:outline-none focus:text-text-primary focus:bg-surface-elevated focus:border-border transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
