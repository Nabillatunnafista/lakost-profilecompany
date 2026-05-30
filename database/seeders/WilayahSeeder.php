<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        Wilayah::create([
            'nama_kecamatan' => 'Babat',
            'keterangan' => 'Wilayah Babat'
        ]);

        Wilayah::create([
            'nama_kecamatan' => 'Sukodadi',
            'keterangan' => 'Wilayah Sukodadi'
        ]);

        Wilayah::create([
            'nama_kecamatan' => 'Lamongan',
            'keterangan' => 'Wilayah Lamongan Kota'
        ]);
    }
}