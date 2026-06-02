<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 13 Kecamatan IDs:
        // 1: Babat, 2: Sukodadi, 3: Lamongan Kota, 4: Paciran, 5: Brondong,
        // 6: Kalitengah, 7: Turi, 8: Karanggeneng, 9: Sekaran, 10: Deket,
        // 11: Tikung, 12: Sugio, 13: Pucuk

        // Pool to ensure heavy weighting on Lamongan Kota (ID 3)
        $pool = [
            // Lamongan Kota (ID 3) - 25 copies (about 51%)
            3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3,
            // Other 12 Kecamatan - 2 copies each (about 49% total)
            1, 1, 2, 2, 4, 4, 5, 5, 6, 6, 7, 7, 8, 8, 9, 9, 10, 10, 11, 11, 12, 12, 13, 13
        ];

        $addresses = [
            1 => [ // Babat
                'Jl. Raya Babat No. ',
                'Jl. Gotong Royong No. ',
                'Jl. Pramuka Babat No. ',
            ],
            2 => [ // Sukodadi
                'Jl. Raya Sukodadi No. ',
                'Jl. Unisda No. ',
                'Jl. Kyai Amin No. ',
            ],
            3 => [ // Lamongan Kota
                'Jl. Veteran No. ',
                'Jl. Lamongrejo No. ',
                'Jl. Basuki Rahmat No. ',
                'Jl. Panglima Sudirman No. ',
                'Jl. KH Ahmad Dahlan No. ',
                'Jl. Andanwangi No. ',
                'Jl. Sunan Giri No. ',
            ],
            4 => [ // Paciran
                'Jl. Raya Deandles No. ',
                'Jl. Wisata Bahari No. ',
                'Jl. Sunan Drajat No. ',
            ],
            5 => [ // Brondong
                'Jl. Raya Brondong No. ',
                'Jl. Pelabuhan No. ',
                'Jl. TPI Brondong No. ',
            ],
            6 => [ // Kalitengah
                'Jl. Raya Kalitengah No. ',
                'Jl. Desa Kalitengah No. ',
            ],
            7 => [ // Turi
                'Jl. Raya Turi No. ',
                'Jl. Desa Turi No. ',
            ],
            8 => [ // Karanggeneng
                'Jl. Raya Karanggeneng No. ',
                'Jl. Desa Karanggeneng No. ',
            ],
            9 => [ // Sekaran
                'Jl. Raya Sekaran No. ',
                'Jl. Pondok Sunan Drajat No. ',
            ],
            10 => [ // Deket
                'Jl. Raya Deket No. ',
                'Jl. Deket Wetan No. ',
            ],
            11 => [ // Tikung
                'Jl. Raya Tikung No. ',
                'Jl. Mastrip Tikung No. ',
            ],
            12 => [ // Sugio
                'Jl. Raya Sugio No. ',
                'Jl. Waduk Gondang No. ',
            ],
            13 => [ // Pucuk
                'Jl. Raya Pucuk No. ',
                'Jl. Pucuk Indah No. ',
            ],
        ];

        $kecamatanNames = [
            1 => 'Babat',
            2 => 'Sukodadi',
            3 => 'Lamongan',
            4 => 'Paciran',
            5 => 'Brondong',
            6 => 'Kalitengah',
            7 => 'Turi',
            8 => 'Karanggeneng',
            9 => 'Sekaran',
            10 => 'Deket',
            11 => 'Tikung',
            12 => 'Sugio',
            13 => 'Pucuk',
        ];

        $kosts = DB::table('kost')->get();

        if ($kosts->isEmpty()) {
            return;
        }

        foreach ($kosts as $index => $kost) {
            // Determine wilayah_id based on pool
            $wilayahId = $pool[$index % count($pool)];
            
            // Determine address prefix
            $prefixPool = $addresses[$wilayahId];
            $prefix = $prefixPool[$index % count($prefixPool)];
            
            // Build full address (e.g. "Jl. Veteran No. 12, Lamongan")
            $houseNumber = ($index % 35) + 1;
            $districtName = $kecamatanNames[$wilayahId];
            $newAddress = $prefix . $houseNumber . ', ' . $districtName;

            DB::table('kost')
                ->where('id', $kost->id)
                ->update([
                    'wilayah_id' => $wilayahId,
                    'alamat' => $newAddress
                ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down action needed
    }
};
