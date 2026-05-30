<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranApiController extends Controller
{
    /**
     * GET /api/pembayaran
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Pembayaran::with([
                'booking',
                'booking.kost',
                'booking.user'
            ])->latest()->get()
        ]);
    }

    /**
     * GET /api/pembayaran/{id}
     */
    public function show($id)
    {
        $pembayaran = Pembayaran::with([
            'booking',
            'booking.kost',
            'booking.user'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $pembayaran
        ]);
    }

    /**
     * POST /api/pembayaran
     *
     * Membuat pembayaran terlebih dahulu
     * TANPA upload bukti
     */
    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'metode_pembayaran' => 'required|string',
        ]);

        $booking = Booking::findOrFail(
            $request->booking_id
        );

        $cek = Pembayaran::where(
            'booking_id',
            $booking->id
        )->first();

        if ($cek) {
            return response()->json([
                'success' => true,
                'message' => 'Pembayaran sudah ada',
                'data' => $cek
            ]);
        }

        $pembayaran = Pembayaran::create([
            'booking_id' => $booking->id,
            'metode_pembayaran' => $request->metode_pembayaran,
            'bukti_pembayaran' => null,
            'status' => 'menunggu',
        ]);

        $booking->update([
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dibuat',
            'data' => $pembayaran
        ], 201);
    }

    /**
     * POST /api/pembayaran/{id}/bukti
     *
     * Upload bukti transfer
     */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' =>
                'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        if ($pembayaran->bukti_pembayaran) {

            Storage::disk('public')->delete(
                $pembayaran->bukti_pembayaran
            );
        }

        $path = $request->file('bukti_pembayaran')
            ->store('pembayaran', 'public');

        $pembayaran->update([
            'bukti_pembayaran' => $path,
            'status' => 'menunggu',
        ]);

        $booking = Booking::find(
            $pembayaran->booking_id
        );

        if ($booking) {

            $booking->update([
                'status' => 'menunggu_verifikasi'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Bukti pembayaran berhasil diupload',
            'data' => [
                'id' => $pembayaran->id,
                'bukti_pembayaran' =>
                    asset('storage/' . $path),
                'status' => $pembayaran->status,
            ]
        ]);
    }

    /**
     * PUT /api/pembayaran/{id}/verifikasi
     *
     * Admin approve / reject
     */
    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:berhasil,gagal'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);

        $pembayaran->update([
            'status' => $request->status
        ]);

        $booking = Booking::find(
            $pembayaran->booking_id
        );

        if ($booking) {

            if ($request->status == 'berhasil') {

                $booking->update([
                    'status' => 'aktif'
                ]);

            } else {

                $booking->update([
                    'status' => 'ditolak'
                ]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Verifikasi berhasil',
            'data' => $pembayaran
        ]);
    }
}