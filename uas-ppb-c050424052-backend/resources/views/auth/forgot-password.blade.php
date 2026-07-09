<x-guest-layout>
    <div class="mb-6 rounded-3xl border border-border bg-surface p-6 text-text-primary shadow-sm shadow-slate-950/20">
        <p class="text-sm text-text-muted">{{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}</p>
    </div>

    <x-auth-session-status class="mb-4 text-text-primary" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-text-muted">{{ __('Email') }}</label>
            <input id="email" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-danger" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                {{ __('Email Password Reset Link') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
