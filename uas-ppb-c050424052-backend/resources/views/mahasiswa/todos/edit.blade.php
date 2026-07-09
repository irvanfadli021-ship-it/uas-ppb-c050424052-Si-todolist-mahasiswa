<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Edit Todo') }}</h2>
                <p class="text-sm text-text-muted">Perbarui detail tugas Anda.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="rounded-[28px] border border-border bg-surface p-8 shadow-sm shadow-slate-950/20">
                <form action="{{ route('mahasiswa.todos.update', $todo) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Judul</label>
                        <input type="text" name="judul" value="{{ old('judul', $todo->judul) }}" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-primary/30" required />
                        @error('judul') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-text-muted">Deskripsi</label>
                        <textarea name="deskripsi" rows="5" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-primary/30">{{ old('deskripsi', $todo->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Kategori</label>
                            <select name="kategori_id" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary">
                                <option value="">Pilih kategori</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $todo->kategori_id) == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Prioritas</label>
                            <select name="prioritas" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary" required>
                                <option value="rendah" {{ old('prioritas', $todo->prioritas) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                                <option value="sedang" {{ old('prioritas', $todo->prioritas) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="tinggi" {{ old('prioritas', $todo->prioritas) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                            @error('prioritas') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline', $todo->deadline?->format('Y-m-d')) }}" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-primary/30" />
                            @error('deadline') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-medium text-text-muted">Status</label>
                            <select name="status" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary" required>
                                <option value="belum_dikerjakan" {{ old('status', $todo->status) == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                                <option value="sedang_dikerjakan" {{ old('status', $todo->status) == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                                <option value="selesai" {{ old('status', $todo->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                            @error('status') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('mahasiswa.todos.index') }}" class="inline-flex items-center px-4 py-2 rounded-2xl border border-border text-text-primary hover:bg-surface-elevated transition">Batal</a>
                        <button type="submit" class="inline-flex items-center px-4 py-2 rounded-2xl bg-gradient-to-r from-primary to-primary-light text-background shadow-glow transition hover:shadow-glowStrong">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
