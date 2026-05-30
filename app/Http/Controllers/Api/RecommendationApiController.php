<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kost;
use Illuminate\Support\Facades\Log;

class RecommendationApiController extends Controller
{
    /**
     * Endpoint: POST /api/recommendation
     */
    public function recommend(Request $request)
    {
        try {
            // ── 1. Ambil input user dengan fallback aman ──────────
            $inputKategori  = strtolower(trim($request->input('kategori', '')));
            $inputWilayah   = strtolower(trim($request->input('wilayah', '')));
            $inputBudget    = (int) ($request->input('budget', 0));
            
            $rawFasilitas   = $request->input('fasilitas');
            $inputFasilitas = [];
            
            if (is_array($rawFasilitas)) {
                $inputFasilitas = array_map(fn($f) => strtolower(trim($f)), $rawFasilitas);
            } elseif (!empty($rawFasilitas)) {
                $inputFasilitas = array_map(
                    fn($f) => strtolower(trim($f)),
                    array_filter(explode(',', (string)$rawFasilitas))
                );
            }

            // ── 2. Ambil semua kost aktif (Eager Loading) ─────────
            $allKosts = Kost::with(['kategori', 'wilayah', 'fotos'])
                            ->where('status', 'tersedia')
                            ->get();

            // ── 3. Jalankan BFS ──────────────────────────────────
            $candidates = $this->runBFS(
                $allKosts,
                $inputKategori,
                $inputWilayah,
                $inputBudget,
                $inputFasilitas
            );

            // ── 4. Scoring & Urutkan ─────────────────────────────
            $results = $this->scoreAndRank(
                $candidates,
                $inputKategori,
                $inputWilayah,
                $inputBudget,
                $inputFasilitas
            );

            return response()->json([
                'success'     => true,
                'algorithm'   => 'BFS + Heuristic Scoring',
                'total_nodes' => $allKosts->count(),
                'candidates'  => count($candidates),
                'results'     => $results,
            ]);

        } catch (\Exception $e) {
            Log::error('BFS Recommendation Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage(),
            ], 500);
        }
    }

    private function runBFS($allKosts, string $inputKategori, string $inputWilayah, int $inputBudget, array $inputFasilitas): array 
    {
        $queue = $allKosts->all();
        $visited = [];

        // Level 1: Filter Kategori
        $queueLevel2 = [];
        foreach ($queue as $kost) {
            if (in_array($kost->id, $visited)) continue;
            
            $namaKategori = strtolower(trim($kost->kategori->nama_kategori ?? ''));
            if ($inputKategori === '' || $namaKategori === $inputKategori) {
                $queueLevel2[] = $kost;
            }
        }

        // Level 2: Filter Wilayah
        $queueLevel3 = [];
        foreach ($queueLevel2 as $kost) {
            $namaWilayah = strtolower(trim($kost->wilayah->nama_kecamatan ?? ''));
            if ($inputWilayah === '' || str_contains($namaWilayah, $inputWilayah)) {
                $queueLevel3[] = $kost;
            }
        }

        // Level 3: Filter Budget (Toleransi 150%)
        $queueLevel4 = [];
        foreach ($queueLevel3 as $kost) {
            $harga = (int) $kost->harga;
            if ($inputBudget <= 0 || $harga <= ($inputBudget * 1.5)) {
                $queueLevel4[] = $kost;
            }
        }

        return $queueLevel4;
    }

    private function scoreAndRank(array $candidates, string $inputKategori, string $inputWilayah, int $inputBudget, array $inputFasilitas): array 
    {
        $results = [];

        foreach ($candidates as $kost) {
            $score   = 0;
            $reasons = [];

            $namaKategori = strtolower(trim($kost->kategori->nama_kategori ?? ''));
            $namaWilayah  = strtolower(trim($kost->wilayah->nama_kecamatan ?? ''));
            $harga        = (int) $kost->harga;
            $fasilitas    = strtolower($kost->fasilitas ?? '');

            // Skor Kategori
            if ($inputKategori !== '' && $namaKategori === $inputKategori) {
                $score += 40;
                $reasons[] = "Kategori sesuai";
            }

            // Skor Wilayah
            if ($inputWilayah !== '' && str_contains($namaWilayah, $inputWilayah)) {
                $score += 30;
                $reasons[] = "Wilayah sesuai";
            }

            // Skor Budget
            if ($inputBudget > 0) {
                if ($harga <= $inputBudget) {
                    $score += 20;
                    $reasons[] = "Harga terjangkau";
                } elseif ($harga <= ($inputBudget * 1.1)) {
                    $score += 10;
                }
            }

            // Skor Fasilitas
            if (!empty($inputFasilitas)) {
                $fasilitasKost = array_map('trim', explode(',', $fasilitas));
                $cocok = 0;
                foreach ($inputFasilitas as $req) {
                    foreach ($fasilitasKost as $ada) {
                        if (str_contains($ada, $req)) {
                            $cocok++;
                            break;
                        }
                    }
                }
                $score += (count($inputFasilitas) > 0) ? (int)(($cocok / count($inputFasilitas)) * 10) : 10;
            }

            // ── SINKRONISASI DATA KE DETAIL ─────────────────────────────────
            $results[] = [
                'id'        => $kost->id,
                'nama_kost' => $kost->nama_kost,
                'harga'     => $harga,
                'alamat'    => $kost->alamat ?? 'Alamat tidak tersedia',
                'wilayah'   => $kost->wilayah->nama_kecamatan ?? 'N/A',
                'kategori'  => $kost->kategori->nama_kategori ?? 'Umum',
                'status'    => $kost->status ?? 'Tersedia',
                'deskripsi' => $kost->deskripsi ?? 'Belum ada deskripsi',
                'fasilitas' => $kost->fasilitas ?? '',
                'no_hp'     => $kost->no_hp ?? '',
                'maps'      => $kost->maps ?? '-7.112,112.423',
                'foto'      => ($kost->fotos && count($kost->fotos) > 0) ? asset('storage/' . $kost->fotos[0]->foto) : '',
                'ai_match'  => min($score, 100),
                'reason'    => empty($reasons) ? "Memenuhi beberapa kriteria" : implode(', ', $reasons),
            ];
        }

        usort($results, fn($a, $b) => $b['ai_match'] <=> $a['ai_match']);
        return $results;
    }
}