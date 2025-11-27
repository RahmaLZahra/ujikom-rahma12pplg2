<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoris = [
            ['judul' => 'Kegiatan Sekolah'],
            ['judul' => 'Gedung & Fasilitas'],
            ['judul' => 'Pemandangan Sekolah'],
            ['judul' => 'Kegiatan Ekstrakurikuler'],
            ['judul' => 'Upacara & Acara'],
            ['judul' => 'Prestasi Siswa'],
            ['judul' => 'Olahraga'],
            ['judul' => 'Seni & Budaya'],
            ['judul' => 'Kelas & Pembelajaran'],
            ['judul' => 'Perpustakaan'],
        ];

        DB::table('kategori')->insert($kategoris);
    }
}
