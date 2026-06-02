<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LaporanKendala;
use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanKendalaController extends Controller
{
    // ── Penyewa: kirim laporan baru ──────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'penyewa_id'  => 'required|integer',
            'kost_id'     => 'required|integer',
            'booking_id'  => 'nullable|integer',
            'deskripsi'   => 'required|string',
            'foto'        => 'nullable|image|max:4096',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan', 'public');
        }

        $laporan = LaporanKendala::create([
            'penyewa_id'  => $request->penyewa_id,
            'kost_id'     => $request->kost_id,
            'booking_id'  => $request->booking_id,
            'deskripsi'   => $request->deskripsi,
            'foto'        => $fotoPath,
            'status'      => 'menunggu',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil dikirim',
            'data'    => $this->formatLaporan($laporan->load(['penyewa', 'kost'])),
        ], 201);
    }

    // ── Penyewa: daftar laporan milik penyewa ────────────────────────────────

    public function indexPenyewa(Request $request)
    {
        $penyewaId = $request->query('penyewa_id');
        $laporan = LaporanKendala::with(['kost', 'penyewa'])
            ->where('penyewa_id', $penyewaId)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success'  => true,
            'laporan'  => $laporan->map(fn($l) => $this->formatLaporan($l)),
        ]);
    }

    // ── Owner: daftar laporan untuk kos milik owner ──────────────────────────

    public function indexOwner(Request $request)
    {
        $ownerId = $request->query('owner_id');

        // Ambil semua kost_id milik owner ini
        $kostIds = Kost::where('owner_id', $ownerId)->pluck('id');

        $laporan = LaporanKendala::with(['kost', 'penyewa'])
            ->whereIn('kost_id', $kostIds)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'success' => true,
            'laporan' => $laporan->map(fn($l) => $this->formatLaporan($l)),
            'total_menunggu' => $laporan->where('status', 'menunggu')->count(),
        ]);
    }

    // ── Owner: update status laporan ─────────────────────────────────────────

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'         => 'required|in:diproses,selesai',
            'catatan_owner'  => 'nullable|string',
        ]);

        $laporan = LaporanKendala::findOrFail($id);
        $laporan->update([
            'status'        => $request->status,
            'catatan_owner' => $request->catatan_owner,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status laporan diperbarui',
            'data'    => $this->formatLaporan($laporan->load(['penyewa', 'kost'])),
        ]);
    }

    // ── Helper format ────────────────────────────────────────────────────────

    private function formatLaporan(LaporanKendala $l): array
    {
        return [
            'id'            => $l->id,
            'penyewa_id'    => $l->penyewa_id,
            'kost_id'       => $l->kost_id,
            'booking_id'    => $l->booking_id,
            'deskripsi'     => $l->deskripsi,
            'foto_url'      => $l->foto ? asset('storage/' . $l->foto) : null,
            'status'        => $l->status,
            'catatan_owner' => $l->catatan_owner,
            'tanggal'       => $l->created_at?->format('d M Y'),
            'penyewa_nama'  => $l->penyewa?->name,
            'kost_nama'     => $l->kost?->nama_kost,
        ];
    }
}
