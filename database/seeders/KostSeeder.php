<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kost_foto')->delete();
        DB::table('kost')->delete();

        DB::statement('ALTER TABLE kost AUTO_INCREMENT = 1');

        $namaKost = [

            'Kost Bu Siti',
            'Kost Bu Rina',
            'Kost Bu Dewi',
            'Kost Bu Lina',
            'Kost Pak Haji',
            'Kost Melati',
            'Kost Dahlia',
            'Kost Anggrek',
            'Kost Kenanga',
            'Kost Mawar',
            'Kost Anyelir',
            'Kost Teratai',
            'Kost Flamboyan',
            'Kost Bougenville',
            'Kost Sakura',
            'Kost Lavender',
            'Kost Bambu Kuning',
            'Kost Griya Asri',
            'Kost Harmoni',
            'Kost Amanah',
            'Kost Barokah',
            'Kost Cahaya',
            'Kost Rizky',
            'Kost Al Hijrah',
            'Kost Putri Ayu',
            'Kost Muslimah',
            'Kost Family',
            'Kost Nusantara',
            'Kost Cemara',
            'Kost Permata',
            'Kost Bintang',
            'Kost Damai',
            'Kost Lestari',
            'Kost Sejahtera',
            'Kost Mandiri',
            'Kost Panorama',
            'Kost Asri',
            'Kost Graha',
            'Kost Idaman',
            'Kost Cempaka',
            'Kost Arjuna',
            'Kost Wijaya',
            'Kost Purnama',
            'Kost Zam Zam',
            'Kost Firdaus',
            'Kost Elok',
            'Kost Mulia',
            'Kost Bahagia',
            'Kost Raflesia',
            'Kost Harapan',
            'Kost Samawa',
            'Kost Mentari',
            'Kost Pelangi',
            'Kost Taman Sari',
            'Kost Aurora',
            'Kost Valencia',
            'Kost Green House',
            'Kost Orchid',
            'Kost Safira',
            'Kost Tiara',
        ];

        $hargaList = [
            400000,
            500000,
            600000,
            700000,
            800000,
            900000,
            1000000,
        ];

        $kosts = [];

        foreach ($namaKost as $index => $nama) {

            $lat =
                -7.118355 +
                (rand(-700, 700) / 10000);

            $lng =
                112.417262 +
                (rand(-700, 700) / 10000);

            $kosts[] = [

                'nama_kost' => $nama,

                'deskripsi' =>
                    'Kost nyaman, bersih, aman dan cocok untuk pekerja maupun mahasiswa.',

                'alamat' =>
                    'Jl Lamongan No ' .
                    rand(1, 250),

                'wilayah_id' =>
                    rand(1, 6),

                'kategori_id' =>
                    rand(1, 3),

                'harga' =>
                    $hargaList[array_rand(
                        $hargaList
                    )],

                'fasilitas' =>
                    'WiFi, Kasur, Lemari, Parkir',

                'no_hp' =>
                    '08123' .
                    rand(
                        1000000,
                        9999999
                    ),

                'maps' =>
                    $lat .
                    ',' .
                    $lng,

                'status' =>
                    'tersedia',

                'created_at' => now(),

                'updated_at' => now(),
            ];
        }

        DB::table('kost')->insert(
            $kosts
        );

        $allKost =
            DB::table('kost')->get();

        foreach ($allKost as $kost) {

            DB::table('kost_foto')->insert([

                'kost_id' =>
                    $kost->id,

                'foto' =>
                    'kost/kost' .
                    rand(1, 4) .
                    '.jpeg',

                'created_at' =>
                    now(),

                'updated_at' =>
                    now(),
            ]);
        }
    }
}