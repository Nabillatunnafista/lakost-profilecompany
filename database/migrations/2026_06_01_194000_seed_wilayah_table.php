<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Wilayah;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, check if the old records (Babat, Sukodadi, Lamongan) exist and update them to include the "Kecamatan" prefix.
        $mapping = [
            'Babat' => 'Kecamatan Babat',
            'Sukodadi' => 'Kecamatan Sukodadi',
            'Lamongan' => 'Kecamatan Lamongan',
        ];

        foreach ($mapping as $oldName => $newName) {
            $w = Wilayah::where('nama_kecamatan', $oldName)->first();
            if ($w) {
                $w->update([
                    'nama_kecamatan' => $newName,
                    'keterangan' => 'Wilayah ' . str_replace('Kecamatan ', '', $newName)
                ]);
            } else {
                Wilayah::updateOrCreate(
                    ['nama_kecamatan' => $newName],
                    ['keterangan' => 'Wilayah ' . str_replace('Kecamatan ', '', $newName)]
                );
            }
        }

        // Add all remaining kecamatan requested by the user
        $kecamatans = [
            'Kecamatan Paciran' => 'Wilayah Paciran',
            'Kecamatan Brondong' => 'Wilayah Brondong',
            'Kecamatan Kalitengah' => 'Wilayah Kalitengah',
            'Kecamatan Turi' => 'Wilayah Turi',
            'Kecamatan Karanggeneng' => 'Wilayah Karanggeneng',
            'Kecamatan Sekaran' => 'Wilayah Sekaran',
            'Kecamatan Deket' => 'Wilayah Deket',
            'Kecamatan Tikung' => 'Wilayah Tikung',
            'Kecamatan Sugio' => 'Wilayah Sugio',
            'Kecamatan Pucuk' => 'Wilayah Pucuk',
        ];

        foreach ($kecamatans as $name => $desc) {
            Wilayah::updateOrCreate(
                ['nama_kecamatan' => $name],
                ['keterangan' => $desc]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // To reverse, we could change them back, but it is not necessary.
    }
};
