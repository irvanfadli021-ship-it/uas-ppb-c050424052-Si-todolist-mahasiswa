<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-2xl border border-border bg-surface px-4 py-2 text-sm font-semibold text-text-primary transition hover:border-primary hover:bg-surface-elevated focus:outline-none focus:ring-2 focus:ring-primary/20 disabled:opacity-50']) }}>
    {{ $slot }}
</button>
