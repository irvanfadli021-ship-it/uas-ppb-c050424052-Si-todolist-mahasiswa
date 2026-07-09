<x-guest-layout>
    <div class="mb-6 rounded-3xl border border-border bg-surface p-6 text-text-primary shadow-sm shadow-slate-950/20">
        <p class="text-sm text-text-muted">{{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-2xl border border-success/25 bg-success/10 p-4 text-sm text-success">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="text-sm text-primary hover:text-primary-light transition">{{ __('Log Out') }}</button>
        </form>
    </div>
</x-guest-layout>
