<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Buat Todo Baru') }}</h2>
                <p class="text-sm text-text-muted">Tambahkan tugas agar bisa dikelola dengan lebih mudah.</p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="max-w-4xl mx-auto">
            <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20 transition duration-300 hover:bg-surface-elevated">
                <form action="{{ route('mahasiswa.todos.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" required />
                        @error('judul') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Deskripsi</label>
                        <textarea name="deskripsi" rows="5" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Kategori</label>
                            <select name="kategori_id" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">
                                <option value="">Pilih kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Prioritas</label>
                            <select name="prioritas" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" required>
                                <option value="">Pilih prioritas</option>
                                <option value="rendah" {{ old('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="sedang" {{ old('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="tinggi" {{ old('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                            @error('prioritas') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline') }}" class="mt-2 block w-full rounded-2xl border border-border bg-background px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25" />
                            @error('deadline') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('mahasiswa.todos.index') }}" class="inline-flex items-center justify-center rounded-2xl border border-border bg-surface px-5 py-3 text-sm font-semibold text-text-primary transition duration-200 hover:border-primary hover:text-primary">Batal</a>
                        <button type="submit" class="inline-flex items-center justify-center rounded-2xl bg-gradient-to-r from-primary to-cyan-400 px-5 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:shadow-[0_0_24px_rgba(99,102,241,0.35)]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
