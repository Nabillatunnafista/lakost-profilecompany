<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Notification as NotifikasiModel;
use Illuminate\Http\Request;

class BookingApiController extends Controller
{
    // ── GET /booking?user_id={id} ─────────────────────────────

    public function index(Request $request)
    {
        $userId = $request->query('user_id');

        $query = Booking::with(['user', 'kost.fotos', 'kost.kategori', 'pembayaran']);

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $bookings = $query->latest()->get();

        return response()->json(
            $bookings->map(fn($b) => $this->bookingArray($b))->values()
        );
    }

    // ── POST /booking ────────────────────────────────────────

    public function store(Request $request)
    {
        // Petakan parameter dari Flutter jika menggunakan key alternatif
        $tanggalMulai = $request->input('tanggal_mulai') ?? $request->input('tanggal_masuk');
        $durasiBulan = $request->input('durasi_bulan') ?? $request->input('durasi');
        $kostId = $request->input('kost_id');

        // Auto hitung total jika tidak dikirim dari frontend
        $total = $request->input('total');
        if (empty($total) && $kostId) {
            $kost = \App\Models\Kost::find($kostId);
            if ($kost) {
                $total = (int)$kost->harga * (int)($durasiBulan ?? 1);
            }
        }

        // Merge kembali ke request untuk proses validasi Laravel
        $request->merge([
            'tanggal_mulai' => $tanggalMulai,
            'durasi_bulan'  => $durasiBulan,
            'total'         => $total,
        ]);

        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'kost_id'       => 'required|exists:kost,id',
            'tanggal_mulai' => 'required|date',
            'durasi_bulan'  => 'required|integer|min:1',
            'total'         => 'required|integer',
        ]);

        $tanggalMulaiObj = \Carbon\Carbon::parse($request->tanggal_mulai);
        $durasiBulanInt = (int) $request->durasi_bulan;
        $tanggalAkhirObj = $tanggalMulaiObj->copy()->addMonths($durasiBulanInt);

        $booking = Booking::create([
            'user_id'         => (int) $request->user_id,
            'kost_id'         => (int) $request->kost_id,
            'tanggal_booking' => now()->toDateString(),
            'tanggal_mulai'   => $tanggalMulaiObj->toDateString(),
            'tanggal_akhir'   => $tanggalAkhirObj->toDateString(),
            'total'           => (int) $request->total,
            'durasi_bulan'    => $durasiBulanInt,
            'status'          => 'pending',
        ]);

        // Kirim notifikasi ke penyewa bahwa booking sudah diterima dan menunggu konfirmasi
        NotifikasiModel::create([
            'user_id' => (int) $request->user_id,
            'judul'   => '📝 Booking Menunggu Konfirmasi',
            'pesan'   => 'Booking kamu untuk kos telah dikirim dan sedang menunggu persetujuan owner.',
            'tipe'    => 'info',
            'dibaca'  => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking berhasil dibuat',
            'data'    => $this->bookingArray($booking->load(['kost.fotos', 'user'])),
        ], 201);
    }

    // ── POST /booking/{id}/upload-bukti ──────────────────────

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|image|max:5120',
        ]);

        $booking = Booking::findOrFail($id);
        $path = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');

        // Upsert pembayaran
        Pembayaran::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'bukti_pembayaran' => $path,
                'status'           => 'menunggu',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diunggah',
            'bukti_url' => asset('storage/' . $path),
        ]);
    }

    // ── Helper ───────────────────────────────────────────────

    private function bookingArray(Booking $b): array
    {
        $kost = $b->kost;
        $foto = asset('images/kost.jpg');
        if ($kost && $kost->fotos && count($kost->fotos) > 0) {
            $foto = asset('storage/' . $kost->fotos[0]->foto);
        }

        $buktiUrl = null;
        if ($b->pembayaran && $b->pembayaran->bukti_pembayaran) {
            $buktiUrl = asset('storage/' . $b->pembayaran->bukti_pembayaran);
        }

        return [
            'id'               => $b->id,
            'status'           => $b->status === 'disetujui' ? 'aktif' : $b->status,
            'tanggal_booking'  => $b->tanggal_booking,
            'created_at'       => $b->tanggal_booking, // alias agar flutter bisa pakai created_at
            'tanggal_mulai'    => $b->tanggal_mulai,
            'tanggal_akhir'    => $b->tanggal_akhir,
            'total'            => (int) $b->total,
            'durasi_bulan'     => (int) $b->durasi_bulan,
            'bukti_pembayaran' => $buktiUrl,
            'status_pembayaran'=> $b->pembayaran?->status,
            'harga_bulanan'    => $kost ? (int) $kost->harga : 0,
            'nomor_va'         => '89608' . str_pad($b->id, 7, '0', STR_PAD_LEFT),
            'nama_kost'        => $kost ? $kost->nama_kost : '-',
            'foto_kost'        => $foto,
            'metode_pembayaran'=> $b->pembayaran ? ($b->pembayaran->metode_pembayaran ?? 'Virtual Account') : 'Cash',
            'pembayaran'       => $b->pembayaran ? [
                'id'     => $b->pembayaran->id,
                'status' => $b->pembayaran->status,
                'bukti_pembayaran' => $buktiUrl,
            ] : null,
            'user'             => $b->user,
            'kost' => $kost ? [
                'id'        => $kost->id,
                'nama_kost' => $kost->nama_kost,
                'kategori'  => $kost->tipe ?? ($kost->kategori?->nama_kategori ?? ''),
                'alamat'    => $kost->alamat,
                'foto'      => $foto,
            ] : null,
        ];
    }
}