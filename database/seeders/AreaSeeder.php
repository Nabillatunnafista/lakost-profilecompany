<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('areas')->truncate();

        $areas = [

            [
                'id' => 1,
                'nama_area' => 'Lamongan',
                'deskripsi' => 'Pusat Kota Lamongan'
            ],

            [
                'id' => 2,
                'nama_area' => 'Sukodadi',
                'deskripsi' => 'Area dekat UNISDA'
            ],

            [
                'id' => 3,
                'nama_area' => 'Paciran',
                'deskripsi' => 'Area INSUD dan Wisata'
            ],

            [
                'id' => 4,
                'nama_area' => 'Babat',
                'deskripsi' => 'Pusat perdagangan Babat'
            ],

            [
                'id' => 5,
                'nama_area' => 'Deket',
                'deskripsi' => 'Area dekat kota'
            ],

            [
                'id' => 6,
                'nama_area' => 'Sekaran',
                'deskripsi' => 'Area kampus dan pondok'
            ],

            [
                'id' => 7,
                'nama_area' => 'Tikung',
                'deskripsi' => 'Area strategis Lamongan'
            ],

            [
                'id' => 8,
                'nama_area' => 'Mantup',
                'deskripsi' => 'Area tenang dan nyaman'
            ],
        ];

        DB::table('areas')->insert($areas);
    }
}