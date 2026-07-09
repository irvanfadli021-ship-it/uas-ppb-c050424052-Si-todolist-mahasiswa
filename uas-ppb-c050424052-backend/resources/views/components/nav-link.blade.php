@props(['active'])

@php
$classes = ($active ?? false)
            ? 'relative inline-flex items-center px-4 py-2 text-sm font-medium leading-5 text-text-primary focus:outline-none transition duration-150 ease-in-out before:absolute before:inset-y-0 before:left-0 before:w-1 before:rounded-r-full before:bg-gradient-to-b before:from-primary before:to-primary-alt'
            : 'inline-flex items-center px-4 py-2 text-sm font-medium leading-5 text-text-muted hover:text-text-primary hover:bg-surface-elevated hover:border-border focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
