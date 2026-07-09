<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Dashboard Mahasiswa') }}</h2>
                <p class="mt-1 text-sm text-text-muted">Pantau status tugas dan deadline terdekat dengan visualisasi yang jelas.</p>
            </div>
            <a href="{{ route('mahasiswa.todos.index') }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-primary to-primary-alt px-5 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:brightness-110">Lihat Semua Todo</a>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="grid gap-6 xl:grid-cols-3">
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Belum Dikerjakan</p>
                <p class="mt-4 text-5xl font-bold text-text-primary">{{ $summary['belum_dikerjakan'] }}</p>
                <p class="mt-3 text-sm text-text-muted">Tugas yang belum dimulai.</p>
            </div>
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Sedang Dikerjakan</p>
                <p class="mt-4 text-5xl font-bold text-text-primary">{{ $summary['sedang_dikerjakan'] }}</p>
                <p class="mt-3 text-sm text-text-muted">Tugas yang sedang dalam proses penyelesaian.</p>
            </div>
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <p class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Selesai</p>
                <p class="mt-4 text-5xl font-bold text-text-primary">{{ $summary['selesai'] }}</p>
                <p class="mt-3 text-sm text-text-muted">Tugas yang sudah selesai dikirim.</p>
            </div>
        </div>

        <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20 transition duration-300 hover:bg-surface-elevated">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-xl font-semibold text-text-primary">Todo Mendatang</h3>
                    <p class="text-sm text-text-muted">Tugas yang memiliki tenggat waktu terdekat.</p>
                </div>
            </div>

            <div class="mt-6 space-y-4">
                @forelse($upcomingTodos as $todo)
                    <div class="rounded-[28px] border border-border bg-surface-elevated p-5 transition duration-200 hover:border-primary hover:bg-surface shadow-sm">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h4 class="text-lg font-semibold text-text-primary">{{ $todo->judul }}</h4>
                                <p class="mt-2 text-sm text-text-muted">{{ $todo->kategori?->nama_kategori ?? 'Tanpa kategori' }}</p>
                            </div>
                            <span class="rounded-full bg-surface px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-text-primary">{{ $todo->prioritas }}</span>
                        </div>
                        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between text-sm text-text-muted">
                            <span>{{ $todo->deadline?->format('d M Y') ?? 'Tanpa deadline' }}</span>
                            <a href="{{ route('mahasiswa.todos.show', $todo) }}" class="text-primary hover:text-primary-light transition duration-200">Detail</a>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[28px] border border-border bg-surface-elevated p-8 text-center text-text-muted">
                        <p class="text-lg font-semibold text-text-primary">Belum ada todo dengan deadline.</p>
                        <p class="mt-2 text-sm">Tambahkan tugas baru untuk mulai mengorganisir hari kamu.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
