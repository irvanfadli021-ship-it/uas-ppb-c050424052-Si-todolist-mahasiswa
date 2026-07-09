<x-guest-layout>
    <div class="mb-6 rounded-3xl border border-border bg-surface p-6 text-text-primary shadow-sm shadow-slate-950/20">
        <p class="text-sm text-text-muted">{{ __('This is a secure area of the application. Please confirm your password before continuing.') }}</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <div>
            <label for="password" class="block text-sm font-medium text-text-muted">{{ __('Password') }}</label>
            <input id="password" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-danger" />
        </div>

        <div class="flex justify-end">
            <x-primary-button>
                {{ __('Confirm') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
