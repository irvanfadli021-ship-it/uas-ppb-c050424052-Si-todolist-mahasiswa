<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-white leading-tight">{{ __('Daftar Mahasiswa') }}</h2>
                <p class="text-sm text-text-muted">Semua akun mahasiswa yang terdaftar.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-[28px] border border-border bg-surface shadow-sm shadow-slate-950/20">
                <table class="min-w-full divide-y divide-border text-sm text-text-primary">
                    <thead class="bg-surface-elevated text-text-muted">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">NIM</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama</th>
                            <th class="px-6 py-4 text-left font-semibold">Email</th>
                            <th class="px-6 py-4 text-left font-semibold">No HP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border bg-surface">
                        @forelse($mahasiswas as $mahasiswa)
                            <tr class="hover:bg-surface-elevated transition duration-150">
                                <td class="px-6 py-4">{{ $mahasiswa->nim }}</td>
                                <td class="px-6 py-4">{{ $mahasiswa->user->name }}</td>
                                <td class="px-6 py-4">{{ $mahasiswa->user->email }}</td>
                                <td class="px-6 py-4">{{ $mahasiswa->no_hp }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-text-muted">Belum ada mahasiswa terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
