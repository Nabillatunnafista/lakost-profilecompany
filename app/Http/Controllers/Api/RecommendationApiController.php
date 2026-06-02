<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kost;

class RecommendationApiController extends Controller
{
    public function recommend(Request $request)
    {
        try {

            // ================= INPUT USER =================

            $kategori = strtolower($request->kategori);
            $wilayah = strtolower($request->wilayah);
            $budget = (int) $request->budget;

            // ================= GET DATA =================

            $kost = Kost::with([
                'kategori',
                'wilayah',
                'fotos'
            ])->where('status', 'tersedia')->get();

            $results = [];

            // ================= AI PROCESS =================

            foreach ($kost as $item) {

                $score = 0;

                $reason = [];

                $kategoriName =
                    strtolower(
                        $item->kategori->nama_kategori ?? ''
                    );

                $wilayahName =
                    strtolower(
                        $item->wilayah->nama_kecamatan ?? ''
                    );

                // ================= FILTER =================

                // FILTER KATEGORI
                if ($kategori && $kategoriName != $kategori) {
                    continue;
                }

                // FILTER WILAYAH
                if (
                    !empty($wilayah) &&
                    !str_contains(
                        $wilayahName,
                        $wilayah
                    )
                ) {
                    continue;
                }

                // FILTER BUDGET
                if ($budget && $item->harga > $budget) {
                    continue;
                }

                // ================= AI SCORE =================

                $score += 80;

                if ($kategoriName == $kategori) {

                    $score += 5;

                    $reason[] =
                        "Kategori kost sesuai";
                }

                if (
                    str_contains(
                        $wilayahName,
                        $wilayah
                    )
                ) {

                    $score += 5;

                    $reason[] =
                        "Lokasi sesuai pilihan";
                }

                if ($item->harga <= $budget) {

                    $score += 5;

                    $reason[] =
                        "Harga sesuai budget";
                }

                // RANDOM AI SCORE
                $score += rand(1, 3);

                // MAX SCORE
                if ($score > 98) {
                    $score = 98;
                }

                // FOTO
                $foto = '';

                if ($item->fotos->count() > 0) {

                    $foto = asset(
                        'storage/' .
                        $item->fotos[0]->foto
                    );
                }

                // RESULT
                $results[] = [

                    'id' => $item->id,

                    'nama_kost' => $item->nama_kost,

                    'harga' => $item->harga,

                    'wilayah' =>
                        $item->wilayah->nama_kecamatan ?? '',

                    'kategori' =>
                        $item->kategori->nama_kategori ?? '',

                    'foto' => $foto,

                    'ai_match' => $score,

                    'reason' => implode(
                        ', ',
                        $reason
                    ),
                ];
            }

            // SORTING
            usort($results, function ($a, $b) {

                return $b['ai_match']
                    <=>
                    $a['ai_match'];
            });

            return response()->json([
                'success'     => true,
                'results'     => $results,
                'total_nodes' => count($kost),
                'candidates'  => count($results),
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}