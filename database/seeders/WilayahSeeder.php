<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $wilayahs = [
            ['nama_kecamatan' => 'Kecamatan Lamongan', 'keterangan' => 'Wilayah Lamongan Kota'],
            ['nama_kecamatan' => 'Kecamatan Sukodadi', 'keterangan' => 'Wilayah Sukodadi'],
            ['nama_kecamatan' => 'Kecamatan Babat', 'keterangan' => 'Wilayah Babat'],
            ['nama_kecamatan' => 'Kecamatan Paciran', 'keterangan' => 'Wilayah Paciran'],
            ['nama_kecamatan' => 'Kecamatan Brondong', 'keterangan' => 'Wilayah Brondong'],
            ['nama_kecamatan' => 'Kecamatan Kalitengah', 'keterangan' => 'Wilayah Kalitengah'],
            ['nama_kecamatan' => 'Kecamatan Turi', 'keterangan' => 'Wilayah Turi'],
            ['nama_kecamatan' => 'Kecamatan Karanggeneng', 'keterangan' => 'Wilayah Karanggeneng'],
            ['nama_kecamatan' => 'Kecamatan Sekaran', 'keterangan' => 'Wilayah Sekaran'],
            ['nama_kecamatan' => 'Kecamatan Deket', 'keterangan' => 'Wilayah Deket'],
            ['nama_kecamatan' => 'Kecamatan Tikung', 'keterangan' => 'Wilayah Tikung'],
            ['nama_kecamatan' => 'Kecamatan Sugio', 'keterangan' => 'Wilayah Sugio'],
            ['nama_kecamatan' => 'Kecamatan Pucuk', 'keterangan' => 'Wilayah Pucuk'],
        ];

        foreach ($wilayahs as $w) {
            Wilayah::updateOrCreate(
                ['nama_kecamatan' => $w['nama_kecamatan']],
                ['keterangan' => $w['keterangan']]
            );
        }
    }
}