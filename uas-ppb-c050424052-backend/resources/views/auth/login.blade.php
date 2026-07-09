<x-guest-layout>
    <div class="mb-8 rounded-[28px] border border-border bg-surface p-10 shadow-glow">
        <div class="space-y-3 text-center">
            <div class="inline-flex items-center justify-center rounded-full bg-primary/10 px-4 py-2 text-xs uppercase tracking-[0.4em] text-primary">SI To-Do List Mahasiswa</div>
            <div>
                <h1 class="text-4xl font-semibold tracking-tight text-text-primary">Masuk ke akun Anda</h1>
                <p class="mt-3 text-sm text-text-muted">Gunakan email dan password yang terdaftar untuk membuka dashboard tugas.</p>
            </div>
        </div>
    </div>

    <x-auth-session-status class="mb-4 text-sm text-success" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-text-muted">{{ __('Email') }}</label>
            <input id="email" class="w-full rounded-xl border border-border bg-surface-elevated px-4 py-3 text-text-primary shadow-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-danger" />
        </div>

        <div class="space-y-2">
            <label for="password" class="block text-sm font-medium text-text-muted">{{ __('Password') }}</label>
            <input id="password" class="w-full rounded-xl border border-border bg-surface-elevated px-4 py-3 text-text-primary shadow-sm outline-none transition focus:border-primary focus:ring-2 focus:ring-primary/30" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-danger" />
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-text-muted">
                <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-border bg-background text-primary shadow-sm focus:ring-primary" name="remember">
                <span>{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-primary hover:text-primary-light transition duration-200" href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
            @endif
        </div>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-primary to-primary-alt px-5 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:brightness-110">{{ __('Log in') }}</button>
    </form>
</x-guest-layout>
