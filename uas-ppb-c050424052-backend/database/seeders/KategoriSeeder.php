<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        collect([
            ['nama_kategori' => 'Kuliah', 'warna' => '#3B82F6'],
            ['nama_kategori' => 'Organisasi', 'warna' => '#A855F7'],
            ['nama_kategori' => 'Pribadi', 'warna' => '#22C55E'],
            ['nama_kategori' => 'Lainnya', 'warna' => '#64748B'],
        ])->each(fn (array $kategori) => Kategori::updateOrCreate(
            ['nama_kategori' => $kategori['nama_kategori']],
            ['warna' => $kategori['warna']],
        ));
    }
}
