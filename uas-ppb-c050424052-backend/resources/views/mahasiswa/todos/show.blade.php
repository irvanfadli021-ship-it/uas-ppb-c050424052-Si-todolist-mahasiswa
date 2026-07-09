<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Detail Todo') }}</h2>
                <p class="text-sm text-text-muted">Lihat dan kelola sub-task dari tugas ini.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('mahasiswa.todos.edit', $todo) }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-primary to-cyan-400 px-5 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:shadow-[0_0_24px_rgba(99,102,241,0.35)]">Edit Todo</a>
                <a href="{{ route('mahasiswa.todos.index') }}" class="inline-flex items-center rounded-2xl border border-border bg-surface px-5 py-3 text-sm font-semibold text-text-primary transition duration-200 hover:border-primary hover:text-primary">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="rounded-[28px] border border-border bg-surface p-6 shadow-sm shadow-slate-950/20">
            @if(session('success'))
                <div class="mb-4 rounded-2xl border border-success/30 bg-success/10 p-4 text-success">{{ session('success') }}</div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2">
                <div class="rounded-3xl border border-border bg-surface-elevated p-5">
                    <p class="text-sm font-medium text-text-muted">Judul</p>
                    <p class="mt-2 text-lg font-semibold text-text-primary">{{ $todo->judul }}</p>
                </div>
                <div class="rounded-3xl border border-border bg-surface-elevated p-5">
                    <p class="text-sm font-medium text-text-muted">Status</p>
                    <p class="mt-2 inline-flex items-center rounded-full bg-surface px-3 py-1 text-sm font-semibold text-text-primary">{{ ucfirst(str_replace('_', ' ', $todo->status)) }}</p>
                </div>
                <div class="rounded-3xl border border-border bg-surface-elevated p-5">
                    <p class="text-sm font-medium text-text-muted">Prioritas</p>
                    <p class="mt-2 inline-flex items-center rounded-full bg-surface px-3 py-1 text-sm font-semibold text-text-primary">{{ ucfirst($todo->prioritas) }}</p>
                </div>
                <div class="rounded-3xl border border-border bg-surface-elevated p-5">
                    <p class="text-sm font-medium text-text-muted">Deadline</p>
                    <p class="mt-2 text-text-primary">{{ $todo->deadline?->format('d M Y') ?? 'Tanpa deadline' }}</p>
                </div>
            </div>

            <div class="mt-6 rounded-[28px] border border-border bg-surface-elevated p-6">
                <h3 class="text-lg font-semibold text-text-primary">Deskripsi</h3>
                <p class="mt-3 text-text-muted">{{ $todo->deskripsi ?? 'Tidak ada deskripsi tambahan.' }}</p>
            </div>
        </div>

        <div class="rounded-[28px] border border-border bg-surface p-6 shadow-sm shadow-slate-950/20">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-text-primary">Sub-tasks</h3>
                    <p class="text-sm text-text-muted">Tambahkan atau tandai sub-task selesai.</p>
                </div>
            </div>

            <div class="mt-6 space-y-4">
                @forelse($todo->subTasks as $subtask)
                    <div class="rounded-[28px] border border-border bg-surface-elevated p-5 transition duration-200 hover:border-primary hover:bg-surface shadow-sm">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-text-primary">{{ $subtask->judul_subtask }}</p>
                                <p class="text-sm text-text-muted">Urutan {{ $subtask->urutan + 1 }}</p>
                            </div>
                            <form action="{{ route('mahasiswa.todos.subtasks.update', [$todo, $subtask]) }}" method="POST" class="flex items-center gap-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_selesai" value="0" />
                                <button type="submit" name="is_selesai" value="{{ $subtask->is_selesai ? 0 : 1 }}" class="inline-flex items-center rounded-full border border-border bg-surface px-4 py-2 text-sm font-semibold text-text-primary transition duration-200 hover:border-primary hover:text-primary">
                                    {{ $subtask->is_selesai ? 'Batalkan Selesai' : 'Tandai Selesai' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="rounded-[28px] border border-border bg-surface-elevated p-6 text-center text-text-muted">
                        <p class="text-lg font-semibold text-text-primary">Belum ada sub-task.</p>
                    </div>
                @endforelse
            </div>

            <form action="{{ route('mahasiswa.todos.subtasks.store', $todo) }}" method="POST" class="mt-6 rounded-[28px] border border-border bg-surface-elevated p-6">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-text-muted">Judul Sub-task</label>
                        <input type="text" name="judul_subtask" value="{{ old('judul_subtask') }}" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" required />
                        @error('judul_subtask') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="inline-flex w-full items-center justify-center rounded-2xl bg-gradient-to-r from-primary to-cyan-400 px-4 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:shadow-[0_0_24px_rgba(99,102,241,0.35)]">Tambah Sub-task</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
