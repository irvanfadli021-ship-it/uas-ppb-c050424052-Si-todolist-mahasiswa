<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Kategoris') }}</h2>
                <p class="text-sm text-text-muted">Kelola kategori untuk tugas mahasiswa.</p>
            </div>

            <a href="{{ route('admin.kategoris.create') }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-primary to-secondary px-4 py-2 text-sm font-semibold text-background shadow-glow transition hover:opacity-95">
                {{ __('Tambah Kategori') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-6 rounded-3xl border border-success/25 bg-success/10 p-4 text-sm text-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-[28px] border border-border bg-surface p-4 shadow-soft">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-border text-sm text-text-primary">
                        <thead class="bg-surface-elevated text-text-muted text-xs uppercase tracking-[0.24em]">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold">Nama Kategori</th>
                                <th class="px-6 py-4 text-left font-semibold">Warna</th>
                                <th class="px-6 py-4 text-left font-semibold">Total Todo</th>
                                <th class="px-6 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border bg-surface">
                            @forelse($kategoris as $kategori)
                                <tr class="transition hover:bg-surface-elevated">
                                    <td class="px-6 py-4 text-text-primary">{{ $kategori->nama_kategori }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em]" style="color: {{ $kategori->warna }}; background-color: {{ $kategori->warna }}20;">
                                            <span class="h-2.5 w-2.5 rounded-full" style="background-color: {{ $kategori->warna }}"></span>
                                            {{ $kategori->warna }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">{{ $kategori->todos()->count() }}</td>
                                    <td class="px-6 py-4 text-right space-x-2">
                                        <a href="{{ route('admin.kategoris.edit', $kategori) }}" class="inline-flex items-center rounded-2xl border border-border bg-surface px-3 py-2 text-sm font-medium text-text-primary transition hover:border-primary hover:bg-surface-elevated">Edit</a>
                                        <form action="{{ route('admin.kategoris.destroy', $kategori) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-2xl bg-danger px-3 py-2 text-sm font-semibold text-background transition hover:bg-danger/90">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-text-muted">Belum ada kategori.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
