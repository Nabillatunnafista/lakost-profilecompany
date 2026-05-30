<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create([
            'nama_kategori' => 'Putra',
            'deskripsi' => 'Kost khusus laki-laki'
        ]);

        Kategori::create([
            'nama_kategori' => 'Putri',
            'deskripsi' => 'Kost khusus perempuan'
        ]);

        Kategori::create([
            'nama_kategori' => 'Campur',
            'deskripsi' => 'Kost campur pria dan wanita'
        ]);
    }
}