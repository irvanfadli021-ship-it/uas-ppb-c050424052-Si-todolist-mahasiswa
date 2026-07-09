<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Admin Dashboard') }}</h2>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <h3 class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Belum Dikerjakan</h3>
                <p class="mt-4 text-4xl font-bold text-text-primary">{{ $statusCounts->get('belum_dikerjakan', 0) }}</p>
            </div>
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <h3 class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Sedang Dikerjakan</h3>
                <p class="mt-4 text-4xl font-bold text-text-primary">{{ $statusCounts->get('sedang_dikerjakan', 0) }}</p>
            </div>
            <div class="rounded-[28px] border border-border bg-surface p-6 shadow-glow transition duration-300 hover:bg-surface-elevated">
                <h3 class="text-xs font-semibold uppercase tracking-[0.24em] text-text-muted">Selesai</h3>
                <p class="mt-4 text-4xl font-bold text-text-primary">{{ $statusCounts->get('selesai', 0) }}</p>
            </div>
        </div>

        <div class="rounded-[28px] border border-border bg-surface p-6 shadow-sm shadow-slate-950/20">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-text-primary">Kategori Todo</h3>
                    <p class="text-sm text-text-muted">Jumlah todo per kategori.</p>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($kategoriCounts as $kategori)
                    <div class="rounded-[28px] border border-border bg-surface-elevated p-4 transition duration-200 hover:border-primary hover:bg-surface shadow-sm">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-text-primary">{{ $kategori->nama_kategori }}</p>
                                <p class="mt-2 text-sm text-text-muted">{{ $kategori->todos_count }} todo</p>
                            </div>
                            <span class="h-8 w-8 rounded-full" style="background-color: {{ $kategori->warna }}"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
