<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Dashboard') }}</h2>
                <p class="mt-1 text-sm text-text-muted">Ringkasan aplikasi dan akses cepat sesuai peran Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="rounded-[28px] border border-border bg-surface p-8 shadow-glow">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="rounded-3xl bg-background/80 p-6 border border-border">
                    <p class="text-sm uppercase tracking-[0.24em] text-text-muted">Nama</p>
                    <p class="mt-3 text-lg font-semibold text-text-primary">{{ Auth::user()->name }}</p>
                </div>
                <div class="rounded-3xl bg-background/80 p-6 border border-border">
                    <p class="text-sm uppercase tracking-[0.24em] text-text-muted">Email</p>
                    <p class="mt-3 text-lg font-semibold text-text-primary">{{ Auth::user()->email }}</p>
                </div>
                <div class="rounded-3xl bg-background/80 p-6 border border-border">
                    <p class="text-sm uppercase tracking-[0.24em] text-text-muted">Role</p>
                    <p class="mt-3 text-lg font-semibold text-text-primary">{{ ucfirst(Auth::user()->role) }}</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20">
                <h3 class="text-lg font-semibold text-text-primary">{{ __('Selamat datang kembali!') }}</h3>
                <p class="mt-3 text-sm text-text-muted">Berikut beberapa tempat yang bisa Anda buka sekarang.</p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.kategoris.index') }}" class="rounded-2xl border border-border bg-background px-5 py-4 text-sm font-semibold text-text-primary transition hover:border-primary hover:bg-surface-elevated">Kelola Kategori</a>
                        <a href="{{ route('admin.users.index') }}" class="rounded-2xl border border-border bg-background px-5 py-4 text-sm font-semibold text-text-primary transition hover:border-primary hover:bg-surface-elevated">Manajemen Users</a>
                    @else
                        <a href="{{ route('mahasiswa.todos.index') }}" class="rounded-2xl border border-border bg-background px-5 py-4 text-sm font-semibold text-text-primary transition hover:border-primary hover:bg-surface-elevated">Lihat Todos</a>
                        <a href="{{ route('profile.edit') }}" class="rounded-2xl border border-border bg-background px-5 py-4 text-sm font-semibold text-text-primary transition hover:border-primary hover:bg-surface-elevated">Edit Profil</a>
                    @endif
                </div>
            </div>

            <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20">
                <h3 class="text-lg font-semibold text-text-primary">Status masuk</h3>
                <p class="mt-3 text-sm text-text-muted">Anda sudah berhasil masuk ke aplikasi. Selamat menggunakan sistem manajemen tugas.</p>
                <div class="mt-6 rounded-3xl bg-background/80 p-6 border border-border">
                    <p class="text-sm font-semibold text-text-primary">{{ __('Tanggal masuk') }}</p>
                    <p class="mt-2 text-sm text-text-muted">{{ now()->format('d F Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
