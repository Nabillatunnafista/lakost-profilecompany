<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kost;

class KostApiController extends Controller
{
    // =========================================================
    // LIST KOST
    // =========================================================

    public function index()
    {
        $kosts = Kost::with([
            'kategori',
            'wilayah',
            'fotos'
        ])->get();

        $result = $kosts->map(function ($kost) {

            // FOTO DEFAULT
            $foto = asset('images/kost.jpg');

            // FOTO DATABASE
            if (
                $kost->fotos &&
                count($kost->fotos) > 0
            ) {

                $fotoPath = $kost->fotos[0]->foto;

                if ($fotoPath) {
                    $foto = asset(
                        'storage/' . $fotoPath
                    );
                }
            }

            return [

                'id' => $kost->id,

                'nama_kost' => $kost->nama_kost,

                'deskripsi' => $kost->deskripsi,

                'alamat' => $kost->alamat,

                'harga' => (int) $kost->harga,

                'status' => $kost->status,

                'fasilitas' => $kost->fasilitas,

                'no_hp' => $kost->no_hp,

                'maps' => $kost->maps,

                // ===============================
                // RELASI
                // ===============================

                'kategori' =>
                    $kost->kategori?->nama_kategori ?? '-',

                'wilayah' =>
                    $kost->wilayah?->nama_kecamatan ?? 'Wilayah Tidak Ditemukan',

                // ===============================
                // FOTO
                // ===============================

                'foto' => $foto,
            ];
        });

        return response()->json($result);
    }

    // =========================================================
    // DETAIL KOST
    // =========================================================

    public function show($id)
    {
        $kost = Kost::with([
            'kategori',
            'wilayah',
            'fotos'
        ])->find($id);

        // JIKA DATA TIDAK ADA

        if (!$kost) {

            return response()->json([

                'success' => false,

                'message' => 'Kost tidak ditemukan'

            ], 404);
        }

        // ARRAY FOTO

        $fotos = [];

        // AMBIL FOTO DARI DATABASE

        if (
            $kost->fotos &&
            count($kost->fotos) > 0
        ) {

            foreach ($kost->fotos as $foto) {

                $fotos[] = asset(
                    'storage/' . $foto->foto
                );
            }
        }

        // FOTO DEFAULT

        if (count($fotos) == 0) {

            $fotos[] = asset(
                'images/kost.jpg'
            );
        }

        return response()->json([

            'success' => true,

            'data' => [

                'id' => $kost->id,

                'nama_kost' => $kost->nama_kost,

                'deskripsi' => $kost->deskripsi,

                'alamat' => $kost->alamat,

                'harga' => (int) $kost->harga,

                'status' => $kost->status,

                'fasilitas' => $kost->fasilitas,

                'no_hp' => $kost->no_hp,

                'maps' => $kost->maps,

                // ===============================
                // RELASI
                // ===============================

                'kategori' =>
                    $kost->kategori?->nama_kategori ?? '-',

                'wilayah' =>
                    $kost->wilayah?->nama_kecamatan ?? 'Wilayah Tidak Ditemukan',

                // ===============================
                // FOTO
                // ===============================

                'foto' => $fotos[0],

                'fotos' => $fotos,
            ]
        ]);
    }
}