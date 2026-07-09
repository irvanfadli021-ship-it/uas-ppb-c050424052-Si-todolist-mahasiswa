<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-text-primary">{{ __('Todo Saya') }}</h2>
                <p class="text-sm text-text-muted">Kelola tugas dan target penyelesaian Anda.</p>
            </div>

            <a href="{{ route('mahasiswa.todos.create') }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-primary to-cyan-400 px-5 py-3 text-sm font-semibold text-background shadow-glow transition duration-200 hover:shadow-[0_0_24px_rgba(99,102,241,0.35)]">Tambah Todo</a>
        </div>
    </x-slot>

    <div class="space-y-6 py-6">
        <div class="rounded-[28px] border border-border bg-surface p-6 shadow-sm shadow-slate-950/20">
            <form method="GET" class="grid gap-4 sm:grid-cols-4">
                <div>
                    <label class="text-sm font-medium text-text-muted">Kategori</label>
                    <select name="kategori_id" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">
                        <option value="">Semua</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-text-muted">Status</label>
                    <select name="status" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">
                        <option value="">Semua</option>
                        <option value="belum_dikerjakan" {{ request('status') == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                        <option value="sedang_dikerjakan" {{ request('status') == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-text-muted">Prioritas</label>
                    <select name="prioritas" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">
                        <option value="">Semua</option>
                        <option value="rendah" {{ request('prioritas') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ request('prioritas') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ request('prioritas') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
                <div>
                    <label class="text-sm font-medium text-text-muted">Urutkan</label>
                    <select name="sort" class="mt-2 block w-full rounded-2xl border border-border bg-surface-elevated px-4 py-3 text-text-primary focus:border-primary focus:ring-1 focus:ring-primary/25">
                        <option value="created_at" {{ request('sort') != 'deadline' ? 'selected' : '' }}>Terbaru</option>
                        <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            @if(session('success'))
                <div class="rounded-2xl border border-success/30 bg-success/10 p-4 text-success">
                    {{ session('success') }}
                </div>
            @endif

            @forelse($todos as $todo)
                <article class="rounded-[28px] border border-border bg-surface p-6 shadow-sm transition duration-200 hover:border-primary hover:bg-surface-elevated">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div class="flex items-center gap-3">
                        <h3 class="text-xl font-semibold text-text-primary">{{ $todo->judul }}</h3>
                        @if($todo->status === 'selesai')
                            <span class="inline-flex items-center rounded-full bg-success/10 px-3 py-1 text-sm font-semibold text-success">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                                Selesai
                            </span>
                        @endif
                    </div>
                            <p class="mt-2 text-sm text-text-muted">{{ Str::limit($todo->deskripsi, 120) }}</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-sm">
                                <span class="rounded-full bg-surface-elevated px-3 py-1 text-text-primary">{{ $todo->kategori?->nama_kategori ?? 'Tanpa kategori' }}</span>
                                <span class="rounded-full bg-surface-elevated/80 px-3 py-1 text-text-primary">{{ ucfirst($todo->prioritas) }}</span>
                                <span class="rounded-full bg-surface-elevated px-3 py-1 text-text-primary">{{ ucfirst(str_replace('_', ' ', $todo->status)) }}</span>
                            </div>
                        </div>
                        <div class="flex flex-col items-start gap-3 sm:items-end">
                            <span class="text-sm text-text-muted">{{ $todo->deadline?->format('d M Y') ?? 'Tanpa deadline' }}</span>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('mahasiswa.todos.show', $todo) }}" class="inline-flex items-center rounded-2xl bg-surface-elevated px-4 py-2 text-sm font-semibold text-text-primary border border-border transition duration-200 hover:border-primary hover:text-primary">Detail</a>
                                <a href="{{ route('mahasiswa.todos.edit', $todo) }}" class="inline-flex items-center rounded-2xl bg-gradient-to-r from-primary to-primary-alt px-4 py-2 text-sm font-semibold text-background shadow-glow transition duration-200 hover:brightness-110">Edit</a>
                                <form action="{{ route('mahasiswa.todos.update', $todo) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="judul" value="{{ $todo->judul }}" />
                                    <input type="hidden" name="deskripsi" value="{{ $todo->deskripsi }}" />
                                    <input type="hidden" name="kategori_id" value="{{ $todo->kategori_id }}" />
                                    <input type="hidden" name="prioritas" value="{{ $todo->prioritas }}" />
                                    <input type="hidden" name="deadline" value="{{ $todo->deadline?->format('Y-m-d') }}" />
                                    <input type="hidden" name="status" value="{{ $todo->status === 'selesai' ? 'belum_dikerjakan' : 'selesai' }}" />
                                    <button type="submit" class="inline-flex items-center rounded-2xl border border-border bg-surface px-4 py-2 text-sm font-semibold text-text-primary transition duration-200 hover:border-primary hover:text-primary">
                                        {{ $todo->status === 'selesai' ? 'Batalkan' : 'Centang Selesai' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-[28px] border border-border bg-surface p-10 text-center text-text-muted">
                    <div class="mx-auto mb-5 inline-flex h-16 w-16 items-center justify-center rounded-full bg-surface-elevated text-primary shadow-glow">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                            <path d="M12 3v18" stroke-linecap="round" />
                            <path d="M3 12h18" stroke-linecap="round" />
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-text-primary">Belum ada todo.</p>
                    <p class="mt-2 text-sm">Buat todo baru untuk mulai mengelola tugas Anda dengan lebih produktif.</p>
                </div>
            @endforelse

            <div class="rounded-[28px] border border-border bg-surface p-4 text-text-muted">
                {{ $todos->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
