<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-text-primary leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-surface border border-border rounded-3xl shadow-sm">
                <div class="max-w-xl">
                    <section>
                        <header>
                            <h2 class="text-lg font-medium text-text-primary">{{ __('Mahasiswa Information') }}</h2>
                            <p class="mt-1 text-sm text-text-muted">
                                {{ __('NIM, Kampus, dan nomor telepon yang terkait dengan akun Anda.') }}
                            </p>
                        </header>

                        <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-3xl bg-background p-4 border border-border">
                                <dt class="text-sm font-medium text-text-muted">{{ __('NIM') }}</dt>
                                <dd class="mt-2 text-base font-semibold text-text-primary">{{ optional($user->mahasiswa)->nim ?? __('Tidak tersedia') }}</dd>
                            </div>
                            <div class="rounded-3xl bg-background p-4 border border-border">
                                <dt class="text-sm font-medium text-text-muted">{{ __('Kampus') }}</dt>
                                <dd class="mt-2 text-base font-semibold text-text-primary">{{ optional($user->mahasiswa)->kampus ?? __('Tidak tersedia') }}</dd>
                            </div>
                            <div class="sm:col-span-2 rounded-3xl bg-background p-4 border border-border">
                                <dt class="text-sm font-medium text-text-muted">{{ __('No. HP') }}</dt>
                                <dd class="mt-2 text-base font-semibold text-text-primary">{{ optional($user->mahasiswa)->no_hp ?? __('Tidak tersedia') }}</dd>
                            </div>
                        </dl>
                    </section>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-surface border border-border rounded-3xl shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-surface border border-border rounded-3xl shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-surface border border-border rounded-3xl shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
