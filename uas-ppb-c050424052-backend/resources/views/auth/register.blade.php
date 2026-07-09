<x-guest-layout>
    <div class="mb-6 rounded-3xl border border-border bg-surface p-6 text-center shadow-sm shadow-slate-950/20">
        <h1 class="text-3xl font-semibold tracking-tight text-text-primary">Buat Akun Baru</h1>
        <p class="mt-2 text-sm text-text-muted">Isi detail Anda untuk memulai.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-6">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-text-muted">{{ __('Name') }}</label>
            <input id="name" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-text-muted">{{ __('Email') }}</label>
            <input id="email" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="nim" class="block text-sm font-medium text-text-muted">{{ __('NIM') }}</label>
            <input id="nim" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="text" name="nim" :value="old('nim')" required autocomplete="nim" />
            <x-input-error :messages="$errors->get('nim')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="kampus" class="block text-sm font-medium text-text-muted">{{ __('Kampus') }}</label>
            <input id="kampus" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="text" name="kampus" :value="old('kampus')" required autocomplete="organization" />
            <x-input-error :messages="$errors->get('kampus')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="no_hp" class="block text-sm font-medium text-text-muted">{{ __('No. HP') }}</label>
            <input id="no_hp" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="text" name="no_hp" :value="old('no_hp')" required autocomplete="tel" />
            <x-input-error :messages="$errors->get('no_hp')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-text-muted">{{ __('Password') }}</label>
            <input id="password" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-danger" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-text-muted">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-danger" />
        </div>

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm text-primary hover:text-primary-light transition" href="{{ route('login') }}">{{ __('Already registered?') }}</a>
            <x-primary-button class="w-full sm:w-auto">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
