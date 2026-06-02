<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\KostFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OwnerKostController extends Controller
{
    // ── Helper: build foto URL ──────────────────────────────

    private function fotoUrl(Kost $kost): string
    {
        if ($kost->fotos && count($kost->fotos) > 0) {
            $path = $kost->fotos[0]->foto;
            if ($path) return asset('storage/' . $path);
        }
        return asset('images/kost.jpg');
    }

    private function fotoList(Kost $kost): array
    {
        return $kost->fotos->map(fn($f) => [
            'id'  => $f->id,
            'url' => asset('storage/' . $f->foto),
        ])->toArray();
    }

    private function kostArray(Kost $kost): array
    {
        return [
            'id'        => $kost->id,
            'nama_kost' => $kost->nama_kost,
            // PERBAIKAN: 'tipe' di Flutter sekarang otomatis membaca string nama_kategori (Putra/Putri/Campur) dari tabel kategori
            'tipe'      => $kost->kategori?->nama_kategori ?? '',
            'deskripsi' => $kost->deskripsi,
            'alamat'    => $kost->alamat,
            'harga'     => (int) $kost->harga,
            'fasilitas' => $kost->fasilitas,
            'maps'      => $kost->maps,
            'status'    => $kost->status,
            'kategori'  => $kost->kategori?->nama_kategori ?? '',
            'wilayah'   => $kost->wilayah?->nama_kecamatan ?? '',
            'foto'      => $this->fotoUrl($kost),
            'fotos'     => $this->fotoList($kost),
        ];
    }

    // ── GET /owner/kost?owner_id={id} ──────────────────────

    public function index(Request $request)
    {
        try {
            $ownerId = $request->query('owner_id');

            $kosts = Kost::with(['kategori', 'wilayah', 'fotos'])
                ->when($ownerId, fn($q) => $q->where('owner_id', $ownerId))
                ->get();

            $formattedKosts = $kosts->map(fn($k) => $this->kostArray($k))->values();

            return response()->json([
                'success' => true,
                'message' => 'Berhasil mengambil data kos owner',
                'kosts'   => $formattedKosts
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    // ── Helper: resolve short Google Maps URL ────────────────
    private function resolveShortUrl(?string $url): ?string
    {
        if (empty($url)) return $url;

        // Cek apakah ini short URL (goo.gl, maps.app.goo.gl, bit.ly, tinyurl, dll)
        if (str_contains($url, 'goo.gl') || str_contains($url, 'bit.ly') || str_contains($url, 'tinyurl') || 
            (str_starts_with($url, 'http') && !str_contains($url, 'google.com/maps') && !str_contains($url, 'maps.google') && !str_contains($url, ','))) {
            
            try {
                // Gunakan curl untuk resolusi cepat dan robust
                $ch = curl_init($url);
                curl_setopt($ch, CURLOPT_HEADER, true);
                curl_setopt($ch, CURLOPT_NOBODY, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true); // Ikuti redirect otomatis
                curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
                curl_setopt($ch, CURLOPT_TIMEOUT, 3);
                curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
                curl_exec($ch);
                $effectiveUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
                curl_close($ch);

                if (!empty($effectiveUrl) && $effectiveUrl !== $url) {
                    return $effectiveUrl;
                }
            } catch (\Exception $e) {
                // Ignore error, return original url
            }
        }

        return $url;
    }

    // ── POST /owner/kost ───────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'owner_id'    => 'required|exists:users,id',
            'nama_kost'   => 'required|string',
            'harga'       => 'required|integer',
            'alamat'      => 'required|string',
            'kategori_id' => 'required', // Sekarang wajib dikirim dari Flutter sebagai ID tipe (1, 2, atau 3)
        ]);

        $maps = $request->maps;
        if ($maps) {
            $maps = $this->resolveShortUrl($maps);
        }

        // PERBAIKAN: Kolom 'tipe' sukses dihapus dari proses create
        $kost = Kost::create([
            'owner_id'    => $request->owner_id,
            'nama_kost'   => $request->nama_kost,
            'deskripsi'   => $request->deskripsi,
            'alamat'      => $request->alamat,
            'harga'       => $request->harga,
            'fasilitas'   => $request->fasilitas,
            'maps'        => $maps,
            'kategori_id' => $request->kategori_id, 
            'wilayah_id'  => $request->wilayah_id,  
            'status'      => 'tersedia',
        ]);

        // Simpan foto jika ada
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                $path = $file->store('kost_fotos', 'public');
                KostFoto::create([
                    'kost_id' => $kost->id,
                    'foto'    => $path,
                ]);
            }
        }

        $kost->load(['kategori', 'wilayah', 'fotos']);

        return response()->json([
            'success' => true,
            'message' => 'Kos berhasil ditambahkan',
            'data'    => $this->kostArray($kost),
        ], 201);
    }

    // ── PUT /owner/kost/{id} ───────────────────────────────

    public function update(Request $request, $id)
    {
        $kost = Kost::with(['kategori', 'wilayah', 'fotos'])->findOrFail($id);

        $maps = $request->maps;
        if ($maps !== null) {
            $maps = $this->resolveShortUrl($maps);
        } else {
            $maps = $kost->maps;
        }

        // PERBAIKAN: Kolom 'tipe' sukses dihapus dari proses update
        $kost->update([
            'nama_kost'   => $request->nama_kost   ?? $kost->nama_kost,
            'deskripsi'   => $request->deskripsi   ?? $kost->deskripsi,
            'alamat'      => $request->alamat      ?? $kost->alamat,
            'harga'       => $request->harga       ?? $kost->harga,
            'fasilitas'   => $request->fasilitas   ?? $kost->fasilitas,
            'maps'        => $maps,
            'kategori_id' => $request->kategori_id ?? $kost->kategori_id,
            'wilayah_id'  => $request->wilayah_id  ?? $kost->wilayah_id,
        ]);

        // Hapus foto yang diminta
        if ($request->filled('deleted_foto_ids')) {
            $ids = json_decode($request->deleted_foto_ids, true) ?? [];
            KostFoto::whereIn('id', $ids)->delete();
        }

        // Tambah foto baru
        if ($request->hasFile('new_fotos')) {
            foreach ($request->file('new_fotos') as $file) {
                $path = $file->store('kost_fotos', 'public');
                KostFoto::create([
                    'kost_id' => $kost->id,
                    'foto'    => $path,
                ]);
            }
        }

        $kost->load(['kategori', 'wilayah', 'fotos']);

        return response()->json([
            'success' => true,
            'message' => 'Kos berhasil diperbarui',
            'data'    => $this->kostArray($kost),
        ]);
    }

    // ── DELETE /owner/kost/{id} ────────────────────────────

    public function destroy($id)
    {
        $kost = Kost::findOrFail($id);

        // Hapus semua foto terkait dari storage
        foreach ($kost->fotos as $foto) {
            Storage::disk('public')->delete($foto->foto);
        }

        $kost->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kos berhasil dihapus',
        ]);
    }
}