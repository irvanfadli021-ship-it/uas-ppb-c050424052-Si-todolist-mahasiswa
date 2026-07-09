<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Edit Kategori') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20">
                <form action="{{ route('admin.kategoris.update', $kategori) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Nama Kategori</label>
                        <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-primary/30" />
                        @error('nama_kategori') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Warna</label>
                        <input type="color" name="warna" value="{{ old('warna', $kategori->warna) }}" class="mt-2 h-12 w-20 rounded-2xl border border-border bg-surface-elevated p-1" />
                        @error('warna') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.kategoris.index') }}" class="inline-flex items-center px-4 py-2 rounded-2xl border border-border text-text-primary hover:bg-surface-elevated transition">Batal</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-2xl bg-gradient-to-r from-primary to-primary-light text-background shadow-glow transition hover:shadow-glowStrong">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
