<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kost;

class KostApiController extends Controller
{
    public function index()
    {
        $kosts = Kost::with([
            'kategori',
            'wilayah',
            'fotos'
        ])->where('status', 'tersedia')->get();

        $result = $kosts->map(function ($kost) {

            /// DEFAULT FOTO
            $foto = asset('images/kost.jpg');

            /// JIKA ADA FOTO DATABASE
            if ($kost->fotos && count($kost->fotos) > 0) {

                $fotoPath = $kost->fotos[0]->foto;

                if ($fotoPath) {

                    $foto = asset(
                        'storage/' . $fotoPath
                    );
                }
            }

            return [

                'id' => $kost->id,

                'nama_kost' =>
                    $kost->nama_kost,

                'alamat' =>
                    $kost->alamat,

                'harga' =>
                    (int) $kost->harga,

                'status' =>
                    $kost->status,

                /// STRING
                'kategori' =>
                    $kost->kategori?->nama_kategori ?? '',

                'wilayah' =>
                    $kost->wilayah?->nama_kecamatan ?? '',
                
                'maps' => $kost->maps ?? '',
                'no_hp' => $kost->no_hp ?? '',
                'fasilitas' => $kost->fasilitas ?? '',
                'deskripsi' => $kost->deskripsi ?? '',

                /// FOTO
                'foto' => $foto,
            ];
        });

        return response()->json($result);
    }

    public function show($id)
    {
        $kost = Kost::with([
            'kategori',
            'wilayah',
            'fotos'
        ])->findOrFail($id);

        // Foto utama (fallback ke default)
        $fotoUtama = asset('images/kost.jpg');
        if ($kost->fotos && count($kost->fotos) > 0) {
            $fotoPath = $kost->fotos[0]->foto;
            if ($fotoPath) {
                $fotoUtama = asset('storage/' . $fotoPath);
            }
        }

        // Semua foto sebagai array URL
        $allFotos = $kost->fotos->map(function ($f) {
            return $f->foto ? asset('storage/' . $f->foto) : asset('images/kost.jpg');
        })->values()->toArray();

        if (empty($allFotos)) {
            $allFotos = [$fotoUtama];
        }

        return response()->json([
            'id'         => $kost->id,
            'nama_kost'  => $kost->nama_kost,
            'alamat'     => $kost->alamat,
            'harga'      => (int) $kost->harga,
            'status'     => $kost->status,
            'kategori'   => $kost->kategori?->nama_kategori ?? '',
            'wilayah'    => $kost->wilayah?->nama_kecamatan ?? '',
            'fasilitas'  => $kost->fasilitas ?? '',
            'deskripsi'  => $kost->deskripsi ?? '',
            'no_hp'      => $kost->no_hp ?? '',
            'maps'       => $kost->maps ?? '',
            'foto'       => $fotoUtama,
            'fotos'      => $allFotos,
        ]);
    }
}