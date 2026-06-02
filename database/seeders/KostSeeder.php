<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KostSeeder extends Seeder
{
    public function run(): void
    {
        /// HAPUS DATA LAMA
        DB::table('kost_foto')->delete();
        DB::table('kost')->delete();

        /// RESET AUTO INCREMENT
        DB::statement('ALTER TABLE kost AUTO_INCREMENT = 1');

        // Data Kost Asli/Realistis di Lamongan Kota
        $realKosts = [
            [
                'nama' => 'Rumah Kost Puri Agha',
                'alamat' => 'Jl. Sunan Giri, Gg. Pusaka, Sukomulyo, Lamongan',
                'maps' => '-7.117100,112.411500',
            ],
            [
                'nama' => 'Griya Berdine',
                'alamat' => 'Jl. Mastrip, Made, Lamongan',
                'maps' => '-7.112000,112.400500',
            ],
            [
                'nama' => 'Nabila Kost',
                'alamat' => 'Jl. Mastrip, Sukomulyo, Lamongan',
                'maps' => '-7.114000,112.402000',
            ],
            [
                'nama' => 'Kos Keelan Lamongan',
                'alamat' => 'Jl. Raya Tambakboyo, Lamongan',
                'maps' => '-7.113500,112.395000',
            ],
            [
                'nama' => 'Rumah Kost Hijrah Lamongan',
                'alamat' => 'Jl. Kusuma Bangsa, Tumenggungan, Lamongan',
                'maps' => '-7.113000,112.416500',
            ],
            [
                'nama' => 'Omah Kost 4212',
                'alamat' => 'Jl. Raya Gresik-Babat (Dekat Stadion Surajaya)',
                'maps' => '-7.115800,112.425000',
            ],
            [
                'nama' => 'Kost Griya Andin',
                'alamat' => 'Jl. Raya Sugio - Lamongan, Tlogoanyar',
                'maps' => '-7.125500,112.401000',
            ],
            [
                'nama' => 'Rumah Kost Kemuning',
                'alamat' => 'Jl. Kemuning, Jetis, Lamongan',
                'maps' => '-7.122500,112.415000',
            ],
            [
                'nama' => 'Kos Pasir Mas',
                'alamat' => 'Jl. Pahlawan, Sidokumpul, Lamongan',
                'maps' => '-7.126500,112.417200',
            ],
            [
                'nama' => 'Kost Putri Melati',
                'alamat' => 'Jl. Veteran No. 12, Jetis, Lamongan',
                'maps' => '-7.115200,112.417500',
            ],
            [
                'nama' => 'Kost Putra Jaya',
                'alamat' => 'Jl. Lamongrejo No. 45, Lamongan',
                'maps' => '-7.116500,112.418200',
            ],
            [
                'nama' => 'Kost Campur Harmoni',
                'alamat' => 'Jl. Basuki Rahmat No. 32, Lamongan',
                'maps' => '-7.118200,112.415500',
            ],
            [
                'nama' => 'Kost Nyaman 1',
                'alamat' => 'Jl. Panglima Sudirman No. 8, Lamongan',
                'maps' => '-7.114500,112.414800',
            ],
            [
                'nama' => 'Kost Exclusive Lamongan',
                'alamat' => 'Jl. KH Ahmad Dahlan No. 10, Lamongan',
                'maps' => '-7.113200,112.418500',
            ],
            [
                'nama' => 'Griya Kost Andanwangi',
                'alamat' => 'Jl. Andanwangi, Tlogoanyar, Lamongan',
                'maps' => '-7.121500,112.414000',
            ],
            [
                'nama' => 'Kost Laras Liris',
                'alamat' => 'Jl. Laras Liris, Tumenggungan, Lamongan',
                'maps' => '-7.117500,112.413200',
            ],
            [
                'nama' => 'Kost Sunan Drajat',
                'alamat' => 'Jl. Sunan Drajat, Sidoharjo, Lamongan',
                'maps' => '-7.120500,112.417800',
            ],
            [
                'nama' => 'Kost Suwoko Putra',
                'alamat' => 'Jl. Suwoko, Jetis, Lamongan',
                'maps' => '-7.118800,112.419000',
            ],
            [
                'nama' => 'Kost Putri Kenanga',
                'alamat' => 'Jl. Kyai Amin, Lamongan',
                'maps' => '-7.116000,112.416000',
            ],
            [
                'nama' => 'Kost Syariah Al-Ikhlas',
                'alamat' => 'Jl. Pahlawan Selatan, Lamongan',
                'maps' => '-7.128000,112.418000',
            ]
        ];

        $kategoriPool = [1, 2, 3]; // 1: Putra, 2: Putri, 3: Campur
        $hargaPool = [400000, 500000, 600000, 750000, 850000, 1000000];
        
        $kosts = [];

        foreach ($realKosts as $index => $item) {
            $kosts[] = [
                'nama_kost' => $item['nama'],
                'deskripsi' => 'Kost nyaman, aman, dan bersih di pusat kota Lamongan.',
                'alamat' => $item['alamat'],
                'wilayah_id' => 3, // Wilayah Lamongan Kota
                'kategori_id' => $kategoriPool[array_rand($kategoriPool)],
                'harga' => $hargaPool[array_rand($hargaPool)],
                'fasilitas' => 'WiFi, Kasur, Lemari, Parkir, Kamar Mandi Dalam',
                'no_hp' => '08123' . rand(1000000, 9999999),
                'maps' => $item['maps'],
                'status' => 'tersedia',
            ];
        }

        // GENERATE KOST YARA & LAINNYA UNTUK MENCAPAI 65+ KOST
        $namaTambahan = [
            'Kost Yara', 'Kost Putri Ayu', 'Kost Putra Jaya', 'Kost Bintang', 'Kost Surya',
            'Kost Pelangi', 'Kost Asri', 'Kost Damai', 'Kost Lestari', 'Kost Nusantara',
            'Kost Permata', 'Kost Mutiara', 'Kost Berlian', 'Kost Family', 'Kost Mandiri',
            'Kost Sejahtera', 'Kost Idaman', 'Kost Harapan', 'Kost Bahagia', 'Kost Sentosa',
            'Kost Elok', 'Kost Panorama', 'Kost Zam Zam', 'Kost Firdaus', 'Kost Al Barokah',
            'Kost Baiti Jannah', 'Kost Mentari', 'Kost Aurora', 'Kost Valencia', 'Kost Orchid',
            'Kost Bougenville', 'Kost Teratai', 'Kost Anyelir', 'Kost Sakura', 'Kost Lavender',
            'Kost Madani', 'Kost Safira', 'Kost Tiara', 'Kost Fajar', 'Kost Cempaka',
            'Kost Arjuna', 'Kost Wijaya', 'Kost Purnama', 'Kost Mulia', 'Kost Raflesia'
        ];

        $jalanLamongan = [
            'Jl. Veteran', 'Jl. Basuki Rahmat', 'Jl. Sunan Giri', 'Jl. Pahlawan', 'Jl. Kusuma Bangsa',
            'Jl. Andanwangi', 'Jl. Laras Liris', 'Jl. Lamongrejo', 'Jl. Panglima Sudirman', 'Jl. KH Ahmad Dahlan'
        ];

        foreach ($namaTambahan as $index => $nama) {
            // Koordinat Base Lamongan Kota: -7.118, 112.415
            // Variasi sekitar 2-3 km
            $baseLat = -7.118;
            $baseLng = 112.415;
            $latOffset = rand(-2500, 2500) / 100000;
            $lngOffset = rand(-2500, 2500) / 100000;
            $randomMaps = ($baseLat + $latOffset) . ',' . ($baseLng + $lngOffset);

            $jalan = $jalanLamongan[array_rand($jalanLamongan)];
            $noRumah = rand(1, 99);

            $kosts[] = [
                'nama_kost' => $nama,
                'deskripsi' => 'Fasilitas lengkap, lingkungan bersih.',
                'alamat' => "$jalan No. $noRumah, Lamongan",
                'wilayah_id' => 3,
                'kategori_id' => $kategoriPool[array_rand($kategoriPool)],
                'harga' => $hargaPool[array_rand($hargaPool)],
                'fasilitas' => 'WiFi, Kasur, Lemari, AC, Parkir',
                'no_hp' => '0812' . rand(10000000, 99999999),
                'maps' => $randomMaps,
                'status' => 'tersedia',
            ];
        }

        /// INSERT KOST
        DB::table('kost')->insert($kosts);

        /// AMBIL SEMUA KOST
        $allKost = DB::table('kost')->get();

        /// FOTO
        foreach ($allKost as $kost) {
            DB::table('kost_foto')->insert([
                'kost_id' => $kost->id,
                'foto' => 'kost/kost' . rand(1, 4) . '.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}